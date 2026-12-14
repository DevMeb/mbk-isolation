<?php

namespace Tests\Unit;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

/** Le renommage MBK ISOLATION → KM ISOLATION doit être complet dans le code et les images de marque. */
class MarqueKmTest extends TestCase
{
    /** @return list<string> */
    private function fichiers(array $dossiers): array
    {
        $liste = [];
        foreach ($dossiers as $dossier) {
            $iterateur = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(base_path($dossier), RecursiveDirectoryIterator::SKIP_DOTS));
            foreach ($iterateur as $fichier) {
                if ($fichier->isFile()) {
                    $liste[] = $fichier->getPathname();
                }
            }
        }

        return $liste;
    }

    public function test_no_legacy_name_in_application_code(): void
    {
        $occurrences = [];
        foreach ($this->fichiers(['app', 'config', 'database', 'resources', 'routes']) as $chemin) {
            $contenu = file_get_contents($chemin);
            if ($contenu === false || str_contains($contenu, "\0")) {
                continue;
            }
            foreach (preg_split('/\R/', $contenu) as $i => $ligne) {
                if (preg_match('/mbk/i', $ligne)) {
                    $occurrences[] = substr($chemin, strlen(base_path()) + 1).':'.($i + 1);
                }
            }
        }

        $this->assertSame([], $occurrences, "Ancien nom « MBK » encore présent :\n".implode("\n", $occurrences));
    }

    public function test_every_brand_image_referenced_in_code_exists(): void
    {
        $manquantes = [];
        foreach ($this->fichiers(['app', 'resources', 'config']) as $chemin) {
            $contenu = file_get_contents($chemin);
            if ($contenu === false || ! preg_match_all('#images/marque/([\w.-]+\.(?:svg|png))#', $contenu, $m)) {
                continue;
            }
            foreach ($m[1] as $nom) {
                if (! file_exists(public_path('images/marque/'.$nom))) {
                    $manquantes[] = $nom.' (dans '.substr($chemin, strlen(base_path()) + 1).')';
                }
            }
        }

        // Le logo de Logo.vue est construit par un gabarit ${…} que la regex ne voit pas.
        foreach (['km-isolation-logo.svg', 'km-isolation-logo-negatif.svg'] as $nom) {
            $this->assertFileExists(public_path('images/marque/'.$nom));
        }

        $this->assertSame([], $manquantes, "Images de marque introuvables :\n".implode("\n", $manquantes));
    }

    public function test_legacy_signature_png_is_still_served(): void
    {
        $this->assertFileExists(public_path('images/marque/mbk-isolation-logo-480.png'));
    }

    public function test_mentions_present_km_as_a_trade_name(): void
    {
        $page = file_get_contents(base_path('resources/js/Pages/Legal/Mentions.vue'));

        $this->assertStringContainsString('nom commercial', $page);
        $this->assertStringNotContainsString('en cours de création', $page);
    }
}
