<?php

namespace App\Quotes\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

class NewQuoteRequestMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 5;

    public array $backoff = [60, 300, 900];

    /** @param \DateTimeInterface|null $recueLe moment de la demande (par défaut : l'envoi du mail) */
    public function __construct(public array $data, public ?string $serviceTitle = null, public ?\DateTimeInterface $recueLe = null) {}

    public function build(): self
    {
        $moment = Carbon::instance($this->recueLe ?? now())->timezone('Europe/Paris');
        $recueA = $moment->format('d/m/Y').' à '.$moment->format('G \h i');

        return $this->subject('Nouvelle demande de devis — '.config('company.name'))
            ->replyTo($this->data['email'], $this->data['name'])
            ->view('emails.quote-request')
            ->text('emails.quote-request-text')
            ->with(['recueA' => $recueA]);
    }
}
