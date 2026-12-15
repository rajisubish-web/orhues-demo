<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Database\Seeders\Concerns\CopiesSeedImage;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    use CopiesSeedImage;

    public function run(): void
    {
        $cats = BlogCategory::pluck('id', 'slug');

        $rows = [
            [
                'slug' => 'art-of-hand-harvesting-saffron-threads',
                'title' => 'The Art of Hand-Harvesting Saffron Threads',
                'category' => 'cultivation',
                'excerpt' => "Discover the meticulous, centuries-old process required to harvest the world's most delicate spice.",
                'body' => "<p>Saffron — known as red gold — is the only spice still harvested entirely by hand. Each Crocus sativus flower yields just three crimson stigmas, and the entire harvest window for a single bloom is measured in hours.</p><p>At orhues, our pickers begin at dawn, before the day's heat causes the flowers to wilt and lose their colour-bearing crocin. The threads are then separated, dried in temperature-controlled chambers, and rested for a minimum of 30 days before being graded.</p>",
                'image' => 'assets/images/cultivation-process.webp',
                'featured' => true,
                'days_ago' => 7,
            ],
            [
                'slug' => 'journey-of-saffron-from-flower-to-spice',
                'title' => 'The Journey of Saffron from Flower to Spice',
                'category' => 'industry-news',
                'excerpt' => 'Trace the path of Crocus sativus from the fields of Khorasan to luxury kitchens worldwide.',
                'body' => '<p>Saffron has been cultivated for over 3,000 years across the Mediterranean, Persia, and South Asia. Today, the global market is dominated by Iran, Spain, India, and a growing number of indoor cultivators bringing the spice closer to the consumer.</p>',
                'image' => 'assets/images/harvest-season.webp',
                'featured' => false,
                'days_ago' => 21,
            ],
            [
                'slug' => 'why-saffron-is-known-as-red-gold',
                'title' => 'Why Saffron Is Known as Red Gold',
                'category' => 'saffron-benefits',
                'excerpt' => 'Uncovering the value, history, and profound health benefits of this exceptional spice.',
                'body' => '<p>It takes roughly 150,000 flowers to produce a single kilogram of dried saffron. That scarcity — combined with the spice\'s unmatched flavour, colour, and documented health benefits — is what earns it the nickname red gold.</p>',
                'image' => 'assets/images/saffron-threads.webp',
                'featured' => false,
                'days_ago' => 35,
            ],
            [
                'slug' => 'elevating-risotto-alla-milanese',
                'title' => 'Elevating Risotto alla Milanese',
                'category' => 'recipes',
                'excerpt' => "A chef's guide to perfectly infusing saffron to achieve that iconic golden hue.",
                'body' => '<p>Bloom your saffron threads in a small ladle of warm stock for at least 20 minutes before stirring into the risotto. Patience here is what unlocks the deep amber colour and floral aroma.</p>',
                'image' => 'assets/images/grade-a-sample.webp',
                'featured' => false,
                'days_ago' => 60,
            ],
        ];

        foreach ($rows as $row) {
            BlogPost::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'blog_category_id' => $cats[$row['category']] ?? null,
                    'title' => $row['title'],
                    'excerpt' => $row['excerpt'],
                    'body' => $row['body'],
                    'cover_image_path' => $this->copySeedImage($row['image']),
                    'author_name' => 'orhues Editorial',
                    'is_featured' => $row['featured'],
                    'published_at' => now()->subDays($row['days_ago']),
                ]
            );
        }
    }
}
