<?php

namespace Tests\Unit\Quotes;

use App\Quotes\Mail\NewQuoteRequestMail;
use Tests\TestCase;

class NewQuoteRequestMailTest extends TestCase
{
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
}
