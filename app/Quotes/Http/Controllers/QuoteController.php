<?php

namespace App\Quotes\Http\Controllers;

use App\Quotes\Actions\SubmitQuoteRequest;
use App\Quotes\Http\Requests\StoreQuoteRequest;
use App\Showcase\Models\Service;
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
            // Arrivée depuis la page d'un service (/devis?service=slug) : service déjà choisi
            'serviceChoisi' => $request->filled('service')
                ? Service::query()->where('slug', $request->string('service'))->value('id')
                : null,
        ]);
    }

    public function store(StoreQuoteRequest $request, SubmitQuoteRequest $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()->route('quotes.create')
            ->with('success', 'Votre demande de devis a bien été envoyée. Nous vous recontacterons rapidement.');
    }
}
