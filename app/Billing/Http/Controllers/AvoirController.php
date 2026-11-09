<?php

namespace App\Billing\Http\Controllers;

use App\Billing\Actions\EmettreAvoir;
use App\Billing\Http\Requests\EmettreAvoirRequest;
use App\Billing\Models\Facture;
use Illuminate\Http\RedirectResponse;

class AvoirController
{
    public function __invoke(EmettreAvoirRequest $request, Facture $facture, EmettreAvoir $action): RedirectResponse
    {
        $avoir = $action->handle($facture, $request->montantCentimes(), $request->validated('motif'));

        return redirect("/admin/factures/{$avoir->id}")->with('success', "Avoir {$avoir->numero} émis.");
    }
}
