<?php

namespace Tests\Feature\Showcase;

use App\Showcase\Models\Certification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CertificationsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_certifications_page_lists_all_certifications(): void
    {
        Certification::factory()->count(2)->create();

        $response = $this->get(route('certifications.index'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Certifications/Index')
            ->has('certifications', 2));
    }

    public function test_certifications_link_is_shown_only_when_certifications_exist(): void
    {
        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->where('hasCertifications', false));

        Certification::factory()->create();

        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->where('hasCertifications', true));
    }
}
