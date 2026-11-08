<?php

namespace App\Showcase\Http\Controllers;

use App\Showcase\Models\Chantier;
use App\Showcase\Models\Service;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController
{
    public function index(Request $request): Response
    {
        $serviceId = $request->integer('service_id') ?: null;
        $sector = $request->string('sector')->toString() ?: null;

        $chantiers = Chantier::query()
            ->with('service:id,slug,title')
            ->forService($serviceId)
            ->forSector($sector)
            ->latest()
            ->get(['id', 'title', 'service_id', 'sector', 'cover_image']);

        return Inertia::render('Portfolio/Index', [
            'chantiers' => $chantiers,
            'services' => Service::query()->ordered()->get(['id', 'slug', 'title']),
            'filters' => [
                'service_id' => $serviceId,
                'sector' => $sector,
            ],
        ]);
    }
}
