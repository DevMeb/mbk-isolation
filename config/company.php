<?php

use App\Showcase\Telephone;

/*
 * Informations de MBK ISOLATION (pied de page du site, devis et factures).
 * Les champs légaux (forme, adresse, SIRET, n° de TVA) sont exigés avant toute émission de facture.
 */
return [
    'name' => env('COMPANY_NAME', 'MBK ISOLATION'),
    'legal_form' => env('COMPANY_LEGAL_FORM'),
    'capital' => env('COMPANY_CAPITAL'),
    'address' => env('COMPANY_ADDRESS'),
    'siret' => env('COMPANY_SIRET'),
    'rcs' => env('COMPANY_RCS'),
    'vat' => env('COMPANY_VAT'),
    'email' => env('COMPANY_EMAIL'),
    // Affiché par paires (« 07 50 25 87 91 ») quelle que soit la saisie dans le .env
    'phone' => Telephone::afficher(env('COMPANY_PHONE')),
    'area' => "Basés en Île-de-France, intervention dans toute l'Europe",

    // Assurance professionnelle (décennale / RC) : affichée sur les devis et factures si renseignée
    'insurance_name' => env('COMPANY_INSURANCE_NAME'),
    'insurance_policy' => env('COMPANY_INSURANCE_POLICY'),
    'insurance_zone' => env('COMPANY_INSURANCE_ZONE'),

    // Pages légales. Tant que la société n'a pas de SIRET, l'éditeur du site est le gérant en nom propre
    // (LCEN, art. 6 : nom, domicile, téléphone, e-mail). Son domicile reste hors du dépôt, dans le .env.
    'legal' => [
        'publisher' => env('LEGAL_PUBLISHER', 'Younes MEBARKI'),
        'publisher_address' => env('LEGAL_PUBLISHER_ADDRESS'),
        'publication_director' => env('LEGAL_PUBLICATION_DIRECTOR', 'Younes MEBARKI'),
        // Hébergeur du VPS (mentions légales d'IONOS, vérifiées le 11/11/2026)
        'host' => [
            'name' => 'IONOS SARL',
            'address' => '7 place de la Gare, BP 70109, 57200 Sarreguemines Cedex',
            'phone' => '09 70 80 89 11',
        ],
    ],

    // Signature de mail du gérant (page /signature, à copier dans l'application Mail de l'iPhone)
    'signature' => ['nom' => 'MEBARKI Younes', 'titre' => 'Dirigeant'],
];
