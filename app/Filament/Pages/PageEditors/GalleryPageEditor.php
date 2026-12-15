<?php

namespace App\Filament\Pages\PageEditors;

use App\Models\GalleryFilter;
use App\Models\GalleryItem;

/** Mirrors resources/views/pages/gallery.blade.php and HomeController::gallery(). */
class GalleryPageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationLabel = 'Gallery';

    protected static ?string $title = 'Gallery page';

    protected static ?int $navigationSort = 70;

    public static function pageSlug(): string
    {
        return 'gallery';
    }

    protected static function publicRoute(): ?string
    {
        return 'gallery';
    }

    protected function blocks(): array
    {
        return [
            $this->hero(description: 'The banner at the top of the Gallery page.'),

            $this->section(
                'featured_video_intro',
                'Featured video heading',
                ['eyebrow', 'heading', 'subheading'],
                placeholders: [
                    'eyebrow' => 'Watch',
                    'heading' => "Inside Kerala's First Premium Indoor Saffron Farm",
                ],
            ),

            // A statistics banner, a featured-video fallback band, social channel
            // cards, a documentary section and a closing call to action were all
            // declared here. The page redesign removed those sections:
            // gallery.blade.php reads only featured_video_intro and gallery_intro,
            // and HomeController::gallery() loads only the hero, the two gallery
            // item lists and the page sections. Editing them changed nothing, so
            // they are gone rather than left as decoys. Their rows remain in the
            // database if the sections are ever restored.

            $this->collection(
                GalleryItem::class,
                'videos',
                'Videos',
                $this->galleryItemSchema(videos: true),
                scope: ['page_section' => 'gallery_featured_videos', 'media_type' => 'video'],
                description: 'The first one plays as the large feature; the rest form the carousel beneath it.',
                icon: 'heroicon-o-play-circle',
            ),

            $this->section(
                'gallery_intro',
                'Photo gallery heading',
                ['eyebrow', 'heading', 'subheading'],
                placeholders: [
                    'eyebrow' => 'Our Gallery',
                    'heading' => 'A Glimpse Into Our World',
                ],
            ),

            $this->collection(
                GalleryFilter::class,
                'filters',
                'Filter buttons',
                $this->galleryFilterSchema(),
                description: 'Each button hides every image whose filter tag does not match.',
                icon: 'heroicon-o-funnel',
            ),

            $this->collection(
                GalleryItem::class,
                'gallery',
                'Gallery images',
                $this->galleryItemSchema(filterable: true),
                scope: ['page_section' => 'gallery', 'media_type' => 'image'],
                description: 'The first three of these also appear on the home page.',
                icon: 'heroicon-o-photo',
            ),

        ];
    }
}
