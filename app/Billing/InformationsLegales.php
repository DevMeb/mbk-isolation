<?php

namespace App\Billing;

use Illuminate\Validation\ValidationException;

/** Informations de KM obligatoires sur une facture (config/company.php, variables COMPANY_*). */
final class InformationsLegales
{
    public const OBLIGATOIRES = ['name', 'legal_form', 'address', 'siret', 'vat'];

    /** @return list<string> */
    public static function manquantes(): array
    {
        return array_values(array_filter(self::OBLIGATOIRES, fn (string $cle) => blank(config("company.$cle"))));
    }

    public static function exigerPourFacturer(): void
    {
        $manquantes = self::manquantes();
        if ($manquantes !== []) {
            throw ValidationException::withMessages([
                'facture' => 'Informations légales de KM incomplètes : '.implode(', ', $manquantes).' (variables COMPANY_* du .env).',
            ]);
        }
    }
}
