<?php

namespace App\Billing\Actions;

use App\Billing\Format;
use App\Billing\Models\Devis;
use App\Billing\Models\Facture;
use App\Billing\Montants;
use App\Billing\StatutDevis;
use App\Billing\TypeFacture;
use Illuminate\Validation\ValidationException;

/** Facture d'acompte sur un devis accepté (défaut : pourcentage d'acompte du devis × total HT). */
class EmettreFactureAcompte
{
    public function __construct(private EmettreFacture $emettre) {}

    public function handle(Devis $devis, ?int $montantHtCentimes = null): Facture
    {
        if ($devis->statut !== StatutDevis::Accepte) {
            throw ValidationException::withMessages(['facture' => "Le devis {$devis->numero} doit être accepté avant de facturer un acompte."]);
        }

        $montant = $montantHtCentimes ?? Montants::pourcentage($devis->total_ht_centimes, $devis->acompte_pourcentage);
        if ($montant <= 0 || $montant > $devis->total_ht_centimes) {
            throw ValidationException::withMessages(['montant' => "Le montant de l'acompte doit être positif et ne pas dépasser le total HT du devis."]);
        }

        $designation = $montantHtCentimes === null
            ? 'Acompte de '.Format::pourcentage($devis->acompte_pourcentage)." sur devis {$devis->numero}"
            : "Acompte sur devis {$devis->numero}";

        return $this->emettre->handle(TypeFacture::Acompte, $devis, EmettreFacture::regimeDuDevis($devis), [[
            'designation' => $designation, 'description' => null, 'quantite' => '1', 'unite' => 'forfait', 'prix_unitaire_centimes' => $montant,
        ]]);
    }
}
