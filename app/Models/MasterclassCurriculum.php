<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MasterclassCurriculum extends Model
{
    protected $table = 'masterclass_curriculum';

    protected $fillable = ['module_number', 'title', 'description', 'duration_label', 'sort_order'];

    protected $casts = [
        'module_number' => 'integer',
        'sort_order' => 'integer',
    ];

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('module_number');
    }
}
