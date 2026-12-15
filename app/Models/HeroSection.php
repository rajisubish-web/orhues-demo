<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HeroSection extends Model
{
    protected $fillable = [
        'page_slug',
        'eyebrow',
        'headline',
        'subheadline',
        'cta_primary_label',
        'cta_primary_url',
        'cta_secondary_label',
        'cta_secondary_url',
        'background_image_path',
        'background_image_alt',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function forPage(string $slug): ?self
    {
        return static::where('page_slug', $slug)->where('is_active', true)->first();
    }

    public function getBackgroundImageUrlAttribute(): ?string
    {
        return $this->background_image_path
            ? Storage::disk('public')->url($this->background_image_path)
            : null;
    }
}
