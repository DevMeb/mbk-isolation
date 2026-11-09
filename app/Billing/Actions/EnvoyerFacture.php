<?php

namespace App\Billing\Actions;

use App\Billing\Mail\FactureMail;
use App\Billing\Models\Facture;
use Illuminate\Support\Facades\Mail;

/** Envoie la facture (ou l'avoir) par mail avec le PDF conservé à l'émission, copie à MBK. */
class EnvoyerFacture
{
    public function handle(Facture $facture, string $destinataire): void
    {
        Mail::to($destinataire)->queue(new FactureMail($facture));

        $facture->update(['envoye_le' => now()]);
    }
}
