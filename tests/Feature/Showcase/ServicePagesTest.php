<?php

namespace Tests\Feature\Showcase;

use App\Showcase\Models\Service;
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
}
