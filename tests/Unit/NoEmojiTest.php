<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * L'interface n'utilise pas d'emojis (rendu variable selon les appareils, aspect peu
 * professionnel) : les pictogrammes passent par components/brand/ServiceIcon.vue.
 */
class NoEmojiTest extends TestCase
{
    public function test_no_emoji_in_interface(): void
    {
        $root = dirname(__DIR__, 2);
        $hits = [];
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$root/resources", RecursiveDirectoryIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if (! in_array($file->getExtension(), ['vue', 'js', 'php', 'css'], true)) {
                continue;
            }
            if (preg_match('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', file_get_contents($file->getPathname()))) {
                $hits[] = str_replace("$root/", '', $file->getPathname());
            }
        }

        $this->assertSame([], $hits);
    }
}
