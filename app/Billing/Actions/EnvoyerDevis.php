<?php

namespace App\Billing\Actions;

use App\Billing\Mail\DevisMail;
use App\Billing\Models\Devis;
use App\Billing\StatutDevis;
use Illuminate\Support\Facades\Mail;

/** Envoie le devis par mail (PDF joint, copie à MBK). Un brouillon passe en « envoyé ». */
class EnvoyerDevis
{
    public function handle(Devis $devis, string $destinataire): void
    {
        if (! in_array($devis->statut, [StatutDevis::Brouillon, StatutDevis::Envoye], true)) {
            throw new \LogicException('Ce devis ne peut plus être envoyé.');
        }

        Mail::to($destinataire)->queue(new DevisMail($devis));

        $devis->update(['statut' => StatutDevis::Envoye, 'envoye_le' => now()]);
    }
}
