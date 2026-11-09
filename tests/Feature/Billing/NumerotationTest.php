<?php

namespace Tests\Feature\Billing;

use App\Billing\Numerotation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NumerotationTest extends TestCase
{
    use RefreshDatabase;

    private function suivant(string $cle, int $annee): string
    {
        return DB::transaction(fn () => Numerotation::suivant($cle, $annee));
    }

    public function test_quotes_are_numbered_per_year(): void
    {
        $this->assertSame('D-2026-001', $this->suivant('devis', 2026));
        $this->assertSame('D-2026-002', $this->suivant('devis', 2026));
        $this->assertSame('D-2027-001', $this->suivant('devis', 2027));
        $this->assertSame('D-2026-003', $this->suivant('devis', 2026));
    }

    public function test_invoices_start_at_configured_number(): void
    {
        config(['billing.invoice_start' => 15]);

        $this->assertSame('F-2026-015', $this->suivant('facture', 2026));
        $this->assertSame('F-2026-016', $this->suivant('facture', 2026));
    }

    public function test_configured_start_applies_only_to_the_very_first_invoice(): void
    {
        config(['billing.invoice_start' => 15]);
        $this->suivant('facture', 2026);

        $this->assertSame('F-2027-001', $this->suivant('facture', 2027));
    }

    public function test_rolled_back_transaction_does_not_consume_a_number(): void
    {
        try {
            DB::transaction(function () {
                Numerotation::suivant('facture', 2026);
                throw new \RuntimeException('émission annulée');
            });
        } catch (\RuntimeException) {
        }

        $this->assertSame('F-2026-001', $this->suivant('facture', 2026));
    }

    public function test_many_calls_give_distinct_consecutive_numbers(): void
    {
        $numeros = [];
        for ($i = 0; $i < 50; $i++) {
            $numeros[] = $this->suivant('facture', 2026);
        }

        $this->assertCount(50, array_unique($numeros));
        $this->assertSame('F-2026-050', end($numeros));
    }
}
