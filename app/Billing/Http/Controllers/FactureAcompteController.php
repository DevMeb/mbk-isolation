<?php

namespace App\Billing\Http\Controllers;

use App\Billing\Actions\EmettreFactureAcompte;
use App\Billing\Http\Requests\FactureAcompteRequest;
use App\Billing\Models\Devis;
use Illuminate\Http\RedirectResponse;

class FactureAcompteController
{
    public function __invoke(FactureAcompteRequest $request, Devis $devis, EmettreFactureAcompte $action): RedirectResponse
    {
        $facture = $action->handle($devis, $request->montantCentimes(), $request->delaiJours());

        return redirect("/admin/factures/{$facture->id}")->with('success', "Facture d'acompte {$facture->numero} émise.");
    }
}
