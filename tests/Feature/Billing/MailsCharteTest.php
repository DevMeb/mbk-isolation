<?php

namespace Tests\Feature\Billing;

use App\Billing\Actions\EmettreAvoir;
use App\Billing\Actions\EmettreFactureAcompte;
use App\Billing\Mail\DevisMail;
use App\Billing\Mail\FactureMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Mails de devis, de facture et d'avoir au gabarit de la charte (resources/views/components/mail). */
class MailsCharteTest extends TestCase
{
    use BillingTestHelpers, RefreshDatabase;

    private const LOGO = 'https://kmisolation.com/images/marque/km-isolation-logo-negatif-480.png';

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-10 10:00:00');
        Storage::fake('local');
        $this->informationsLegales();
        config([
            'app.url' => 'https://kmisolation.com',
            'company.signature.nom' => 'MEBARKI Younes',
            'company.phone' => '06 12 34 56 78',
        ]);
    }

    public function test_devis_mail_uses_brand_layout_and_recap(): void
    {
        $devis = $this->devisAccepte();
        $html = (new DevisMail($devis))->render();

        $this->assertStringContainsString(self::LOGO, $html);
        $this->assertStringContainsString($devis->numero, $html);
        $this->assertStringContainsString('Valable jusqu', $html);
        $this->assertStringContainsString('MEBARKI Younes', $html);
        $this->assertStringContainsString('href="tel:+33612345678"', $html);
        $this->assertStringContainsString('kmisolation.com', $html);
    }

    public function test_facture_mail_shows_amount_and_due_date(): void
    {
        $facture = app(EmettreFactureAcompte::class)->handle($this->devisAccepte('taux_20'), 100000);
        $html = (new FactureMail($facture))->render();

        $this->assertStringContainsString(self::LOGO, $html);
        $this->assertStringContainsString($facture->numero, $html);
        $this->assertStringContainsString('Montant à régler', $html);
        $this->assertStringContainsString($facture->echeance->format('d/m/Y'), $html);
    }

    public function test_avoir_mail_shows_origin_invoice(): void
    {
        $origine = app(EmettreFactureAcompte::class)->handle($this->devisAccepte('taux_20'), 100000);
        $avoir = app(EmettreAvoir::class)->handle($origine, 40000, 'Remise accordée');
        $html = (new FactureMail($avoir))->render();

        $this->assertStringContainsString($avoir->numero, $html);
        $this->assertStringContainsString($origine->numero, $html);
        $this->assertStringContainsString('480,00', $html);
        $this->assertStringNotContainsString('Montant à régler', $html);
        $this->assertStringNotContainsString('Échéance', $html);
    }

    public function test_signature_hides_missing_phone(): void
    {
        config(['company.phone' => null]);
        $html = (new DevisMail($this->devisAccepte()))->render();

        $this->assertStringNotContainsString('Tél.', $html);
        $this->assertStringNotContainsString('tel:', $html);
    }

    public function test_billing_mails_have_text_versions(): void
    {
        $devis = $this->devisAccepte('taux_20');
        $devisMail = new DevisMail($devis);
        $devisMail->assertSeeInText($devis->numero);
        $devisMail->assertSeeInText('MEBARKI Younes');
        $devisMail->assertDontSeeInText('<td');

        $facture = app(EmettreFactureAcompte::class)->handle($devis, 100000);
        $factureMail = new FactureMail($facture);
        $factureMail->assertSeeInText($facture->numero);
        $factureMail->assertSeeInText('Montant à régler');
        $factureMail->assertDontSeeInText('<td');
    }
}
