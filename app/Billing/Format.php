<?php

namespace App\Billing;

/** Mise en forme française des montants et quantités pour les PDF et les mails. */
final class Format
{
    public static function euros(int $centimes): string
    {
        return number_format($centimes / 100, 2, ',', ' ').' €';
    }

    public static function quantite(string|float $quantite): string
    {
        $texte = number_format((float) $quantite, 2, ',', ' ');

        return str_ends_with($texte, ',00') ? substr($texte, 0, -3) : $texte;
    }

    public static function pourcentage(int $pointsDeBase): string
    {
        return rtrim(rtrim(number_format($pointsDeBase / 100, 2, ',', ''), '0'), ',').' %';
    }
}
