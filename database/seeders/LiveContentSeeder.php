<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Counter;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\HeroSection;
use App\Models\MasterclassCourse;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\Testimonial;
use Database\Seeders\Concerns\CopiesSeedImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * DEMO ONLY. Mirrors the home-page content of the live orhues.com site on top of the
 * generic sample data. Image paths below (products/, heroes/, gallery/, masterclass/) are
 * files on the live server; the demo's Caddyfile proxies /storage/* requests to orhues.com.
 */
class LiveContentSeeder extends Seeder
{
    use CopiesSeedImage;

    public function run(): void
    {
        DB::transaction(function () {
            $this->settings();
            $this->hero();
            $this->counters();
            $this->products();
            $this->testimonials();
            $this->blog();
            $this->featuredVideos();
            $this->faqs();
            $this->masterclass();
            $this->social();
        });
    }

    private function settings(): void
    {
        $values = [
            'contact.email' => 'orhuessaffron@gmail.com',
            'contact.phone' => '+91 8089964529, +91 98477 63936',
            'contact.address_line_1' => 'Nambiar Rd, Puthur,',
            'contact.address_line_2' => 'Thrissur, Keralam 680014',
            'contact.business_hours' => 'Mon-Sat, 9AM-5PM',
        ];

        foreach ($values as $key => $value) {
            SiteSetting::where('key', $key)->update(['value' => $value]);
        }
    }

    private function hero(): void
    {
        HeroSection::where('page_slug', 'home')->update([
            'eyebrow' => '100% Pure • Hand Harvested • Grown Indoors in Kerala',
            'headline' => "Experience the World's Most Precious Spice",
            'subheadline' => 'Kashmir saffron grown in our own climate-controlled rooms in Puthur, Thrissur, hand-picked and lab-tested to ISO 3632 Grade 1. Elevate your culinary creations.',
            'cta_primary_label' => 'Shop Premium Saffron',
            'cta_primary_url' => '/shop',
            'cta_secondary_label' => null,
            'cta_secondary_url' => null,
            'background_image_path' => 'heroes/saffron-crocus-bloom.webp',
            'background_image_alt' => 'Saffron crocus flowers in bloom under grow lights',
        ]);
    }

