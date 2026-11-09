<?php

namespace App\Billing\Http\Controllers;

use App\Billing\Http\Requests\SaveClientRequest;
use App\Billing\Models\Client;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ClientController
{
    public function index(): Response
    {
        return Inertia::render('Admin/Clients/Index', [
            'clients' => Client::query()->orderBy('nom')->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Clients/Form', ['client' => null]);
    }

    public function store(SaveClientRequest $request): RedirectResponse
    {
        Client::create($request->validated());

        return redirect('/admin/clients')->with('success', 'Client enregistré.');
    }

    public function edit(Client $client): Response
    {
        return Inertia::render('Admin/Clients/Form', ['client' => $client]);
    }

    public function update(SaveClientRequest $request, Client $client): RedirectResponse
    {
        $client->update($request->validated());

        return redirect('/admin/clients')->with('success', 'Client mis à jour.');
    }
}
