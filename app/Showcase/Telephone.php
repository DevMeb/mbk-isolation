<?php

namespace App\Showcase;

/** Numéros de téléphone : affichage français par paires et lien « tel: » international. */
final class Telephone
{
    /** « 0750258791 », « 07.50.25.87.91 », « +33 7 50 25 87 91 » → « 07 50 25 87 91 » ; numéro étranger inchangé. */
    public static function afficher(?string $saisi): ?string
    {
        if ($saisi === null || trim($saisi) === '') {
            return null;
        }
        $national = self::national($saisi);

        return $national === null ? trim($saisi) : trim(chunk_split($national, 2, ' '));
    }

    /** « 07 50 25 87 91 » → « tel:+33750258791 » ; numéro étranger : ses chiffres, avec son « + ». */
    public static function lien(string $saisi): string
    {
        $national = self::national($saisi);
        if ($national !== null) {
            return 'tel:+33'.substr($national, 1);
        }

        return 'tel:'.(str_starts_with(trim($saisi), '+') ? '+' : '').preg_replace('/\D/', '', $saisi);
    }

    /** Numéro français à 10 chiffres commençant par 0, ou null. */
    private static function national(string $saisi): ?string
    {
        $texte = trim($saisi);
        $chiffres = preg_replace('/\D/', '', $texte);
        if (str_starts_with($texte, '+')) {
            return str_starts_with($texte, '+33') && strlen($chiffres) === 11 ? '0'.substr($chiffres, 2) : null;
        }

        return strlen($chiffres) === 10 && $chiffres[0] === '0' ? $chiffres : null;
    }
}
