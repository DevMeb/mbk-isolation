<?php

namespace Tests\Feature\Seo;

use App\Showcase\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_public_pages_and_each_service(): void
    {
        Service::factory()->create(['slug' => 'isolation-thermique']);

        $reponse = $this->get('/sitemap.xml')->assertOk();

        $this->assertStringStartsWith('application/xml', $reponse->headers->get('Content-Type'));
        foreach (['/', '/services', '/services/isolation-thermique', '/devis', '/mentions-legales', '/confidentialite'] as $chemin) {
            $reponse->assertSee('<loc>'.url($chemin).'</loc>', false);
        }
    }

    public function test_sitemap_leaves_out_private_and_empty_pages(): void
    {
        $reponse = $this->get('/sitemap.xml')->assertOk();

        foreach (['/signature', '/login', '/admin', '/realisations', '/certifications'] as $chemin) {
            $reponse->assertDontSee('<loc>'.url($chemin).'</loc>', false);
        }
    }

    public function test_robots_txt_points_to_the_sitemap(): void
    {
        $this->assertStringContainsString('Sitemap: https://mbkisolation.com/sitemap.xml', file_get_contents(public_path('robots.txt')));
    }

    public function test_pages_declare_a_canonical_url_without_query_string(): void
    {
        $this->get('/devis?service=isolation-thermique')
            ->assertSee('<link data-inertia="canonical" rel="canonical" href="'.url('/devis').'">', false);
    }
}
