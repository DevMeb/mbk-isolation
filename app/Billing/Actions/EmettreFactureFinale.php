<?php

namespace App\Billing\Actions;

use App\Billing\Models\Devis;
use App\Billing\Models\Facture;
use App\Billing\Montants;
use App\Billing\StatutDevis;
use App\Billing\TypeFacture;
use Illuminate\Validation\ValidationException;

/**
 * Facture finale d'un devis accepté : lignes du devis aux quantités réellement posées,
 * acomptes déjà facturés déduits (TTC, avoirs compris), retenue de garantie en option.
 */
class EmettreFactureFinale
{
    public function __construct(private EmettreFacture $emettre) {}

    /** @param  array<int|string, string>  $quantites  [id de ligne du devis => quantité réellement posée] */
    public function handle(Devis $devis, array $quantites, bool $retenue = false, ?int $delaiJours = null): Facture
    {
        if ($devis->statut !== StatutDevis::Accepte) {
            throw ValidationException::withMessages(['facture' => "Le devis {$devis->numero} doit être accepté avant de facturer."]);
        }

        $lignes = [];
        foreach ($devis->lignes as $ligne) {
            $quantite = (string) ($quantites[$ligne->id] ?? $ligne->quantite);
            if (bccomp($quantite, '0', 2) <= 0) {
                continue;
            }
            $lignes[] = [
                'designation' => $ligne->designation, 'description' => $ligne->description, 'quantite' => $quantite,
                'unite' => $ligne->unite, 'prix_unitaire_centimes' => $ligne->prix_unitaire_centimes,
            ];
        }
        if ($lignes === []) {
            throw ValidationException::withMessages(['quantites' => 'La facture finale doit comporter au moins une ligne.']);
        }

        $regime = EmettreFacture::regimeDuDevis($devis);
        $pourcentageRetenue = $retenue ? (int) config('billing.retenue_garantie_pourcentage') : null;
        $ttc = Montants::totaux(array_map(fn ($l) => Montants::ligne($l['quantite'], $l['prix_unitaire_centimes']), $lignes), $regime)['ttc'];
        $montantRetenue = $pourcentageRetenue ? Montants::pourcentage($ttc, $pourcentageRetenue) : 0;

        // Sous verrou du devis : pas de seconde finale, déductions calculées sur les acomptes du moment
        $controles = function (Devis $verrouille) use ($ttc, $montantRetenue) {
            if ($existante = self::finaleActive($verrouille)) {
                throw ValidationException::withMessages(['facture' => "La facture finale {$existante->numero} existe déjà : émettez d'abord un avoir pour l'annuler."]);
            }
            $acomptes = (new Facture(['devis_id' => $verrouille->id]))->acomptesDeduits();
            $deductions = $acomptes->sum(fn (Facture $a) => $a->resteTtcCentimes());
            if ($ttc - $deductions - $montantRetenue < 0) {
                throw ValidationException::withMessages(['facture' => 'Le total des acomptes dépasse la facture finale : émettez un avoir.']);
            }

            return ['deductions_centimes' => $deductions, 'acomptes_deduits' => $acomptes->pluck('numero')->implode(', ') ?: null];
        };

        return $this->emettre->handle(TypeFacture::Finale, $devis, $regime, $lignes, array_filter([
            'retenue_garantie_pourcentage' => $pourcentageRetenue,
            'delai_paiement_jours' => $delaiJours,
        ], fn ($v) => $v !== null), $controles);
    }

    /** Facture finale du devis non entièrement annulée par avoir. */
    public static function finaleActive(Devis $devis): ?Facture
    {
        return Facture::query()->where('devis_id', $devis->id)->where('type', TypeFacture::Finale)->orderBy('id')->get()
            ->first(fn (Facture $f) => $f->resteHtCentimes() > 0);
    }
}
