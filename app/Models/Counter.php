<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    protected $fillable = ['section', 'label', 'value', 'suffix', 'pad', 'sort_order'];

    protected $casts = [
        'pad' => 'integer',
        'sort_order' => 'integer',
    ];

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    public function scopeHeroRow(Builder $q): Builder
    {
        return $q->where('section', 'hero_row');
    }

    public function scopeMediaRow(Builder $q): Builder
    {
        return $q->where('section', 'media_row');
    }

    public function scopeTrustRow(Builder $q): Builder
    {
        return $q->where('section', 'trust_row');
    }
}
