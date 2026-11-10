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

    // Déroulement d'une intervention (validé le 10/11/2026, repris de la plaquette commerciale).
    'methode' => [
        ['titre' => 'Votre demande', 'texte' => 'Par le formulaire, par mail ou par téléphone : surface, type de gaines, adresse du chantier.'],
        ['titre' => 'Réponse sous 48 h', 'texte' => 'Puis un devis détaillé au m², prestation par prestation.'],
        ['titre' => 'La pose', 'texte' => "Réseaux au sol et en l'air, rectangulaires et circulaires, coudes et local technique compris."],
        ['titre' => 'La finition', 'texte' => 'Finition aluminium selon votre projet, chantier rendu propre.'],
    ],
];
