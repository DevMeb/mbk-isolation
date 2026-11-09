<?php

namespace Tests\Feature\Billing;

use App\Billing\Actions\EmettreFactureAcompte;
use App\Billing\Models\Facture;
use App\Billing\StatutDevis;
use App\Billing\TypeFacture;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class FactureAcompteTest extends TestCase
{
    use BillingTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-10 10:00:00');
        Storage::fake('local');
        $this->informationsLegales();
    }

    public function test_deposit_invoice_from_accepted_quote(): void
    {
        $facture = app(EmettreFactureAcompte::class)->handle($this->devisAccepte());

        $this->assertSame('F-2026-001', $facture->numero);
        $this->assertSame(TypeFacture::Acompte, $facture->type);
        $this->assertSame(235800, $facture->total_ht_centimes);
        $this->assertSame(0, $facture->total_tva_centimes);
        $this->assertSame(235800, $facture->net_a_payer_centimes);
        $this->assertSame('Acompte de 30 % sur devis D-2026-001', $facture->lignes()->first()->designation);
        $this->assertSame('2026-11-10', $facture->echeance->toDateString());
        Storage::disk('local')->assertExists('factures/F-2026-001.pdf');
    }

    public function test_invoice_pdf_carries_mandatory_mentions(): void
    {
        $facture = app(EmettreFactureAcompte::class)->handle($this->devisAccepte());
        $html = view('billing.pdf.facture', ['facture' => $facture->load('client', 'lignes', 'devis')])->render();

        foreach (['F-2026-001', 'FACTURE D&#039;ACOMPTE', 'D-2026-001', 'SIRET 12345678900011', 'FR00123456789', 'SIREN 123 456 789',
            'Autoliquidation — TVA due par le preneur, article 283-2 nonies du CGI', 'Indemnité forfaitaire pour frais de recouvrement : 40 €',
            'pénalités de retard', 'Échéance', 'Hôpital, bâtiment B', '2 358,00 €'] as $attendu) {
            $this->assertStringContainsString($attendu, $html, $attendu);
        }
    }

    public function test_custom_deposit_amount_with_vat(): void
    {
        $facture = app(EmettreFactureAcompte::class)->handle($this->devisAccepte('taux_20'), 100000);

        $this->assertSame(100000, $facture->total_ht_centimes);
        $this->assertSame(20000, $facture->total_tva_centimes);
        $this->assertSame(120000, $facture->net_a_payer_centimes);
    }

    public function test_quote_must_be_accepted(): void
    {
        $devis = $this->devisAccepte();
        $devis->update(['statut' => StatutDevis::Envoye]);

        $this->expectException(ValidationException::class);
        app(EmettreFactureAcompte::class)->handle($devis);
    }

    public function test_missing_legal_information_blocks_without_consuming_a_number(): void
    {
        config(['company.siret' => null]);

        try {
            app(EmettreFactureAcompte::class)->handle($this->devisAccepte());
            $this->fail('Émission acceptée sans SIRET');
        } catch (ValidationException $e) {
            $this->assertStringContainsString('Informations légales de MBK incomplètes : siret', $e->getMessage());
        }

        $this->assertNull(DB::table('billing_sequences')->where('cle', 'facture')->value('dernier_numero'));
        $this->assertSame(0, Facture::count());
    }

    public function test_issued_invoice_is_immutable(): void
    {
        $facture = app(EmettreFactureAcompte::class)->handle($this->devisAccepte());

        $facture->paye_le = now();
        $facture->save();
        $this->assertNotNull($facture->fresh()->paye_le);

        $this->expectException(\LogicException::class);
        $facture->total_ht_centimes = 1;
        $facture->save();
    }

    public function test_issued_invoice_cannot_be_deleted(): void
    {
        $facture = app(EmettreFactureAcompte::class)->handle($this->devisAccepte());

        $this->expectException(\LogicException::class);
        $facture->delete();
    }

    public function test_http_flow(): void
    {
        $devis = $this->devisAccepte();
        $admin = User::factory()->create();

        $this->actingAs($admin)->post("/admin/devis/{$devis->id}/acompte", ['montant' => ''])->assertRedirect();
        $facture = Facture::firstOrFail();
        $this->actingAs($admin)->get("/admin/factures/{$facture->id}")->assertInertia(fn ($p) => $p->component('Admin/Factures/Show'));
        $this->actingAs($admin)->get('/admin/factures')->assertInertia(fn ($p) => $p->component('Admin/Factures/Index')->has('factures', 1));
        $this->actingAs($admin)->get("/admin/factures/{$facture->id}/pdf")->assertOk()->assertHeader('content-type', 'application/pdf');
    }
}
