<?php

/*
 * Contenu éditorial de l'accueil dont le code est la seule source (pas de back-office).
 * Règle : uniquement des faits vrais pour MBK, aucun chiffre sans source.
 */
return [
    // Ce que le client gagne, affiché sur la carte de chaque service (clé = slug du service),
    // sans chiffre tant qu'aucun gain n'a été mesuré sur un chantier MBK.
    'gains' => [
        'calorifuge-thermique' => "Moins de pertes d'énergie, pas de condensation.",
        'isolation-acoustique' => 'Des locaux plus calmes.',
        'protection-incendie' => 'Une installation plus sûre.',
        'maintenance-renovation' => 'Un réseau qui retrouve ses performances.',
    ],

    // Ce que comprend chaque prestation (clé = slug du service). Calorifuge : réponses du gérant
    // (tarification, 10/11/2026) ; autres services : repris des textes validés du site.
    'inclus' => [
        'calorifuge-thermique' => ['Laine de verre de 25 ou 50 mm', 'Finition aluminium', 'Réseaux rectangulaires et circulaires', "Réseaux au sol et en l'air", 'Coudes compris', 'Local technique compris'],
        'isolation-acoustique' => ['Habillage des gaines de ventilation', 'Réseaux de climatisation', 'Écoles, hôpitaux et bureaux', 'Locaux industriels'],
        'protection-incendie' => ['Habillage des gaines de ventilation', 'Solutions mises en œuvre selon les prescriptions du fabricant', 'Degré de résistance au feu à préciser dans votre demande'],
        'maintenance-renovation' => ["Diagnostic de l'isolation existante", "Reprise d'isolant abîmé", 'Remplacement complet', 'Tous types d\'isolations'],
    ],

    'secteurs' => 'Industrie, entrepôts, écoles, hôpitaux, bureaux',
    'zone' => "Île-de-France et toute l'Europe",

    // Déroulement d'une intervention (validé le 10/11/2026, repris de la plaquette commerciale).
    'methode' => [
        ['titre' => 'Votre demande', 'texte' => 'Par le formulaire, par mail ou par téléphone : surface, type de gaines, adresse du chantier.'],
        ['titre' => 'Réponse sous 48 h', 'texte' => 'Puis un devis détaillé au m², prestation par prestation.'],
        ['titre' => 'La pose', 'texte' => "Réseaux au sol et en l'air, rectangulaires et circulaires, coudes et local technique compris."],
        ['titre' => 'La finition', 'texte' => 'Finition aluminium selon votre projet, chantier rendu propre.'],
    ],
];