    private function counters(): void
    {
        Counter::where('section', 'hero_row')->delete();

        $rows = [
            ['Students Trained', '100', '+'],
            ['Training Batches', '21', null],
            ['Media Features', '7', '+'],
        ];

        foreach ($rows as $i => [$label, $value, $suffix]) {
            Counter::create([
                'section' => 'hero_row',
                'label' => $label,
                'value' => $value,
                'suffix' => $suffix,
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function products(): void
    {
        Product::query()->delete();

        $threads = ProductCategory::where('slug', 'saffron-threads')->first();
        $infusions = ProductCategory::where('slug', 'infusions')->first();

        $rows = [
            [
                'cat' => $threads, 'slug' => 'premium-harvest',
                'name' => 'ORHUES Premium Mongra Saffron',
                'short' => 'All-red saffron threads, grown indoors in Kerala.',
                'price' => 680, 'weight' => '1 g',
                'image' => 'products/01M8HZB3P2YKY4RR31CZ92GEW1.jpg',
                'best' => true,
            ],
            [
                'cat' => $infusions, 'slug' => 'saffron-infused-honey',
                'name' => 'ORHUES Saffron Honey',
                'short' => 'Honey infused with ORHUES saffron.',
                'price' => 300, 'weight' => '130 g',
                'image' => 'products/01M8HZB3P3478RFARMM8K8ZV2V.jpg',
                'best' => false,
            ],
            [
                'cat' => $infusions, 'slug' => 'saffron-infused-almond-oil',
                'name' => 'ORHUES Saffron Infused Almond Oil',
                'short' => 'Almond oil infused with ORHUES saffron.',
                'price' => 430, 'weight' => '50 ml',
                'image' => 'products/01M8HZSN91SNSP2DHH4KZTQ3HE.jpg',
                'best' => false,
            ],
        ];

        foreach ($rows as $i => $r) {
            Product::create([
                'product_category_id' => $r['cat']?->id,
                'name' => $r['name'],
                'slug' => $r['slug'],
                'short_description' => $r['short'],
                'description' => $r['short'] . ' Grown and packed at the ORHUES indoor saffron farm in Puthur, Thrissur, Kerala.',
                'price' => $r['price'],
                'currency' => 'INR',
                'weight' => $r['weight'],
                'image_path' => $r['image'],
                'rating' => null,
                'review_count' => 0,
                'stock' => 50,
                'is_best_seller' => $r['best'],
                'is_latest' => false,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function testimonials(): void
    {
        Testimonial::query()->delete();

        $rows = [
            ['Mathrubhumi English', 'News report, September 2025', "This homegrown saffron initiative in Thrissur represents a significant innovation in Kerala's agricultural landscape."],
            ['Onmanorama', 'News report, July 2026', 'James has transformed his terrace into a high-tech agricultural haven.'],
            ['Education Times', 'News report, October 2026', '…the potential of technology, research, and experimentation to open up new avenues in the agricultural sector.'],
        ];

        foreach ($rows as $i => [$name, $role, $quote]) {
            Testimonial::create([
                'name' => $name,
                'role' => $role,
                'quote' => $quote,
                'rating' => 5,
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function blog(): void
    {
        BlogPost::query()->delete();

        $category = BlogCategory::where('slug', 'industry-news')->first();

        $rows = [
            [
                'slug' => 'channeliam-features-orhues-indoor-saffron-kerala',
                'title' => "Channeliam Features ORHUES and James Kappani's Indoor Saffron Journey in Kerala",
                'excerpt' => "Channeliam featured ORHUES and founder James Kappani's journey from defence to growing 100% organic saffron indoors in Thrissur, Kerala.",
                'days_ago' => 10,
            ],
            [
                'slug' => 'education-times-features-orhues-ai-saffron-farm',
                'title' => "Education Times Features ORHUES' AI-Powered Indoor Saffron Farm in Kerala",
                'excerpt' => "Education Times featured ORHUES founder James Kappani's AI-powered rooftop farm that grows Kashmir saffron indoors in Thrissur.",
                'days_ago' => 20,
            ],
            [
                'slug' => 'samakalika-malayalam-features-orhues-indoor-saffron',
                'title' => "Samakalika Malayalam Features ORHUES' AI and IoT-Driven Indoor Saffron Farm in Thrissur",
                'excerpt' => "Samakalika Malayalam featured ORHUES and the Kappani family's AI and IoT-controlled indoor saffron farm in Puthur, Thrissur.",
                'days_ago' => 30,
            ],
        ];

        foreach ($rows as $i => $r) {
            BlogPost::create([
                'blog_category_id' => $category?->id,
                'type' => 'blog',
                'title' => $r['title'],
                'slug' => $r['slug'],
                'excerpt' => $r['excerpt'],
                'body' => '<p>' . e($r['excerpt']) . '</p>',
                'cover_image_path' => $this->copySeedImage('assets/images/saffron-crocus-bloom.webp'),
                'cover_image_alt' => 'Saffron crocus flowers in bloom',
                'author_name' => 'Orhues',
                'is_featured' => $i === 0,
                'published_at' => now()->subDays($r['days_ago']),
            ]);
        }
    }

    private function featuredVideos(): void
    {
        GalleryItem::where('page_section', 'gallery_featured_videos')->delete();

        $rows = [
            ['Mathrubhumi', 'gallery/01M97KYQZ2R25BNK9R8Q6WHW5C.jpg', 'https://youtu.be/DMVx0PsRLLY'],
            ['Manorama', 'gallery/01M97KZ9WVC4CP8WFJVXKQ23M2.jpg', 'https://youtu.be/GFKMf0acT6E'],
            ['OneIndia', 'gallery/01M97M04VX3XT3QDW8ZBX38RJ7.jpg', 'https://youtu.be/ZXEpAqd8MYQ'],
            ['Asianet', 'gallery/01M97M0F369MJD96GR7FXF4NZG.jpg', 'https://youtu.be/7V-fO_3VLcU'],
            ['Zee Malayalam', 'gallery/01M97M0S7YQYWCMBGY5QX8VPQD.jpg', 'https://youtu.be/T5rcG7jcRLU'],
        ];

        foreach ($rows as $i => [$title, $thumb, $url]) {
            GalleryItem::create([
                'page_section' => 'gallery_featured_videos',
                'category' => 'video',
                'media_type' => 'video',
                'thumbnail_path' => $thumb,
                'video_url' => $url,
                'title' => $title,
                'alt_text' => "Orhues saffron farm featured on {$title}",
                'caption' => $title,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }

    private function faqs(): void
    {
        $answers = [
            'What makes orhues saffron different?' => 'Our saffron is grown indoors in Puthur, Thrissur, in climate-controlled rooms that recreate the Kashmir seasons. It is hand-harvested and has been tested by an NABL-accredited lab, where it met ISO 3632 Grade 1 for colouring strength (crocin), bitterness (picrocrocin) and aroma (safranal).',
            'Where do you ship?' => 'We currently ship within India, and orders usually arrive within 3–5 working days by tracked courier. Shipping is free on orders above ₹5,000. For orders from outside India, please contact us.',
        ];

        foreach ($answers as $question => $answer) {
            Faq::where('question', $question)->update(['answer' => $answer]);
        }
    }

    private function masterclass(): void
    {
        MasterclassCourse::query()->update([
            'tagline' => '1-day offline or 3-day online training · from ₹8,000 + GST',
            'preview_image_path' => 'masterclass/01KX8SR64XMD0B307WDZJFA8JJ.webp',
        ]);
    }

    private function social(): void
    {
        $links = [
            'youtube' => 'https://www.youtube.com/@orhuessaffron',
            'instagram' => 'https://www.instagram.com/orhues__/',
            'facebook' => 'https://www.facebook.com/profile.php?id=61580860654656',
            'whatsapp' => 'https://wa.me/919847763936',
        ];

        foreach ($links as $platform => $url) {
            SocialLink::whereRaw('LOWER(platform) = ?', [$platform])->update(['url' => $url]);
        }
    }
}
