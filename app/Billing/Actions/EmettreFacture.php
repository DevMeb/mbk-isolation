<?php

namespace App\Billing\Actions;

use App\Billing\InformationsLegales;
use App\Billing\Models\Devis;
use App\Billing\Models\Facture;
use App\Billing\Montants;
use App\Billing\Numerotation;
use App\Billing\Pdf;
use App\Billing\RegimeTva;
use App\Billing\TypeFacture;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Émission commune à toutes les factures : contrôle des informations légales AVANT de prendre
 * un numéro, numéro et enregistrement dans la même transaction, PDF conservé comme preuve.
 */
class EmettreFacture
{
    /**
     * @param  list<array{designation: string, description?: ?string, quantite: string, unite: string, prix_unitaire_centimes: int}>  $lignes
     * @param  array<string, mixed>  $extra  deductions_centimes, retenue_garantie_pourcentage, facture_origine_id, motif, date_prestation
     */
    public function handle(TypeFacture $type, Devis $devis, RegimeTva $regime, array $lignes, array $extra = []): Facture
    {
        InformationsLegales::exigerPourFacturer();
        if (blank($devis->client->code_postal) || blank($devis->chantier_code_postal)) {
            throw ValidationException::withMessages(['facture' => "Complétez le code postal du client et celui du chantier (devis {$devis->numero}) avant de facturer."]);
        }

        return DB::transaction(function () use ($type, $devis, $regime, $lignes, $extra) {
            $calculees = [];
            foreach (array_values($lignes) as $i => $ligne) {
                $calculees[] = [
                    'ordre' => $i + 1,
                    'designation' => $ligne['designation'],
                    'description' => $ligne['description'] ?? null,
                    'quantite' => $ligne['quantite'],
                    'unite' => $ligne['unite'],
                    'prix_unitaire_centimes' => $ligne['prix_unitaire_centimes'],
                    'total_ht_centimes' => Montants::ligne($ligne['quantite'], $ligne['prix_unitaire_centimes']),
                ];
            }
            $totaux = Montants::totaux(array_column($calculees, 'total_ht_centimes'), $regime);
            $deductions = (int) ($extra['deductions_centimes'] ?? 0);
            $retenuePourcentage = $extra['retenue_garantie_pourcentage'] ?? null;
            $retenue = $retenuePourcentage ? Montants::pourcentage($totaux['ttc'], $retenuePourcentage) : 0;
            $aujourdhui = now()->startOfDay();

            $facture = Facture::create([
                'numero' => Numerotation::suivant('facture', (int) $aujourdhui->year),
                'type' => $type,
                'devis_id' => $devis->id,
                'client_id' => $devis->client_id,
                'facture_origine_id' => $extra['facture_origine_id'] ?? null,
                'regime_tva' => $regime,
                'date_emission' => $aujourdhui->toDateString(),
                'date_prestation' => ($extra['date_prestation'] ?? $aujourdhui)->toDateString(),
                'echeance' => $aujourdhui->copy()->addDays((int) config('billing.delai_paiement_jours'))->toDateString(),
                'chantier_adresse' => $devis->chantier_adresse,
                'chantier_code_postal' => $devis->chantier_code_postal,
                'chantier_ville' => $devis->chantier_ville,
                'total_ht_centimes' => $totaux['ht'],
                'total_tva_centimes' => $totaux['tva'],
                'total_ttc_centimes' => $totaux['ttc'],
                'deductions_centimes' => $deductions,
                'retenue_garantie_pourcentage' => $retenuePourcentage,
                'retenue_centimes' => $retenue,
                'net_a_payer_centimes' => $totaux['ttc'] - $deductions - $retenue,
                'motif' => $extra['motif'] ?? null,
            ]);
            $facture->lignes()->createMany($calculees);

            $chemin = "factures/{$facture->numero}.pdf";
            Storage::disk('local')->put($chemin, Pdf::facture($facture->load('client', 'lignes', 'devis', 'origine')));
            $facture->update(['pdf_path' => $chemin]);

            return $facture;
        });
    }

    /** Régime de TVA des factures d'un devis : celui de la première facture émise, sinon celui du devis. */
    public static function regimeDuDevis(Devis $devis): RegimeTva
    {
        return Facture::query()->where('devis_id', $devis->id)->orderBy('id')->first()?->regime_tva ?? $devis->regime_tva;
    }
}
