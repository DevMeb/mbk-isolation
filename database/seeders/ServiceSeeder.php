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
                'summary' => 'Isolation thermique des gaines de ventilation : notre spécialité.',
                'description' => "Le calorifuge des gaines de ventilation est notre spécialité. Nous posons principalement de la laine de verre avec une finition aluminium, et choisissons l'isolant selon les contraintes de chaque réseau.\n\nUn réseau bien isolé garde sa chaleur ou sa fraîcheur jusqu'aux locaux et ne condense pas : moins de pertes d'énergie, pas de gouttes ni de corrosion sur les gaines d'air froid.",
                'icon' => 'thermometer',
                'order' => 1,
            ],
            [
                'slug' => 'isolation-acoustique',
                // Photo d'illustration libre de droits (licence Unsplash), à remplacer par un chantier MBK
                'image' => 'images/services/isolation-acoustique',
                'image_credit' => 'Fer Troulik / Unsplash',
                'title' => 'Isolation acoustique',
                'summary' => 'Habillage des gaines pour réduire le bruit des installations CVC.',
                'description' => "Nous réduisons le bruit transmis par les réseaux de ventilation et de climatisation, principalement par l'habillage des gaines.\n\nNous intervenons dans les bâtiments où le calme compte : écoles, hôpitaux, bureaux et locaux industriels.",
                'icon' => 'speaker-wave',
                'order' => 2,
            ],
            [
                'slug' => 'tuyauterie',
                // Photo d'illustration libre de droits (licence Pexels), à remplacer par un chantier MBK
                'image' => 'images/services/tuyauterie',
                'image_credit' => 'Mariia Stepanova / Pexels',
                'title' => 'Tuyauterie',
                'summary' => 'Calorifuge des tuyauteries de chauffage, de climatisation et d\'eau glacée.',
                'description' => "Nous calorifugeons les tuyauteries des installations de chauffage, de climatisation et d'eau glacée, avec une finition aluminium sur les coudes et les départs.\n\nUne tuyauterie bien isolée transporte sa chaleur ou son froid sans pertes et ne condense pas : moins de consommation, pas de gouttes ni de corrosion.",
                'icon' => 'pipe',
                'order' => 3,
            ],
            [
                'slug' => 'maintenance-renovation',
                // Photo d'illustration libre de droits (licence Unsplash), à remplacer par un chantier MBK
                'image' => 'images/services/maintenance-renovation',
                'image_credit' => 'Fabian Kleiser / Unsplash',
                'title' => 'Maintenance & rénovation',
                'summary' => "Diagnostic, reprise et remplacement d'isolations existantes.",
                'description' => "Nous intervenons sur tous types d'isolations existantes : diagnostic, reprise d'isolant abîmé, remplacement complet.\n\nRemettre en état l'isolation d'un réseau existant lui rend ses performances thermiques et acoustiques.",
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
