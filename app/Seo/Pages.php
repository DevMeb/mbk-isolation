<?php

namespace App\Seo;

use App\Showcase\Models\Certification;
use App\Showcase\Models\Chantier;
use App\Showcase\Models\Service;
use Illuminate\Http\Request;

/**
 * Source unique du titre et de la description de chaque page publique (clé = nom de route).
 * Rendus par le serveur dans le Blade et partagés à Vue (prop `meta`) : les robots qui n'exécutent
 * pas le JavaScript voient les mêmes valeurs que les visiteurs. Une page Vue ne définit jamais
 * son titre elle-même (sauf les pages d'erreur) ; tests/Feature/Seo/MetaPagesTest vérifie que
 * chaque route publique et chaque service du seeder ont leur entrée ici.
 *
 * - titre : sans le nom du site (ajouté ensuite) ; 60 caractères au plus avec lui.
 * - description : 160 caractères au plus, propre à la page, uniquement des faits présents sur le site.
 * - plan : présente dans le sitemap (pages légales : non, elles n'apportent rien en recherche).
 * - modifie : date de la dernière modification notable du contenu (<lastmod> du sitemap).
 */
final class Pages
{
    public const META = [
        'home' => [
            'titre' => 'Calorifugeage de gaines en Île-de-France',
            'description' => 'Isolation thermique, acoustique et protection incendie des gaines de ventilation, en direct ou en sous-traitance. Basés en Île-de-France, partout en Europe.',
            'plan' => true,
            'modifie' => '2026-11-12',
        ],
        'services.index' => [
            'titre' => "Nos services d'isolation de gaines",
            'description' => 'Calorifuge thermique, isolation acoustique, protection incendie, maintenance : nos quatre services pour vos réseaux de ventilation, neufs ou existants.',
            'plan' => true,
            'modifie' => '2026-11-12',
        ],
        'quotes.create' => [
            'titre' => "Demande de devis d'isolation de gaines",
            'description' => 'Décrivez votre chantier de calorifuge ou d\'isolation de gaines : nous vous répondons sous 48 h avec un devis adapté.',
            'plan' => true,
            'modifie' => '2026-11-12',
        ],
        // En 404 tant qu'elles sont vides ; dans le sitemap seulement si elles ont du contenu
        'portfolio.index' => [
            'titre' => 'Nos réalisations de calorifuge',
            'description' => "Chantiers de calorifuge et d'isolation de gaines de ventilation réalisés par MBK ISOLATION.",
            'plan' => true,
            'modifie' => '2026-11-12',
        ],
        'certifications.index' => [
            'titre' => 'Certifications et normes',
            'description' => "Certifications et normes suivies par MBK ISOLATION pour l'isolation des réseaux aérauliques.",
            'plan' => true,
            'modifie' => '2026-11-12',
        ],
        'legal.mentions' => [
            'titre' => 'Mentions légales',
            'description' => 'Éditeur du site, hébergeur et propriété intellectuelle de mbkisolation.com.',
            'plan' => false,
            'modifie' => '2026-11-12',
        ],
        'legal.privacy' => [
            'titre' => 'Politique de confidentialité',
            'description' => 'Données du formulaire de devis, durée de conservation, cookies, mesure d\'audience sans cookie et vos droits.',
            'plan' => false,
            'modifie' => '2026-11-12',
        ],
    ];

    /** Pages de service (/services/{slug}), par slug. Un service absent garde son titre et son résumé. */
    public const SERVICES = [
        'calorifuge-thermique' => [
            'titre' => 'Calorifuge thermique de gaines aérauliques',
            'description' => 'Calorifuge de gaines rectangulaires et circulaires en laine de verre 25 ou 50 mm, finition aluminium : moins de pertes, pas de condensation.',
            'modifie' => '2026-11-12',
        ],
        'isolation-acoustique' => [
            'titre' => 'Isolation acoustique de gaines aérauliques',
            'description' => 'Habillage acoustique des gaines de ventilation pour réduire le bruit des installations CVC : bureaux, écoles, hôpitaux, sites industriels.',
            'modifie' => '2026-11-12',
        ],
        'protection-incendie' => [
            'titre' => 'Protection incendie de gaines aérauliques',
            'description' => 'Habillage des gaines de ventilation pour leur protection incendie, en direct ou en sous-traitance, en Île-de-France et partout en Europe.',
            'modifie' => '2026-11-12',
        ],
        'maintenance-renovation' => [
            'titre' => 'Maintenance et rénovation de calorifuge',
            'description' => "Diagnostic, reprise et remplacement d'isolations de gaines existantes ou abîmées, sans modifier le tracé de vos réseaux de ventilation.",
            'modifie' => '2026-11-12',
        ],
    ];

    /** @return array{title: string, description: string, url: string} */
    public static function meta(Request $request): array
    {
        $route = $request->route()?->getName();
        $page = self::META[$route] ?? null;

        $service = $route === 'services.show' ? $request->route('service') : null;
        if ($service instanceof Service) {
            $page = self::SERVICES[$service->slug] ?? ['titre' => $service->title, 'description' => $service->summary];
        }

        return $page ? [
            'title' => $page['titre'].' — '.self::site(),
            'description' => $page['description'],
            'url' => self::canonique($request),
        ] : self::parDefaut($request);
    }

    /** Valeurs du site, pour une page hors registre ou une page d'erreur. */
    public static function parDefaut(Request $request): array
    {
        return ['title' => self::site(), 'description' => self::META['home']['description'], 'url' => self::canonique($request)];
    }

    /** Adresse de référence, sans paramètres ; l'accueil avec sa barre finale (même forme que le sitemap). */
    public static function canonique(Request $request): string
    {
        return $request->path() === '/' ? url('/').'/' : url()->current();
    }

    /**
     * Pages du sitemap : [adresse, date de modification]. Chaque service en base (date du registre,
     * sinon sa dernière modification) ; réalisations et certifications seulement si elles ont du contenu.
     *
     * @return list<array{loc: string, lastmod: string}>
     */
    public static function plan(): array
    {
        $avecContenu = [
            'portfolio.index' => Chantier::query()->exists(),
            'certifications.index' => Certification::query()->exists(),
        ];

        $pages = collect(self::META)
            ->filter(fn (array $page, string $route) => $page['plan'] && ($avecContenu[$route] ?? true))
            ->map(fn (array $page, string $route) => [
                'loc' => $route === 'home' ? url('/').'/' : route($route),
                'lastmod' => $page['modifie'],
            ]);

        $services = Service::query()->ordered()->get(['slug', 'updated_at'])->map(fn (Service $service) => [
            'loc' => route('services.show', $service->slug),
            'lastmod' => self::SERVICES[$service->slug]['modifie'] ?? $service->updated_at?->toDateString() ?? self::META['services.index']['modifie'],
        ]);

        // Ordre du site : accueil, liste des services, chaque service, puis le reste
        return $pages->take(2)->concat($services)->concat($pages->slice(2))->values()->all();
    }

    private static function site(): string
    {
        return config('company.name');
    }
}
