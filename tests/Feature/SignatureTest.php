<?php

namespace Tests\Feature;

use Tests\TestCase;

class SignatureTest extends TestCase
{
    public function test_signature_page_contains_the_signature_and_is_not_indexed(): void
    {
        config(['company.phone' => '06 12 34 56 78', 'company.email' => 'contact@kmisolation.com', 'app.url' => 'https://kmisolation.com']);

        $this->get('/signature')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('MEBARKI Younes')
            ->assertSee('Dirigeant')
            ->assertSee('mailto:contact@kmisolation.com', false)
            ->assertSee('tel:+33612345678', false)
            ->assertSee('06 12 34 56 78')
            ->assertSee('https://kmisolation.com/images/marque/km-isolation-logo-480.png', false)
            ->assertSee('width="200" height="69"', false)
            ->assertSee('width:200px;height:69px;', false);
    }

    public function test_company_config_formats_the_phone_number(): void
    {
        $_SERVER['COMPANY_PHONE'] = '0750258791';
        try {
            $config = require config_path('company.php');
        } finally {
            unset($_SERVER['COMPANY_PHONE']);
        }

        $this->assertSame('07 50 25 87 91', $config['phone']);
    }

    public function test_phone_is_left_out_when_not_configured(): void
    {
        config(['company.phone' => null]);

        $this->get('/signature')->assertOk()->assertDontSee('tel:', false);
    }
}
