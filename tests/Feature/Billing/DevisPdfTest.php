<?php

namespace Tests\Feature\Billing;

use App\Billing\Actions\EnregistrerDevis;
use App\Billing\Mail\DevisMail;
use App\Billing\Models\Client;
use App\Billing\Models\Devis;
use App\Billing\StatutDevis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DevisPdfTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-10 10:00:00');
        $this->admin = User::factory()->create();
        config(['company.name' => 'MBK ISOLATION', 'company.email' => 'contact@mbkisolation.test']);
    }

    private function devis(string $regime, ?string $email = 'compta@climatech.test'): Devis
    {
        $client = Client::create(['nom' => 'Climatech SAS', 'code_postal' => '75012', 'ville' => 'Paris', 'email' => $email, 'sous_traitance' => $regime === 'autoliquidation']);

        return app(EnregistrerDevis::class)->handle([
            'client_id' => $client->id, 'chantier_code_postal' => '92100', 'chantier_ville' => 'Boulogne-Billancourt', 'regime_tva' => $regime,
            'lignes' => [
                ['designation' => 'Calorifuge laine de verre 25 mm', 'description' => 'Hors fourniture.', 'quantite' => '420', 'unite' => 'm²', 'prix_unitaire_centimes' => 1300],
                ['designation' => 'Calorifuge laine de verre 50 mm', 'description' => null, 'quantite' => '150', 'unite' => 'm²', 'prix_unitaire_centimes' => 1600],
            ],
        ]);
    }

    public function test_pdf_route_returns_a_pdf(): void
    {
        $devis = $this->devis('autoliquidation');

        $this->actingAs($this->admin)->get("/admin/devis/{$devis->id}/pdf")
            ->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_pdf_content_with_reverse_charge(): void
    {
        $html = view('billing.pdf.devis', ['devis' => $this->devis('autoliquidation')->load('client', 'lignes')])->render();

        $this->assertStringContainsString('D-2026-001', $html);
        $this->assertStringContainsString('Calorifuge laine de verre 25 mm', $html);
        $this->assertStringContainsString('5 460,00 €', $html);
        $this->assertStringContainsString('7 860,00 €', $html);
        $this->assertStringContainsString('Autoliquidation — TVA due par le preneur, article 283-2 nonies du CGI', $html);
        $this->assertStringContainsString('Acompte de 30 % à la commande', $html);
    }

    public function test_pdf_content_with_vat(): void
    {
        $html = view('billing.pdf.devis', ['devis' => $this->devis('taux_20')->load('client', 'lignes')])->render();

        $this->assertStringContainsString('TVA 20 %', $html);
        $this->assertStringContainsString('1 572,00 €', $html);
        $this->assertStringContainsString('9 432,00 €', $html);
        $this->assertStringNotContainsString('283-2 nonies', $html);
    }

    public function test_sending_queues_the_mail_and_marks_quote_sent(): void
    {
        Mail::fake();
        $devis = $this->devis('autoliquidation');

        $this->actingAs($this->admin)->post("/admin/devis/{$devis->id}/envoyer", ['destinataire' => 'compta@climatech.test'])->assertRedirect();

        Mail::assertQueued(DevisMail::class, fn (DevisMail $m) => $m->hasTo('compta@climatech.test')
            && $m->hasCc('contact@mbkisolation.test')
            && $m->devis->is($devis));
        $this->assertSame(StatutDevis::Envoye, $devis->fresh()->statut);
        $this->assertNotNull($devis->fresh()->envoye_le);
    }

    public function test_mail_attaches_the_pdf(): void
    {
        $mail = new DevisMail($this->devis('autoliquidation'));

        $this->assertSame(5, $mail->tries);
        $this->assertCount(1, $mail->attachments());
        $mail->assertHasSubject('Devis D-2026-001 — MBK ISOLATION');
    }

    public function test_sending_requires_a_recipient(): void
    {
        Mail::fake();
        $devis = $this->devis('autoliquidation', null);

        $this->actingAs($this->admin)->post("/admin/devis/{$devis->id}/envoyer", ['destinataire' => ''])
            ->assertSessionHasErrors(['destinataire' => 'Le champ adresse e-mail du destinataire est obligatoire.']);
        Mail::assertNothingQueued();
    }
}
