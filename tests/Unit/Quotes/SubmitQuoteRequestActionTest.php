<?php

namespace Tests\Unit\Quotes;

use App\Quotes\Actions\SubmitQuoteRequest;
use App\Quotes\Mail\NewQuoteRequestMail;
use App\Quotes\Models\QuoteRequest;
use App\Showcase\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SubmitQuoteRequestActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_execute_queues_mail_to_configured_recipient_with_submitted_data(): void
    {
        Mail::fake();
        config(['mail.quote_recipient' => 'contact@kmisolation.com']);
        $service = Service::factory()->create();

        $data = [
            'name' => 'Jean Dupont',
            'email' => 'jean.dupont@example.com',
            'phone' => '0601020304',
            'client_type' => 'professionnel',
            'service_id' => $service->id,
            'location' => 'Lyon',
            'message' => 'Besoin de devis.',
        ];

        (new SubmitQuoteRequest)->execute($data);

        Mail::assertQueued(NewQuoteRequestMail::class, function (NewQuoteRequestMail $mail) use ($data, $service) {
            return $mail->hasTo('contact@kmisolation.com')
                && $mail->data === $data
                && $mail->serviceTitle === $service->title;
        });
    }

    public function test_mail_shows_when_the_request_was_received(): void
    {
        Mail::fake();
        $service = Service::factory()->create();

        (new SubmitQuoteRequest)->execute([
            'name' => 'Jean Dupont', 'email' => 'jean.dupont@example.com', 'phone' => '0601020304',
            'client_type' => 'professionnel', 'service_id' => $service->id, 'location' => 'Lyon', 'message' => 'Besoin de devis.',
        ]);

        $recue = QuoteRequest::firstOrFail()->created_at;
        Mail::assertQueued(NewQuoteRequestMail::class, fn (NewQuoteRequestMail $mail) => $mail->recueLe !== null
            && $mail->recueLe->getTimestamp() === $recue->getTimestamp());
    }
}
