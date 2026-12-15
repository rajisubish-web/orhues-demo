<?php

namespace App\Models;

use App\Support\PageCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Route;

class FooterLink extends Model
{
    protected static function booted(): void
    {
        // PageCache owns the list, so a new layout cache key cannot be forgotten
        // in one model and overlooked in another. The page payloads go too: the
        // header and footer are rendered inside them.
        $flush = fn () => PageCache::flush();

        static::saved($flush);
        static::deleted($flush);
    }

    protected $fillable = [
        'parent_id',
        'group',
        'label',
        'url',
        'route_name',
        'icon',
        'sort_order',
        'is_active',
    ];

    public const GROUPS = [
        'header_primary' => 'Header — Primary nav',
        'footer_quick'   => 'Footer — Quick Links',
        'offerings'      => 'Footer — Our Offerings',
        'footer_legal'   => 'Footer — Legal bottom bar',
    ];

    /**
     * Dropdown items under a header link.
     *
     * These were a constant, FooterLink::CHILDREN, so the client could rename the
     * parent menus but not the items inside them. They are rows now (migration
     * 2026_10_18_000001), hung off the parent by parent_id.
     */
    public function childLinks(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->active()->ordered();
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function hasChildren(): bool
    {
        return $this->children() !== [];
    }

    /** @return array<int, array{label: string, url: string, current: bool}> */
    public function children(): array
    {
        return $this->childLinks
            // A route_name the client typos must not take the whole site down
            // with a RouteNotFoundException; the item just does not appear.
            ->filter(fn (self $child): bool => $child->route_name
                ? Route::has($child->route_name)
                : filled($child->url))
            ->map(fn (self $child): array => [
                'label' => $child->label,
                'url' => $child->resolved_url,
                'current' => $child->isCurrent(),
            ])
            ->values()
            ->all();
    }

    public function getResolvedUrlAttribute(): string
    {
        if ($this->route_name && \Illuminate\Support\Facades\Route::has($this->route_name)) {
            return route($this->route_name);
        }

        return $this->url ?: '#';
    }

    public function isCurrent(): bool
    {
        if ($this->hasChildren() && collect($this->children())->contains('current', true)) {
            return true;
        }

        if ($this->route_name) {
            // "blog" should stay highlighted on a post (blog.show) too.
            return request()->routeIs($this->route_name, $this->route_name.'.*');
        }

        if ($this->url) {
            return request()->is(ltrim(parse_url($this->url, PHP_URL_PATH) ?? '', '/'));
        }

        return false;
    }

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeGroup(Builder $query, string $group): Builder
    {
        return $query->where('group', $group);
    }

    /**
     * Parents only.
     *
     * Dropdown items share their parent's group, so without this every child
     * would also render as a top-level menu entry.
     */
    public function scopeTopLevel(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }
}
