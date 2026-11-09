<?php

namespace App\Billing\Actions;

use App\Billing\Models\Devis;

/** Copie un devis (quel que soit son statut) en nouveau brouillon daté du jour. */
class DupliquerDevis
{
    public function __construct(private EnregistrerDevis $enregistrer) {}

    public function handle(Devis $source): Devis
    {
        return $this->enregistrer->handle([
            'client_id' => $source->client_id,
            'chantier_adresse' => $source->chantier_adresse,
            'chantier_code_postal' => $source->chantier_code_postal,
            'chantier_ville' => $source->chantier_ville,
            'regime_tva' => $source->regime_tva->value,
            'acompte_pourcentage' => $source->acompte_pourcentage,
            'notes_internes' => $source->notes_internes,
            'lignes' => $source->lignes->map(fn ($l) => [
                'designation' => $l->designation,
                'description' => $l->description,
                'quantite' => (string) $l->quantite,
                'unite' => $l->unite,
                'prix_unitaire_centimes' => $l->prix_unitaire_centimes,
            ])->all(),
        ]);
    }
}
