<?php

namespace Tests\Feature\Billing;

use App\Billing\Models\Client;
use App\Billing\Models\Devis;
use App\Billing\RegimeTva;
use App\Billing\StatutDevis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class DevisTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-11-10 10:00:00');
        $this->admin = User::factory()->create();
    }

    private function client(bool $sousTraitance = true): Client
    {
        return Client::create(['nom' => 'Climatech SAS', 'code_postal' => '75012', 'ville' => 'Paris', 'email' => 'compta@climatech.test', 'sous_traitance' => $sousTraitance]);
    }

    private function payload(Client $client, array $override = []): array
    {
        return array_merge([
            'client_id' => $client->id,
            'chantier_adresse' => 'Hôpital, bâtiment B',
            'chantier_code_postal' => '92100',
            'chantier_ville' => 'Boulogne-Billancourt',
            'lignes' => [
                ['designation' => 'Calorifuge laine de verre 25 mm', 'description' => 'Hors fourniture.', 'quantite' => '420', 'unite' => 'm²', 'prix_unitaire' => '13,00'],
                ['designation' => 'Calorifuge laine de verre 50 mm', 'description' => null, 'quantite' => '150', 'unite' => 'm²', 'prix_unitaire' => '16'],
            ],
        ], $override);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/devis')->assertRedirect('/login');
    }

    public function test_create_quote_for_subcontracting_client(): void
    {
        $this->actingAs($this->admin)->post('/admin/devis', $this->payload($this->client()))->assertRedirect();

        $devis = Devis::firstOrFail();
        $this->assertSame('D-2026-001', $devis->numero);
        $this->assertSame(RegimeTva::Autoliquidation, $devis->regime_tva);
        $this->assertSame(StatutDevis::Brouillon, $devis->statut);
        $this->assertSame(786000, $devis->total_ht_centimes);
        $this->assertSame(0, $devis->total_tva_centimes);
        $this->assertSame(786000, $devis->total_ttc_centimes);
        $this->assertSame('2026-12-10', $devis->valide_jusqu_au->toDateString());
        $this->assertSame(3000, $devis->acompte_pourcentage);
        $this->assertSame([546000, 240000], $devis->lignes()->orderBy('ordre')->pluck('total_ht_centimes')->all());
    }

    public function test_tax_regime_can_be_changed_on_the_quote(): void
    {
        $this->actingAs($this->admin)->post('/admin/devis', $this->payload($this->client(), ['regime_tva' => 'taux_20']));

        $devis = Devis::firstOrFail();
        $this->assertSame(RegimeTva::Taux20, $devis->regime_tva);
        $this->assertSame(157200, $devis->total_tva_centimes);
        $this->assertSame(943200, $devis->total_ttc_centimes);
    }

    public function test_site_must_be_in_france(): void
    {
        $this->actingAs($this->admin)->post('/admin/devis', $this->payload($this->client(), ['chantier_code_postal' => 'B-1000']))
            ->assertSessionHasErrors(['chantier_code_postal' => 'Le chantier doit être situé en France.']);
    }

    public function test_lines_are_required_and_validated_in_french(): void
    {
        $this->actingAs($this->admin)->post('/admin/devis', $this->payload($this->client(), [
            'lignes' => [['designation' => '', 'quantite' => 'abc', 'unite' => 'm²', 'prix_unitaire' => 'x']],
        ]))->assertSessionHasErrors(['lignes.0.designation', 'lignes.0.quantite', 'lignes.0.prix_unitaire']);

        $this->actingAs($this->admin)->post('/admin/devis', $this->payload($this->client(), ['lignes' => []]))
            ->assertSessionHasErrors(['lignes' => 'Ajoutez au moins une ligne au devis.']);
    }

    public function test_draft_can_be_updated_but_not_a_sent_quote(): void
    {
        $this->actingAs($this->admin)->post('/admin/devis', $this->payload($this->client()));
        $devis = Devis::firstOrFail();

        $this->actingAs($this->admin)->put("/admin/devis/{$devis->id}", $this->payload($this->client(), ['lignes' => [
            ['designation' => 'Calorifuge laine de verre 25 mm', 'quantite' => '400', 'unite' => 'm²', 'prix_unitaire' => '13,00'],
        ]]))->assertRedirect();
        $this->assertSame(520000, $devis->fresh()->total_ht_centimes);
        $this->assertSame('D-2026-001', $devis->fresh()->numero);

        $devis->update(['statut' => StatutDevis::Envoye]);
        $this->actingAs($this->admin)->put("/admin/devis/{$devis->id}", $this->payload($this->client()))->assertForbidden();
    }

    public function test_duplicate_creates_a_new_draft(): void
    {
        $this->actingAs($this->admin)->post('/admin/devis', $this->payload($this->client()));
        $devis = Devis::firstOrFail();
        $devis->update(['statut' => StatutDevis::Envoye]);

        $this->actingAs($this->admin)->post("/admin/devis/{$devis->id}/dupliquer")->assertRedirect();

        $copie = Devis::where('id', '!=', $devis->id)->firstOrFail();
        $this->assertSame('D-2026-002', $copie->numero);
        $this->assertSame(StatutDevis::Brouillon, $copie->statut);
        $this->assertSame(2, $copie->lignes()->count());
        $this->assertSame(786000, $copie->total_ht_centimes);
    }

    public function test_status_transitions(): void
    {
        $this->actingAs($this->admin)->post('/admin/devis', $this->payload($this->client()));
        $devis = Devis::firstOrFail();

        $this->actingAs($this->admin)->patch("/admin/devis/{$devis->id}/statut", ['statut' => 'accepte'])
            ->assertSessionHasErrors(['statut' => 'Seul un devis envoyé peut être accepté ou refusé.']);

        $devis->update(['statut' => StatutDevis::Envoye]);
        $this->actingAs($this->admin)->patch("/admin/devis/{$devis->id}/statut", ['statut' => 'accepte'])->assertRedirect();
        $this->assertSame(StatutDevis::Accepte, $devis->fresh()->statut);
    }

    public function test_index_and_create_pages_render(): void
    {
        $this->client();
        $this->actingAs($this->admin)->get('/admin/devis')->assertInertia(fn ($p) => $p->component('Admin/Devis/Index'));
        $this->actingAs($this->admin)->get('/admin/devis/create')->assertInertia(fn ($p) => $p
            ->component('Admin/Devis/Edit')->has('clients', 1)->has('catalogue'));
    }
}
