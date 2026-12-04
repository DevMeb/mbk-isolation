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
        $response->assertSee('<title inertia>Calorifugeage de gaines en Île-de-France — MBK ISOLATION</title>', false);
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

    public function test_each_service_card_states_its_benefit(): void
    {
        $this->get(route('home'))->assertInertia(fn ($page) => $page
            ->where('gains.calorifuge-thermique', "Moins de pertes d'énergie, pas de condensation.")
            ->where('gains.isolation-acoustique', 'Des locaux plus calmes.')
            ->where('gains.tuyauterie', 'Des tuyauteries sans pertes ni condensation.')
            ->where('gains.maintenance-renovation', 'Un réseau qui retrouve ses performances.')
            ->missing('materiaux'));
    }

    public function test_home_explains_how_mbk_works_in_four_steps(): void
    {
        $this->get(route('home'))->assertInertia(fn ($page) => $page
            ->has('methode', 4)
            ->where('methode.0.titre', 'Votre demande')
            ->where('methode.1.titre', 'Réponse sous 48 h')
            ->where('methode.2.titre', 'La pose')
            ->where('methode.3.titre', 'La finition')
            ->has('methode.0.texte'));
    }

    public function test_home_shows_credited_illustration_photos(): void
    {
        $this->get(route('home'))->assertInertia(fn ($page) => $page
            ->has('illustrations', 4)
            ->has('illustrations.0', fn ($photo) => $photo
                ->where('image', 'images/illustrations/gaine-rectangulaire-calorifugee')
                ->has('titre')->has('detail')
                ->where('credit.auteur', 'MTA Capital Construction Mega Projects')
                ->where('credit.licence', 'CC BY 2.0')
                ->has('credit.source')->has('credit.lien_licence')));

        foreach (config('showcase.illustrations') as $photo) {
            foreach ([800, 1600] as $largeur) {
                $this->assertFileExists(public_path("{$photo['image']}-{$largeur}.webp"));
            }
            $this->assertStringStartsWith('https://', $photo['credit']['source']);
            $this->assertStringStartsWith('https://', $photo['credit']['lien_licence']);
        }
    }
}
