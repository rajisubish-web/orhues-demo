<?php

namespace App\Filament\Pages\PageEditors;

use App\Models\BlogPost;
use App\Models\GalleryItem;
use App\Models\Product;
use App\Models\Testimonial;

/**
 * Blocks follow the order of resources/views/home.blade.php, top to bottom.
 * Data sources mirror HomeController::index().
 */
class HomePageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'Home';

    protected static ?string $title = 'Home page';

    protected static ?int $navigationSort = 10;

    public static function pageSlug(): string
    {
        return 'home';
    }

    protected static function publicRoute(): ?string
    {
        return 'home';
    }

    protected function blocks(): array
    {
        return [
            $this->hero(
                description: 'The full-screen banner at the top of the page.',
                placeholders: [
                    'headline' => 'The Golden Essence of Purity',
                    'subheadline' => 'Hand-harvested saffron threads of unrivalled quality.',
                ],
            ),

            $this->settings('Collection heading', [
                'home.shop_eyebrow' => 'Small label above the heading',
                'home.shop_heading' => 'Heading',
                'home.shop_description' => ['label' => 'Supporting paragraph', 'type' => 'text'],
                'home.shop_cta_label' => 'Button text',
            ], description: 'The wording above the three products.'),

            $this->cards(
                'home_trust_badges',
                'Collection trust line',
                description: 'The short icon list under the "Shop all products" button. Four or fewer keeps it on one line.',
                hide: ['image_url', 'image_path', 'link_url', 'link_label'],
            ),

            $this->collection(
                Product::class,
                'products',
                'Products',
                $this->productSchema(),
                description: 'The home page and the footer show three products: those marked "Feature on the home page" first, '
                    .'then the next active products in order. All of them appear in the Shop.',
                icon: 'heroicon-o-shopping-bag',
                mutate: $this->slugFrom('name'),
            ),

            $this->section(
                'who_we_are',
                'Our story band',
                ['eyebrow', 'heading', 'subheading'],
                description: 'The white band with the statistics, under the collection.',
            ),

            $this->counters('hero_row', 'Our story statistics', description: 'The number cards in the our-story band. Three look best.'),

            // A "Masterclass heading" band used to sit here. The redesigned home
            // page dropped it — home.blade.php reads no `masterclass` section, and
            // the training pitch now lives in the third hero slide — so its fields
            // changed nothing. The two bands below are what that part of the page
            // actually renders, and until now neither was editable anywhere.

            $this->section(
                'services',
                'Services heading',
                ['eyebrow', 'heading', 'subheading', 'cta_label' => 'Button text'],
                description: 'The wording above the two service cards, and the button under them.',
                placeholders: [
                    'eyebrow' => 'Our Services',
                    'heading' => 'Grow With Orhues',
                    'cta_label' => 'View All Services',
                ],
            ),

            $this->cards(
                'our_services',
                'Service cards',
                description: 'The same two cards appear on the Services page — this is one list, edited in either place.',
                // service-card renders an image, so both image fields stay.
            ),

            $this->section(
                'technology',
                'Technology heading',
                ['eyebrow', 'heading', 'subheading', 'cta_label' => 'Button text'],
                description: 'The wording above the three technology cards.',
                placeholders: [
                    'eyebrow' => 'Technology',
                    'heading' => 'The Science Behind Every Strand',
                    'cta_label' => 'View All',
                ],
            ),

            $this->cards(
                'technology',
                'Technology cards',
                description: 'The first three show here; the Technology page shows all of them. One list, edited in either place.',
                hide: ['image_url', 'image_path'],
            ),

            $this->section(
                'testimonials',
                'Testimonials heading',
                ['eyebrow', 'heading', 'subheading'],
            ),

            $this->collection(
                Testimonial::class,
                'testimonials',
                'Testimonials',
                $this->testimonialSchema(),
                description: 'Quotes marked "Also show on the home page" appear here; all of them appear on the Testimonials page.',
                icon: 'heroicon-o-chat-bubble-bottom-center-text',
            ),

            $this->section(
                'journal',
                'Journal heading',
                ['eyebrow', 'heading', 'subheading'],
                description: 'The wording above the three latest blog posts.',
            ),

            $this->collection(
                BlogPost::class,
                'posts',
                'Blog posts',
                $this->blogPostSchema(),
                description: 'The three most recently published posts appear here. All of them appear on the Blog page.',
                icon: 'heroicon-o-pencil-square',
                writesSortOrder: false,
                mutate: $this->slugFrom('title'),
            ),

            $this->section(
                'gallery',
                '"A Glimpse Into Our World" heading',
                ['eyebrow', 'heading', 'subheading'],
            ),

            $this->collection(
                GalleryItem::class,
                'gallery',
                'Gallery images',
                $this->galleryItemSchema(filterable: true),
                scope: ['page_section' => 'gallery', 'media_type' => 'image'],
                description: 'The first five shown here appear on the home page; all of them fill the Gallery page.',
                icon: 'heroicon-o-photo',
            ),

            $this->section(
                'faq',
                'FAQ heading',
                ['eyebrow', 'heading', 'subheading'],
                description: 'The questions themselves are edited on the FAQ page; the first five appear here.',
                placeholders: [
                    'eyebrow' => 'Good to know',
                    'heading' => 'Questions, answered.',
                ],
            ),
        ];
    }
}
