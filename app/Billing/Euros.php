<?php

namespace App\Billing;

/**
 * Conversion des montants saisis (« 13,00 », « 1 234,5 », « 13.5 ») en centimes, sans flottants.
 */
final class Euros
{
    public static function enCentimes(?string $saisie): ?int
    {
        if ($saisie === null || trim($saisie) === '') {
            return null;
        }
        $normalise = str_replace([' ', "\u{00A0}", "\u{202F}", '€', ','], ['', '', '', '', '.'], trim($saisie));
        if (! preg_match('/^\d+(\.\d{1,2})?$/', $normalise)) {
            return null;
        }
        [$entier, $decimales] = array_pad(explode('.', $normalise), 2, '0');

        return (int) $entier * 100 + (int) str_pad($decimales, 2, '0');
    }
}
