<?php

namespace App\Quotes;

enum ClientType: string
{
    case Particulier = 'particulier';
    case Professionnel = 'professionnel';
    case Industriel = 'industriel';
    case Collectivite = 'collectivite';

    public function label(): string
    {
        return match ($this) {
            self::Particulier => 'Particulier',
            self::Professionnel => 'Professionnel du BTP',
            self::Industriel => 'Industriel / tertiaire',
            self::Collectivite => 'Collectivité',
        };
    }

    public static function labelFor(?string $value): string
    {
        return self::tryFrom((string) $value)?->label() ?? (string) $value;
    }
}
