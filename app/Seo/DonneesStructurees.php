<?php

namespace App\Seo;

use App\Showcase\Models\Service;
use Illuminate\Http\Request;

/**
 * Données structurées schema.org (JSON-LD) rendues par le serveur, par page.
 *
 * Uniquement des faits publiés sur le site : zone servie (Île-de-France, toute l'Europe), e-mail.
 * Ni téléphone ni adresse : l'entreprise n'est pas encore immatriculée et ne reçoit pas de
 * clientèle sur place (à revoir avec ses informations légales, sans jamais les inventer).
 */
final class DonneesStructurees
{
    public static function pour(Request $request): ?array
    {
        return match ($request->route()?->getName()) {
            'home' => self::entreprise(),
            'services.index' => self::filAriane([['Nos services', route('services.index')]]),
            'services.show' => $request->route('service') instanceof Service ? self::service($request->route('service')) : null,
            default => null,
        };
    }

    /** Encodage sûr dans une balise <script> (pas de « </script> » possible). */
    public static function encoder(array $donnees): string
    {
        return json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_THROW_ON_ERROR);
    }

    private static function entreprise(): array
    {
        // array_filter : pas de champ vide (e-mail non renseigné en local)
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'HVACBusiness',
            'name' => config('company.name'),
            'url' => url('/').'/',
            'description' => Pages::META['home']['description'],
            'email' => config('company.email'),
            'image' => url('/images/og-default.png'),
            'logo' => url('/images/marque/mbk-isolation-logo-480.png'),
            'areaServed' => self::zone(),
        ]);
    }

    private static function service(Service $service): array
    {
        $url = route('services.show', $service->slug);

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Service',
                    'name' => $service->title,
                    'description' => Pages::SERVICES[$service->slug]['description'] ?? $service->summary,
                    'url' => $url,
                    'provider' => ['@type' => 'HVACBusiness', 'name' => config('company.name'), 'url' => url('/').'/'],
                    'areaServed' => self::zone(),
                ],
                self::filAriane([['Nos services', route('services.index')], [$service->title, $url]], contexte: false),
            ],
        ];
    }

    /** @param  list<array{0: string, 1: string}>  $niveaux  après l'accueil : [nom, adresse] */
    private static function filAriane(array $niveaux, bool $contexte = true): array
    {
        $elements = [['Accueil', url('/').'/'], ...$niveaux];

        return array_filter([
            '@context' => $contexte ? 'https://schema.org' : null,
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn (array $niveau, int $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $niveau[0], 'item' => $niveau[1],
            ], $elements, array_keys($elements)),
        ]);
    }

    private static function zone(): array
    {
        return [
            ['@type' => 'AdministrativeArea', 'name' => 'Île-de-France'],
            ['@type' => 'Place', 'name' => 'Europe'],
        ];
    }
}
