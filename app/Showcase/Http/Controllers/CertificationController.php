<?php

namespace App\Showcase\Http\Controllers;

use App\Showcase\Models\Certification;
use Inertia\Inertia;
use Inertia\Response;

class CertificationController
{
    public function index(): Response
    {
        return Inertia::render('Certifications/Index', [
            'certifications' => Certification::query()->ordered()->get(['id', 'name', 'issuing_body', 'logo']),
        ]);
    }
}
