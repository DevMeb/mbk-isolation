<?php

use App\Showcase\Http\Controllers\CertificationController;
use App\Showcase\Http\Controllers\PortfolioController;
use App\Showcase\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
});

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/realisations', [PortfolioController::class, 'index'])->name('portfolio.index');

Route::get('/certifications', [CertificationController::class, 'index'])->name('certifications.index');
