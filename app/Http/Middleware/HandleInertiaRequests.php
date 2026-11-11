<?php

namespace App\Http\Middleware;

use App\Showcase\Models\Certification;
use App\Showcase\Models\Chantier;
use App\Showcase\Telephone;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'company' => [
                'email' => config('company.email'),
                'phone' => config('company.phone'),
                // Format international (+33) : le lien marche aussi depuis un téléphone étranger
                'phone_href' => config('company.phone') ? Telephone::lien(config('company.phone')) : null,
                'area' => config('company.area'),
            ],
            // Active la section « Mesure d'audience » de la politique de confidentialité
            'analytics' => [
                'enabled' => filled(config('analytics.script_url')) && filled(config('analytics.site_id')),
            ],
            // Signature « Fait avec (cœur) par DevMeb » du pied de page
            'credit' => config('showcase.credit'),
            // Le lien « Réalisations » n'apparaît que s'il existe de vrais chantiers à montrer
            'hasRealisations' => fn () => Chantier::query()->exists(),
            // Idem pour « Certifications » : rien n'est affiché tant qu'aucune n'est confirmée
            'hasCertifications' => fn () => Certification::query()->exists(),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                // Récapitulatif affiché après l'envoi d'une demande de devis
                'demande' => fn () => $request->session()->get('demande'),
            ],
        ];
    }
}
