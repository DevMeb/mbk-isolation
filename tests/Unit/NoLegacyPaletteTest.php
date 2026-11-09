<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Les palettes provisoires `primary-*` / `secondary-*` ont été remplacées par
 * `marine-*`, `accent-*` et `neutre-*`. Une classe oubliée ne provoque aucune
 * erreur de build : la couleur disparaît silencieusement. Ce test les traque.
 */
class NoLegacyPaletteTest extends TestCase
{
    private const LEGACY_CLASS = '/\b(?:[a-z-]+:)*(?:bg|text|border|ring|outline|from|to|via|fill|stroke|divide|placeholder|decoration)-(?:primary|secondary)-\d+/';

    private const LEGACY_TOKEN = '/--color-(?:primary|secondary)-/';

    public function test_no_legacy_palette_classes_remain(): void
    {
        $root = dirname(__DIR__, 2);
        $files = [$root.'/resources/css/app.css'];

        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/resources/js'));
        foreach ($iterator as $file) {
            if ($file->isFile() && in_array($file->getExtension(), ['vue', 'js'], true)) {
                $files[] = $file->getPathname();
            }
        }

        $matches = [];
        foreach ($files as $path) {
            $content = file_get_contents($path);
            if (preg_match(self::LEGACY_CLASS, $content) || preg_match(self::LEGACY_TOKEN, $content)) {
                $matches[] = str_replace($root.'/', '', $path);
            }
        }

        sort($matches);
        $this->assertSame([], $matches);
    }
}
