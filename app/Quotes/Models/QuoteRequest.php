<?php

namespace App\Quotes\Models;

use App\Billing\Models\Devis;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Demande de devis reçue par le site. Conservée 12 mois puis purgée (model:prune quotidien). */
class QuoteRequest extends Model
{
    use Prunable;

    /** Durée de conservation annoncée dans la politique de confidentialité. */
    public const CONSERVATION_MOIS = 12;

    protected $fillable = ['name', 'company', 'email', 'phone', 'client_type', 'service_id', 'service_title', 'location', 'message', 'devis_id'];

    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<', now()->subMonths(self::CONSERVATION_MOIS));
    }

    public function devis(): BelongsTo
    {
        return $this->belongsTo(Devis::class);
    }
}
