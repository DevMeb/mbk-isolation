<?php

namespace Database\Seeders;

use App\Showcase\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'slug' => 'calorifuge-thermique',
                'title' => 'Calorifuge thermique',
                'summary' => 'Isolation thermique des gaines de ventilation et réseaux aérauliques.',
                'description' => "Nous isolons thermiquement vos gaines de ventilation et réseaux aérauliques pour limiter les pertes d'énergie et prévenir la condensation.",
                'icon' => 'thermometer',
                'order' => 1,
            ],
            [
                'slug' => 'isolation-acoustique',
                'title' => 'Isolation acoustique',
                'summary' => 'Traitement phonique des réseaux CVC pour réduire les nuisances sonores.',
                'description' => "Nos solutions d'isolation acoustique réduisent la propagation du bruit généré par vos installations de ventilation et de climatisation.",
                'icon' => 'speaker-wave',
                'order' => 2,
            ],
            [
                'slug' => 'protection-incendie',
                'title' => 'Protection incendie',
                'summary' => 'Habillage coupe-feu des gaines et conduits selon les normes en vigueur.',
                'description' => "Nous assurons la mise en conformité incendie de vos réseaux aérauliques grâce à des habillages coupe-feu certifiés.",
                'icon' => 'fire',
                'order' => 3,
            ],
            [
                'slug' => 'maintenance-renovation',
                'title' => 'Maintenance & rénovation',
                'summary' => "Entretien, diagnostic et rénovation d'isolations existantes.",
                'description' => "Nous intervenons sur vos installations existantes pour diagnostiquer, entretenir et rénover leur isolation thermique, acoustique ou incendie.",
                'icon' => 'wrench',
                'order' => 4,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->firstOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
