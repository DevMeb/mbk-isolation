<?php

namespace Database\Seeders;

use App\Showcase\Models\Certification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

/**
 * Seeder de contenu (certifications) : source unique de vérité, il n'existe pas de back-office.
 * Utilise updateOrCreate sur un slug stable et supprime les lignes dont le slug
 * n'est plus listé (un changement de contenu = édition du seeder + redéploiement).
 * À rebasculer sur firstOrCreate si un back-office venait à éditer ce contenu.
 */
class CertificationSeeder extends Seeder
{
    public function run(): void
    {
        // Uniquement les certifications CONFIRMÉES par MBK, avec le logo officiel fourni par
        // l'organisme (marque protégée : jamais de logo sans certification réelle).
        // En attente de confirmation (09/11/2026) — à remettre seulement si MBK les détient :
        // ['slug' => 'qualibat', 'name' => 'Qualibat', 'issuing_body' => 'Qualibat', 'logo' => 'images/certifications/qualibat.png', 'order' => 1],
        // ['slug' => 'nf-incendie', 'name' => 'Norme incendie NF', 'issuing_body' => 'AFNOR', 'logo' => 'images/certifications/nf-incendie.png', 'order' => 2],
        $certifications = [];

        foreach ($certifications as $certification) {
            Certification::query()->updateOrCreate(['slug' => $certification['slug']], Arr::except($certification, 'slug'));
        }

        Certification::query()->whereNotIn('slug', array_column($certifications, 'slug'))->delete();
    }
}
