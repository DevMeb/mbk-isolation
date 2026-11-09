<?php

namespace App\Billing;

enum TypeFacture: string
{
    case Acompte = 'acompte';
    case Finale = 'finale';
    case Avoir = 'avoir';

    public function titre(): string
    {
        return match ($this) {
            self::Acompte => "FACTURE D'ACOMPTE",
            self::Finale => 'FACTURE',
            self::Avoir => 'AVOIR',
        };
    }

    public function libelle(): string
    {
        return match ($this) {
            self::Acompte => "Facture d'acompte",
            self::Finale => 'Facture finale',
            self::Avoir => 'Avoir',
        };
    }
}
