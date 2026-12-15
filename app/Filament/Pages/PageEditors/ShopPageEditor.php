<?php

namespace App\Filament\Pages\PageEditors;

use App\Models\Product;
use App\Models\ProductCategory;

/** Mirrors resources/views/pages/shop.blade.php and HomeController::shop(). */
class ShopPageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationLabel = 'Shop';

    protected static ?string $title = 'Shop page';

    protected static ?int $navigationSort = 50;

    public static function pageSlug(): string
    {
        return 'shop';
    }

    protected static function publicRoute(): ?string
    {
        return 'shop';
    }

    protected function blocks(): array
    {
        return [
            $this->hero(
                'Hero image',
                description: 'The rounded photo at the top of the Shop. The title and paragraph on it come from "Shop title" below.',
                only: ['background_image_path', 'background_image_alt', 'is_active'],
            ),

            $this->section(
                'collection',
                'Shop title',
                ['heading', 'subheading' => 'Paragraph'],
                description: 'The heading and paragraph shown on the hero image.',
                placeholders: [
                    'heading' => 'Premium Saffron Collection',
                    'subheading' => 'Discover our carefully selected saffron products, crafted to deliver exceptional quality, aroma, and purity.',
                ],
            ),

            $this->cards(
                'shop_trust',
                'Trust icons',
                description: 'The reassurance row under the hero, also listed as "Assured quality" on each product page. '
                    .'If you remove all of these, the pages fall back to their built-in set of five.',
                hide: ['image_url', 'image_path', 'link_url', 'link_label', 'eyebrow'],
            ),

            $this->collection(
                ProductCategory::class,
                'categories',
                'Product categories',
                $this->productCategorySchema(),
                description: 'These become the filter buttons above the products (a category only shows once it has a product).',
                icon: 'heroicon-o-tag',
                mutate: $this->slugFrom('name'),
            ),

            $this->collection(
                Product::class,
                'products',
                'Products',
                $this->productSchema(),
                description: 'Every active product is listed on the Shop and gets its own page at /shop/{slug}. '
                    .'For searching and filtering a long catalogue, use Products under Content Library.',
                icon: 'heroicon-o-cube',
                mutate: $this->slugFrom('name'),
            ),

            $this->settings('Sort dropdown wording', [
                'shop.sort_featured_label' => ['label' => 'Featured', 'help' => 'Leave blank for "Sort: Featured".'],
                'shop.sort_popular_label' => ['label' => 'Most popular', 'help' => 'Leave blank for "Sort: Most Popular".'],
                'shop.sort_price_asc_label' => ['label' => 'Cheapest first', 'help' => 'Leave blank for "Price: Low to High".'],
                'shop.sort_price_desc_label' => ['label' => 'Dearest first', 'help' => 'Leave blank for "Price: High to Low".'],
            ], description: 'Only the wording is editable — what each option sorts by is fixed.'),

            $this->settings('Product page buttons', [
                'shop.whatsapp_label' => ['label' => 'WhatsApp button', 'help' => 'Blank: "Enquire on WhatsApp".'],
                'shop.whatsapp_label_short' => ['label' => 'WhatsApp button — phone', 'help' => 'The shorter wording used below 640px. Blank: "WhatsApp".'],
                'shop.share_label' => ['label' => 'Share button', 'help' => 'Blank: "Share".'],
            ], description: 'The two buttons under the price on a product page.'),

            // Below here: the individual product page, /shop/{slug}. It is a
            // template rather than a page, so its copy lives under its own
            // page_slug (product_show), the same way benefit_detail does.
            $this->section(
                'about',
                'Product page — "About this product"',
                ['eyebrow', 'heading'],
                description: 'The heading above each product’s full description.',
                placeholders: ['eyebrow' => 'The details', 'heading' => 'About this product'],
                pageSlug: 'product_show',
            ),

            $this->section(
                'how_to_use',
                'Product page — "How to use"',
                ['eyebrow', 'heading'],
                description: 'Shown only on products that have how-to-use steps.',
                placeholders: ['eyebrow' => 'Step by step', 'heading' => 'How to use'],
                pageSlug: 'product_show',
            ),

            $this->section(
                'quality',
                'Product page — trust panel heading',
                ['heading'],
                description: 'Above the trust badges on a product page. The badges themselves are the list above.',
                placeholders: ['heading' => 'Assured quality'],
                pageSlug: 'product_show',
            ),

            $this->section(
                'related',
                'Product page — "You may also like"',
                ['eyebrow', 'heading', 'cta_label' => 'Button text'],
                placeholders: [
                    'eyebrow' => 'Keep exploring',
                    'heading' => 'You may also like',
                    'cta_label' => 'View all products',
                ],
                pageSlug: 'product_show',
            ),
        ];
    }
}
