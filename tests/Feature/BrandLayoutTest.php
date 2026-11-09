<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_layout_html_has_lang_and_theme_color(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<html lang="fr">', false)
            ->assertSee('<meta name="theme-color" content="#001E36">', false);
    }
}
