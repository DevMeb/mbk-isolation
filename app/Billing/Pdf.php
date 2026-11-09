<?php

namespace App\Billing;

use App\Billing\Models\Devis;
use App\Billing\Models\Facture;
use Barryvdh\DomPDF\Facade\Pdf as DomPdf;

/** Génération des documents PDF (devis, factures) à partir des gabarits resources/views/billing/pdf. */
final class Pdf
{
    public static function devis(Devis $devis): string
    {
        $devis->loadMissing('client', 'lignes');

        return self::rendre('billing.pdf.devis', ['devis' => $devis]);
    }

    public static function facture(Facture $facture): string
    {
        $facture->loadMissing('client', 'lignes', 'devis', 'origine');

        return self::rendre('billing.pdf.facture', ['facture' => $facture]);
    }

    /** @param array<string, mixed> $donnees */
    private static function rendre(string $vue, array $donnees): string
    {
        // Sous-ensemble de police : seuls les caractères utilisés sont embarqués (PDF léger)
        return DomPdf::loadView($vue, $donnees)->setPaper('a4')->setOption('isFontSubsettingEnabled', true)->output();
    }
}
