<?php

use App\Admin\Http\Controllers\DashboardController;
use App\Auth\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

// Chargé par App\Admin\AdminServiceProvider (groupe « web »). Pas d'inscription publique.
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
});
