<?php

namespace Database\Seeders;

use App\Showcase\Models\Chantier;
use App\Showcase\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Seeder de contenu (chantiers) : source unique de vérité, il n'existe pas de back-office.
 * Utilise updateOrCreate sur un slug stable et supprime les lignes dont le slug
 * n'est plus listé (un changement de contenu = édition du seeder + redéploiement).
 * À rebasculer sur firstOrCreate si un back-office venait à éditer ce contenu.
 */
class ChantierSeeder extends Seeder
{
    public function run(): void
    {
        $chantiers = [
            [
                'slug' => 'entrepot-logistique-lyon',
                'title' => 'Isolation thermique — entrepôt logistique Lyon',
                'service_slug' => 'calorifuge-thermique',
                'sector' => 'industriel',
                'description' => "Isolation thermique complète des réseaux de ventilation d'un entrepôt logistique de 8000 m².",
                'cover_image' => 'images/chantiers/entrepot-lyon.jpg',
            ],
            [
                'slug' => 'bureaux-paris-acoustique',
                'title' => 'Traitement acoustique — immeuble de bureaux Paris',
                'service_slug' => 'isolation-acoustique',
                'sector' => 'professionnel',
                'description' => "Réduction des nuisances sonores des centrales de traitement d'air d'un immeuble de bureaux.",
                'cover_image' => 'images/chantiers/bureaux-paris.jpg',
            ],
            [
                'slug' => 'college-marseille-incendie',
                'title' => 'Mise en conformité incendie — collège Marseille',
                'service_slug' => 'protection-incendie',
                'sector' => 'collectivite',
                'description' => "Habillage coupe-feu des gaines de ventilation d'un établissement scolaire.",
                'cover_image' => 'images/chantiers/college-marseille.jpg',
            ],
            [
                'slug' => 'maison-bordeaux-renovation',
                'title' => "Rénovation d'isolation — maison individuelle Bordeaux",
                'service_slug' => 'maintenance-renovation',
                'sector' => 'particulier',
                'description' => "Diagnostic et rénovation de l'isolation d'un réseau de VMC existant.",
                'cover_image' => 'images/chantiers/maison-bordeaux.jpg',
            ],
        ];

        foreach ($chantiers as $chantier) {
            $service = Service::query()->where('slug', $chantier['service_slug'])->firstOrFail();

            Chantier::query()->updateOrCreate(
                ['slug' => $chantier['slug']],
                [
                    'title' => $chantier['title'],
                    'service_id' => $service->id,
                    'sector' => $chantier['sector'],
                    'description' => $chantier['description'],
                    'cover_image' => $chantier['cover_image'],
                ]
            );
        }

        Chantier::query()->whereNotIn('slug', array_column($chantiers, 'slug'))->delete();
    }
}
