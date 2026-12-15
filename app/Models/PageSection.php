<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PageSection extends Model
{
    protected $fillable = [
        'page_slug',
        'section_key',
        'eyebrow',
        'heading',
        'subheading',
        'body',
        'image_path',
        'video_url',
        'body2',
        'cta_label',
        'cta_url',
        'sort_order',
    ];

    public static function forPage(string $slug)
    {
        return static::where('page_slug', $slug)->get()->keyBy('section_key');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path
            ? Storage::disk('public')->url($this->image_path)
            : null;
    }
}
