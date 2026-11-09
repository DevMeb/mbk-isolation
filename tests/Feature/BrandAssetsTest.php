<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandAssetsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Les URLs sont versionnées (?v=N) : nginx sert ces fichiers en cache « immutable » 1 an ;
     * changer de logo = incrémenter N pour que les visiteurs récupèrent la nouvelle version.
     */
    public function test_server_html_declares_brand_assets(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<link rel="icon" href="/favicon.svg?v=1" type="image/svg+xml">', false)
            ->assertSee('<link rel="icon" href="/favicon.ico?v=1" sizes="32x32">', false)
            ->assertSee('<link rel="apple-touch-icon" href="/apple-touch-icon.png?v=1">', false)
            ->assertSee('property="og:image" content="'.url('/images/og-default.png').'?v=2"', false)
            ->assertSee('property="og:image:width" content="1200"', false)
            ->assertSee('property="og:image:height" content="630"', false)
            ->assertSee('name="twitter:card" content="summary_large_image"', false);
    }

    public function test_brand_asset_files_exist_with_expected_sizes(): void
    {
        foreach (['favicon.svg', 'favicon.ico', 'apple-touch-icon.png', 'images/og-default.png'] as $file) {
            $this->assertFileExists(public_path($file));
        }

        $this->assertSame([1200, 630], array_slice(getimagesize(public_path('images/og-default.png')), 0, 2));
        $this->assertSame([180, 180], array_slice(getimagesize(public_path('apple-touch-icon.png')), 0, 2));
        $this->assertStringStartsWith("\x00\x00\x01\x00", file_get_contents(public_path('favicon.ico')));
    }
}
