<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Articles became Press Release: the Articles hero moves over to the new page,
 * and a few clearly-marked sample items stand in until real coverage is added.
 * Samples go only into an empty table, so re-running never touches real rows.
 */
return new class extends Migration
{
    private const SAMPLE_PREFIX = 'Sample — ';

    private const SUBHEADLINE = 'Orhues in the news: features, interviews and coverage from the press.';

    public function up(): void
    {
        $now = now();

        DB::transaction(function () use ($now) {
            $this->hero($now);

            if (DB::table('press_releases')->exists()) {
                return;
            }

            $items = [
                [
                    'publication' => 'The Hindu',
                    'title' => 'Kerala grows saffron indoors, far from Kashmir',
                    'excerpt' => 'How a climate-controlled farm in Thrissur is producing premium-grade saffron year after year.',
                    'published_on' => '2026-08-12',
                    'link_url' => 'https://www.thehindu.com/',
                    'image' => 'assets/images/kerala-indoor-saffron.webp',
                ],
                [
                    'publication' => 'Mathrubhumi',
                    'title' => 'Inside the grow room: a video tour of the Orhues farm',
                    'excerpt' => "A walk through the racks, the lighting and the harvest at Kerala's first premium indoor saffron farm.",
                    'published_on' => '2026-07-28',
                    'video_url' => 'https://www.youtube.com/watch?v=1opWKy4wENw',
                    'image' => 'assets/images/growing-chamber.webp',
                ],
                [
                    'publication' => 'Manorama Online',
                    'title' => 'Saffron cultivation classes draw farmers across Kerala',
                    'excerpt' => 'The hands-on class teaches everything from corm selection to drying the stigmas.',
                    'published_on' => '2026-07-02',
                    'link_url' => 'https://www.onmanorama.com/',
                    'image' => 'assets/images/cultivation-process.webp',
                ],
                [
                    'publication' => 'Asianet News',
                    'title' => 'Testing saffron purity: what makes a premium strand',
                    'excerpt' => 'A short segment on colour, aroma and the lab tests behind every Orhues harvest.',
                    'published_on' => '2026-06-15',
                    'video_url' => 'https://www.youtube.com/watch?v=WnPTqq9C4f0',
                    'image' => 'assets/images/quality-testing.webp',
                ],
            ];

            foreach ($items as $i => $item) {
                DB::table('press_releases')->insert([
                    'publication' => self::SAMPLE_PREFIX.$item['publication'],
                    'logo_path' => null,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'image_path' => $item['image'],
                    'published_on' => $item['published_on'],
                    'link_url' => $item['link_url'] ?? null,
                    'video_url' => $item['video_url'] ?? null,
                    'link_label' => null,
                    'sort_order' => $i,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        PageCache::flush();
    }

    public function down(): void
    {
        DB::table('press_releases')->where('publication', 'like', self::SAMPLE_PREFIX.'%')->delete();

        if (! DB::table('hero_sections')->where('page_slug', 'articles')->exists()) {
            DB::table('hero_sections')->where('page_slug', 'press')->update([
                'page_slug' => 'articles',
                'headline' => 'Articles',
                'subheadline' => 'In-depth guides on cultivation, quality and the craft of indoor saffron.',
            ]);
        }

        PageCache::flush();
    }

    private function hero($now): void
    {
        if (DB::table('hero_sections')->where('page_slug', 'press')->exists()) {
            return;
        }

        // Keep the Articles hero's image; only the wording changes.
        $moved = DB::table('hero_sections')->where('page_slug', 'articles')->update([
            'page_slug' => 'press',
            'headline' => 'Press Release',
            'subheadline' => self::SUBHEADLINE,
            'updated_at' => $now,
        ]);

        if ($moved) {
            return;
        }

        DB::table('hero_sections')->insert([
            'page_slug' => 'press',
            'headline' => 'Press Release',
            'subheadline' => self::SUBHEADLINE,
            'background_image_path' => null,
            'background_image_alt' => 'Saffron threads',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
};
