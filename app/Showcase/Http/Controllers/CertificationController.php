<?php

namespace App\Showcase\Http\Controllers;

use App\Showcase\Models\Certification;
use Inertia\Inertia;
use Inertia\Response;

class CertificationController
{
    public function index(): Response
    {
        // Page vide = rien à montrer ni à référencer : 404 tant qu'aucune certification n'est confirmée
        abort_unless(Certification::query()->exists(), 404);

        return Inertia::render('Certifications/Index', [
            'certifications' => Certification::query()->ordered()->get(['id', 'name', 'issuing_body', 'logo']),
        ]);
    }
}
