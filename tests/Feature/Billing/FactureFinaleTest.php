<?php

namespace Tests\Feature\Billing;

use App\Billing\Actions\EmettreAvoir;
use App\Billing\Actions\EmettreFactureAcompte;
use App\Billing\Actions\EmettreFactureFinale;
use App\Billing\Models\Facture;
use App\Billing\RegimeTva;
use App\Billing\StatutDevis;
use App\Billing\TypeFacture;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class FactureFinaleTest extends TestCase
{
    use BillingTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-10 10:00:00');
        Storage::fake('local');
        $this->informationsLegales();
    }

    public function test_final_invoice_deducts_deposit(): void
    {
        $devis = $this->devisAccepte('taux_20');
        app(EmettreFactureAcompte::class)->handle($devis);

        $finale = app(EmettreFactureFinale::class)->handle($devis, []);

        $this->assertSame(TypeFacture::Finale, $finale->type);
        $this->assertSame('F-2026-002', $finale->numero);
        $this->assertSame(786000, $finale->total_ht_centimes);
        $this->assertSame(943200, $finale->total_ttc_centimes);
        $this->assertSame(282960, $finale->deductions_centimes);
        $this->assertSame(0, $finale->retenue_centimes);
        $this->assertSame(660240, $finale->net_a_payer_centimes);
        $this->assertCount(2, $finale->lignes);
        Storage::disk('local')->assertExists('factures/F-2026-002.pdf');
    }

    public function test_final_invoice_with_retention(): void
    {
        $devis = $this->devisAccepte('taux_20');
        app(EmettreFactureAcompte::class)->handle($devis);

        $finale = app(EmettreFactureFinale::class)->handle($devis, [], true);

        $this->assertSame(500, $finale->retenue_garantie_pourcentage);
        $this->assertSame(47160, $finale->retenue_centimes);
        $this->assertSame(613080, $finale->net_a_payer_centimes);
    }

    public function test_actual_quantities_recompute_total(): void
    {
        $devis = $this->devisAccepte('taux_20');
        $premiere = $devis->lignes->first();

        $finale = app(EmettreFactureFinale::class)->handle($devis, [$premiere->id => '400']);

        $this->assertSame('400.00', $finale->lignes->first()->quantite);
        $this->assertSame(400 * 1300 + 150 * 1600, $finale->total_ht_centimes);
    }

    public function test_line_with_zero_quantity_is_left_out(): void
    {
        $devis = $this->devisAccepte('taux_20');

        $finale = app(EmettreFactureFinale::class)->handle($devis, [$devis->lignes->last()->id => '0']);

        $this->assertCount(1, $finale->lignes);
        $this->assertSame(546000, $finale->total_ht_centimes);
    }

    public function test_cancelled_deposit_is_not_deducted(): void
    {
        $devis = $this->devisAccepte('taux_20');
        app(EmettreFactureAcompte::class)->handle($devis, 100000);
        $second = app(EmettreFactureAcompte::class)->handle($devis, 50000);
        app(EmettreAvoir::class)->handle($second, 50000, 'Acompte facturé en double');

        $finale = app(EmettreFactureFinale::class)->handle($devis, []);

        $this->assertSame(120000, $finale->deductions_centimes);
        $this->assertSame(943200 - 120000, $finale->net_a_payer_centimes);
    }

    public function test_deposits_exceeding_final_invoice_are_refused(): void
    {
        $devis = $this->devisAccepte('taux_20');
        app(EmettreFactureAcompte::class)->handle($devis, 700000);

        try {
            app(EmettreFactureFinale::class)->handle($devis, [$devis->lignes->first()->id => '10', $devis->lignes->last()->id => '0']);
            $this->fail('Net négatif accepté');
        } catch (ValidationException $e) {
            $this->assertStringContainsString('Le total des acomptes dépasse la facture finale : émettez un avoir.', $e->getMessage());
        }
        $this->assertSame(1, Facture::count());
    }

    public function test_regime_follows_first_invoice_of_the_quote(): void
    {
        $devis = $this->devisAccepte('autoliquidation');
        app(EmettreFactureAcompte::class)->handle($devis);
        $devis->forceFill(['regime_tva' => RegimeTva::Taux20])->saveQuietly();

        $finale = app(EmettreFactureFinale::class)->handle($devis->fresh('lignes'), []);

        $this->assertSame(RegimeTva::Autoliquidation, $finale->regime_tva);
        $this->assertSame(0, $finale->total_tva_centimes);
    }

    public function test_quote_must_be_accepted(): void
    {
        $devis = $this->devisAccepte('taux_20');
        $devis->update(['statut' => StatutDevis::Envoye]);

        $this->expectException(ValidationException::class);
        app(EmettreFactureFinale::class)->handle($devis, []);
    }

    public function test_second_final_invoice_is_refused_unless_first_is_cancelled(): void
    {
        $devis = $this->devisAccepte('taux_20');
        $finale = app(EmettreFactureFinale::class)->handle($devis, []);

        try {
            app(EmettreFactureFinale::class)->handle($devis, []);
            $this->fail('Seconde facture finale acceptée');
        } catch (ValidationException $e) {
            $this->assertStringContainsString($finale->numero, $e->getMessage());
        }

        app(EmettreAvoir::class)->handle($finale, 786000, 'Quantités erronées');
        $this->assertSame('F-2026-003', app(EmettreFactureFinale::class)->handle($devis, [])->numero);
    }

    public function test_pdf_lists_deducted_deposits(): void
    {
        $devis = $this->devisAccepte('taux_20');
        $acompte = app(EmettreFactureAcompte::class)->handle($devis);
        $finale = app(EmettreFactureFinale::class)->handle($devis, [], true);

        $html = view('billing.pdf.facture', ['facture' => $finale])->render();

        $this->assertStringContainsString("Acomptes déjà facturés <span style=\"white-space:nowrap\">({$acompte->numero})", $html);
        $this->assertStringContainsString('Retenue de garantie (5 %)', $html);
    }

    public function test_http_flow(): void
    {
        $devis = $this->devisAccepte('taux_20');
        $admin = User::factory()->create();
        $ligne = $devis->lignes->first();

        $this->actingAs($admin)->post("/admin/devis/{$devis->id}/finale", ['quantites' => [$ligne->id => 'abc']])
            ->assertSessionHasErrors("quantites.{$ligne->id}");
        $this->actingAs($admin)->post("/admin/devis/{$devis->id}/finale", ['quantites' => [$ligne->id => '400,5'], 'retenue' => true])->assertRedirect();

        $finale = Facture::firstOrFail();
        $this->assertSame('400.50', $finale->lignes->first()->quantite);
        $this->assertSame(500, $finale->retenue_garantie_pourcentage);
    }
}
