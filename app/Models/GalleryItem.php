<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GalleryItem extends Model
{
    protected $fillable = [
        'page_section', 'category', 'media_type',
        'image_path', 'video_url', 'thumbnail_path',
        'title', 'alt_text', 'caption',
        'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    // NOTE: do not name this scope "forPage" — that shadows Eloquent's native
    // Builder::forPage() used by paginate(), which silently breaks pagination.
    public function scopeForSection(Builder $q, string $section): Builder
    {
        return $q->where('page_section', $section);
    }

    public function scopeImages(Builder $q): Builder
    {
        return $q->where('media_type', 'image');
    }

    public function scopeVideos(Builder $q): Builder
    {
        return $q->where('media_type', 'video');
    }

    /**
     * Seeded video rows carry the placeholder "#", which is truthy — every
     * view that checked `@if($item->video_url)` therefore rendered an anchor
     * to nowhere, and with target="_blank" that opened a blank duplicate tab.
     * Treat a placeholder as no video at all.
     */
    public function getVideoUrlAttribute(?string $value): ?string
    {
        $value = trim((string) $value);

        return ($value === '' || $value === '#') ? null : $value;
    }

    /**
     * A URL a <video> element can play: an uploaded file on the public disk,
     * or a direct link as-is. (YouTube/Vimeo pages are not playable this way.)
     */
    public function getVideoSrcAttribute(): ?string
    {
        $value = $this->video_url;

        if (! $value) {
            return null;
        }

        return preg_match('~^(https?:)?//~', $value) ? $value : Storage::disk('public')->url($value);
    }

    /**
     * A player URL for the video lightbox's iframe when the row holds a pasted
     * YouTube or Vimeo link, or null when it is an uploaded file (which plays
     * inline through video_src instead). Same handling as PressRelease.
     */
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

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path
            ? Storage::disk('public')->url($this->image_path)
            : null;
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail_path
            ? Storage::disk('public')->url($this->thumbnail_path)
            : $this->getImageUrlAttribute();
    }
}
