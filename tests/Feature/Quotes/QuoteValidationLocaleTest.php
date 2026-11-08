<?php

namespace Tests\Feature\Quotes;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuoteValidationLocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_errors_are_in_french(): void
    {
        $response = $this->post(route('quotes.store'), []);

        $response->assertSessionHasErrors('phone');
        $this->assertStringContainsString('téléphone', session('errors')->first('phone'));
    }
}
