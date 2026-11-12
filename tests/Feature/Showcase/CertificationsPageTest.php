<?php

namespace Tests\Feature\Showcase;

use App\Seo\Pages;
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

    public function test_page_is_not_found_while_empty(): void
    {
        $this->get(route('certifications.index'))->assertNotFound();
    }

    public function test_page_has_its_own_meta_once_it_has_content(): void
    {
        Certification::factory()->create();

        $this->get(route('certifications.index'))
            ->assertOk()
            ->assertSee('<title inertia>'.e(Pages::META['certifications.index']['titre']).' — MBK ISOLATION</title>', false);
    }
}
