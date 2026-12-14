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
        $demande = QuoteRequest::create($data + ['service_title' => $serviceTitle]);

        // L'heure de la demande, pas celle de l'envoi (la file peut réessayer pendant plusieurs minutes)
        Mail::to(config('mail.quote_recipient'))->queue(new NewQuoteRequestMail($data, $serviceTitle, $demande->created_at));
    }
}
