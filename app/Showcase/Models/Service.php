<?php

namespace App\Showcase\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'title', 'summary', 'description', 'icon', 'image', 'image_credit', 'order'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function chantiers()
    {
        return $this->hasMany(Chantier::class);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order');
    }
}
