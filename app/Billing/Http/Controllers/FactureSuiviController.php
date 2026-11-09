<?php

namespace App\Billing\Http\Controllers;

use App\Billing\Actions\EnregistrerPaiement;
use App\Billing\Actions\EnvoyerFacture;
use App\Billing\Http\Requests\EnregistrerPaiementRequest;
use App\Billing\Http\Requests\EnvoyerFactureRequest;
use App\Billing\Models\Facture;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;

/** Suivi d'une facture émise : envoi au client et encaissements. */
class FactureSuiviController
{
    public function envoyer(EnvoyerFactureRequest $request, Facture $facture, EnvoyerFacture $action): RedirectResponse
    {
        $action->handle($facture, $request->validated('destinataire'));

        return back()->with('success', "{$facture->type->libelle()} {$facture->numero} envoyée à {$request->validated('destinataire')}.");
    }

    public function paiement(EnregistrerPaiementRequest $request, Facture $facture, EnregistrerPaiement $action): RedirectResponse
    {
        $action->handle($facture, $request->montantCentimes(), Carbon::parse($request->validated('date')));

        return back()->with('success', "Encaissement enregistré sur {$facture->numero}.");
    }
}
