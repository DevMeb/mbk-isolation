<?php

namespace Tests\Feature\Seo;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class MesureAudienceTest extends TestCase
{
    use RefreshDatabase;

    private const SCRIPT = '<script defer src="https://stats.example.com/assets/site.js" data-website-id="abc" data-host-url="https://stats.example.com" data-domains="mbkisolation.com"></script>';

    private function configurer(?string $script, ?string $site): void
    {
        config(['app.url' => 'https://mbkisolation.com', 'analytics.script_url' => $script, 'analytics.site_id' => $site]);
    }

    public function test_no_tracking_by_default(): void
    {
        $this->configurer(null, null);

        $this->get('/')
            ->assertDontSee('data-website-id', false)
            ->assertInertia(fn (Assert $page) => $page->where('analytics.enabled', false));
    }

    public function test_script_limited_to_the_site_domain_and_privacy_section_enabled(): void
    {
        $this->configurer('https://stats.example.com/assets/site.js', 'abc');

        $this->get('/')->assertSee(self::SCRIPT, false)
            ->assertInertia(fn (Assert $page) => $page->where('analytics.enabled', true));

        $this->get(route('legal.privacy'))
            ->assertInertia(fn (Assert $page) => $page->where('analytics.enabled', true));
    }

    public function test_half_configured_slot_stays_disabled(): void
    {
        $this->configurer('https://stats.example.com/assets/site.js', '');

        $this->get('/')->assertDontSee('data-website-id', false);
    }

    public function test_private_pages_are_never_measured(): void
    {
        $this->configurer('https://stats.example.com/assets/site.js', 'abc');

        $this->get('/login')->assertDontSee('data-website-id', false);
        $this->actingAs(User::factory()->create())->get('/admin')->assertDontSee('data-website-id', false);
    }
}
