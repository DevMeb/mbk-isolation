<?php

namespace App\Quotes\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewQuoteRequestMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 5;

    public array $backoff = [60, 300, 900];

    public function __construct(public array $data, public ?string $serviceTitle = null) {}

    public function build(): self
    {
        return $this->subject('Nouvelle demande de devis — '.config('company.name'))
            ->replyTo($this->data['email'], $this->data['name'])
            ->view('emails.quote-request');
    }
}
