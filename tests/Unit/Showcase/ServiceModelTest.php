<?php

namespace Tests\Unit\Showcase;

use App\Showcase\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_route_key_name_is_slug(): void
    {
        $service = new Service();

        $this->assertSame('slug', $service->getRouteKeyName());
    }

    public function test_ordered_scope_sorts_by_order_column(): void
    {
        Service::factory()->create(['title' => 'B', 'order' => 2]);
        Service::factory()->create(['title' => 'A', 'order' => 1]);

        $titles = Service::query()->ordered()->pluck('title')->all();

        $this->assertSame(['A', 'B'], $titles);
    }
}
