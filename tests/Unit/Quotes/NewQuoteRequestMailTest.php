<?php

namespace Tests\Unit\Quotes;

use App\Quotes\Mail\NewQuoteRequestMail;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class NewQuoteRequestMailTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.url' => 'https://kmisolation.com']);
    }

    /** @param array<string, string> $surcharge */
    private function mail(array $surcharge = [], ?\DateTimeInterface $recueLe = null): NewQuoteRequestMail
    {
        return new NewQuoteRequestMail($surcharge + [
            'name' => 'Jean Dupont', 'company' => 'Climatech SAS', 'email' => 'j.dupont@example.com',
            'phone' => '06 12 34 56 78', 'client_type' => 'industriel', 'location' => 'Bobigny (93)',
            'message' => "120 m de gaines\nfinition aluminium",
        ], 'Calorifugeage de gaines', $recueLe);
    }

    public function test_mail_renders_readable_labels_and_escapes_message(): void
    {
        $mail = new NewQuoteRequestMail([
            'name' => 'Jean', 'email' => 'j@example.com', 'phone' => '0601020304',
            'client_type' => 'industriel', 'location' => 'Lyon',
            'message' => '<script>alert(1)</script>',
        ], 'Calorifugeage de gaines');

        $html = $mail->render();

        $this->assertStringContainsString('Industriel / tertiaire', $html);
        $this->assertStringContainsString('Calorifugeage de gaines', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }

    public function test_mail_has_retry_settings(): void
    {
        $mail = new NewQuoteRequestMail([], null);
        $this->assertSame(5, $mail->tries);
        $this->assertSame([60, 300, 900], $mail->backoff);
    }

    public function test_mail_uses_brand_layout(): void
    {
        $html = $this->mail()->render();

        $this->assertStringContainsString('https://kmisolation.com/images/marque/km-isolation-logo-negatif-480.png', $html);
        $this->assertStringContainsString('#001E36', $html);
        $this->assertStringContainsString('#E8650A', $html);
    }

    public function test_reply_button_targets_the_client(): void
    {
        $html = $this->mail()->render();

        $this->assertStringContainsString('mailto:j.dupont@example.com?subject=', $html);
        $this->assertStringContainsString('Répondre à Jean Dupont', $html);
    }

    public function test_call_button_uses_international_phone_link(): void
    {
        $this->assertStringContainsString('href="tel:+33612345678"', $this->mail()->render());
    }

    public function test_links_to_admin_requests(): void
    {
        $this->assertStringContainsString(route('admin.demandes.index'), $this->mail()->render());
    }

    public function test_company_row_is_hidden_when_empty(): void
    {
        $html = $this->mail(['company' => ''])->render();

        $this->assertStringNotContainsString('Entreprise', $html);
    }

    public function test_message_keeps_line_breaks(): void
    {
        $this->assertStringContainsString('120 m de gaines<br />', $this->mail()->render());
    }

    public function test_mail_has_a_text_version(): void
    {
        $mail = $this->mail();

        $mail->assertSeeInText('Jean Dupont');
        $mail->assertSeeInText('06 12 34 56 78');
        $mail->assertSeeInText(route('admin.demandes.index'));
        $mail->assertDontSeeInText('<td');
    }

    public function test_shows_reception_time_in_paris(): void
    {
        $html = $this->mail([], Carbon::parse('2026-12-14 20:30:00', 'UTC'))->render();

        $this->assertStringContainsString('14/12/2026 à 21 h 30', $html);
    }

    public function test_reply_link_encodes_the_client_address(): void
    {
        $html = $this->mail(['email' => "o'brien@example.com"])->render();

        $this->assertStringContainsString('href="mailto:o%27brien@example.com?subject=', $html);
    }

    public function test_reply_link_cannot_be_given_extra_recipients(): void
    {
        $html = $this->mail(['email' => 'toto?cc=pirate%40evil.fr&body=x@example.com'])->render();

        $this->assertStringNotContainsString('mailto:toto?cc=', $html);
        $this->assertStringContainsString('mailto:toto%3Fcc%3Dpirate%2540evil.fr%26body%3Dx@example.com?subject=', $html);
    }

    public function test_brand_colours_do_not_depend_on_css_alone(): void
    {
        // Certaines messageries ignorent « background » en CSS : l'attribut bgcolor garde l'en-tête marine
        $html = $this->mail()->render();

        $this->assertMatchesRegularExpression('/<td[^>]*bgcolor="#001E36"[^>]*>\s*<a[^>]*>\s*<img[^>]*km-isolation-logo-negatif-480\.png/', $html);
        $this->assertStringContainsString('bgcolor="#E8650A"', $html);
        $this->assertMatchesRegularExpression('/<td[^>]*bgcolor="#C2540A"[^>]*>\s*<a[^>]*mailto:/', $html);
    }
}
