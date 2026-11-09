<?php

namespace Tests\Feature\Showcase;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoMetaTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_has_server_rendered_meta(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('name="description"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('property="og:site_name" content="MBK ISOLATION"', false);
    }

    public function test_footer_company_details_are_shared(): void
    {
        config(['company.email' => 'contact@example.com', 'company.phone' => '0102030405']);

        $this->get(route('home'))
            ->assertInertia(fn ($page) => $page
                ->where('company.email', 'contact@example.com')
                ->where('company.phone', '0102030405')
                ->where('company.area', "Basés en Île-de-France, intervention dans toute l'Europe"));
    }
}
