<?php

namespace App\Showcase\Http\Controllers;

use App\Showcase\Models\Service;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController
{
    public function index(): Response
    {
        return Inertia::render('Services/Index', [
            'services' => Service::query()->ordered()->get(['id', 'slug', 'title', 'summary', 'icon', 'image', 'image_credit']),
            'gains' => config('showcase.gains'),
        ]);
    }

    public function show(Service $service): Response
    {
        return Inertia::render('Services/Show', [
            'service' => $service->only(['id', 'slug', 'title', 'summary', 'description', 'icon', 'image', 'image_credit']),
            'gain' => config("showcase.gains.{$service->slug}"),
            'inclus' => config("showcase.inclus.{$service->slug}", []),
            'secteurs' => config('showcase.secteurs'),
            'zone' => config('showcase.zone'),
            'methode' => config('showcase.methode'),
            'autres' => Service::query()->whereKeyNot($service->getKey())->ordered()->get(['id', 'slug', 'title', 'summary', 'image']),
        ]);
    }
}
