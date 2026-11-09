<?php

use App\Admin\Http\Controllers\DashboardController;
use App\Auth\Http\Controllers\LoginController;
use App\Billing\Http\Controllers\AvoirController;
use App\Billing\Http\Controllers\CatalogueItemController;
use App\Billing\Http\Controllers\ClientController;
use App\Billing\Http\Controllers\DemandeController;
use App\Billing\Http\Controllers\DevisController;
use App\Billing\Http\Controllers\DevisDocumentController;
use App\Billing\Http\Controllers\DevisStatutController;
use App\Billing\Http\Controllers\DupliquerDevisController;
use App\Billing\Http\Controllers\FactureAcompteController;
use App\Billing\Http\Controllers\FactureController;
use App\Billing\Http\Controllers\FactureFinaleController;
use App\Billing\Http\Controllers\FactureSuiviController;
use Illuminate\Support\Facades\Route;

// Chargé par App\Admin\AdminServiceProvider (groupe « web »). Pas d'inscription publique.
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('demandes', [DemandeController::class, 'index'])->name('demandes.index');
    Route::post('demandes/{demande}/devis', [DemandeController::class, 'devis'])->name('demandes.devis');
    Route::resource('clients', ClientController::class)->except(['show', 'destroy']);
    Route::resource('catalogue', CatalogueItemController::class)->except(['show', 'destroy']);
    Route::resource('devis', DevisController::class)->except(['destroy'])->parameters(['devis' => 'devis']);
    Route::patch('devis/{devis}/statut', DevisStatutController::class)->name('devis.statut');
    Route::post('devis/{devis}/dupliquer', DupliquerDevisController::class)->name('devis.dupliquer');
    Route::get('devis/{devis}/pdf', [DevisDocumentController::class, 'pdf'])->name('devis.pdf');
    Route::post('devis/{devis}/envoyer', [DevisDocumentController::class, 'envoyer'])->name('devis.envoyer');
    Route::post('devis/{devis}/acompte', FactureAcompteController::class)->name('devis.acompte');
    Route::post('devis/{devis}/finale', FactureFinaleController::class)->name('devis.finale');
    Route::get('factures', [FactureController::class, 'index'])->name('factures.index');
    Route::get('factures/{facture}', [FactureController::class, 'show'])->name('factures.show');
    Route::get('factures/{facture}/pdf', [FactureController::class, 'pdf'])->name('factures.pdf');
    Route::post('factures/{facture}/avoir', AvoirController::class)->name('factures.avoir');
    Route::post('factures/{facture}/envoyer', [FactureSuiviController::class, 'envoyer'])->name('factures.envoyer');
    Route::post('factures/{facture}/paiement', [FactureSuiviController::class, 'paiement'])->name('factures.paiement');
});
