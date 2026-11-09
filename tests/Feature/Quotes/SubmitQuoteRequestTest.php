<?php

namespace Tests\Feature\Quotes;

use App\Quotes\Mail\NewQuoteRequestMail;
use App\Showcase\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SubmitQuoteRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_page_renders_with_services(): void
    {
        Service::factory()->create();

        $this->get(route('quotes.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Devis/Index')
                ->has('services'));
    }

    public function test_valid_submission_queues_mail_and_redirects_with_success(): void
    {
        Mail::fake();
        $service = Service::factory()->create();

        $response = $this->post(route('quotes.store'), [
            'name' => 'Jean Dupont',
            'email' => 'jean.dupont@example.com',
            'phone' => '0601020304',
            'client_type' => 'professionnel',
            'service_id' => $service->id,
            'location' => 'Lyon',
            'message' => "Besoin d'un devis pour l'isolation d'un réseau de ventilation.",
        ]);

        $response->assertRedirect(route('quotes.create'));
        $response->assertSessionHas('success');

        Mail::assertQueued(NewQuoteRequestMail::class, function (NewQuoteRequestMail $mail) {
            return $mail->data['email'] === 'jean.dupont@example.com';
        });
        $this->assertDatabaseHas('quote_requests', [
            'email' => 'jean.dupont@example.com', 'service_id' => $service->id, 'service_title' => $service->title, 'location' => 'Lyon', 'devis_id' => null,
        ]);
    }

    public function test_invalid_submission_returns_validation_errors(): void
    {
        Mail::fake();

        $response = $this->post(route('quotes.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '',
            'client_type' => 'inconnu',
            'service_id' => 999,
            'location' => '',
            'message' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'phone', 'client_type', 'service_id', 'location', 'message']);

        Mail::assertNothingQueued();
        $this->assertDatabaseCount('quote_requests', 0);
    }

    public function test_sixth_submission_within_a_minute_is_throttled(): void
    {
        Mail::fake();
        $service = Service::factory()->create();

        $payload = [
            'name' => 'Jean Dupont',
            'email' => 'jean.dupont@example.com',
            'phone' => '0601020304',
            'client_type' => 'professionnel',
            'service_id' => $service->id,
            'location' => 'Lyon',
            'message' => 'Besoin de devis.',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('quotes.store'), $payload)->assertRedirect(route('quotes.create'));
        }

        $this->post(route('quotes.store'), $payload)->assertStatus(429);
    }
}
