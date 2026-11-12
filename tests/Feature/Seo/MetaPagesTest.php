<?php

namespace Tests\Feature\Seo;

use App\Seo\DonneesStructurees;
use App\Seo\Pages;
use App\Showcase\Models\Service;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route as Routes;
use Inertia\Testing\AssertableInertia;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Titre, description, Open Graph et canonical doivent être dans le HTML envoyé par le serveur,
 * propres à chaque page : les robots (réseaux sociaux, IA, Bing) n'exécutent pas toujours le
 * JavaScript, et des titres identiques passent pour du contenu dupliqué.
 */
class MetaPagesTest extends TestCase
{
    use RefreshDatabase;

    /** Routes GET publiques hors registre par nature (pas des pages à référencer). */
    // signature : page utilitaire du gérant, en noindex ; login : connexion à l'espace de gestion
    private const HORS_REGISTRE = ['sitemap', 'login', 'signature'];

    /** Pages en 404 tant qu'elles n'ont pas de contenu : testées dans leurs propres tests. */
    private const SI_CONTENU = ['portfolio.index', 'certifications.index'];

    private const SITE = 'MBK ISOLATION';

    public static function pages(): array
    {
        $routes = array_values(array_diff(array_keys(Pages::META), self::SI_CONTENU));

        return array_combine($routes, array_map(fn (string $route) => [$route], $routes));
    }

    public function test_chaque_page_publique_est_dans_le_registre(): void
    {
        $manquantes = collect(Routes::getRoutes()->getRoutes())
            ->filter(fn (Route $route) => in_array('GET', $route->methods(), true)
                && in_array('web', $route->gatherMiddleware(), true)
                && ! array_intersect(['auth', 'guest'], $route->gatherMiddleware())
                && $route->getName() !== null
                && ! in_array($route->getName(), self::HORS_REGISTRE, true)
                && ! str_contains($route->uri(), '{'))
            ->map(fn (Route $route) => $route->getName())
            ->reject(fn (string $nom) => array_key_exists($nom, Pages::META))
            ->values()
            ->all();

        $this->assertSame([], $manquantes, 'Pages publiques sans titre ni description dans app/Seo/Pages.php');
    }

    #[DataProvider('pages')]
    public function test_chaque_page_a_ses_propres_meta_rendues_par_le_serveur(string $route): void
    {
        $meta = Pages::META[$route];
        $url = $route === 'home' ? url('/').'/' : route($route);

        $this->assertMetaRendues(route($route), $meta['titre'].' — '.self::SITE, $meta['description'], $url);
    }

    public function test_chaque_service_du_seeder_a_ses_meta(): void
    {
        $this->seed(ServiceSeeder::class);

        foreach (Service::query()->pluck('slug') as $slug) {
            $this->assertArrayHasKey($slug, Pages::SERVICES, "Service sans meta dans Pages::SERVICES : $slug");
            $meta = Pages::SERVICES[$slug];
            $url = route('services.show', $slug);

            $this->assertMetaRendues($url, $meta['titre'].' — '.self::SITE, $meta['description'], $url);
        }
    }

    public function test_un_service_hors_registre_garde_son_titre_et_son_resume(): void
    {
        $service = Service::factory()->create(['slug' => 'service-ajoute-plus-tard', 'title' => 'Service ajouté', 'summary' => 'Résumé du service ajouté.']);
        $url = route('services.show', $service->slug);

        $this->assertMetaRendues($url, 'Service ajouté — '.self::SITE, 'Résumé du service ajouté.', $url);
    }

    public function test_les_titres_et_descriptions_sont_tous_differents(): void
    {
        $toutes = [...array_values(Pages::META), ...array_values(Pages::SERVICES)];

        $this->assertSame(count($toutes), count(array_unique(array_column($toutes, 'titre'))));
        $this->assertSame(count($toutes), count(array_unique(array_column($toutes, 'description'))));
    }

    public function test_les_meta_restent_dans_les_longueurs_recommandees(): void
    {
        foreach ([...Pages::META, ...Pages::SERVICES] as $cle => $meta) {
            $this->assertLessThanOrEqual(60, mb_strlen($meta['titre'].' — '.self::SITE), "Titre trop long : $cle");
            $this->assertLessThanOrEqual(160, mb_strlen($meta['description']), "Description trop longue : $cle");
        }
    }

