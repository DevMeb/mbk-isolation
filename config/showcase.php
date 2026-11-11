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

    // Carrousel « Les réseaux que nous isolons » : photos d'ILLUSTRATION libres de droits (pas des
    // chantiers MBK), présentées comme telles sur le site, avec auteur et licence. Recadrées et
    // converties dans public/images/illustrations (<image>-800.webp, <image>-1600.webp).
    'illustrations' => [
        [
            'image' => 'images/illustrations/gaine-rectangulaire-calorifugee',
            'titre' => 'Gaine rectangulaire calorifugée',
            'detail' => "Isolant sous finition aluminium, à la suite d'un tronçon encore nu",
            'credit' => ['auteur' => 'MTA Capital Construction Mega Projects', 'licence' => 'CC BY 2.0',
                'source' => 'https://commons.wikimedia.org/wiki/File:Installing_insulation_around_HVAC_duct_work_in_the_future_LIRR_passenger_concourse._(CM014B,_11-07-2018)_(43979669830).jpg',
                'lien_licence' => 'https://creativecommons.org/licenses/by/2.0/deed.fr'],
        ],
        [
            'image' => 'images/illustrations/local-technique',
            'titre' => 'Local technique',
            'detail' => 'Gaines et coude calorifugés sous aluminium',
            'credit' => ['auteur' => 'Wolfmann (photo recadrée)', 'licence' => 'CC BY-SA 4.0',
                'source' => 'https://commons.wikimedia.org/wiki/File:Teknisk_rom_(School_build._Lilleh._Norway_2024-09._Mechan._room_Air_ventil._Hot_water_Heat_recov._unit)_Aggregat_Behandlet_tilluft_Avtrekksluft_Termometre_Isolerte_r%C3%B8r_kanaler_Stige_elkabler_etc_IMG_0347.jpg',
                'lien_licence' => 'https://creativecommons.org/licenses/by-sa/4.0/deed.fr'],
        ],
        [
            'image' => 'images/illustrations/tuyaux-calorifuges',
            'titre' => 'Tuyauteries calorifugées',
            'detail' => 'Finition aluminium sur les coudes et les départs',
            'credit' => ['auteur' => 'Mariia Stepanova / Pexels', 'licence' => 'Licence Pexels',
                'source' => 'https://www.pexels.com/photo/industrial-insulated-pipes-on-building-exterior-36983669/',
                'lien_licence' => 'https://www.pexels.com/license/'],
        ],
        [
            'image' => 'images/illustrations/reseau-gaines-chantier',
            'titre' => 'Réseau de gaines avant isolation',
            'detail' => 'Gaines circulaires spiralées sur un chantier en cours',
            'credit' => ['auteur' => 'Steffen Lemmerzahl / Unsplash', 'licence' => 'Licence Unsplash',
                'source' => 'https://unsplash.com/photos/8Q_5QjmBXus',
                'lien_licence' => 'https://unsplash.com/license'],
        ],
    ],

    // Déroulement d'une intervention (validé le 10/11/2026, repris de la plaquette commerciale).
    'methode' => [
        ['titre' => 'Votre demande', 'texte' => 'Par le formulaire, par mail ou par téléphone : surface, type de gaines, adresse du chantier.'],
        ['titre' => 'Réponse sous 48 h', 'texte' => 'Puis un devis détaillé au m², prestation par prestation.'],
        ['titre' => 'La pose', 'texte' => "Réseaux au sol et en l'air, rectangulaires et circulaires, coudes et local technique compris."],
        ['titre' => 'La finition', 'texte' => 'Finition aluminium selon votre projet, chantier rendu propre.'],
    ],

    // Signature du prestataire dans la bande basse du pied de page (null pour la retirer)
    'credit' => ['nom' => 'DevMeb', 'url' => 'https://devmeb.com'],
];
