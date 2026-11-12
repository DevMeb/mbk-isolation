<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Seo\Http\Middleware\MetaDePage;
use App\Seo\Pages;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // L'app n'est joignable que via le reverse proxy Nginx du réseau Docker : on lui fait confiance.
        $middleware->trustProxies(at: '*');

        $middleware->web(append: [
            HandleInertiaRequests::class,
            MetaDePage::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->respond(function (Response $response, Throwable $exception, Request $request) {
            if ($request->expectsJson()) {
                return $response;
            }

            $status = $response->getStatusCode();

            // Page d'erreur : meta du site, pas celles de la page demandée
            if ($status === 404 || ($status >= 500 && ! config('app.debug'))) {
                MetaDePage::partager(Pages::parDefaut($request));
            }

            if ($status === 404) {
                return Inertia::render('Errors/NotFound')->toResponse($request)->setStatusCode(404);
            }

            if ($status >= 500 && ! config('app.debug')) {
                return Inertia::render('Errors/ServerError')->toResponse($request)->setStatusCode($status);
            }

            return $response;
        });
    })->create();
