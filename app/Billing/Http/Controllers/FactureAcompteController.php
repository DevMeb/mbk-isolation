<?php

namespace App\Billing\Http\Controllers;

use App\Billing\Actions\EmettreFactureAcompte;
use App\Billing\Euros;
use App\Billing\Models\Devis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class FactureAcompteController
{
    public function __invoke(Request $request, Devis $devis, EmettreFactureAcompte $action): RedirectResponse
    {
        $saisie = $request->string('montant')->trim()->value();
        $montant = $saisie === '' ? null : Euros::enCentimes($saisie);
        if ($saisie !== '' && $montant === null) {
            throw ValidationException::withMessages(['montant' => 'Le montant doit être en euros, par exemple 2 358,00.']);
        }

        $facture = $action->handle($devis, $montant);

        return redirect("/admin/factures/{$facture->id}")->with('success', "Facture d'acompte {$facture->numero} émise.");
    }
}
