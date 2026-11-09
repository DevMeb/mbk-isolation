<?php

namespace Tests\Feature\Billing;

use App\Billing\Actions\EmettreAvoir;
use App\Billing\Actions\EmettreFactureAcompte;
use App\Billing\Actions\EmettreFactureFinale;
use App\Billing\Actions\EnregistrerPaiement;
use App\Billing\Actions\EnvoyerFacture;
use App\Billing\Mail\FactureMail;
use App\Billing\StatutDevis;
use App\Billing\StatutFacture;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SuiviTest extends TestCase
{
    use BillingTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-10 10:00:00');
        Storage::fake('local');
        $this->informationsLegales();
    }

    public function test_sending_queues_mail_with_stored_pdf_and_marks_sent(): void
    {
        Mail::fake();
        $facture = app(EmettreFactureAcompte::class)->handle($this->devisAccepte('taux_20'));
        $this->assertSame(StatutFacture::AEnvoyer, $facture->statut());

        app(EnvoyerFacture::class)->handle($facture, 'compta@climatech.test');

        Mail::assertQueued(FactureMail::class, fn (FactureMail $m) => $m->hasTo('compta@climatech.test')
            && $m->hasCc('contact@mbkisolation.test')
            && $m->hasAttachment(Attachment::fromStorageDisk('local', 'factures/F-2026-001.pdf')->as('F-2026-001.pdf')->withMime('application/pdf')));
        $this->assertNotNull($facture->fresh()->envoye_le);
        $this->assertSame(StatutFacture::Envoyee, $facture->fresh()->statut());
    }

    public function test_partial_then_full_payment(): void
    {
        $facture = app(EmettreFactureAcompte::class)->handle($this->devisAccepte('taux_20'));
        app(EnvoyerFacture::class)->handle($facture, 'compta@climatech.test');

        app(EnregistrerPaiement::class)->handle($facture->fresh(), 100000, now());
        $facture->refresh();
        $this->assertSame(StatutFacture::Envoyee, $facture->statut());
        $this->assertSame(282960 - 100000, $facture->resteAEncaisserCentimes());
        $this->assertNull($facture->paye_le);

        app(EnregistrerPaiement::class)->handle($facture, 182960, now());
        $facture->refresh();
        $this->assertSame(StatutFacture::Payee, $facture->statut());
        $this->assertSame(0, $facture->resteAEncaisserCentimes());
        $this->assertNotNull($facture->paye_le);
    }

    public function test_payment_above_amount_due_is_refused(): void
    {
        $facture = app(EmettreFactureAcompte::class)->handle($this->devisAccepte('taux_20'));

        $this->expectException(ValidationException::class);
        app(EnregistrerPaiement::class)->handle($facture, 282961, now());
    }

    public function test_overdue_when_due_date_passed_and_unpaid(): void
    {
        $facture = app(EmettreFactureAcompte::class)->handle($this->devisAccepte('taux_20'));
        app(EnvoyerFacture::class)->handle($facture, 'compta@climatech.test');

        Carbon::setTestNow('2026-11-11 08:00:00');

        $this->assertSame(StatutFacture::EnRetard, $facture->fresh()->statut());
    }

    public function test_credit_note_reduces_amount_to_collect(): void
    {
        $facture = app(EmettreFactureAcompte::class)->handle($this->devisAccepte('taux_20'), 100000);
        $avoir = app(EmettreAvoir::class)->handle($facture, 100000, 'Annulation');

        $this->assertSame(0, $facture->fresh()->resteAEncaisserCentimes());
        $this->assertSame(StatutFacture::Annulee, $facture->fresh()->statut());
        $this->assertSame(0, $avoir->resteAEncaisserCentimes());
    }

    public function test_retention_is_tracked_separately(): void
    {
        $devis = $this->devisAccepte('taux_20');
        $finale = app(EmettreFactureFinale::class)->handle($devis, [], true);
        app(EnvoyerFacture::class)->handle($finale, 'compta@climatech.test');

        app(EnregistrerPaiement::class)->handle($finale->fresh(), $finale->net_a_payer_centimes, now());
        $finale->refresh();

        $this->assertSame(StatutFacture::Payee, $finale->statut());
        $this->assertSame(0, $finale->resteAEncaisserCentimes());
        $this->assertSame(47160, $finale->retenueAEncaisserCentimes());

        app(EnregistrerPaiement::class)->handle($finale, 47160, now());
        $this->assertSame(0, $finale->fresh()->retenueAEncaisserCentimes());
    }

    public function test_dashboard_figures(): void
    {
        $devis = $this->devisAccepte('taux_20');
        $acompte = app(EmettreFactureAcompte::class)->handle($devis);
        app(EnvoyerFacture::class)->handle($acompte, 'compta@climatech.test');
        app(EnregistrerPaiement::class)->handle($acompte->fresh(), 100000, now());
        app(EmettreFactureFinale::class)->handle($devis, [], true);
        $enAttente = $this->devisAccepte('taux_20');
        $enAttente->update(['statut' => StatutDevis::Envoye]);

        $this->actingAs(User::factory()->create())->get('/admin')->assertInertia(fn ($p) => $p
            ->component('Admin/Dashboard')
            ->where('chiffres.devis_en_attente', 1)
            ->where('chiffres.factures_a_envoyer', 1)
            ->where('chiffres.reste_a_encaisser_centimes', (282960 - 100000) + (943200 - 282960 - 47160))
            ->where('chiffres.retenues_a_encaisser_centimes', 47160)
            ->where('chiffres.factures_en_retard', 0)
            ->has('a_encaisser', 2));
    }

    public function test_invoice_list_filters(): void
    {
        $devis = $this->devisAccepte('taux_20');
        $acompte = app(EmettreFactureAcompte::class)->handle($devis);
        app(EnvoyerFacture::class)->handle($acompte, 'compta@climatech.test');
        app(EmettreFactureFinale::class)->handle($devis, []);
        $admin = User::factory()->create();

        $this->actingAs($admin)->get('/admin/factures?statut=a_envoyer')
            ->assertInertia(fn ($p) => $p->has('factures', 1)->where('factures.0.statut', 'a_envoyer'));
        $this->actingAs($admin)->get("/admin/factures?client={$devis->client_id}")
            ->assertInertia(fn ($p) => $p->has('factures', 2));
        $this->actingAs($admin)->get('/admin/factures?client=999')
            ->assertInertia(fn ($p) => $p->has('factures', 0));
    }

    public function test_http_send_and_payment(): void
    {
        Mail::fake();
        $facture = app(EmettreFactureAcompte::class)->handle($this->devisAccepte('taux_20'));
        $admin = User::factory()->create();

        $this->actingAs($admin)->post("/admin/factures/{$facture->id}/envoyer", ['destinataire' => 'pas-un-mail'])
            ->assertSessionHasErrors('destinataire');
        $this->actingAs($admin)->post("/admin/factures/{$facture->id}/envoyer", ['destinataire' => 'compta@climatech.test'])
            ->assertRedirect();
        Mail::assertQueued(FactureMail::class);

        $this->actingAs($admin)->post("/admin/factures/{$facture->id}/paiement", ['montant' => 'x', 'date' => '2026-11-10'])
            ->assertSessionHasErrors('montant');
        $this->actingAs($admin)->post("/admin/factures/{$facture->id}/paiement", ['montant' => '2 829,60', 'date' => '2026-11-10'])
            ->assertRedirect();
        $this->assertSame(StatutFacture::Payee, $facture->fresh()->statut());
    }
}
