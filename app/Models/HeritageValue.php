<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeritageValue extends Model
{
    protected $fillable = ['icon', 'title', 'description', 'sort_order'];

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
