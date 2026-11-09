<?php

namespace App\Billing\Models;

use App\Billing\RegimeTva;
use App\Billing\StatutDevis;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Devis extends Model
{
    protected $table = 'billing_devis';

    protected $fillable = [
        'numero', 'client_id', 'chantier_adresse', 'chantier_code_postal', 'chantier_ville', 'date', 'valide_jusqu_au',
        'regime_tva', 'acompte_pourcentage', 'statut', 'notes_internes', 'total_ht_centimes', 'total_tva_centimes',
        'total_ttc_centimes', 'envoye_le', 'quote_request_id',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date', 'valide_jusqu_au' => 'date', 'envoye_le' => 'datetime',
            'regime_tva' => RegimeTva::class, 'statut' => StatutDevis::class,
            'acompte_pourcentage' => 'integer', 'total_ht_centimes' => 'integer',
            'total_tva_centimes' => 'integer', 'total_ttc_centimes' => 'integer',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function factures(): HasMany
    {
        return $this->hasMany(Facture::class)->orderBy('id');
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(DevisLigne::class)->orderBy('ordre');
    }

    public function estModifiable(): bool
    {
        return $this->statut === StatutDevis::Brouillon;
    }
}
