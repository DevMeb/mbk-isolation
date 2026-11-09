<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Photo du bandeau d'accueil : deux tailles WebP présentes et utilisées, sous un voile
 * marine d'au moins 75 % (contraste du texte mesuré : blanc 9,85 et marine-200 5,59
 * sur le pixel le plus clair de la photo).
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
        $this->assertStringContainsString('to-marine-950/75', $hero);
    }
}
