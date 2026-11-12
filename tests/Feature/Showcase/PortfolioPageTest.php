<?php

namespace Tests\Feature\Showcase;

use App\Seo\Pages;
use App\Showcase\Models\Chantier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_lists_all_chantiers_by_default(): void
    {
        Chantier::factory()->count(3)->create();

        $response = $this->get(route('portfolio.index'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio/Index')
            ->has('chantiers', 3));
    }

    public function test_portfolio_filters_by_sector(): void
    {
        Chantier::factory()->create(['sector' => 'particulier']);
        Chantier::factory()->create(['sector' => 'industriel']);

        $response = $this->get(route('portfolio.index', ['sector' => 'particulier']));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio/Index')
            ->has('chantiers', 1));
    }

    public function test_portfolio_filters_with_no_match_returns_empty_list(): void
    {
        Chantier::factory()->create(['sector' => 'particulier']);

        $response = $this->get(route('portfolio.index', ['sector' => 'collectivite']));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Portfolio/Index')
            ->has('chantiers', 0));
    }

    public function test_realisations_link_is_shown_only_when_real_chantiers_exist(): void
    {
        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->where('hasRealisations', false));

        Chantier::factory()->create();

        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->where('hasRealisations', true));
    }

    public function test_page_is_not_found_while_empty(): void
    {
        $this->get(route('portfolio.index'))->assertNotFound();
    }

    public function test_page_has_its_own_meta_once_it_has_content(): void
    {
        Chantier::factory()->create();

        $this->get(route('portfolio.index'))
            ->assertOk()
            ->assertSee('<title inertia>'.e(Pages::META['portfolio.index']['titre']).' — MBK ISOLATION</title>', false);
    }
}
