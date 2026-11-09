<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * La carte de la zone d'intervention couvre exactement les 8 départements d'Île-de-France.
 */
class IleDeFranceMapTest extends TestCase
{
    public function test_map_covers_the_eight_departments_of_ile_de_france(): void
    {
        $carte = json_decode(file_get_contents(dirname(__DIR__, 2).'/resources/js/data/ile-de-france.json'), true);

        $this->assertSame(['75', '77', '78', '91', '92', '93', '94', '95'], array_column($carte['departements'], 'code'));
        foreach ($carte['departements'] as $departement) {
            $this->assertStringStartsWith('M', $departement['d']);
        }
        $this->assertCount(2, $carte['paris']);
    }
}
