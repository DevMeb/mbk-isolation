<?php

namespace App\Billing\Models;

use Illuminate\Database\Eloquent\Model;

class FactureLigne extends Model
{
    protected $table = 'billing_factures_lignes';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['quantite' => 'decimal:2', 'prix_unitaire_centimes' => 'integer', 'total_ht_centimes' => 'integer', 'ordre' => 'integer'];
    }

    /** Ligne d'une facture émise : ni modifiable ni supprimable, comme la facture. */
    protected static function booted(): void
    {
        static::updating(fn () => throw new \LogicException('Une ligne de facture émise ne peut pas être modifiée : émettez un avoir.'));
        static::deleting(fn () => throw new \LogicException('Une ligne de facture émise ne peut pas être supprimée : émettez un avoir.'));
    }
}
