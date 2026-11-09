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
}
