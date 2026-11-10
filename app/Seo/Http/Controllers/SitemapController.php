<?php

namespace App\Seo\Http\Controllers;

use App\Showcase\Models\Certification;
use App\Showcase\Models\Chantier;
use App\Showcase\Models\Service;
use Illuminate\Http\Response;

/** Plan du site pour les moteurs de recherche : pages publiques uniquement, sans pages vides. */
class SitemapController
{
    public function __invoke(): Response
    {
        $chemins = [
            '/',
            '/services',
            ...Service::query()->ordered()->pluck('slug')->map(fn (string $slug) => "/services/{$slug}"),
            ...(Chantier::query()->exists() ? ['/realisations'] : []),
            ...(Certification::query()->exists() ? ['/certifications'] : []),
            '/devis',
            '/mentions-legales',
            '/confidentialite',
        ];

        return response()
            ->view('seo.sitemap', ['urls' => array_map(url(...), $chemins)])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
