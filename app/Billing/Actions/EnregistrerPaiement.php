<?php

namespace App\Billing\Actions;

use App\Billing\Format;
use App\Billing\Models\Facture;
use App\Billing\TypeFacture;
use Illuminate\Validation\ValidationException;

/** Enregistre un encaissement (cumulé) : le net à payer d'abord, puis la retenue de garantie. */
class EnregistrerPaiement
{
    public function handle(Facture $facture, int $montantCentimes, \DateTimeInterface $date): void
    {
        if ($facture->type === TypeFacture::Avoir) {
            throw ValidationException::withMessages(['montant' => 'Un avoir ne reçoit pas de paiement.']);
        }

        $maximum = $facture->resteAEncaisserCentimes() + $facture->retenueAEncaisserCentimes();
        if ($montantCentimes <= 0 || $montantCentimes > $maximum) {
            throw ValidationException::withMessages(['montant' => 'Le montant encaissé doit être positif et ne pas dépasser '.Format::euros($maximum).'.']);
        }

        $facture->montant_encaisse_centimes += $montantCentimes;
        if ($facture->paye_le === null && $facture->resteAEncaisserCentimes() === 0) {
            $facture->paye_le = $date;
        }
        $facture->save();
    }
}
