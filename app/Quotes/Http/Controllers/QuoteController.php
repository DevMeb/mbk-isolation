<?php

namespace App\Quotes\Http\Controllers;

use App\Quotes\Actions\SubmitQuoteRequest;
use App\Quotes\Http\Requests\StoreQuoteRequest;
use App\Showcase\Models\Service;
use App\Showcase\Telephone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class QuoteController
{
    public function create(Request $request): Response
    {
        return Inertia::render('Devis/Index', [
            'services' => Service::query()->ordered()->get(['id', 'title']),
            // Formulaire pré-rendu (SSR) : envoyé en POST classique s'il est validé avant le JavaScript
            'csrf' => csrf_token(),
            // Arrivée depuis la page d'un service (/devis?service=slug) : service déjà choisi
            'serviceChoisi' => $request->filled('service')
                ? Service::query()->where('slug', $request->string('service'))->value('id')
                : null,
        ]);
    }

    public function store(StoreQuoteRequest $request, SubmitQuoteRequest $action): RedirectResponse
    {
        $data = $request->validated();

        // Champ piège invisible pour les humains : un robot le remplit. On lui répond comme
        // si tout allait bien, sans rien enregistrer ni envoyer.
        if (! $request->filled('site_web')) {
            $action->execute($data);
        }

        return redirect()->route('quotes.create')->with('demande', [
            'nom' => $data['name'],
            'service' => Service::query()->whereKey($data['service_id'])->value('title'),
            'chantier' => $data['location'],
            'telephone' => Telephone::afficher($data['phone']),
            'email' => $data['email'],
        ]);
    }
}
