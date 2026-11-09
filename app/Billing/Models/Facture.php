<?php

namespace App\Billing\Models;

use App\Billing\RegimeTva;
use App\Billing\StatutFacture;
use App\Billing\TypeFacture;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * Facture, facture d'acompte ou avoir ÉMIS. Obligation légale : une fois émise, elle n'est
 * ni modifiée ni supprimée (on corrige par un avoir). Seul le suivi évolue.
 */
class Facture extends Model
{
    public const CHAMPS_DE_SUIVI = ['envoye_le', 'paye_le', 'montant_encaisse_centimes', 'pdf_path', 'updated_at'];

    protected $table = 'billing_factures';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'type' => TypeFacture::class, 'regime_tva' => RegimeTva::class,
            'date_emission' => 'date', 'date_prestation' => 'date', 'echeance' => 'date',
            'envoye_le' => 'datetime', 'paye_le' => 'datetime',
            'total_ht_centimes' => 'integer', 'total_tva_centimes' => 'integer', 'total_ttc_centimes' => 'integer',
            'deductions_centimes' => 'integer', 'retenue_garantie_pourcentage' => 'integer', 'retenue_centimes' => 'integer',
            'net_a_payer_centimes' => 'integer', 'montant_encaisse_centimes' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (Facture $facture) {
            $interdits = array_diff(array_keys($facture->getDirty()), self::CHAMPS_DE_SUIVI);
            if ($interdits !== []) {
                throw new \LogicException('Une facture émise ne peut pas être modifiée ('.implode(', ', $interdits).') : émettez un avoir.');
            }
        });
        static::deleting(function () {
            throw new \LogicException('Une facture émise ne peut pas être supprimée : émettez un avoir.');
        });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function devis(): BelongsTo
    {
        return $this->belongsTo(Devis::class);
    }

    public function origine(): BelongsTo
    {
        return $this->belongsTo(self::class, 'facture_origine_id');
    }

    public function avoirs(): HasMany
    {
        return $this->hasMany(self::class, 'facture_origine_id');
    }

    /** Montant HT encore dû après les avoirs émis sur cette facture (centimes). */
    public function resteHtCentimes(): int
    {
        return $this->total_ht_centimes + $this->sommeAvoirs('total_ht_centimes');
    }

    /** Montant TTC encore dû après les avoirs émis sur cette facture (centimes). */
    public function resteTtcCentimes(): int
    {
        return $this->total_ttc_centimes + $this->sommeAvoirs('total_ttc_centimes');
    }

    /** Net à payer après avoirs, hors retenue de garantie, moins ce qui est déjà encaissé. */
    public function resteAEncaisserCentimes(): int
    {
        if ($this->type === TypeFacture::Avoir) {
            return 0;
        }

        return max(0, $this->netDuCentimes() - $this->montant_encaisse_centimes);
    }

    /** Retenue de garantie pas encore encaissée (les paiements soldent d'abord le net à payer). */
    public function retenueAEncaisserCentimes(): int
    {
        $surplus = max(0, $this->montant_encaisse_centimes - $this->netDuCentimes());

        return max(0, $this->retenue_centimes - $surplus);
    }

    public function statut(): StatutFacture
    {
        if ($this->type === TypeFacture::Avoir) {
            return $this->envoye_le ? StatutFacture::Envoyee : StatutFacture::AEnvoyer;
        }
        if ($this->netDuCentimes() <= 0 && $this->montant_encaisse_centimes === 0 && $this->sommeAvoirs('total_ttc_centimes') !== 0) {
            return StatutFacture::Annulee;
        }

        return match (true) {
            $this->resteAEncaisserCentimes() === 0 => StatutFacture::Payee,
            $this->envoye_le === null => StatutFacture::AEnvoyer,
            $this->echeance->lt(today()) => StatutFacture::EnRetard,
            default => StatutFacture::Envoyee,
        };
    }

    private function netDuCentimes(): int
    {
        return max(0, $this->net_a_payer_centimes + $this->sommeAvoirs('total_ttc_centimes'));
    }

    private function sommeAvoirs(string $colonne): int
    {
        return (int) ($this->relationLoaded('avoirs') ? $this->avoirs->sum($colonne) : $this->avoirs()->sum($colonne));
    }

    /**
     * Acomptes du même devis émis avant cette facture et non entièrement annulés par un avoir.
     *
     * @return Collection<int, Facture>
     */
    public function acomptesDeduits(): Collection
    {
        return self::query()->where('devis_id', $this->devis_id)->where('type', TypeFacture::Acompte)
            ->when($this->exists, fn ($q) => $q->where('id', '<', $this->id))
            ->orderBy('id')->get()->filter(fn (Facture $a) => $a->resteTtcCentimes() > 0)->values();
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(FactureLigne::class)->orderBy('ordre');
    }
}
