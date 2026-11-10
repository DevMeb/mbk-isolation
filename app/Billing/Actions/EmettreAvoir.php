<?php

namespace App\Billing\Actions;

use App\Billing\Format;
use App\Billing\Models\Devis;
use App\Billing\Models\Facture;
use App\Billing\TypeFacture;
use Illuminate\Validation\ValidationException;

/** Avoir annulant tout ou partie d'une facture émise (montants négatifs, même régime de TVA). */
class EmettreAvoir
{
    public function __construct(private EmettreFacture $emettre) {}

    public function handle(Facture $origine, int $montantHtCentimes, string $motif): Facture
    {
        if ($origine->type === TypeFacture::Avoir) {
            throw ValidationException::withMessages(['montant' => 'Un avoir ne peut pas être annulé par un autre avoir.']);
        }

        // Sous verrou du devis : plafond au restant de la facture, acompte déjà déduit d'une finale exclu
        $controles = function (Devis $verrouille) use ($origine, $montantHtCentimes) {
            $origine = $origine->fresh();
            if ($origine->type === TypeFacture::Acompte && ($finale = EmettreFactureFinale::finaleActive($verrouille)) && $finale->id > $origine->id) {
                throw ValidationException::withMessages(['montant' => "Cet acompte est déjà déduit de la facture finale {$finale->numero} : émettez l'avoir sur la facture finale."]);
            }
            $reste = $origine->resteHtCentimes();
            if ($montantHtCentimes <= 0 || $montantHtCentimes > $reste) {
                throw ValidationException::withMessages(['montant' => "Le montant de l'avoir doit être positif et ne pas dépasser le restant de la facture {$origine->numero} : ".Format::euros($reste).' HT.']);
            }

            return null;
        };

        return $this->emettre->handle(TypeFacture::Avoir, $origine->devis, $origine->regime_tva, [[
            'designation' => "Avoir sur facture {$origine->numero}", 'description' => null,
            'quantite' => '1', 'unite' => 'forfait', 'prix_unitaire_centimes' => -$montantHtCentimes,
        ]], ['facture_origine_id' => $origine->id, 'motif' => $motif], $controles);
    }
}
