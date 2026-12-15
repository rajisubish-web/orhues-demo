<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use Database\Seeders\Concerns\CopiesSeedImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GalleryItemSeeder extends Seeder
{
    use CopiesSeedImage;

    /** The page_section values this seeder is responsible for. */
    private const OWNED_SECTIONS = ['gallery', 'gallery_featured_videos', 'heritage'];

    public function run(): void
    {
        DB::transaction(function () {
            // Scoped to the sections this seeder owns. gallery_items is shared
            // by every page, and the Training sections (class_students,
            // class_student_photos, class_student_reviews, class_batches) are
            // seeded by migration 2026_09_28_000005 instead. An unscoped delete
            // here emptied the Training page of student videos on every
            // `db:seed`.
            GalleryItem::query()->whereIn('page_section', self::OWNED_SECTIONS)->delete();

            $heritage = [
                ['assets/images/cultivation-process.webp', 'Saffron filaments being carefully harvested by hand',                      'cultivation'],
                ['assets/images/saffron-threads.webp',     'Dried saffron filaments in a handmade ceramic bowl',                       'product'],
                ['assets/images/growing-chamber.webp',     'Modern indoor cultivation room with purple LED lights over saffron flowers', 'cultivation'],
                ['assets/images/grade-a-sample.webp',      'Saffron-infused tea with golden swirls in a luxury lounge setting',         'product'],
                ['assets/images/harvest-season.webp',      'Saffron corms ready for the harvest season',                                'harvest'],
                ['assets/images/packaging.webp',           'Expert hands carefully sorting and packaging premium saffron filaments',    'product'],
                ['assets/images/quality-testing.webp',     'Spectroscopy quality testing of premium saffron in lab',                    'lab'],
            ];

            foreach ($heritage as $i => [$path, $alt, $cat]) {
                GalleryItem::create([
                    'page_section' => 'heritage',
                    'category' => $cat,
                    'media_type' => 'image',
                    'image_path' => $this->copySeedImage($path),
                    'alt_text' => $alt,
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]);
            }

            $gallery = [
                ['assets/images/kerala-indoor-saffron.webp', 'farm',         'Premium Kerala indoor saffron facility'],
                ['assets/images/growing-chamber.webp',       'cultivation',  'Indoor cultivation chamber with LED grow lights'],
                ['assets/images/cultivation-process.webp',   'cultivation',  'Hand harvesting of saffron stigmas'],
                ['assets/images/harvest-season.webp',        'cultivation',  'Corms ready for harvest season'],
                ['assets/images/quality-testing.webp',       'lab',          'Spectroscopy and grade testing'],
                ['assets/images/packaging.webp',             'products',     'Curing and packaging'],
                ['assets/images/grade-a-sample.webp',        'products',     'Grade A premium sample'],
                ['assets/images/saffron-threads.webp',       'products',     'Macro of premium red threads'],
                ['assets/images/product-saffron-honey.webp', 'products',     'Saffron-infused honey'],
                ['assets/images/product-saffron-oil.webp',   'products',     'Saffron-infused luxury oil'],
                ['assets/images/product-saffron-threads.webp','products',    'Premium saffron thread retail pack'],
                ['assets/images/kerala-landscape.webp',      'farm',         'Kerala landscape near the cultivation facility'],
            ];

            foreach ($gallery as $i => [$path, $cat, $alt]) {
                GalleryItem::create([
                    'page_section' => 'gallery',
                    'category' => $cat,
                    'media_type' => 'image',
                    'image_path' => $this->copySeedImage($path),
                    'alt_text' => $alt,
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]);
            }

            $featuredVideos = [
                ['assets/images/kerala-indoor-saffron.webp', 'Farm Tour: Vertical Systems',  '#'],
                ['assets/images/cultivation-process.webp',   'The Harvest Process',          '#'],
                ['assets/images/grade-a-sample.webp',        "Founder's Vision Interview",    '#'],
                ['assets/images/kerala-landscape.webp',      "Kerala's Climate Synergy",      '#'],
            ];

            foreach ($featuredVideos as $i => [$path, $title, $url]) {
                GalleryItem::create([
                    'page_section' => 'gallery_featured_videos',
                    'category' => 'video',
                    'media_type' => 'video',
                    'thumbnail_path' => $this->copySeedImage($path),
                    'video_url' => $url,
                    'title' => $title,
                    'alt_text' => $title,
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]);
            }
        });
    }
}
