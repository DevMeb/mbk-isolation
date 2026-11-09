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
}
