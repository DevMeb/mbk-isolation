<?php

namespace App\Billing\Http\Controllers;

use App\Billing\Actions\CreerDevisDepuisDemande;
use App\Quotes\ClientType;
use App\Quotes\Models\QuoteRequest;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/** Demandes de devis reçues par le site, transformables en brouillons. */
class DemandeController
{
    public function index(): Response
    {
        return Inertia::render('Admin/Demandes/Index', [
            'demandes' => QuoteRequest::query()->with('devis:id,numero')->latest()->latest('id')->get()->map(fn (QuoteRequest $d) => [
                'id' => $d->id, 'recue_le' => $d->created_at->toDateTimeString(), 'nom' => $d->name, 'entreprise' => $d->company, 'email' => $d->email, 'telephone' => $d->phone,
                'type_client' => ClientType::labelFor($d->client_type), 'service' => $d->service_title, 'localisation' => $d->location,
                'message' => $d->message, 'devis' => $d->devis?->only(['id', 'numero']),
            ]),
        ]);
    }

    public function devis(QuoteRequest $demande, CreerDevisDepuisDemande $action): RedirectResponse
    {
        $dejaTransformee = $demande->devis()->exists();
        $devis = $action->handle($demande);

        return $dejaTransformee
            ? redirect("/admin/devis/{$devis->id}")
            : redirect("/admin/devis/{$devis->id}/edit")->with('success', "Brouillon {$devis->numero} créé : complétez le chantier et les surfaces.");
    }
}
