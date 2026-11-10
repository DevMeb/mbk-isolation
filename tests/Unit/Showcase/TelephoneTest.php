<?php

namespace Tests\Unit\Showcase;

use App\Showcase\Telephone;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class TelephoneTest extends TestCase
{
    public static function numeros(): array
    {
        return [
            'collé' => ['0750258791', '07 50 25 87 91'],
            'déjà espacé' => ['07 50 25 87 91', '07 50 25 87 91'],
            'points' => ['07.50.25.87.91', '07 50 25 87 91'],
            'international' => ['+33 7 50 25 87 91', '07 50 25 87 91'],
            'étranger inchangé' => ['+32 2 123 45 67', '+32 2 123 45 67'],
        ];
    }

    #[DataProvider('numeros')]
    public function test_french_numbers_are_shown_in_pairs(string $saisi, string $attendu): void
    {
        $this->assertSame($attendu, Telephone::afficher($saisi));
    }

    public function test_empty_number_stays_empty(): void
    {
        $this->assertNull(Telephone::afficher(null));
        $this->assertNull(Telephone::afficher(''));
    }

    public function test_link_uses_international_format(): void
    {
        $this->assertSame('tel:+33750258791', Telephone::lien('07 50 25 87 91'));
        $this->assertSame('tel:+3221234567', Telephone::lien('+32 2 123 45 67'));
    }
}
