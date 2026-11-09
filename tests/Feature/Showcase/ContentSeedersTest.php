<?php

namespace Tests\Feature\Showcase;

use App\Showcase\Models\Certification;
use App\Showcase\Models\Chantier;
use App\Showcase\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentSeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeding_twice_does_not_create_duplicates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, Service::query()->count());
        $this->assertSame(0, Chantier::query()->count());
        $this->assertSame(0, Certification::query()->count());
    }

    public function test_no_fictitious_chantier_is_published(): void
    {
        // Les exemples fictifs des débuts doivent disparaître de la production au redéploiement
        Chantier::factory()->create(['slug' => 'entrepot-logistique-lyon', 'service_id' => Service::factory()->create()->id]);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(0, Chantier::query()->count());
    }

    public function test_unconfirmed_certifications_are_not_published(): void
    {
        // Qualibat et « Norme incendie NF » non confirmées : retirées de la production au redéploiement
        Certification::factory()->create(['slug' => 'qualibat']);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(0, Certification::query()->count());
    }

    public function test_edited_rows_are_restored_on_reseed(): void
    {
        $this->seed(DatabaseSeeder::class);

        Service::query()->where('slug', 'calorifuge-thermique')->update(['title' => 'Modifié']);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame('Calorifuge thermique', Service::query()->where('slug', 'calorifuge-thermique')->value('title'));
    }

    public function test_rows_absent_from_seeders_are_deleted_on_reseed(): void
    {
        $this->seed(DatabaseSeeder::class);

        Service::factory()->create(['slug' => 'orphelin']);
        Chantier::factory()->create([
            'slug' => 'orphelin',
            'service_id' => Service::query()->where('slug', 'calorifuge-thermique')->value('id'),
        ]);
        Certification::factory()->create(['slug' => 'orphelin']);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, Service::query()->count());
        $this->assertSame(0, Chantier::query()->count());
        $this->assertSame(0, Certification::query()->count());
        $this->assertFalse(Service::query()->where('slug', 'orphelin')->exists());
        $this->assertFalse(Chantier::query()->where('slug', 'orphelin')->exists());
        $this->assertFalse(Certification::query()->where('slug', 'orphelin')->exists());
    }

    public function test_fire_protection_makes_no_unproven_compliance_claim(): void
    {
        // Aucun procès-verbal de résistance au feu identifié : pas de promesse de conformité
        $this->seed(DatabaseSeeder::class);
        $service = Service::query()->where('slug', 'protection-incendie')->first();

        $this->assertStringNotContainsString('normes en vigueur', $service->summary.$service->description);
        $this->assertStringNotContainsString('certifi', $service->summary.$service->description);
    }
}
