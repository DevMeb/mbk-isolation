<?php

namespace Tests\Feature\Showcase;

use App\Showcase\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_with_services(): void
    {
        Service::factory()->count(4)->create();

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('<title inertia>MBK ISOLATION — Calorifuge aéraulique</title>', false);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->has('services', 4));
    }

    public function test_home_service_cards_get_their_illustration(): void
    {
        Service::factory()->create(['image' => 'images/services/calorifuge-thermique', 'image_credit' => 'Compagnons / Unsplash']);

        $this->get(route('home'))->assertInertia(fn ($page) => $page
            ->where('services.0.image', 'images/services/calorifuge-thermique'));
    }

    public function test_home_presents_benefits_and_confirmed_materials(): void
    {
        $this->get(route('home'))->assertInertia(fn ($page) => $page
            ->has('gains', 4)
            ->where('gains.0.titre', 'Moins de pertes d\'énergie')
            ->has('gains.0.texte')
            ->has('gains.0.icone')
            ->has('materiaux', 3)
            ->where('materiaux.0.nom', 'Laine de verre'));
    }
}
