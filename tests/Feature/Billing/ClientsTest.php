<?php

namespace Tests\Feature\Billing;

use App\Billing\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/clients')->assertRedirect('/login');
    }

    public function test_create_and_update_client(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/clients', [
            'nom' => 'Climatech SAS', 'adresse' => '12 rue Exemple', 'code_postal' => '75012',
            'ville' => 'Paris', 'siren' => '123456789', 'email' => 'compta@climatech.test', 'sous_traitance' => true,
        ])->assertRedirect('/admin/clients');

        $client = Client::firstWhere('nom', 'Climatech SAS');
        $this->assertTrue($client->sous_traitance);

        $this->actingAs($admin)->put("/admin/clients/{$client->id}", [
            'nom' => 'Climatech', 'code_postal' => '75012', 'ville' => 'Paris', 'sous_traitance' => false,
        ])->assertRedirect('/admin/clients');
        $this->assertFalse($client->fresh()->sous_traitance);
        $this->assertSame('Climatech', $client->fresh()->nom);
    }

    public function test_validation_messages_are_french(): void
    {
        $this->actingAs($this->admin())->post('/admin/clients', ['code_postal' => 'B-1000', 'siren' => '12'])
            ->assertSessionHasErrors([
                'nom' => 'Le champ nom est obligatoire.',
                'code_postal' => 'Le code postal doit comporter 5 chiffres (France).',
                'siren' => 'Le SIREN doit comporter 9 chiffres.',
            ]);
    }

    public function test_index_lists_clients(): void
    {
        Client::create(['nom' => 'Climatech SAS', 'code_postal' => '75012', 'ville' => 'Paris']);

        $this->actingAs($this->admin())->get('/admin/clients')
            ->assertInertia(fn ($page) => $page->component('Admin/Clients/Index')->has('clients', 1));
    }
}