    public function test_une_page_hors_registre_garde_les_valeurs_par_defaut(): void
    {
        $this->get('/page-qui-n-existe-pas')
            ->assertNotFound()
            ->assertSee('<title inertia>'.self::SITE.'</title>', false)
            ->assertSee('name="description" content="'.e(Pages::META['home']['description']).'"', false);

        $this->get('/services/service-inconnu')
            ->assertNotFound()
            ->assertSee('<title inertia>'.self::SITE.'</title>', false);
    }

    public function test_les_balises_gerees_par_inertia_existent_dans_le_layout(): void
    {
        // Une balise data-inertia sans équivalent dans PublicLayout serait retirée par Inertia une fois Vue chargé
        $layout = file_get_contents(resource_path('js/layouts/PublicLayout.vue'));
        preg_match_all('/data-inertia="([^"]+)"/', file_get_contents(resource_path('views/app.blade.php')), $cles);
        foreach ($cles[1] as $cle) {
            $this->assertStringContainsString('head-key="'.$cle.'"', $layout, "Balise $cle sans head-key dans PublicLayout");
        }
    }

    public function test_l_accueil_declare_l_entreprise(): void
    {
        config(['company.email' => 'contact@exemple.test']);

        $json = $this->jsonLd($this->get('/')->getContent());

        $this->assertSame('HVACBusiness', $json['@type']);
        $this->assertSame(self::SITE, $json['name']);
        $this->assertSame(url('/').'/', $json['url']);
        $this->assertSame('contact@exemple.test', $json['email']);
        $this->assertContains('Île-de-France', array_column($json['areaServed'], 'name'));
        $this->assertContains('Europe', array_column($json['areaServed'], 'name'));
        $this->assertArrayNotHasKey('telephone', $json);
        $this->assertArrayNotHasKey('address', $json);
    }

    public function test_une_page_de_service_declare_le_service_et_son_fil_d_ariane(): void
    {
        $this->seed(ServiceSeeder::class);

        $graphe = collect($this->jsonLd($this->get('/services/calorifuge-thermique')->getContent())['@graph'])->keyBy('@type');

        $this->assertSame('Calorifuge thermique', $graphe['Service']['name']);
        $this->assertSame(self::SITE, $graphe['Service']['provider']['name']);
        $this->assertSame(route('services.show', 'calorifuge-thermique'), $graphe['Service']['url']);
        $this->assertSame(
            ['Accueil', 'Nos services', 'Calorifuge thermique'],
            array_column($graphe['BreadcrumbList']['itemListElement'], 'name'),
        );
    }

    public function test_la_liste_des_services_declare_son_fil_d_ariane(): void
    {
        $json = $this->jsonLd($this->get('/services')->getContent());

        $this->assertSame('BreadcrumbList', $json['@type']);
        $this->assertSame(['Accueil', 'Nos services'], array_column($json['itemListElement'], 'name'));
    }

    public function test_le_json_ld_ne_peut_pas_fermer_la_balise_script(): void
    {
        $this->assertStringNotContainsString('</script>', DonneesStructurees::encoder(['x' => '</script><script>alert(1)</script>']));
    }

    public function test_les_descriptions_de_service_reprennent_les_mots_du_site(): void
    {
        // « isolations existantes » (seeder) : jamais un fait absent du site, comme « anciennes »
        $this->assertStringContainsString('existantes', Pages::SERVICES['maintenance-renovation']['description']);
        $this->assertStringNotContainsString('anciennes', Pages::SERVICES['maintenance-renovation']['description']);
    }

    private function jsonLd(string $html): array
    {
        $this->assertSame(1, preg_match('#<script type="application/ld\+json">(.+?)</script>#s', $html, $m), 'JSON-LD absent');

        return json_decode($m[1], true, flags: JSON_THROW_ON_ERROR);
    }

    private function assertMetaRendues(string $adresse, string $titre, string $description, string $url): void
    {
        $this->get($adresse)
            ->assertOk()
            ->assertSee('<title inertia>'.e($titre).'</title>', false)
            ->assertSee('name="description" content="'.e($description).'"', false)
            ->assertSee('property="og:title" content="'.e($titre).'"', false)
            ->assertSee('property="og:description" content="'.e($description).'"', false)
            ->assertSee('property="og:url" content="'.$url.'"', false)
            ->assertSee('name="twitter:title" content="'.e($titre).'"', false)
            ->assertSee('name="twitter:description" content="'.e($description).'"', false)
            ->assertSee('<link data-inertia="canonical" rel="canonical" href="'.$url.'">', false)
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->where('meta.title', $titre)
                ->where('meta.description', $description)
                ->where('meta.url', $url));
    }
}
