<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Purge des demandes de devis de plus de 12 mois (App\Quotes\Models\QuoteRequest::prunable)
Schedule::command('model:prune')->daily();
