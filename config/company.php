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

    // Signature de mail du gérant (page /signature, à copier dans l'application Mail de l'iPhone)
    'signature' => ['nom' => 'MEBARKI Younes', 'titre' => 'Dirigeant'],
];
