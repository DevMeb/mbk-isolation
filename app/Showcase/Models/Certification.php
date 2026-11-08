<?php

namespace App\Showcase\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'name', 'issuing_body', 'logo', 'order'];

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order');
    }
}
