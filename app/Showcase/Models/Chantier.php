<?php

namespace App\Showcase\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chantier extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'title', 'service_id', 'sector', 'description', 'cover_image'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function scopeForSector(Builder $query, ?string $sector): Builder
    {
        return $sector ? $query->where('sector', $sector) : $query;
    }

    public function scopeForService(Builder $query, ?int $serviceId): Builder
    {
        return $serviceId ? $query->where('service_id', $serviceId) : $query;
    }
}
