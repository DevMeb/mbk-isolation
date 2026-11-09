<?php

namespace App\Billing\Http\Controllers;

use App\Billing\Actions\EnvoyerDevis;
use App\Billing\Models\Devis;
use App\Billing\Pdf;
use App\Billing\StatutDevis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

/** PDF et envoi d'un devis. */
class DevisDocumentController
{
    public function pdf(Devis $devis): Response
    {
        return response(Pdf::devis($devis), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"{$devis->numero}.pdf\"",
        ]);
    }

    public function envoyer(Request $request, Devis $devis, EnvoyerDevis $action): RedirectResponse
    {
        $destinataire = $request->validate(
            ['destinataire' => ['required', 'email', 'max:255']],
            [],
            ['destinataire' => 'adresse e-mail du destinataire'],
        )['destinataire'];

        if (! in_array($devis->statut, [StatutDevis::Brouillon, StatutDevis::Envoye], true)) {
            throw ValidationException::withMessages(['destinataire' => 'Ce devis ne peut plus être envoyé.']);
        }
        if (blank($devis->chantier_code_postal)) {
            throw ValidationException::withMessages(['destinataire' => "Complétez l'adresse du chantier (code postal) avant d'envoyer le devis."]);
        }

        $action->handle($devis, $destinataire);

        return back()->with('success', "Devis {$devis->numero} envoyé à {$destinataire}.");
    }
}
