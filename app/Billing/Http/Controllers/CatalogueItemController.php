<?php

namespace App\Billing\Http\Controllers;

use App\Billing\Http\Requests\SaveCatalogueItemRequest;
use App\Billing\Models\CatalogueItem;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CatalogueItemController
{
    public function index(): Response
    {
        return Inertia::render('Admin/Catalogue/Index', [
            'items' => CatalogueItem::query()->ordonnes()->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Catalogue/Form', ['item' => null]);
    }

    public function store(SaveCatalogueItemRequest $request): RedirectResponse
    {
        CatalogueItem::create($request->donnees());

        return redirect('/admin/catalogue')->with('success', 'Prestation enregistrée.');
    }

    public function edit(CatalogueItem $catalogue): Response
    {
        return Inertia::render('Admin/Catalogue/Form', ['item' => $catalogue]);
    }

    public function update(SaveCatalogueItemRequest $request, CatalogueItem $catalogue): RedirectResponse
    {
        $catalogue->update($request->donnees());

        return redirect('/admin/catalogue')->with('success', 'Prestation mise à jour.');
    }
}
