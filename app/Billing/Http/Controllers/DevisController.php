<?php

namespace App\Billing\Http\Controllers;

use App\Billing\Actions\EnregistrerDevis;
use App\Billing\Http\Requests\SaveDevisRequest;
use App\Billing\Models\CatalogueItem;
use App\Billing\Models\Client;
use App\Billing\Models\Devis;
use App\Billing\Models\Facture;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class DevisController
{
    public function index(): Response
    {
        return Inertia::render('Admin/Devis/Index', [
            'devis' => Devis::query()->with('client:id,nom')->latest('date')->latest('id')->get()
                ->map(fn (Devis $d) => [
                    'id' => $d->id, 'numero' => $d->numero, 'client' => $d->client->nom, 'date' => $d->date->toDateString(),
                    'total_ht_centimes' => $d->total_ht_centimes, 'statut' => $d->statut->value, 'statut_libelle' => $d->statut->libelle(),
                ]),
        ]);
    }

    public function create(): Response
    {
        return $this->formulaire(null);
    }

    public function store(SaveDevisRequest $request, EnregistrerDevis $action): RedirectResponse
    {
        $devis = $action->handle($request->donnees());

        return redirect("/admin/devis/{$devis->id}")->with('success', "Devis {$devis->numero} enregistré.");
    }

    public function show(Devis $devis): Response
    {
        $devis->load('client', 'lignes', 'factures.client:id,nom');

        return Inertia::render('Admin/Devis/Show', [
            'devis' => $this->presenter($devis),
            'factures' => $devis->factures->map(fn (Facture $f) => FactureController::resume($f)),
        ]);
    }

    public function edit(Devis $devis): Response|RedirectResponse
    {
        abort_unless($devis->estModifiable(), 403, 'Seul un devis brouillon peut être modifié.');

        return $this->formulaire($devis->load('lignes'));
    }

    public function update(SaveDevisRequest $request, Devis $devis, EnregistrerDevis $action): RedirectResponse
    {
        abort_unless($devis->estModifiable(), 403, 'Seul un devis brouillon peut être modifié.');
        $action->handle($request->donnees(), $devis);

        return redirect("/admin/devis/{$devis->id}")->with('success', 'Devis mis à jour.');
    }

    private function formulaire(?Devis $devis): Response
    {
        return Inertia::render('Admin/Devis/Edit', [
            'devis' => $devis ? $this->presenter($devis) : null,
            'clients' => Client::query()->orderBy('nom')->get(['id', 'nom', 'sous_traitance']),
            'catalogue' => CatalogueItem::query()->where('actif', true)->ordonnes()->get(['id', 'designation', 'description', 'unite', 'prix_unitaire_centimes']),
            'defauts' => ['acompte_pourcentage' => (int) config('billing.acompte_pourcentage') / 100],
        ]);
    }

    /** @return array<string, mixed> */
    private function presenter(Devis $d): array
    {
        return [
            'id' => $d->id, 'numero' => $d->numero, 'statut' => $d->statut->value, 'statut_libelle' => $d->statut->libelle(),
            'modifiable' => $d->estModifiable(), 'client_id' => $d->client_id, 'client' => $d->client?->only(['id', 'nom', 'email', 'sous_traitance']),
            'chantier_adresse' => $d->chantier_adresse, 'chantier_code_postal' => $d->chantier_code_postal, 'chantier_ville' => $d->chantier_ville,
            'date' => $d->date->toDateString(), 'valide_jusqu_au' => $d->valide_jusqu_au->toDateString(),
            'regime_tva' => $d->regime_tva->value, 'regime_tva_libelle' => $d->regime_tva->libelle(), 'mention_tva' => $d->regime_tva->mention(),
            'acompte_pourcentage' => $d->acompte_pourcentage / 100, 'notes_internes' => $d->notes_internes,
            'total_ht_centimes' => $d->total_ht_centimes, 'total_tva_centimes' => $d->total_tva_centimes, 'total_ttc_centimes' => $d->total_ttc_centimes,
            'envoye_le' => $d->envoye_le?->toDateTimeString(),
            'lignes' => $d->lignes->map(fn ($l) => $l->only(['id', 'designation', 'description', 'quantite', 'unite', 'prix_unitaire_centimes', 'total_ht_centimes']))->all(),
        ];
    }
}
