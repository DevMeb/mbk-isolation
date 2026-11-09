<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * MBK intervient uniquement en Île-de-France : aucune page, aucune meta, aucune image de
 * partage ne doit annoncer une intervention dans toute la France.
 */
class ZoneInterventionTest extends TestCase
{
    public function test_no_nationwide_claim(): void
    {
        $root = dirname(__DIR__, 2);
        $hits = [];
        foreach (['resources', 'config', 'scripts/brand-assets', 'database/seeders'] as $dir) {
            $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$root/$dir", RecursiveDirectoryIterator::SKIP_DOTS));
            foreach ($it as $file) {
                if (! in_array($file->getExtension(), ['vue', 'js', 'php', 'html'], true)) {
                    continue;
                }
                if (preg_match('/(partout|toute la|dans toute la)\s+France/iu', file_get_contents($file->getPathname()))) {
                    $hits[] = str_replace("$root/", '', $file->getPathname());
                }
            }
        }

        sort($hits);
        $this->assertSame([], $hits);
    }
}
