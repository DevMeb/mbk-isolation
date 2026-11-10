<?php

namespace Tests\Feature\Legal;

use App\Quotes\Models\QuoteRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_mentions_name_the_manager_while_the_company_is_not_registered(): void
    {
        config(['company.siret' => null, 'company.legal.publisher_address' => '1 rue Exemple, 75000 Paris']);

        $this->get(route('legal.mentions'))->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Legal/Mentions')
            ->where('editeur.type', 'personne')
            ->where('editeur.nom', 'Younes MEBARKI')
            ->where('editeur.adresse', '1 rue Exemple, 75000 Paris')
            ->where('directeur', 'Younes MEBARKI')
            ->where('hebergeur.nom', 'IONOS SARL'));
    }

    public function test_mentions_switch_to_the_company_once_its_siret_is_set(): void
    {
        config([
            'company.siret' => '12345678900011',
            'company.legal_form' => 'SASU',
            'company.address' => '2 avenue Test, 93000 Bobigny',
        ]);

        $this->get(route('legal.mentions'))->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('editeur.type', 'societe')
            ->where('editeur.nom', 'MBK ISOLATION')
            ->where('editeur.forme', 'SASU')
            ->where('editeur.siret', '12345678900011')
            ->where('editeur.adresse', '2 avenue Test, 93000 Bobigny'));
    }

    public function test_privacy_page_states_the_real_retention_period(): void
    {
        config(['company.siret' => null]);

        $this->get(route('legal.privacy'))->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('Legal/Confidentialite')
            ->where('conservationMois', QuoteRequest::CONSERVATION_MOIS)
            ->where('responsable', 'Younes MEBARKI'));

        $this->assertSame(12, QuoteRequest::CONSERVATION_MOIS);
    }

    public function test_publisher_home_address_is_never_committed_in_config(): void
    {
        // Le domicile du gérant vient uniquement du .env (LEGAL_PUBLISHER_ADDRESS)
        $this->assertStringContainsString("env('LEGAL_PUBLISHER_ADDRESS')", file_get_contents(config_path('company.php')));
    }
}
