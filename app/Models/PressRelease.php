<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * One piece of press coverage on /press-releases: either an external story
 * (link_url) or a video that plays in the page's lightbox (video_url).
 */
class PressRelease extends Model
{
    protected $fillable = [
        'publication', 'logo_path', 'title', 'excerpt', 'image_path',
        'published_on', 'link_url', 'video_url', 'link_label', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'published_on' => 'date',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    /** Hand-ordered first, then newest coverage first. */
    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderByDesc('published_on')->orderByDesc('id');
    }

    public function getIsVideoAttribute(): bool
    {
        return filled($this->video_url);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->resolveImage($this->logo_path);
    }

    /** The card image: an uploaded one, else the video's own thumbnail. */
    public function getThumbnailUrlAttribute(): ?string
    {
        if ($url = $this->resolveImage($this->image_path)) {
            return $url;
        }

        $id = $this->youtubeId();

        return $id ? "https://i.ytimg.com/vi/{$id}/hqdefault.jpg" : null;
    }

    /** A player URL the lightbox can put in an iframe, or null if the host isn't recognised. */
    public function getEmbedUrlAttribute(): ?string
    {
        if ($id = $this->youtubeId()) {
            return "https://www.youtube-nocookie.com/embed/{$id}";
        }

        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~', (string) $this->video_url, $m)) {
            return "https://player.vimeo.com/video/{$m[1]}";
        }

        return null;
    }

    private function youtubeId(): ?string
    {
        $pattern = '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~';

        return preg_match($pattern, (string) $this->video_url, $m) ? $m[1] : null;
    }

    /** Absolute URLs and bundled assets/ paths pass through; anything else is an upload. */
    private function resolveImage(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        if (Str::startsWith($path, ['assets/', '/assets/'])) {
            return asset(ltrim($path, '/'));
        }

        return Storage::disk('public')->url($path);
    }
}
