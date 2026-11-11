<?php

namespace Tests\Feature\Showcase;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PiedDePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_phone_link_uses_international_format(): void
    {
        config(['company.phone' => '07 50 25 87 91']);

        $this->get(route('home'))->assertInertia(fn ($page) => $page
            ->where('company.phone', '07 50 25 87 91')
            ->where('company.phone_href', 'tel:+33750258791'));
    }

    public function test_no_phone_link_without_phone(): void
    {
        config(['company.phone' => null]);

        $this->get(route('home'))->assertInertia(fn ($page) => $page->where('company.phone_href', null));
    }

    public function test_footer_credits_devmeb(): void
    {
        $this->get(route('home'))->assertInertia(fn ($page) => $page
            ->where('credit.nom', 'DevMeb')
            ->where('credit.url', 'https://devmeb.com'));
    }

    public function test_footer_credit_can_be_turned_off(): void
    {
        config(['showcase.credit' => null]);

        $this->get(route('home'))->assertInertia(fn ($page) => $page->where('credit', null));
    }
}
