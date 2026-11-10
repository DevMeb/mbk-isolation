<?php

namespace App\Billing\Http\Controllers;

use App\Billing\Actions\EmettreFactureFinale;
use App\Billing\Http\Requests\EmettreFactureFinaleRequest;
use App\Billing\Models\Devis;
use Illuminate\Http\RedirectResponse;

class FactureFinaleController
{
    public function __invoke(EmettreFactureFinaleRequest $request, Devis $devis, EmettreFactureFinale $action): RedirectResponse
    {
        $facture = $action->handle($devis->load('lignes'), $request->quantites(), $request->boolean('retenue'), $request->delaiJours());

        return redirect("/admin/factures/{$facture->id}")->with('success', "Facture finale {$facture->numero} émise.");
    }
}
