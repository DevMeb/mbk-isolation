<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ServiceSeeder::class,
            ChantierSeeder::class,
            CertificationSeeder::class,
            CatalogueSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
