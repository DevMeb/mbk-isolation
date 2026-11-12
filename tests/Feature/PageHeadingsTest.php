<?php

namespace Tests\Feature;

use App\Showcase\Models\Certification;
use App\Showcase\Models\Chantier;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

/**
 * Filet de sécurité de la refonte visuelle : chaque page publique répond et
 * reçoit toujours ses données (la refonte ne touche qu'à la présentation).
 */
class PageHeadingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        // Réalisations et certifications sont en 404 tant qu'elles sont vides
        Chantier::factory()->create();
        Certification::factory()->create();
    }

    public function test_public_pages_render_with_their_props(): void
    {
        $pages = [
            '/' => ['Home', ['services', 'chantiers', 'certifications']],
            '/services' => ['Services/Index', ['services']],
            '/services/calorifuge-thermique' => ['Services/Show', ['service']],
            '/realisations' => ['Portfolio/Index', ['chantiers', 'services', 'filters']],
            '/certifications' => ['Certifications/Index', ['certifications']],
            '/devis' => ['Devis/Index', ['services']],
        ];

        foreach ($pages as $url => [$component, $props]) {
            $this->get($url)->assertOk()->assertInertia(function (Assert $page) use ($component, $props) {
                $page->component($component);
                foreach ($props as $prop) {
                    $page->has($prop);
                }
            });
        }
    }
}
