<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * L'interface n'utilise pas d'emojis (rendu variable selon les appareils, aspect peu
 * professionnel) : les pictogrammes passent par components/brand/ServiceIcon.vue.
 * Seule exception, voulue par Mehdi : le cœur de la signature « Fait avec ❤️ par DevMeb »
 * du pied de page, une seule fois et masqué aux lecteurs d'écran.
 */
class NoEmojiTest extends TestCase
{
    private const EXCEPTION = ['resources/js/components/layout/Footer.vue' => '<span aria-hidden="true">❤️</span>'];

    public function test_no_emoji_in_interface(): void
    {
        $root = dirname(__DIR__, 2);
        $hits = [];
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$root/resources", RecursiveDirectoryIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if (! in_array($file->getExtension(), ['vue', 'js', 'php', 'css'], true)) {
                continue;
            }
            $chemin = str_replace("$root/", '', $file->getPathname());
            $contenu = file_get_contents($file->getPathname());
            if (isset(self::EXCEPTION[$chemin])) {
                $this->assertSame(1, substr_count($contenu, self::EXCEPTION[$chemin]), "$chemin : la signature doit apparaître une seule fois");
                $contenu = str_replace(self::EXCEPTION[$chemin], '', $contenu);
            }
            if (preg_match('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', $contenu)) {
                $hits[] = $chemin;
            }
        }

        $this->assertSame([], $hits);
    }
}
