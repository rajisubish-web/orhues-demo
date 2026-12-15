<?php

namespace App\Support;

use App\Models\BlogPost;
use App\Models\FeatureCard;
use App\Models\Product;
use DateTimeInterface;
use Illuminate\Support\Facades\Cache;

/**
 * The public pages cache their whole CMS payload (see HomeController).
 *
 * This is the one place that knows which keys those are, so both the model
 * event listeners in AppServiceProvider and the admin page editors can clear
 * them without duplicating the list.
 */
class PageCache
{
    /**
     * How long a page payload may live without anyone busting it.
     *
     * Edits appear immediately via flush(); this is only a safety net, so that a
     * missed invalidation self-heals within a day rather than persisting forever
     * on the file cache.
     */
    public static function ttl(): DateTimeInterface
    {
        return now()->addDay();
    }

    /**
     * The layout chrome every page shares, cached by ViewServiceProvider.
     *
     * These used to be split across two overlapping lists — two of them here and
     * five in FooterLink::booted() — so whether a change showed depended on which
     * model happened to save. One list, and everything that touches navigation
     * calls it.
     *
     * @return array<int, string>
     */
    public static function layoutKeys(): array
    {
        return [
            'layout.social_links',
            'layout.header_links',
            'layout.footer_offerings',
            'layout.footer_quick_links',
            'layout.footer_legal_links',
            // The footer's Shop column lists products, so it goes with them.
            'layout.footer_products',
            // The header booking popup lists the formats and upcoming batches.
            'layout.class_booking',
        ];
    }

    /** @return array<int, string> */
    public static function keys(): array
    {
        $keys = [
            'page.home', 'page.heritage', 'page.gallery', 'page.masterclass',
            'page.shop', 'page.testimonials', 'page.team', 'page.benefits',
            'page.services', 'page.infrastructure', 'page.technology', 'page.press',
            ...static::layoutKeys(),
        ];

        // Benefit detail pages are cached per slug.
        foreach (FeatureCard::query()->where('section', 'home_benefits')->pluck('slug') as $slug) {
            $keys[] = "page.benefit.{$slug}";
        }

        // As are journal posts.
        foreach (BlogPost::query()->pluck('slug') as $slug) {
            $keys[] = "page.blog.{$slug}";
        }

        // And product pages.
        foreach (Product::query()->pluck('slug') as $slug) {
            $keys[] = "page.product.{$slug}";
        }

        return $keys;
    }

    public static function flush(): void
    {
        foreach (static::keys() as $key) {
            Cache::forget($key);
        }
    }
}
