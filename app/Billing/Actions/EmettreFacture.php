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
 * Émission commune à toutes les factures : contrôle des mentions obligatoires AVANT de prendre
 * un numéro ; dans une même transaction, devis verrouillé (contrôles métier refaits sous verrou,
 * contre les doubles émissions), numéro, enregistrement avec l'identité du client figée, PDF
 * conservé comme preuve.
 */
class EmettreFacture
{
    public const DELAI_MAXIMUM_JOURS = 60;

    /**
     * @param  list<array{designation: string, description?: ?string, quantite: string, unite: string, prix_unitaire_centimes: int}>  $lignes
     * @param  array<string, mixed>  $extra  deductions_centimes, acomptes_deduits, retenue_garantie_pourcentage, facture_origine_id, motif, date_prestation, delai_paiement_jours
     * @param  (callable(Devis): ?array<string, mixed>)|null  $controles  contrôles exécutés sous verrou du devis ; peuvent compléter $extra
     */
    public function handle(TypeFacture $type, Devis $devis, RegimeTva $regime, array $lignes, array $extra = [], ?callable $controles = null): Facture
    {
        InformationsLegales::exigerPourFacturer();
        self::exigerMentionsClient($devis, $regime);
        $delai = (int) ($extra['delai_paiement_jours'] ?? config('billing.delai_paiement_jours'));
        if ($delai < 0 || $delai > self::DELAI_MAXIMUM_JOURS) {
            throw ValidationException::withMessages(['delai_jours' => 'Le délai de paiement doit être compris entre 0 et 60 jours.']);
        }

        return DB::transaction(function () use ($type, $devis, $regime, $lignes, $extra, $controles, $delai) {
            $verrouille = Devis::query()->lockForUpdate()->findOrFail($devis->id);
            if ($controles) {
                $extra = array_merge($extra, $controles($verrouille) ?? []);
            }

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
            $client = $devis->client;

            $facture = Facture::create([
                'numero' => Numerotation::suivant('facture', (int) $aujourdhui->year),
                'type' => $type,
                'devis_id' => $devis->id,
                'client_id' => $client->id,
                'client_nom' => $client->nom,
                'client_adresse' => $client->adresse,
                'client_code_postal' => $client->code_postal,
                'client_ville' => $client->ville,
                'client_siren' => $client->siren,
                'client_tva' => $client->tva_intracom,
                'facture_origine_id' => $extra['facture_origine_id'] ?? null,
                'regime_tva' => $regime,
                'date_emission' => $aujourdhui->toDateString(),
                'date_prestation' => ($extra['date_prestation'] ?? $aujourdhui)->toDateString(),
                'echeance' => $aujourdhui->copy()->addDays($delai)->toDateString(),
                'chantier_adresse' => $devis->chantier_adresse,
                'chantier_code_postal' => $devis->chantier_code_postal,
                'chantier_ville' => $devis->chantier_ville,
                'total_ht_centimes' => $totaux['ht'],
                'total_tva_centimes' => $totaux['tva'],
                'total_ttc_centimes' => $totaux['ttc'],
                'deductions_centimes' => $deductions,
                'acomptes_deduits' => $extra['acomptes_deduits'] ?? null,
                'retenue_garantie_pourcentage' => $retenuePourcentage,
                'retenue_centimes' => $retenue,
                'net_a_payer_centimes' => $totaux['ttc'] - $deductions - $retenue,
                'motif' => $extra['motif'] ?? null,
            ]);
            $facture->lignes()->createMany($calculees);

            $chemin = "factures/{$facture->numero}.pdf";
            Storage::disk('local')->put($chemin, Pdf::facture($facture->load('lignes', 'devis', 'origine')));
            $facture->update(['pdf_path' => $chemin]);

            return $facture;
        }, attempts: 3);
    }

    /** Régime de TVA des factures d'un devis : celui de la première facture émise, sinon celui du devis. */
    public static function regimeDuDevis(Devis $devis): RegimeTva
    {
        return Facture::query()->where('devis_id', $devis->id)->orderBy('id')->first()?->regime_tva ?? $devis->regime_tva;
    }

    /** Mentions obligatoires sur le client (professionnel) et le chantier. */
    private static function exigerMentionsClient(Devis $devis, RegimeTva $regime): void
    {
        $client = $devis->client;
        $manquants = array_keys(array_filter([
            'adresse' => blank($client->adresse),
            'code postal' => blank($client->code_postal),
            'ville' => blank($client->ville),
            'SIREN' => blank($client->siren),
            'n° de TVA intracommunautaire (autoliquidation)' => $regime === RegimeTva::Autoliquidation && blank($client->tva_intracom),
        ]));
        if ($manquants !== []) {
            throw ValidationException::withMessages(['facture' => "Complétez la fiche du client {$client->nom} avant de facturer : ".implode(', ', $manquants).'.']);
        }
        if (blank($devis->chantier_code_postal)) {
            throw ValidationException::withMessages(['facture' => "Complétez le code postal du chantier (devis {$devis->numero}) avant de facturer."]);
        }
    }
}
