<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Photo du bandeau d'accueil : deux tailles WebP présentes et utilisées. Le voile marine reste
 * d'au moins 80 % partout où il y a du texte (contraste mesuré à 75 % : blanc 9,85 et marine-200
 * 5,59 sur le pixel le plus clair de la photo) : sur ordinateur il ne s'éclaircit qu'au-delà de
 * la colonne de texte, un second voile en haut protège le menu ; sur téléphone il est uniforme.
 */
class HomeHeroImageTest extends TestCase
{
    public function test_hero_photo_files_exist_and_are_used_under_a_dark_veil(): void
    {
        $root = dirname(__DIR__, 2);
        $hero = file_get_contents("$root/resources/js/components/brand/HomeHero.vue");

        foreach ([1280, 2400] as $width) {
            $this->assertFileExists("$root/public/images/accueil/bandeau-$width.webp");
            $this->assertStringContainsString("/images/accueil/bandeau-$width.webp", $hero);
        }
        // Ordinateur : 95 % → 85 % jusqu'à 70 % de la largeur (colonne de texte), puis 35 % sur les gaines
        foreach (['md:bg-linear-to-r', 'md:from-marine-950/95', 'md:via-marine-950/85', 'md:via-70%', 'md:to-marine-950/35'] as $classe) {
            $this->assertStringContainsString($classe, $hero);
        }
        // Menu posé sur la photo : voile du haut ; téléphone : voile uniforme sous le texte
        $this->assertStringContainsString('from-marine-950/80', $hero);
        $this->assertStringContainsString('bg-marine-950/85', $hero);
    }
}
