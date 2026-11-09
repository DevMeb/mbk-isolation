<?php

namespace Tests\Unit\Billing;

use App\Billing\Montants;
use App\Billing\RegimeTva;
use PHPUnit\Framework\TestCase;

class MontantsTest extends TestCase
{
    public function test_ligne_rounds_half_up_to_the_cent(): void
    {
        $this->assertSame(546000, Montants::ligne('420', 1300));
        $this->assertSame(16055, Montants::ligne('12.35', 1300));
        $this->assertSame(1, Montants::ligne('0.005', 100));
        $this->assertSame(0, Montants::ligne('0.004', 100));
    }

    public function test_totaux_by_tax_regime(): void
    {
        $this->assertSame(['ht' => 786000, 'tva' => 0, 'ttc' => 786000], Montants::totaux([546000, 240000], RegimeTva::Autoliquidation));
        $this->assertSame(20000, Montants::totaux([100000], RegimeTva::Taux20)['tva']);
        $this->assertSame(3333, Montants::totaux([33333], RegimeTva::Taux10)['tva']);
        $this->assertSame(['ht' => 786000, 'tva' => 157200, 'ttc' => 943200], Montants::totaux([546000, 240000], RegimeTva::Taux20));
    }

    public function test_negative_lines_for_credit_notes(): void
    {
        $this->assertSame(-546000, Montants::ligne('-420', 1300));
        $this->assertSame(['ht' => -100000, 'tva' => -20000, 'ttc' => -120000], Montants::totaux([-100000], RegimeTva::Taux20));
    }

    public function test_regime_rates_and_mention(): void
    {
        $this->assertSame(2000, RegimeTva::Taux20->taux());
        $this->assertSame(1000, RegimeTva::Taux10->taux());
        $this->assertSame(0, RegimeTva::Autoliquidation->taux());
        $this->assertSame('Autoliquidation — TVA due par le preneur, article 283-2 nonies du CGI', RegimeTva::Autoliquidation->mention());
        $this->assertNull(RegimeTva::Taux20->mention());
        $this->assertSame('TVA 20 %', RegimeTva::Taux20->libelle());
    }

    public function test_pourcentage(): void
    {
        $this->assertSame(235800, Montants::pourcentage(786000, 3000));
        $this->assertSame(47160, Montants::pourcentage(943200, 500));
        $this->assertSame(1, Montants::pourcentage(10, 500));
    }
}
