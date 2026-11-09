<?php

namespace App\Admin;

use App\Admin\Console\CheckAdminCommand;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Espace d'administration (devis, factures, clients) : routes et commandes.
 * Brique reprise du squelette DevMeb/laravel-socle.
 */
class AdminServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Route::middleware('web')->group(base_path('routes/admin.php'));

        if ($this->app->runningInConsole()) {
            $this->commands([CheckAdminCommand::class]);
        }
    }
}
