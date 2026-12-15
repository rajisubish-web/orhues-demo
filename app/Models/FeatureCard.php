<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FeatureCard extends Model
{
    protected $fillable = [
        'section', 'slug', 'icon', 'eyebrow', 'title', 'description', 'body',
        'quote_text', 'purity_note', 'ritual_steps',
        'image_url', 'image_path', 'link_url', 'link_label', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'ritual_steps' => 'array',
    ];

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeSection(Builder $q, string $section): Builder
    {
        return $q->where('section', $section);
    }

    /**
     * Cards seeded without a destination carry the placeholder "#", which is
     * truthy — so `@if($card->link_url)` guards passed and the views rendered
     * buttons that go nowhere. Treat a placeholder as no link at all.
     */
    public function getLinkUrlAttribute(?string $value): ?string
    {
        $value = trim((string) $value);

        return ($value === '' || $value === '#') ? null : $value;
    }

    /**
     * The card's image, wherever it lives.
     *
     * An uploaded file wins; otherwise the legacy image_url, which on live rows
     * is a root-relative path to an asset bundled in the repo (/assets/images/…)
     * rather than anything on the public disk.
     *
     * Deliberately a new accessor rather than a redefinition of image_url:
     * OptimizeImages matches that column against #/assets/images/…# to rewrite it
     * to .webp, and would start mangling storage paths if they appeared in it.
     */
    public function getImageSrcAttribute(): ?string
    {
        if (filled($this->image_path)) {
            return Storage::disk('public')->url($this->image_path);
        }

        // No accessor on image_url, so this is the raw column.
        $url = trim((string) ($this->image_url ?? ''));

        if ($url === '' || $url === '#') {
            return null;
        }

        // Absolute, or already root-relative — leave both alone. Migration
        // 2026_09_14_000002 stripped the baked-in host out of these on purpose,
        // so running them back through asset() would undo that and break every
        // card image again the moment APP_URL is wrong.
        if (Str::startsWith($url, ['http://', 'https://', '//', '/'])) {
            return $url;
        }

        return asset($url);
    }
}
