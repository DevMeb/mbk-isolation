<?php

namespace Database\Seeders;

use App\Showcase\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/**
 * Seeder de contenu (services) : source unique de vérité, il n'existe pas de back-office.
 * Utilise updateOrCreate sur un slug stable et supprime les lignes dont le slug
 * n'est plus listé (un changement de contenu = édition du seeder + redéploiement).
 * À rebasculer sur firstOrCreate si un back-office venait à éditer ce contenu.
 */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'slug' => 'calorifuge-thermique',
                // Photo d'illustration libre de droits (licence Unsplash), à remplacer par un chantier MBK
                'image' => 'images/services/calorifuge-thermique',
                'image_credit' => 'Compagnons / Unsplash',
                'title' => 'Calorifuge thermique',
                'summary' => 'Isolation thermique des gaines de ventilation et réseaux aérauliques.',
                'description' => "Nous isolons thermiquement vos gaines de ventilation et réseaux aérauliques pour limiter les pertes d'énergie et prévenir la condensation.",
                'icon' => 'thermometer',
                'order' => 1,
            ],
            [
                'slug' => 'isolation-acoustique',
                // Photo d'illustration libre de droits (licence Unsplash), à remplacer par un chantier MBK
                'image' => 'images/services/isolation-acoustique',
                'image_credit' => 'Fer Troulik / Unsplash',
                'title' => 'Isolation acoustique',
                'summary' => 'Traitement phonique des réseaux CVC pour réduire les nuisances sonores.',
                'description' => "Nos solutions d'isolation acoustique réduisent la propagation du bruit généré par vos installations de ventilation et de climatisation.",
                'icon' => 'speaker-wave',
                'order' => 2,
            ],
            [
                'slug' => 'protection-incendie',
                // Photo d'illustration libre de droits (licence Unsplash), à remplacer par un chantier MBK
                'image' => 'images/services/protection-incendie',
                'image_credit' => 'Clemens van Lay / Unsplash',
                'title' => 'Protection incendie',
                'summary' => 'Habillage coupe-feu des gaines et conduits selon les normes en vigueur.',
                'description' => 'Nous assurons la mise en conformité incendie de vos réseaux aérauliques grâce à des habillages coupe-feu certifiés.',
                'icon' => 'fire',
                'order' => 3,
            ],
            [
                'slug' => 'maintenance-renovation',
                // Photo d'illustration libre de droits (licence Unsplash), à remplacer par un chantier MBK
                'image' => 'images/services/maintenance-renovation',
                'image_credit' => 'Fabian Kleiser / Unsplash',
                'title' => 'Maintenance & rénovation',
                'summary' => "Entretien, diagnostic et rénovation d'isolations existantes.",
                'description' => 'Nous intervenons sur vos installations existantes pour diagnostiquer, entretenir et rénover leur isolation thermique, acoustique ou incendie.',
                'icon' => 'wrench',
                'order' => 4,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(['slug' => $service['slug']], Arr::except($service, 'slug'));
        }

        Service::query()->whereNotIn('slug', array_column($services, 'slug'))->delete();
    }
}
