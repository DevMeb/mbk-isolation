<?php

namespace App\Billing;

use Illuminate\Support\Facades\DB;

/**
 * Numéros légaux, continus et sans doublon : D-AAAA-NNN (devis), F-AAAA-NNN (factures et avoirs).
 * À appeler DANS la transaction qui enregistre le document : si elle est annulée,
 * le numéro n'est pas consommé. La ligne de séquence est verrouillée (lockForUpdate).
 */
final class Numerotation
{
    private const PREFIXES = ['devis' => 'D', 'facture' => 'F'];

    public static function suivant(string $cle, int $annee): string
    {
        if (! isset(self::PREFIXES[$cle])) {
            throw new \InvalidArgumentException("Séquence inconnue : {$cle}");
        }

        // Le numéro de départ configuré ne vaut que pour la toute première facture (reprise d'une
        // numérotation existante) ; les années suivantes repartent de 1.
        $premiereFacture = $cle === 'facture' && ! DB::table('billing_sequences')->where('cle', 'facture')->exists();
        $depart = $premiereFacture ? max(1, (int) config('billing.invoice_start')) : 1;

        // Verrou exclusif d'abord : un insertOrIgnore systématique poserait un verrou partagé sur la
        // ligne existante, et deux émissions simultanées s'interbloqueraient (MySQL, erreur 1213).
        $requete = fn () => DB::table('billing_sequences')->where('cle', $cle)->where('annee', $annee)->lockForUpdate()->first();
        $sequence = $requete();
        if ($sequence === null) {
            DB::table('billing_sequences')->insertOrIgnore([
                'cle' => $cle, 'annee' => $annee, 'dernier_numero' => $depart - 1,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $sequence = $requete();
        }
        $numero = $sequence->dernier_numero + 1;

        DB::table('billing_sequences')->where('id', $sequence->id)->update(['dernier_numero' => $numero, 'updated_at' => now()]);

        return sprintf('%s-%d-%03d', self::PREFIXES[$cle], $annee, $numero);
    }
}
