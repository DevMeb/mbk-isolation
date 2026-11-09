<?php

namespace App\Billing;

use App\Billing\Models\Devis;
use Barryvdh\DomPDF\Facade\Pdf as DomPdf;

/** Génération des documents PDF (devis, factures) à partir des gabarits resources/views/billing/pdf. */
final class Pdf
{
    public static function devis(Devis $devis): string
    {
        $devis->loadMissing('client', 'lignes');

        return self::rendre('billing.pdf.devis', ['devis' => $devis]);
    }

    /** @param array<string, mixed> $donnees */
    private static function rendre(string $vue, array $donnees): string
    {
        // Sous-ensemble de police : seuls les caractères utilisés sont embarqués (PDF léger)
        return DomPdf::loadView($vue, $donnees)->setPaper('a4')->setOption('isFontSubsettingEnabled', true)->output();
    }
}
