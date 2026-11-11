<?php

/*
 * Mesure d'audience sans cookie (Umami auto-hébergé sur stats.devmeb.com), désactivée tant que
 * les deux valeurs ne sont pas renseignées. Une fois active, la politique de confidentialité
 * affiche la section « Mesure d'audience ». Jamais sur /login ni /admin.
 */
return [
    'script_url' => env('ANALYTICS_SCRIPT_URL'),
    'site_id' => env('ANALYTICS_SITE_ID'),
];
