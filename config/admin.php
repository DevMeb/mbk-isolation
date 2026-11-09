<?php

/*
 * Comptes de l'espace d'administration, aux mêmes droits : le gérant de MBK (ADMIN_*)
 * et, facultatif, Mehdi (ADMIN2_*).
 * Créés par Database\Seeders\AdminUserSeeder.
 */
$accounts = [[
    'name' => env('ADMIN_NAME', 'Administrateur'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),
]];

if (filled(env('ADMIN2_EMAIL'))) {
    $accounts[] = [
        'name' => env('ADMIN2_NAME', 'Administrateur 2'),
        'email' => env('ADMIN2_EMAIL'),
        'password' => env('ADMIN2_PASSWORD'),
    ];
}

return [
    'accounts' => $accounts,
];
