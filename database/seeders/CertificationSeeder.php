<?php

namespace Database\Seeders;

use App\Showcase\Models\Certification;
use Illuminate\Database\Seeder;

class CertificationSeeder extends Seeder
{
    public function run(): void
    {
        $certifications = [
            [
                'name' => 'Qualibat',
                'issuing_body' => 'Qualibat',
                'logo' => 'images/certifications/qualibat.png',
                'order' => 1,
            ],
            [
                'name' => 'Norme incendie NF',
                'issuing_body' => 'AFNOR',
                'logo' => 'images/certifications/nf-incendie.png',
                'order' => 2,
            ],
        ];

        foreach ($certifications as $certification) {
            Certification::query()->firstOrCreate(['name' => $certification['name']], $certification);
        }
    }
}
