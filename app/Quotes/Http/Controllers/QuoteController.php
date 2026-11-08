<?php

namespace App\Quotes\Http\Controllers;

use App\Quotes\Actions\SubmitQuoteRequest;
use App\Quotes\Http\Requests\StoreQuoteRequest;
use App\Showcase\Models\Service;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class QuoteController
{
    public function create(): Response
    {
        return Inertia::render('Devis/Index', [
            'services' => Service::query()->ordered()->get(['id', 'title']),
        ]);
    }

    public function store(StoreQuoteRequest $request, SubmitQuoteRequest $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()->route('quotes.create')
            ->with('success', 'Votre demande de devis a bien été envoyée. Nous vous recontacterons rapidement.');
    }
}
