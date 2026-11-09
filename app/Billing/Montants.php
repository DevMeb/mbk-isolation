<?php

namespace App\Billing;

/**
 * Calcul des montants en centimes, sans flottants (bcmath).
 * Arrondi commercial au centime : la moitié s'arrondit en s'éloignant de zéro.
 */
final class Montants
{
    /** Total HT d'une ligne : quantité (décimale, ex. « 12.35 ») × prix unitaire en centimes. */
    public static function ligne(string $quantite, int $prixUnitaireCentimes): int
    {
        return self::arrondir(bcmul($quantite, (string) $prixUnitaireCentimes, 6));
    }

    /**
     * @param  list<int>  $lignesHtCentimes
     * @return array{ht: int, tva: int, ttc: int}
     */
    public static function totaux(array $lignesHtCentimes, RegimeTva $regime): array
    {
        $ht = array_sum($lignesHtCentimes);
        $tva = self::arrondir(bcdiv(bcmul((string) $ht, (string) $regime->taux(), 6), '10000', 6));

        return ['ht' => $ht, 'tva' => $tva, 'ttc' => $ht + $tva];
    }

    /** Pourcentage (en points de base, 3000 = 30 %) d'un montant en centimes. */
    public static function pourcentage(int $centimes, int $pointsDeBase): int
    {
        return self::arrondir(bcdiv(bcmul((string) $centimes, (string) $pointsDeBase, 6), '10000', 6));
    }

    private static function arrondir(string $valeur): int
    {
        $negatif = str_starts_with($valeur, '-');
        $absolu = ltrim($valeur, '-');

        $arrondi = (int) bcadd($absolu, '0.5', 0);

        return $negatif ? -$arrondi : $arrondi;
    }
}
