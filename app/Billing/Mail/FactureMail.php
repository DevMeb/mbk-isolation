<?php

namespace App\Billing\Mail;

use App\Billing\Models\Facture;
use App\Billing\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class FactureMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 5;

    public array $backoff = [60, 300, 900];

    public function __construct(public Facture $facture) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "{$this->facture->type->libelle()} {$this->facture->numero} — ".config('company.name'),
            cc: array_filter([config('company.email')]),
            replyTo: array_filter([config('company.email')]),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.facture', text: 'emails.facture-text', with: ['facture' => $this->facture]);
    }

    public function attachments(): array
    {
        $nom = "{$this->facture->numero}.pdf";

        // Le PDF conservé à l'émission est celui qui part : on n'envoie pas une version régénérée
        if ($this->facture->pdf_path && Storage::disk('local')->exists($this->facture->pdf_path)) {
            return [Attachment::fromStorageDisk('local', $this->facture->pdf_path)->as($nom)->withMime('application/pdf')];
        }

        return [Attachment::fromData(fn () => Pdf::facture($this->facture), $nom)->withMime('application/pdf')];
    }
}
