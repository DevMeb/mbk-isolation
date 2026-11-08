<?php

namespace Tests\Unit\Showcase;

use App\Showcase\Models\Service;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_running_seeder_twice_does_not_create_duplicates(): void
    {
        (new ServiceSeeder())->run();
        (new ServiceSeeder())->run();

        $this->assertSame(4, Service::query()->count());
    }
}
