<?php

namespace Tests\Unit\Quotes;

use App\Quotes\Actions\SubmitQuoteRequest;
use App\Quotes\Mail\NewQuoteRequestMail;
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
        config(['mail.quote_recipient' => 'contact@mbk-isolation.fr']);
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

        (new SubmitQuoteRequest())->execute($data);

        Mail::assertQueued(NewQuoteRequestMail::class, function (NewQuoteRequestMail $mail) use ($data, $service) {
            return $mail->hasTo('contact@mbk-isolation.fr')
                && $mail->data === $data
                && $mail->serviceTitle === $service->title;
        });
    }
}
