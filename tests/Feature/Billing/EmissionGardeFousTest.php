<?php

namespace Tests\Feature\Billing;

use App\Billing\Actions\EmettreAvoir;
use App\Billing\Actions\EmettreFactureAcompte;
use App\Billing\Actions\EmettreFactureFinale;
use App\Billing\Models\Facture;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

/** Garde-fous issus de la revue finale : identité du client figée, mentions exigées, doubles émissions, échéance, fuseau. */
class EmissionGardeFousTest extends TestCase
{
    use BillingTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-10 10:00:00');
        Storage::fake('local');
        $this->informationsLegales();
    }

    private function refus(callable $emission, string $attendu): void
    {
        $avant = Facture::count();
        try {
            $emission();
            $this->fail("Émission acceptée, attendu : $attendu");
        } catch (ValidationException $e) {
            $this->assertStringContainsString($attendu, $e->getMessage());
        }
        $this->assertSame($avant, Facture::count());
    }

    public function test_client_identity_is_frozen_on_the_invoice(): void
    {
        $devis = $this->devisAccepte();
        $facture = app(EmettreFactureAcompte::class)->handle($devis);

        $devis->client->update(['nom' => 'Nouveau nom SAS', 'adresse' => '99 avenue Ailleurs', 'siren' => '999999999']);

        $facture = $facture->fresh();
        $this->assertSame('Climatech SAS', $facture->client_nom);
        $this->assertSame('12 rue Exemple', $facture->client_adresse);
        $this->assertSame('123456789', $facture->client_siren);
        $this->assertSame('FR12123456789', $facture->client_tva);
        $html = view('billing.pdf.facture', ['facture' => $facture])->render();
        $this->assertStringContainsString('Climatech SAS', $html);
        $this->assertStringNotContainsString('Nouveau nom SAS', $html);
        $this->assertStringContainsString('TVA FR12123456789', $html);
    }

    public function test_client_address_and_siren_are_required_to_invoice(): void
    {
        $devis = $this->devisAccepte('taux_20');
        $devis->client->update(['siren' => null]);
        $this->refus(fn () => app(EmettreFactureAcompte::class)->handle($devis->fresh()), 'SIREN');

        $devis->client->update(['siren' => '123456789', 'adresse' => null]);
        $this->refus(fn () => app(EmettreFactureAcompte::class)->handle($devis->fresh()), 'adresse');
    }

    public function test_client_vat_number_required_for_reverse_charge_only(): void
    {
        $autoliquidation = $this->devisAccepte('autoliquidation');
        $autoliquidation->client->update(['tva_intracom' => null]);
        $this->refus(fn () => app(EmettreFactureAcompte::class)->handle($autoliquidation->fresh()), 'TVA intracommunautaire');

        $direct = $this->devisAccepte('taux_20');
        $direct->client->update(['tva_intracom' => null]);
        $this->assertSame('F-2026-001', app(EmettreFactureAcompte::class)->handle($direct->fresh())->numero);
    }

    public function test_deposits_cannot_exceed_quote_total(): void
    {
        $devis = $this->devisAccepte('taux_20');
        app(EmettreFactureAcompte::class)->handle($devis, 500000);

        $this->refus(fn () => app(EmettreFactureAcompte::class)->handle($devis, 300000), 'dépasse le total HT du devis');
        $this->assertSame('F-2026-002', app(EmettreFactureAcompte::class)->handle($devis, 286000)->numero);
    }

    public function test_cancelled_deposit_frees_room_for_a_new_one(): void
    {
        $devis = $this->devisAccepte('taux_20');
        $acompte = app(EmettreFactureAcompte::class)->handle($devis, 786000);
        app(EmettreAvoir::class)->handle($acompte, 786000, 'Erreur de montant');

        $this->assertSame('F-2026-003', app(EmettreFactureAcompte::class)->handle($devis, 235800)->numero);
    }

    public function test_no_deposit_after_final_invoice(): void
    {
        $devis = $this->devisAccepte('taux_20');
        app(EmettreFactureFinale::class)->handle($devis, []);

        $this->refus(fn () => app(EmettreFactureAcompte::class)->handle($devis, 10000), 'facture finale');
    }

    public function test_no_credit_note_on_a_deposit_already_deducted_by_an_active_final(): void
    {
        $devis = $this->devisAccepte('taux_20');
        $acompte = app(EmettreFactureAcompte::class)->handle($devis);
        app(EmettreFactureFinale::class)->handle($devis, []);

        $this->refus(fn () => app(EmettreAvoir::class)->handle($acompte, 1000, 'Remise'), 'déduit');
    }

    public function test_payment_term_per_invoice(): void
    {
        $devis = $this->devisAccepte('taux_20');

        $acompte = app(EmettreFactureAcompte::class)->handle($devis, null, 30);
        $this->assertSame('2026-12-10', $acompte->echeance->toDateString());

        $this->refus(fn () => app(EmettreFactureFinale::class)->handle($devis, [], false, 61), '60 jours');
        $this->assertSame('2026-11-10', app(EmettreFactureFinale::class)->handle($devis, [])->echeance->toDateString());
    }

    public function test_payment_term_via_http(): void
    {
        $devis = $this->devisAccepte('taux_20');
        $admin = User::factory()->create();

        $this->actingAs($admin)->post("/admin/devis/{$devis->id}/acompte", ['montant' => '', 'delai_jours' => '90'])->assertSessionHasErrors('delai_jours');
        $this->actingAs($admin)->post("/admin/devis/{$devis->id}/acompte", ['montant' => '', 'delai_jours' => '45'])->assertRedirect();
        $this->assertSame('2026-12-25', Facture::firstOrFail()->echeance->toDateString());
    }

    public function test_invoice_date_uses_paris_time(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-31 23:30:00', 'UTC'));

        $facture = app(EmettreFactureAcompte::class)->handle($this->devisAccepte());

        $this->assertSame('2027-01-01', $facture->date_emission->toDateString());
        $this->assertSame('F-2027-001', $facture->numero);
    }

    public function test_invoice_lines_are_immutable(): void
    {
        $ligne = app(EmettreFactureAcompte::class)->handle($this->devisAccepte())->lignes->first();

        $this->expectException(\LogicException::class);
        $ligne->update(['prix_unitaire_centimes' => 1]);
    }
}
