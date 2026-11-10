<?php

namespace Tests\Feature\Billing;

use App\Billing\Actions\EnregistrerDevis;
use App\Billing\Models\Client;
use App\Billing\Models\Devis;
use App\Billing\StatutDevis;

/** Devis accepté de référence : 420 m² × 13 € + 150 m² × 16 € = 7 860,00 € HT. */
trait BillingTestHelpers
{
    protected function informationsLegales(): void
    {
        config([
            'company.name' => 'MBK ISOLATION', 'company.legal_form' => 'SAS', 'company.address' => '1 rue du Test, 75001 Paris',
            'company.siret' => '12345678900011', 'company.vat' => 'FR00123456789', 'company.email' => 'contact@mbkisolation.test',
        ]);
    }

    protected function devisAccepte(string $regime = 'autoliquidation'): Devis
    {
        $client = Client::create(['nom' => 'Climatech SAS', 'adresse' => '12 rue Exemple', 'code_postal' => '75012', 'ville' => 'Paris', 'siren' => '123456789',
            'tva_intracom' => 'FR12123456789', 'email' => 'compta@climatech.test', 'sous_traitance' => $regime === 'autoliquidation']);
        $devis = app(EnregistrerDevis::class)->handle([
            'client_id' => $client->id, 'chantier_adresse' => 'Hôpital, bâtiment B', 'chantier_code_postal' => '92100', 'chantier_ville' => 'Boulogne-Billancourt',
            'regime_tva' => $regime,
            'lignes' => [
                ['designation' => 'Calorifuge laine de verre 25 mm', 'description' => 'Hors fourniture.', 'quantite' => '420', 'unite' => 'm²', 'prix_unitaire_centimes' => 1300],
                ['designation' => 'Calorifuge laine de verre 50 mm', 'description' => null, 'quantite' => '150', 'unite' => 'm²', 'prix_unitaire_centimes' => 1600],
            ],
        ]);
        $devis->update(['statut' => StatutDevis::Accepte]);

        return $devis->fresh(['lignes', 'client']);
    }
}
