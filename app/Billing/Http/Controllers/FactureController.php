<?php

namespace App\Billing\Http\Controllers;

use App\Billing\Models\Facture;
use App\Billing\Pdf;
use App\Billing\TypeFacture;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class FactureController
{
    public function index(): Response
    {
        return Inertia::render('Admin/Factures/Index', [
            'factures' => Facture::query()->with('client:id,nom')->latest('date_emission')->latest('id')->get()
                ->map(fn (Facture $f) => self::resume($f)),
        ]);
    }

    public function show(Facture $facture): Response
    {
        $facture->load('client', 'lignes', 'devis:id,numero', 'origine:id,numero', 'avoirs:id,numero,facture_origine_id,net_a_payer_centimes');

        return Inertia::render('Admin/Factures/Show', [
            'facture' => [
                ...self::resume($facture),
                'client_email' => $facture->client->email,
                'devis' => $facture->devis?->only(['id', 'numero']),
                'origine' => $facture->origine?->only(['id', 'numero']),
                'avoirs' => $facture->avoirs->map->only(['id', 'numero', 'net_a_payer_centimes']),
                'regime_tva_libelle' => $facture->regime_tva->libelle(), 'mention_tva' => $facture->regime_tva->mention(),
                'total_tva_centimes' => $facture->total_tva_centimes, 'total_ttc_centimes' => $facture->total_ttc_centimes,
                'deductions_centimes' => $facture->deductions_centimes, 'retenue_centimes' => $facture->retenue_centimes,
                'date_prestation' => $facture->date_prestation->toDateString(),
                'reste_ht_centimes' => $facture->type === TypeFacture::Avoir ? 0 : $facture->resteHtCentimes(),
                'lignes' => $facture->lignes->map->only(['id', 'designation', 'description', 'quantite', 'unite', 'prix_unitaire_centimes', 'total_ht_centimes']),
            ],
        ]);
    }

    public function pdf(Facture $facture): HttpResponse
    {
        // PDF conservé à l'émission (preuve) ; régénéré seulement s'il manque
        $contenu = $facture->pdf_path && Storage::disk('local')->exists($facture->pdf_path)
            ? Storage::disk('local')->get($facture->pdf_path)
            : Pdf::facture($facture);

        return response($contenu, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "inline; filename=\"{$facture->numero}.pdf\"",
        ]);
    }

    /** @return array<string, mixed> */
    public static function resume(Facture $f): array
    {
        return [
            'id' => $f->id, 'numero' => $f->numero, 'type' => $f->type->value, 'type_libelle' => $f->type->libelle(),
            'client' => $f->client->nom, 'date_emission' => $f->date_emission->toDateString(), 'echeance' => $f->echeance->toDateString(),
            'total_ht_centimes' => $f->total_ht_centimes, 'net_a_payer_centimes' => $f->net_a_payer_centimes,
            'montant_encaisse_centimes' => $f->montant_encaisse_centimes,
            'envoye_le' => $f->envoye_le?->toDateTimeString(), 'paye_le' => $f->paye_le?->toDateTimeString(),
        ];
    }
}
