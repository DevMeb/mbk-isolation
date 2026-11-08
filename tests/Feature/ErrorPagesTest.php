<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    public function test_unknown_route_renders_custom_404_page(): void
    {
        $response = $this->get('/route-inexistante');

        $response->assertStatus(404);
        $response->assertInertia(fn (Assert $page) => $page->component('Errors/NotFound'));
    }

    public function test_server_error_renders_custom_500_page_when_debug_disabled(): void
    {
        config(['app.debug' => false]);
        Route::get('/_test-erreur-500', fn () => abort(500));

        $response = $this->get('/_test-erreur-500');

        $response->assertStatus(500);
        $response->assertInertia(fn (Assert $page) => $page->component('Errors/ServerError'));
    }

    public function test_json_request_to_unknown_route_returns_json_404(): void
    {
        $response = $this->getJson('/route-inexistante');

        $response->assertStatus(404);
        $response->assertJsonStructure(['message']);
    }
}
