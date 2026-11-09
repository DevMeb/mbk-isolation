<?php

namespace Database\Seeders;

use App\Billing\Models\CatalogueItem;
use Illuminate\Database\Seeder;

/**
 * Prestations par défaut du catalogue. firstOrCreate : un prix modifié par le gérant
 * dans l'espace de gestion n'est jamais écrasé au redéploiement.
 */
class CatalogueSeeder extends Seeder
{
    public function run(): void
    {
        $laineDeVerre = "Réseau rectangulaire et circulaire, au sol et en l'air, coudes et local technique compris. Hors fourniture.";

        $items = [
            ['designation' => 'Calorifuge laine de verre 25 mm', 'description' => $laineDeVerre, 'unite' => 'm²', 'prix_unitaire_centimes' => 1300, 'ordre' => 1],
            ['designation' => 'Calorifuge laine de verre 50 mm', 'description' => $laineDeVerre, 'unite' => 'm²', 'prix_unitaire_centimes' => 1600, 'ordre' => 2],
            ['designation' => 'Finition aluminium', 'description' => null, 'unite' => 'm²', 'prix_unitaire_centimes' => null, 'ordre' => 3],
            ['designation' => 'Fourniture', 'description' => null, 'unite' => 'u', 'prix_unitaire_centimes' => null, 'ordre' => 4],
        ];

        foreach ($items as $item) {
            CatalogueItem::firstOrCreate(['designation' => $item['designation']], $item);
        }
    }
}
