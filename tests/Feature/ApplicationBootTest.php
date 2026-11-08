<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApplicationBootTest extends TestCase
{
    public function test_root_route_boots_successfully(): void
    {
        $response = $this->get('/');

        $response->assertOk();
    }
}
