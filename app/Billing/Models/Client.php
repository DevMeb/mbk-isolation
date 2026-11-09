<?php

namespace App\Billing\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Client facturé (professionnel). `sous_traitance` : donneur d'ordre en sous-traitance,
 * l'autoliquidation est alors proposée par défaut sur ses devis.
 */
class Client extends Model
{
    protected $table = 'billing_clients';

    protected $fillable = ['nom', 'adresse', 'code_postal', 'ville', 'siren', 'email', 'telephone', 'sous_traitance'];

    protected function casts(): array
    {
        return ['sous_traitance' => 'boolean'];
    }
}
