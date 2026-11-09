<?php

namespace Tests\Feature\Billing;

use App\Billing\Actions\EmettreAvoir;
use App\Billing\Actions\EmettreFactureAcompte;
use App\Billing\Models\Facture;
use App\Billing\TypeFacture;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AvoirTest extends TestCase
{
    use BillingTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-10 10:00:00');
        Storage::fake('local');
        $this->informationsLegales();
    }

    public function test_credit_note_cancels_part_of_an_invoice(): void
    {
        $origine = app(EmettreFactureAcompte::class)->handle($this->devisAccepte('taux_20'), 100000);

        $avoir = app(EmettreAvoir::class)->handle($origine, 40000, 'Remise accordée');

        $this->assertSame(TypeFacture::Avoir, $avoir->type);
        $this->assertSame('F-2026-002', $avoir->numero);
        $this->assertSame($origine->id, $avoir->facture_origine_id);
        $this->assertSame($origine->regime_tva, $avoir->regime_tva);
        $this->assertSame(-40000, $avoir->total_ht_centimes);
        $this->assertSame(-8000, $avoir->total_tva_centimes);
        $this->assertSame(-48000, $avoir->net_a_payer_centimes);
        $this->assertSame("Avoir sur facture {$origine->numero}", $avoir->lignes->first()->designation);
        $this->assertSame('Remise accordée', $avoir->motif);
    }

    public function test_credit_note_is_capped_to_remaining_amount(): void
    {
        $origine = app(EmettreFactureAcompte::class)->handle($this->devisAccepte('taux_20'), 100000);
        app(EmettreAvoir::class)->handle($origine, 60000, 'Première correction');

        try {
            app(EmettreAvoir::class)->handle($origine, 40001, 'Trop');
            $this->fail('Avoir supérieur au restant accepté');
        } catch (ValidationException $e) {
            $this->assertStringContainsString('400,00 €', $e->getMessage());
        }
        $this->assertSame(2, Facture::count());
    }

    public function test_no_credit_note_on_a_credit_note(): void
    {
        $origine = app(EmettreFactureAcompte::class)->handle($this->devisAccepte('taux_20'), 100000);
        $avoir = app(EmettreAvoir::class)->handle($origine, 10000, 'Remise');

        $this->expectException(ValidationException::class);
        app(EmettreAvoir::class)->handle($avoir, 1000, 'Absurde');
    }

    public function test_pdf_mentions_origin_invoice(): void
    {
        $origine = app(EmettreFactureAcompte::class)->handle($this->devisAccepte('taux_20'), 100000);
        $avoir = app(EmettreAvoir::class)->handle($origine, 40000, 'Remise accordée');

        $html = view('billing.pdf.facture', ['facture' => $avoir])->render();

        $this->assertStringContainsString('AVOIR', $html);
        $this->assertStringContainsString("Avoir sur facture {$origine->numero}", $html);
        $this->assertStringContainsString('Remise accordée', $html);
    }

    public function test_http_flow_with_validation(): void
    {
        $origine = app(EmettreFactureAcompte::class)->handle($this->devisAccepte('taux_20'), 100000);
        $admin = User::factory()->create();

        $this->actingAs($admin)->post("/admin/factures/{$origine->id}/avoir", ['montant' => '', 'motif' => ''])
            ->assertSessionHasErrors(['montant', 'motif']);
        $this->actingAs($admin)->post("/admin/factures/{$origine->id}/avoir", ['montant' => '400,00', 'motif' => 'Remise'])
            ->assertRedirect();

        $this->assertSame(-40000, Facture::where('type', 'avoir')->firstOrFail()->total_ht_centimes);
    }
}
