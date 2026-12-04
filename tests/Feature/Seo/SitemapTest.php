<?php

namespace Tests\Feature\Seo;

use App\Seo\Pages;
use App\Showcase\Models\Certification;
use App\Showcase\Models\Chantier;
use App\Showcase\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_public_pages_and_each_service_with_their_date(): void
    {
        Service::factory()->create(['slug' => 'calorifuge-thermique']);
        Service::factory()->create(['slug' => 'service-ajoute', 'updated_at' => '2026-12-01 10:00:00']);

        $reponse = $this->get('/sitemap.xml')->assertOk();

        $this->assertStringStartsWith('application/xml', $reponse->headers->get('Content-Type'));
        foreach ([url('/').'/' => Pages::META['home']['modifie'], url('/services') => Pages::META['services.index']['modifie'], url('/devis') => Pages::META['quotes.create']['modifie'],
            url('/services/calorifuge-thermique') => Pages::SERVICES['calorifuge-thermique']['modifie'],
            url('/services/service-ajoute') => '2026-12-01'] as $loc => $date) {
            $reponse->assertSee('<url><loc>'.$loc.'</loc><lastmod>'.$date.'</lastmod></url>', false);
        }
    }

    public function test_sitemap_survives_a_service_without_modification_date(): void
    {
        // Service inséré à la main (SQL brut), hors registre et sans horodatage
        Service::query()->insert(['slug' => 'service-sans-date', 'title' => 'Sans date', 'summary' => 'Résumé.', 'description' => 'Description.', 'icon' => 'thermique', 'order' => 9]);

        $this->get('/sitemap.xml')->assertOk()
            ->assertSee('<url><loc>'.url('/services/service-sans-date').'</loc><lastmod>'.Pages::META['services.index']['modifie'].'</lastmod></url>', false);
    }

    public function test_sitemap_leaves_out_private_legal_and_empty_pages(): void
    {
        $reponse = $this->get('/sitemap.xml')->assertOk();

        foreach (['/signature', '/login', '/admin', '/realisations', '/certifications', '/mentions-legales', '/confidentialite'] as $chemin) {
            $reponse->assertDontSee('<loc>'.url($chemin).'</loc>', false);
        }
    }

    public function test_sitemap_lists_realisations_and_certifications_once_they_have_content(): void
    {
        Chantier::factory()->create();
        Certification::factory()->create();

        $this->get('/sitemap.xml')
            ->assertSee('<loc>'.url('/realisations').'</loc>', false)
            ->assertSee('<loc>'.url('/certifications').'</loc>', false);
    }

    public function test_robots_txt_keeps_crawlers_out_of_the_management_space(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertStringContainsString("Disallow: /admin\n", $robots);
        $this->assertStringContainsString("Disallow: /login\n", $robots);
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
