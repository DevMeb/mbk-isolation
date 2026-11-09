<?php

/*
 * Contenu éditorial de l'accueil dont le code est la seule source (pas de back-office).
 * Règle : uniquement des faits vrais pour MBK, aucun chiffre sans source.
 */
return [
    // Ce que le client gagne : bénéfices directs des prestations de MBK (sans chiffre tant
    // qu'aucun gain n'a été mesuré sur un chantier MBK).
    'gains' => [
        [
            'icone' => 'zap',
            'titre' => "Moins de pertes d'énergie",
            'texte' => "Un réseau isolé garde sa chaleur ou sa fraîcheur jusqu'aux locaux : l'installation produit moins pour le même confort.",
        ],
        [
            'icone' => 'droplet',
            'titre' => 'Pas de condensation',
            'texte' => "Sur les réseaux d'air froid, l'isolant empêche la condensation : pas de gouttes, pas de corrosion, pas de moisissures.",
        ],
        [
            'icone' => 'speaker-wave',
            'titre' => 'Des locaux plus calmes',
            'texte' => 'Le traitement acoustique des gaines réduit le bruit des installations de ventilation et de climatisation.',
        ],
        [
            'icone' => 'fire',
            'titre' => 'Une installation plus sûre',
            'texte' => 'Les habillages coupe-feu limitent la propagation du feu et des fumées par les conduits.',
        ],
    ],

    // Matériaux réellement posés par MBK : liste vide = section masquée.
    // À remplir avec les réponses au questionnaire (ex. ['nom' => 'Laine de roche', 'usage' => '…']).
    'materiaux' => [],
];
