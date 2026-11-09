<?php

namespace App\Http\Middleware;

use App\Showcase\Models\Chantier;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'company' => [
                'email' => config('company.email'),
                'phone' => config('company.phone'),
                'area' => config('company.area'),
            ],
            // Le lien « Réalisations » n'apparaît que s'il existe de vrais chantiers à montrer
            'hasRealisations' => fn () => Chantier::query()->exists(),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
            ],
        ];
    }
}
