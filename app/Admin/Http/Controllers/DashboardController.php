<?php

namespace App\Admin\Http\Controllers;

use App\Billing\Http\Controllers\FactureController;
use App\Billing\Models\Devis;
use App\Billing\Models\Facture;
use App\Billing\StatutDevis;
use App\Billing\StatutFacture;
use Inertia\Inertia;
use Inertia\Response;

/** Ce qui demande une action : devis sans réponse, factures à envoyer, à encaisser, en retard. */
class DashboardController
{
    public function __invoke(): Response
    {
        $factures = Facture::query()->with('client:id,nom', 'avoirs')->orderBy('echeance')->orderBy('id')->get();
        $devisEnAttente = Devis::query()->with('client:id,nom')->where('statut', StatutDevis::Envoye)->orderBy('envoye_le')->get();
        $aEncaisser = $factures->filter(fn (Facture $f) => $f->resteAEncaisserCentimes() > 0);

        return Inertia::render('Admin/Dashboard', [
            'chiffres' => [
                'devis_en_attente' => $devisEnAttente->count(),
                'factures_a_envoyer' => $factures->filter(fn (Facture $f) => $f->statut() === StatutFacture::AEnvoyer)->count(),
                'reste_a_encaisser_centimes' => $aEncaisser->sum(fn (Facture $f) => $f->resteAEncaisserCentimes()),
                'retenues_a_encaisser_centimes' => $factures->sum(fn (Facture $f) => $f->retenueAEncaisserCentimes()),
                'factures_en_retard' => $factures->filter(fn (Facture $f) => $f->statut() === StatutFacture::EnRetard)->count(),
            ],
            'a_encaisser' => $aEncaisser->values()->map(fn (Facture $f) => FactureController::resume($f)),
            'devis_en_attente' => $devisEnAttente->map(fn (Devis $d) => [
                'id' => $d->id, 'numero' => $d->numero, 'client' => $d->client->nom,
                'envoye_le' => $d->envoye_le?->toDateTimeString(), 'total_ht_centimes' => $d->total_ht_centimes,
            ]),
        ]);
    }
}
