<?php

namespace Tests\Feature\Showcase;

use App\Showcase\Models\Service;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ServicePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_services_index_lists_all_services(): void
    {
        Service::factory()->create(['order' => 1]);
        Service::factory()->create(['order' => 2]);

        $response = $this->get(route('services.index'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Services/Index')
            ->has('services', 2));
    }

    public function test_service_show_displays_requested_service(): void
    {
        $service = Service::factory()->create(['slug' => 'calorifuge-thermique']);

        $response = $this->get(route('services.show', $service));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Services/Show')
            ->where('service.slug', 'calorifuge-thermique'));
    }

    public function test_service_pages_share_illustration_and_credit(): void
    {
        $service = Service::factory()->create([
            'slug' => 'calorifuge-thermique',
            'image' => 'images/services/calorifuge-thermique',
            'image_credit' => 'Compagnons / Unsplash',
        ]);

        $this->get(route('services.index'))->assertInertia(fn (Assert $page) => $page
            ->where('services.0.image', 'images/services/calorifuge-thermique')
            ->where('services.0.image_credit', 'Compagnons / Unsplash'));

        $this->get(route('services.show', $service))->assertInertia(fn (Assert $page) => $page
            ->where('service.image', 'images/services/calorifuge-thermique')
            ->where('service.image_credit', 'Compagnons / Unsplash'));
    }

    public function test_every_seeded_service_has_its_illustration_files(): void
    {
        $this->seed(ServiceSeeder::class);

        foreach (Service::all() as $service) {
            $this->assertNotEmpty($service->image, "{$service->slug} sans illustration");
            $this->assertNotEmpty($service->image_credit, "{$service->slug} sans crédit photo");
            foreach ([800, 1600] as $width) {
                $this->assertFileExists(public_path("{$service->image}-{$width}.webp"));
            }
        }
    }

    public function test_service_page_details_what_is_included_and_offers_other_services(): void
    {
        $this->seed(ServiceSeeder::class);
        $service = Service::where('slug', 'calorifuge-thermique')->firstOrFail();

        $this->get(route('services.show', $service))->assertInertia(fn (Assert $page) => $page
            ->where('gain', "Moins de pertes d'énergie, pas de condensation.")
            ->where('inclus.0', 'Laine de verre de 25 ou 50 mm')
            ->has('inclus', 6)
            ->where('secteurs', 'Industrie, entrepôts, écoles, hôpitaux, bureaux')
            ->has('methode', 4)
            ->has('autres', 3)
            ->where('autres.0.slug', 'isolation-acoustique'));
    }

    public function test_every_seeded_service_has_its_inclusions_and_benefit(): void
    {
        $this->seed(ServiceSeeder::class);

        foreach (Service::all() as $service) {
            $this->assertNotEmpty(config("showcase.inclus.{$service->slug}"), "{$service->slug} sans « ce que comprend la prestation »");
            $this->assertNotEmpty(config("showcase.gains.{$service->slug}"), "{$service->slug} sans bénéfice");
        }
    }

    public function test_services_index_shows_benefits(): void
    {
        $this->seed(ServiceSeeder::class);

        $this->get(route('services.index'))->assertInertia(fn (Assert $page) => $page
            ->where('gains.tuyauterie', 'Des tuyauteries sans pertes ni condensation.'));
    }

    public function test_quote_form_preselects_the_service_from_the_link(): void
    {
        $this->seed(ServiceSeeder::class);
        $service = Service::where('slug', 'isolation-acoustique')->firstOrFail();

        $this->get('/devis?service=isolation-acoustique')->assertInertia(fn (Assert $page) => $page
            ->where('serviceChoisi', $service->id));
        $this->get('/devis?service=inconnu')->assertInertia(fn (Assert $page) => $page->where('serviceChoisi', null));
        $this->get('/devis')->assertInertia(fn (Assert $page) => $page->where('serviceChoisi', null));
    }

    public function test_old_fire_protection_url_redirects_to_piping(): void
    {
        $this->get('/services/protection-incendie')
            ->assertStatus(301)
            ->assertRedirect('/services/tuyauterie');
    }
}
