<?php

namespace App\Billing\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Prestation pré-définie, ajoutée en un geste à un devis (texte standard et prix habituel).
 */
class CatalogueItem extends Model
{
    protected $table = 'billing_catalogue_items';

    protected $fillable = ['designation', 'description', 'unite', 'prix_unitaire_centimes', 'ordre', 'actif'];

    protected function casts(): array
    {
        return ['prix_unitaire_centimes' => 'integer', 'ordre' => 'integer', 'actif' => 'boolean'];
    }

    public function scopeOrdonnes(Builder $query): Builder
    {
        return $query->orderBy('ordre')->orderBy('designation');
    }
}
