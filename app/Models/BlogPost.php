<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class BlogPost extends Model
{
    protected $fillable = [
        'blog_category_id', 'type', 'title', 'slug', 'excerpt', 'body',
        'seo_title', 'meta_description', 'og_image_path', 'cover_image_alt',
        'cover_image_path', 'author_name', 'is_featured', 'published_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function scopePublished(Builder $q): Builder
    {
        return $q->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /** Journal entries listed on /blog. */
    public function scopeBlog(Builder $q): Builder
    {
        return $q->where('type', 'blog');
    }

    /** Long-form guides listed on /articles. */
    public function scopeArticle(Builder $q): Builder
    {
        return $q->where('type', 'article');
    }

    public function isArticle(): bool
    {
        return $this->type === 'article';
    }

    public function scopeFeatured(Builder $q): Builder
    {
        return $q->where('is_featured', true);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function getCoverImageUrlAttribute(): ?string
    {
        return $this->cover_image_path
            ? Storage::disk('public')->url($this->cover_image_path)
            : null;
    }

    /** The share image: a dedicated one, else the cover. */
    public function getOgImageUrlAttribute(): ?string
    {
        if (filled($this->og_image_path)) {
            return Storage::disk('public')->url($this->og_image_path);
        }

        return $this->cover_image_url;
    }

    /** The browser-tab and search-result title. */
    public function getSeoTitleTextAttribute(): string
    {
        return filled($this->seo_title) ? $this->seo_title : (string) $this->title;
    }

    /** The meta description, falling back to the card summary. */
    public function getMetaDescriptionTextAttribute(): string
    {
        return filled($this->meta_description) ? $this->meta_description : (string) $this->excerpt;
    }
}
