<?php

namespace App\Seo\Http\Middleware;

use App\Seo\Pages;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/** Partage les meta de la page au Blade (rendu serveur) et à Vue (prop `meta`), depuis App\Seo\Pages. */
class MetaDePage
{
    public function handle(Request $request, Closure $next): Response
    {
        self::partager(Pages::meta($request));

        return $next($request);
    }

    /** Aussi appelé par le gestionnaire d'exceptions : une page d'erreur ne garde pas les meta de la page demandée. */
    public static function partager(array $meta): void
    {
        View::share('meta', $meta);
        Inertia::share('meta', $meta);
    }
}
