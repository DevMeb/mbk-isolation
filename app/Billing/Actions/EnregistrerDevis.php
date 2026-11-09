<?php

namespace App\Billing\Actions;

use App\Billing\Models\Client;
use App\Billing\Models\Devis;
use App\Billing\Montants;
use App\Billing\Numerotation;
use App\Billing\RegimeTva;
use App\Billing\StatutDevis;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Crée ou met à jour un devis BROUILLON : lignes recalculées, totaux, numéro attribué à la création.
 * Défauts : autoliquidation pour un client en sous-traitance (sinon TVA 20 %), validité 30 jours,
 * acompte 30 %.
 */
class EnregistrerDevis
{
    /** @param array<string, mixed> $data données normalisées (SaveDevisRequest::donnees) */
    public function handle(array $data, ?Devis $devis = null): Devis
    {
        if ($devis && ! $devis->estModifiable()) {
            throw new \LogicException('Seul un devis brouillon peut être modifié.');
        }

        return DB::transaction(function () use ($data, $devis) {
            $client = Client::findOrFail($data['client_id']);
            $date = Carbon::parse($data['date'] ?? $devis?->date ?? now());
            $regime = isset($data['regime_tva'])
                ? RegimeTva::from($data['regime_tva'])
                : ($devis?->regime_tva ?? ($client->sous_traitance ? RegimeTva::Autoliquidation : RegimeTva::Taux20));

            $lignes = [];
            foreach ($data['lignes'] as $i => $ligne) {
                $lignes[] = [
                    'ordre' => $i + 1,
                    'designation' => $ligne['designation'],
                    'description' => $ligne['description'] ?? null,
                    'quantite' => $ligne['quantite'],
                    'unite' => $ligne['unite'],
                    'prix_unitaire_centimes' => $ligne['prix_unitaire_centimes'],
                    'total_ht_centimes' => Montants::ligne($ligne['quantite'], $ligne['prix_unitaire_centimes']),
                ];
            }
            $totaux = Montants::totaux(array_column($lignes, 'total_ht_centimes'), $regime);

            $attributs = [
                'client_id' => $client->id,
                'chantier_adresse' => $data['chantier_adresse'] ?? null,
                'chantier_code_postal' => $data['chantier_code_postal'],
                'chantier_ville' => $data['chantier_ville'] ?? null,
                'date' => $date->toDateString(),
                'valide_jusqu_au' => isset($data['valide_jusqu_au'])
                    ? Carbon::parse($data['valide_jusqu_au'])->toDateString()
                    : ($devis?->valide_jusqu_au?->toDateString() ?? $date->copy()->addDays((int) config('billing.devis_validite_jours'))->toDateString()),
                'regime_tva' => $regime,
                'acompte_pourcentage' => $data['acompte_pourcentage'] ?? $devis?->acompte_pourcentage ?? (int) config('billing.acompte_pourcentage'),
                'notes_internes' => $data['notes_internes'] ?? $devis?->notes_internes,
                'total_ht_centimes' => $totaux['ht'],
                'total_tva_centimes' => $totaux['tva'],
                'total_ttc_centimes' => $totaux['ttc'],
            ];

            if ($devis) {
                $devis->update($attributs);
                $devis->lignes()->delete();
            } else {
                $devis = Devis::create($attributs + [
                    'numero' => Numerotation::suivant('devis', (int) $date->year),
                    'statut' => StatutDevis::Brouillon,
                    'quote_request_id' => $data['quote_request_id'] ?? null,
                ]);
            }
            $devis->lignes()->createMany($lignes);

            return $devis->refresh();
        });
    }
}
