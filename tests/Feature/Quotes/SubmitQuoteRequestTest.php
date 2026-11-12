<?php

namespace Tests\Feature\Quotes;

use App\Quotes\Mail\NewQuoteRequestMail;
use App\Showcase\Models\Service;
use Database\Seeders\ServiceSeeder;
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
        $response->assertSessionHas('demande');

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

    private function donnees(array $autres = []): array
    {
        return $autres + [
            'name' => 'Jean Dupont', 'company' => 'Climatech SAS', 'email' => 'jean.dupont@example.com', 'phone' => '0601020304',
            'client_type' => 'professionnel', 'service_id' => Service::factory()->create(['title' => 'Calorifuge thermique'])->id,
            'location' => '92100 Boulogne-Billancourt', 'message' => "Besoin d'un devis pour 300 m² de gaines.",
        ];
    }

    public function test_company_is_stored_and_sent_in_the_mail(): void
    {
        Mail::fake();

        $this->post(route('quotes.store'), $this->donnees())->assertRedirect(route('quotes.create'));

        $this->assertDatabaseHas('quote_requests', ['company' => 'Climatech SAS']);
        Mail::assertQueued(NewQuoteRequestMail::class, fn (NewQuoteRequestMail $mail) => str_contains($mail->render(), 'Climatech SAS'));
    }

    public function test_company_is_optional(): void
    {
        Mail::fake();

        $this->post(route('quotes.store'), $this->donnees(['company' => '']))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('quote_requests', ['email' => 'jean.dupont@example.com', 'company' => null]);
    }

    public function test_confirmation_recaps_the_request(): void
    {
        Mail::fake();

        $this->post(route('quotes.store'), $this->donnees())->assertSessionHas('demande', [
            'nom' => 'Jean Dupont', 'service' => 'Calorifuge thermique', 'chantier' => '92100 Boulogne-Billancourt',
            'telephone' => '06 01 02 03 04', 'email' => 'jean.dupont@example.com',
        ]);
    }

    public function test_honeypot_silently_drops_robot_submissions(): void
    {
        Mail::fake();

        $this->post(route('quotes.store'), $this->donnees(['site_web' => 'http://spam.example']))
            ->assertRedirect(route('quotes.create'))
            ->assertSessionHas('demande');

        Mail::assertNothingQueued();
        $this->assertDatabaseCount('quote_requests', 0);
    }

    public function test_quote_page_gives_the_form_a_csrf_token_for_a_native_post(): void
    {
        // HTML pré-rendu (SSR) : le formulaire peut être envoyé avant le JavaScript, en POST natif
        $this->get(route('quotes.create'))->assertInertia(fn ($page) => $page->where('csrf', csrf_token()));
    }

    public function test_native_form_post_with_token_records_the_request(): void
    {
        $this->seed(ServiceSeeder::class);
        $this->get(route('quotes.create'));

        $this->post(route('quotes.store'), [
            '_token' => csrf_token(), 'name' => 'Sans JS', 'email' => 'sansjs@example.com', 'phone' => '0102030405',
            'client_type' => 'particulier', 'service_id' => Service::query()->value('id'),
            'location' => 'Paris', 'message' => 'Envoi avant le JavaScript.',
        ])->assertRedirect(route('quotes.create'));

        $this->assertDatabaseHas('quote_requests', ['email' => 'sansjs@example.com']);
    }
}
