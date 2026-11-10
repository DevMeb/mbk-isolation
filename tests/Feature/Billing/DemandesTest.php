<?php

namespace Tests\Feature\Billing;

use App\Billing\Actions\CreerDevisDepuisDemande;
use App\Billing\Actions\EmettreFactureAcompte;
use App\Billing\Models\CatalogueItem;
use App\Billing\Models\Client;
use App\Billing\Models\Devis;
use App\Billing\StatutDevis;
use App\Models\User;
use App\Quotes\Models\QuoteRequest;
use App\Showcase\Models\Service;
use Database\Seeders\CatalogueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class DemandesTest extends TestCase
{
    use BillingTestHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-10 10:00:00');
        $this->seed(CatalogueSeeder::class);
    }

    private function demande(array $attributs = []): QuoteRequest
    {
        $service = Service::factory()->create(['title' => 'Calorifuge thermique']);

        return QuoteRequest::create($attributs + [
            'name' => 'Jean Dupont', 'email' => 'jean.dupont@example.com', 'phone' => '0601020304', 'client_type' => 'professionnel',
            'service_id' => $service->id, 'service_title' => $service->title, 'location' => '92100 Boulogne-Billancourt',
            'message' => 'Réseau de 300 m² à calorifuger.',
        ]);
    }

    public function test_request_becomes_a_draft_quote(): void
    {
        $demande = $this->demande();

        $devis = app(CreerDevisDepuisDemande::class)->handle($demande);

        $this->assertSame(StatutDevis::Brouillon, $devis->statut);
        $this->assertSame('Jean Dupont', $devis->client->nom);
        $this->assertSame('jean.dupont@example.com', $devis->client->email);
        $this->assertSame('92100', $devis->chantier_code_postal);
        $this->assertSame('Boulogne-Billancourt', $devis->chantier_ville);
        $this->assertStringContainsString('Réseau de 300 m² à calorifuger.', $devis->notes_internes);
        $this->assertStringContainsString('0601020304', $devis->notes_internes);
        $this->assertSame('Calorifuge laine de verre 25 mm', $devis->lignes->first()->designation);
        $this->assertSame($devis->id, $demande->fresh()->devis_id);
        $this->assertSame($demande->id, $devis->quote_request_id);
    }

    public function test_company_becomes_the_client_name(): void
    {
        $devis = app(CreerDevisDepuisDemande::class)->handle($this->demande(['company' => 'Climatech SAS']));

        $this->assertSame('Climatech SAS', $devis->client->nom);
        $this->assertStringContainsString('Jean Dupont', $devis->notes_internes);
    }

    public function test_existing_client_is_reused_by_email(): void
    {
        $client = Client::create(['nom' => 'Dupont Climatisation', 'code_postal' => '75012', 'email' => 'Jean.Dupont@example.com']);

        $devis = app(CreerDevisDepuisDemande::class)->handle($this->demande());

        $this->assertSame($client->id, $devis->client_id);
        $this->assertSame(1, Client::count());
    }

    public function test_location_without_postcode_leaves_it_empty(): void
    {
        $devis = app(CreerDevisDepuisDemande::class)->handle($this->demande(['location' => 'Lyon']));

        $this->assertNull($devis->chantier_code_postal);
        $this->assertSame('Lyon', $devis->chantier_ville);
    }

    public function test_service_without_catalogue_match_gives_no_line(): void
    {
        CatalogueItem::query()->delete();

        $devis = app(CreerDevisDepuisDemande::class)->handle($this->demande());

        $this->assertCount(0, $devis->lignes);
    }

    public function test_second_conversion_returns_existing_quote(): void
    {
        $demande = $this->demande();
        $premier = app(CreerDevisDepuisDemande::class)->handle($demande);

        $second = app(CreerDevisDepuisDemande::class)->handle($demande->fresh());

        $this->assertSame($premier->id, $second->id);
        $this->assertSame(1, Devis::count());
    }

    public function test_invoice_refused_while_client_address_incomplete(): void
    {
        Storage::fake('local');
        $this->informationsLegales();
        $devis = app(CreerDevisDepuisDemande::class)->handle($this->demande(['location' => 'Lyon']));
        $devis->forceFill(['statut' => StatutDevis::Accepte, 'total_ht_centimes' => 100000])->saveQuietly();

        try {
            app(EmettreFactureAcompte::class)->handle($devis->fresh(), 10000);
            $this->fail('Facture émise sans code postal');
        } catch (ValidationException $e) {
            $this->assertStringContainsString('code postal', $e->getMessage());
        }
    }

    public function test_draft_without_site_postcode_cannot_be_sent(): void
    {
        $devis = app(CreerDevisDepuisDemande::class)->handle($this->demande(['location' => 'Lyon']));

        $this->actingAs(User::factory()->create())->post("/admin/devis/{$devis->id}/envoyer", ['destinataire' => 'jean.dupont@example.com'])
            ->assertSessionHasErrors('destinataire');
        $this->assertSame(StatutDevis::Brouillon, $devis->fresh()->statut);
    }

    public function test_requests_older_than_twelve_months_are_pruned(): void
    {
        $ancienne = $this->demande();
        $ancienne->forceFill(['created_at' => now()->subMonths(12)->subDay()])->saveQuietly();
        $recente = QuoteRequest::create($ancienne->only(['name', 'email', 'phone', 'client_type', 'service_id', 'service_title', 'location', 'message']));

        $this->artisan('model:prune', ['--model' => [QuoteRequest::class]])->assertSuccessful();

        $this->assertModelMissing($ancienne);
        $this->assertModelExists($recente);
    }

    public function test_http_flow(): void
    {
        $demande = $this->demande();
        $admin = User::factory()->create();

        $this->actingAs($admin)->get('/admin/demandes')
            ->assertInertia(fn ($p) => $p->component('Admin/Demandes/Index')->has('demandes', 1)->where('demandes.0.devis', null));
        $this->actingAs($admin)->post("/admin/demandes/{$demande->id}/devis")->assertRedirect('/admin/devis/'.Devis::firstOrFail()->id.'/edit');
        $this->actingAs($admin)->post("/admin/demandes/{$demande->id}/devis")->assertRedirect('/admin/devis/'.Devis::firstOrFail()->id);
        $this->assertSame(1, Devis::count());
    }
}
