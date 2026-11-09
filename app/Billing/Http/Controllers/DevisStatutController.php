<?php

namespace App\Billing\Http\Controllers;

use App\Billing\Models\Devis;
use App\Billing\StatutDevis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Réponse du client à un devis envoyé : accepté ou refusé. */
class DevisStatutController
{
    public function __invoke(Request $request, Devis $devis): RedirectResponse
    {
        $statut = StatutDevis::from($request->validate([
            'statut' => ['required', Rule::in([StatutDevis::Accepte->value, StatutDevis::Refuse->value])],
        ])['statut']);

        if ($devis->statut !== StatutDevis::Envoye) {
            throw ValidationException::withMessages(['statut' => 'Seul un devis envoyé peut être accepté ou refusé.']);
        }

        $devis->update(['statut' => $statut]);

        return back()->with('success', "Devis {$devis->numero} : {$statut->libelle()}.");
    }
}
