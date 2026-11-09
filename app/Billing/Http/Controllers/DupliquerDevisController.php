<?php

namespace App\Billing\Http\Controllers;

use App\Billing\Actions\DupliquerDevis;
use App\Billing\Models\Devis;
use Illuminate\Http\RedirectResponse;

class DupliquerDevisController
{
    public function __invoke(Devis $devis, DupliquerDevis $action): RedirectResponse
    {
        $copie = $action->handle($devis->load('lignes'));

        return redirect("/admin/devis/{$copie->id}/edit")->with('success', "Copie créée : devis {$copie->numero}.");
    }
}
