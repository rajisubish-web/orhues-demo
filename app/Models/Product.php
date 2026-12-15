<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = [
        'product_category_id', 'name', 'slug', 'short_description', 'description', 'how_to_use',
        'price', 'currency', 'weight', 'image_path', 'gallery', 'rating', 'review_count',
        'stock', 'badge', 'is_best_seller', 'is_latest', 'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'gallery' => 'array',
        'rating' => 'decimal:1',
        'is_best_seller' => 'boolean',
        'is_latest' => 'boolean',
        'is_featured' => 'boolean',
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

    public function scopeFeatured(Builder $q): Builder
    {
        return $q->where('is_featured', true);
    }

    /**
     * The home collection and the footer's Shop column: active products with the
     * featured ones first, so a short featured list is topped up rather than gappy.
     */
    public function scopeShowcase(Builder $q): Builder
    {
        return $q->active()->orderByDesc('is_featured')->ordered();
    }

    /**
     * The corner tags switched on in admin, in display order.
     *
     * @return array<int, string>
     */
    public function getTagsAttribute(): array
    {
        return array_keys(array_filter([
            'Best Seller' => $this->is_best_seller,
            'Latest' => $this->is_latest,
        ]));
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path
            ? Storage::disk('public')->url($this->image_path)
            : null;
    }

    /**
     * The product page gallery: the main photo first, then up to two extras.
     *
     * @return array<int, string>
     */
    public function getGalleryUrlsAttribute(): array
    {
        $disk = Storage::disk('public');

        return collect([$this->image_path])
            ->merge($this->gallery ?? [])
            ->filter(fn ($path) => is_string($path) && $path !== '')
            ->unique()
            ->take(3)
            ->map(fn (string $path) => $disk->url($path))
            ->values()
            ->all();
    }

    /**
     * "How to use" steps, one per non-empty line.
     *
     * @return array<int, string>
     */
    public function getHowToUseStepsAttribute(): array
    {
        return collect(preg_split('/\R/', (string) $this->how_to_use))
            ->map(fn ($line) => trim(preg_replace('/^\s*(\d+[.)]|[-*•])\s*/u', '', $line)))
            ->filter()
            ->values()
            ->all();
    }

    public function getFormattedPriceAttribute(): string
    {
        $symbol = match ($this->currency) {
            'INR' => '₹',
            'USD' => '$',
            'EUR' => '€',
            default => $this->currency . ' ',
        };

        $price = (float) $this->price;

        // Rupee prices read as whole numbers (₹1,499) unless they carry paise.
        $decimals = $this->currency === 'INR' && fmod($price, 1.0) === 0.0 ? 0 : 2;

        return $symbol . number_format($price, $decimals);
    }
}
