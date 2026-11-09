<?php

namespace App\Billing\Models;

use Illuminate\Database\Eloquent\Model;

class DevisLigne extends Model
{
    protected $table = 'billing_devis_lignes';

    protected $fillable = ['devis_id', 'ordre', 'designation', 'description', 'quantite', 'unite', 'prix_unitaire_centimes', 'total_ht_centimes'];

    protected function casts(): array
    {
        return ['quantite' => 'decimal:2', 'prix_unitaire_centimes' => 'integer', 'total_ht_centimes' => 'integer', 'ordre' => 'integer'];
    }
}
