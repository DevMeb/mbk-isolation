<?php

namespace App\Billing;

/**
 * Régimes de TVA de MBK (clients professionnels, chantiers en France).
 * Taux en points de base : 2000 = 20 %.
 */
enum RegimeTva: string
{
    case Taux20 = 'taux_20';
    case Taux10 = 'taux_10';
    case Autoliquidation = 'autoliquidation';

    public function taux(): int
    {
        return match ($this) {
            self::Taux20 => 2000,
            self::Taux10 => 1000,
            self::Autoliquidation => 0,
        };
    }

    public function libelle(): string
    {
        return match ($this) {
            self::Taux20 => 'TVA 20 %',
            self::Taux10 => 'TVA 10 %',
            self::Autoliquidation => 'Autoliquidation',
        };
    }

    /** Mention légale à porter sur le document, le cas échéant. */
    public function mention(): ?string
    {
        return $this === self::Autoliquidation
            ? 'Autoliquidation — TVA due par le preneur, article 283-2 nonies du CGI'
            : null;
    }
}
