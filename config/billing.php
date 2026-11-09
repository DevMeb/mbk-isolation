<?php

/*
 * Réglages de l'espace devis et factures.
 */
return [
    // Premier numéro de facture de l'année (continuer une numérotation existante, ex. 15 → F-2026-015)
    'invoice_start' => (int) env('BILLING_INVOICE_START', 1),

    'devis_validite_jours' => 30,
    // Pourcentages en points de base : 3000 = 30 %
    'acompte_pourcentage' => 3000,
    'retenue_garantie_pourcentage' => 500,
    // 0 = paiement à réception
    'delai_paiement_jours' => 0,
];
