<?php

namespace App\Legal\Http\Controllers;

use App\Quotes\Models\QuoteRequest;
use Inertia\Inertia;
use Inertia\Response;

/** Mentions légales et politique de confidentialité (textes dans les pages Vue, données dans config/company.php). */
class LegalController
{
    public function mentions(): Response
    {
        return Inertia::render('Legal/Mentions', [
            'editeur' => $this->editeur(),
            'directeur' => config('company.legal.publication_director'),
            'hebergeur' => [
                'nom' => config('company.legal.host.name'),
                'adresse' => config('company.legal.host.address'),
                'telephone' => config('company.legal.host.phone'),
            ],
        ]);
    }

    public function privacy(): Response
    {
        return Inertia::render('Legal/Confidentialite', [
            'responsable' => $this->editeur()['nom'],
            'enNomPropre' => $this->editeur()['type'] === 'personne',
            'conservationMois' => QuoteRequest::CONSERVATION_MOIS,
        ]);
    }

    /** La société une fois immatriculée (SIRET renseigné), le gérant en nom propre d'ici là. */
    private function editeur(): array
    {
        if (filled(config('company.siret'))) {
            return [
                'type' => 'societe',
                'nom' => config('company.name'),
                'forme' => config('company.legal_form'),
                'capital' => config('company.capital'),
                'adresse' => config('company.address'),
                'siret' => config('company.siret'),
                'rcs' => config('company.rcs'),
                'tva' => config('company.vat'),
            ];
        }

        return [
            'type' => 'personne',
            'nom' => config('company.legal.publisher'),
            'adresse' => config('company.legal.publisher_address'),
        ];
    }
}
