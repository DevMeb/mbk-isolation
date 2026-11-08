<?php

namespace App\Quotes\Actions;

use App\Quotes\Mail\NewQuoteRequestMail;
use App\Showcase\Models\Service;
use Illuminate\Support\Facades\Mail;

class SubmitQuoteRequest
{
    public function execute(array $data): void
    {
        $serviceTitle = Service::query()->whereKey($data['service_id'])->value('title');

        Mail::to(config('mail.quote_recipient'))->queue(new NewQuoteRequestMail($data, $serviceTitle));
    }
}
