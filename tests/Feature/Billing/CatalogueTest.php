<?php

namespace Tests\Feature\Billing;

use App\Billing\Models\CatalogueItem;
use App\Models\User;
use Database\Seeders\CatalogueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_the_four_default_items_without_overwriting_edits(): void
    {
        $this->seed(CatalogueSeeder::class);

        $this->assertSame(
            [['Calorifuge laine de verre 25 mm', 'm²', 1300], ['Calorifuge laine de verre 50 mm', 'm²', 1600], ['Finition aluminium', 'm²', null], ['Fourniture', 'u', null]],
            CatalogueItem::orderBy('ordre')->get()->map(fn ($i) => [$i->designation, $i->unite, $i->prix_unitaire_centimes])->all(),
        );
        $this->assertSame(
            "Réseau rectangulaire et circulaire, au sol et en l'air, coudes et local technique compris. Hors fourniture.",
            CatalogueItem::firstWhere('designation', 'Calorifuge laine de verre 25 mm')->description,
        );

        CatalogueItem::firstWhere('designation', 'Calorifuge laine de verre 25 mm')->update(['prix_unitaire_centimes' => 1350]);
        $this->seed(CatalogueSeeder::class);
        $this->assertSame(1350, CatalogueItem::firstWhere('designation', 'Calorifuge laine de verre 25 mm')->prix_unitaire_centimes);
        $this->assertSame(4, CatalogueItem::count());
    }

    public function test_price_entered_in_euros_is_stored_in_cents(): void
    {
        $this->actingAs(User::factory()->create())->post('/admin/catalogue', [
            'designation' => 'Calorifuge laine de verre 32 mm', 'unite' => 'm²', 'prix_unitaire' => '14,50',
        ])->assertRedirect('/admin/catalogue');

        $this->assertSame(1450, CatalogueItem::firstWhere('designation', 'Calorifuge laine de verre 32 mm')->prix_unitaire_centimes);
    }
}
