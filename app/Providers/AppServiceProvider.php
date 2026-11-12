<?php

namespace App\Providers;

use App\Seo\ServiceSsr;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Rendu serveur (SSR) des pages publiques, avec repli sur le rendu navigateur
        ServiceSsr::configurer();
    }
}
