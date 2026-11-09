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
        // Uniquement de VRAIS chantiers MBK (les exemples fictifs des débuts ont été retirés :
        // la liste vide les supprime aussi de la production au prochain déploiement).
        // Modèle d'entrée :
        // [
        //     'slug' => 'bureaux-nanterre-calorifuge',
        //     'title' => 'Calorifuge laine de roche — bureaux, Nanterre',
        //     'service_slug' => 'calorifuge-thermique',
        //     'sector' => 'professionnel',        // particulier | professionnel | industriel | collectivite
        //     'description' => '…',
        //     'cover_image' => 'images/chantiers/bureaux-nanterre.webp',
        // ],
        $chantiers = [];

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
