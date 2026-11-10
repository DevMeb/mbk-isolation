<?php

namespace App\Showcase\Http\Controllers;

use App\Showcase\Models\Certification;
use App\Showcase\Models\Chantier;
use App\Showcase\Models\Service;
use Inertia\Inertia;
use Inertia\Response;

class HomeController
{
    public function index(): Response
    {
        return Inertia::render('Home', [
            'services' => Service::query()->ordered()->get(['id', 'slug', 'title', 'summary', 'icon', 'image', 'image_credit']),
            'chantiers' => Chantier::query()->latest()->take(3)->get(['id', 'title', 'cover_image']),
            'gains' => config('showcase.gains'),
            'methode' => config('showcase.methode'),
            'illustrations' => config('showcase.illustrations'),
            'certifications' => Certification::query()->ordered()->get(['id', 'name', 'logo', 'issuing_body']),
        ]);
    }
}
