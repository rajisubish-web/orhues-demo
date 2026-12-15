<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ClassFormat extends Model
{
    protected $fillable = [
        'key', 'title', 'icon', 'duration_label', 'time_label', 'summary',
        'price', 'price_note', 'cta_label', 'image_path', 'sort_order',
        'is_dated', 'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sort_order' => 'integer',
        'is_dated' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    /**
     * Formats that run as dated batches, which the booking list is built from.
     */
    public function scopeDated(Builder $q): Builder
    {
        return $q->where('is_dated', true);
    }

    /**
     * Formats taking enquiries all year rather than filling a dated batch —
     * the Internship. Rendered as its own tile under the batch list.
     */
    public function scopeUndated(Builder $q): Builder
    {
        return $q->where('is_dated', false);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }

    /** "₹10,000" */
    public function getFormattedPriceAttribute(): string
    {
        return '₹'.number_format((float) $this->price, 0);
    }
}
