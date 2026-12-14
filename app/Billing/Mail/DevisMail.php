<?php

namespace App\Billing\Mail;

use App\Billing\Models\Devis;
use App\Billing\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DevisMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 5;

    public array $backoff = [60, 300, 900];

    public function __construct(public Devis $devis) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Devis {$this->devis->numero} — ".config('company.name'),
            cc: array_filter([config('company.email')]),
            replyTo: array_filter([config('company.email')]),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.devis', text: 'emails.devis-text', with: ['devis' => $this->devis]);
    }

    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => Pdf::devis($this->devis), "{$this->devis->numero}.pdf")->withMime('application/pdf'),
        ];
    }
}
