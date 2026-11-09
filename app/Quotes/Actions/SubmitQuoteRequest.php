<?php

namespace App\Quotes\Actions;

use App\Quotes\Mail\NewQuoteRequestMail;
use App\Quotes\Models\QuoteRequest;
use App\Showcase\Models\Service;
use Illuminate\Support\Facades\Mail;

class SubmitQuoteRequest
{
    public function execute(array $data): void
    {
        $serviceTitle = Service::query()->whereKey($data['service_id'])->value('title');

        // Enregistrée pour l'espace de gestion (transformable en brouillon de devis), puis signalée par mail
        QuoteRequest::create($data + ['service_title' => $serviceTitle]);

        Mail::to(config('mail.quote_recipient'))->queue(new NewQuoteRequestMail($data, $serviceTitle));
    }
}
