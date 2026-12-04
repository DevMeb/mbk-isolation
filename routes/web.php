<?php

use App\Legal\Http\Controllers\LegalController;
use App\Quotes\Http\Controllers\QuoteController;
use App\Seo\Http\Controllers\SitemapController;
use App\Showcase\Http\Controllers\CertificationController;
use App\Showcase\Http\Controllers\HomeController;
use App\Showcase\Http\Controllers\PortfolioController;
use App\Showcase\Http\Controllers\ServiceController;
use App\Showcase\Http\Controllers\SignatureController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::permanentRedirect('/services/protection-incendie', '/services/tuyauterie');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/realisations', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/certifications', [CertificationController::class, 'index'])->name('certifications.index');
Route::get('/signature', SignatureController::class)->name('signature');
Route::get('/devis', [QuoteController::class, 'create'])->name('quotes.create');
Route::post('/devis', [QuoteController::class, 'store'])->middleware('throttle:5,1')->name('quotes.store');
Route::get('/mentions-legales', [LegalController::class, 'mentions'])->name('legal.mentions');
Route::get('/confidentialite', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
