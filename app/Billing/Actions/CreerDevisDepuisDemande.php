<?php

namespace App\Billing\Actions;

use App\Billing\Models\CatalogueItem;
use App\Billing\Models\Client;
use App\Billing\Models\Devis;
use App\Quotes\ClientType;
use App\Quotes\Models\QuoteRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Transforme une demande du site en brouillon de devis (une seule fois par demande) :
 * client retrouvé par e-mail ou créé, chantier = localisation, message en note interne,
 * ligne du catalogue correspondant au service quand il y en a une (surface à saisir).
 */
class CreerDevisDepuisDemande
{
    public function __construct(private EnregistrerDevis $enregistrer) {}

    public function handle(QuoteRequest $demande): Devis
    {
        return DB::transaction(function () use ($demande) {
            $demande = QuoteRequest::query()->lockForUpdate()->findOrFail($demande->id);
            if ($demande->devis_id && ($existant = Devis::find($demande->devis_id))) {
                return $existant;
            }

            $client = Client::query()->whereRaw('lower(email) = ?', [Str::lower($demande->email)])->first()
                ?? Client::create(['nom' => $demande->company ?: $demande->name, 'email' => $demande->email, 'telephone' => $demande->phone]);

            preg_match('/\b(\d{5})\b/', $demande->location, $cp);
            $ville = trim(preg_replace('/\b\d{5}\b/', '', $demande->location), " ,-\t");

            $devis = $this->enregistrer->handle([
                'client_id' => $client->id,
                'chantier_code_postal' => $cp[1] ?? null,
                'chantier_ville' => $ville !== '' ? $ville : null,
                'notes_internes' => $this->notes($demande),
                'quote_request_id' => $demande->id,
                'lignes' => $this->lignes($demande),
            ]);

            $demande->update(['devis_id' => $devis->id]);

            return $devis;
        });
    }

    private function notes(QuoteRequest $demande): string
    {
        return "Demande reçue par le site le {$demande->created_at->format('d/m/Y')} : {$demande->name}"
            .($demande->company ? " ({$demande->company})" : '').", {$demande->phone}, {$demande->email}"
            .' ('.ClientType::labelFor($demande->client_type).").\n"
            ."Service : {$demande->service_title}. Localisation : {$demande->location}.\n\n{$demande->message}";
    }

    /** @return list<array<string, mixed>> */
    private function lignes(QuoteRequest $demande): array
    {
        $motCle = Str::lower(Str::before((string) $demande->service_title, ' '));
        $article = $motCle === '' ? null : CatalogueItem::query()->where('actif', true)->whereNotNull('prix_unitaire_centimes')->ordonnes()->get()
            ->first(fn (CatalogueItem $c) => Str::startsWith(Str::lower($c->designation), $motCle));

        return $article ? [[
            'designation' => $article->designation, 'description' => $article->description, 'quantite' => '0',
            'unite' => $article->unite, 'prix_unitaire_centimes' => $article->prix_unitaire_centimes,
        ]] : [];
    }
}
