<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Counter;
use App\Models\Faq;
use App\Models\FeatureCard;
use App\Models\FooterLink;
use App\Models\GalleryItem;
use App\Models\HeroSection;
use App\Models\MasterclassCourse;
use App\Models\PageSection;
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
            $this->homeSections();
            $this->technologyCards();
            $this->navigation();
            $this->farmPhotos();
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
            'background_image_path' => $this->copySeedImage('assets/images/farm/farm-01.webp'),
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

        // Photos are the ORHUES packshots shipped in public/assets/images/products.
        // Descriptions repeat what is printed on each pack. Soap, baby oil, drink and gift
        // box are listed without a price in the shop's "More from ORHUES" section.
        $rows = [
            [
                'cat' => $threads, 'slug' => 'premium-harvest',
                'name' => 'ORHUES Premium Mongra Saffron',
                'short' => 'Hand-picked, premium grade pure Kashmiri saffron.',
                'price' => 680, 'weight' => '1 g',
                'image' => 'saffron-jar', 'best' => true,
            ],
            [
                'cat' => $infusions, 'slug' => 'saffron-infused-honey',
                'name' => 'ORHUES Saffron Honey',
                'short' => 'Raw, unfiltered, unprocessed honey infused with saffron.',
                'price' => 300, 'weight' => '130 g',
                'image' => 'saffron-honey', 'best' => false,
            ],
            [
                'cat' => $infusions, 'slug' => 'saffron-infused-almond-oil',
                'name' => 'ORHUES Saffron Infused Almond Oil',
                'short' => 'Pure and natural saffron almond oil. Nourishes skin and hair for a radiant, natural glow.',
                'price' => 430, 'weight' => '50 ml',
                'image' => 'saffron-almond-oil', 'best' => false,
            ],
        ];

        foreach ($rows as $i => $r) {
            Product::create([
                'product_category_id' => $r['cat']?->id,
                'name' => $r['name'],
                'slug' => $r['slug'],
                'short_description' => $r['short'],
                'description' => $r['short'] . ' Made at the ORHUES indoor saffron farm in Puthur, Thrissur, Kerala.',
                'price' => $r['price'],
                'currency' => 'INR',
                'weight' => $r['weight'],
                'image_path' => $this->copySeedImage('assets/images/products/' . $r['image'] . '.webp'),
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
        $fallbackCover = $this->copySeedImage('assets/images/saffron-crocus-bloom.webp');

        $channeliamBody = <<<'HTML'
<p>We are pleased to share that <strong>Channeliam</strong> has featured ORHUES and the journey of our founder and CEO, <strong>James Kappani</strong>, in a Malayalam report published on 6 December 2026 by the Channeliam News Desk.</p>
<h2>Media Coverage Highlights</h2>
<p>The report traces how James returned to Kerala after twenty years in Saudi Arabia's defence sector and went on to build ORHUES in Puthur, Thrissur, where saffron is grown 100% organically in closed rooms with controlled temperature, humidity and light.</p>
<h2>Key Discussion Points from the Report</h2>
<ul>
<li>Why did the journey move from vegetable exports to saffron?</li>
<li>How can saffron be grown indoors in Kerala's tropical climate?</li>
<li>What challenges did indoor cultivation bring?</li>
<li>Which value-added saffron products has ORHUES launched?</li>
<li>What milestones and recognition has ORHUES achieved?</li>
</ul>
<h2>Our Perspective</h2>
<p>James first tried exporting vegetables, but Kerala could not supply export volumes, so he looked for a high-value crop he could produce himself in small quantities. Keeping the crop disease-free meant a fully closed growing room, and backup systems now handle Kerala's power cuts. Our saffron products, from Saffron Baby Oil and Almond Oil to Saffron Soap and Saffron Honey, are available on orhues.com and IndiaMART. We have also built an ESP32-based smart climate and lighting controller that can be used for other indoor and polyhouse crops.</p>
<p>The report also notes KFRI certification of our indoor-grown daughter corms, our saffron prototype centre at Puthur Zoological Park, our participation in Huddle Global 2026, and more than 20 workshops for over 100 entrepreneurs from India, Sri Lanka, the USA and Canada.</p>
<h2>Our Thanks</h2>
<p>We thank Channeliam for featuring our work and sharing our saffron story with their readers.</p>
<h2>Read the Original Media Report</h2>
<p>Read the complete report published by <a href="https://channeliam.com/2026/12/06/james-kappani-saffron-cultivation-kerala/" target="_blank" rel="noopener">Channeliam: James Kappani's saffron cultivation in Kerala</a>.</p>
HTML;

        // [slug, title, excerpt, published_at, cover (live storage path or null), body (html or null)]
        $rows = [
            [
                'channeliam-features-orhues-indoor-saffron-kerala',
                "Channeliam Features ORHUES and James Kappani's Indoor Saffron Journey in Kerala",
                "Channeliam featured ORHUES and founder James Kappani's journey from defence to growing 100% organic saffron indoors in Thrissur, Kerala.",
                '2026-12-06', $this->copySeedImage('assets/images/farm/farm-11.webp'), $channeliamBody,
            ],
            [
                'education-times-features-orhues-ai-saffron-farm',
                "Education Times Features ORHUES' AI-Powered Indoor Saffron Farm in Kerala",
                "Education Times featured ORHUES founder James Kappani's AI-powered rooftop farm that grows Kashmir saffron indoors in Thrissur.",
                '2026-11-01', null, null,
            ],
            [
                'samakalika-malayalam-features-orhues-indoor-saffron',
                "Samakalika Malayalam Features ORHUES' AI and IoT-Driven Indoor Saffron Farm in Thrissur",
                "Samakalika Malayalam featured ORHUES and the Kappani family's AI and IoT-controlled indoor saffron farm in Puthur, Thrissur.",
                '2026-10-28', null, null,
            ],
            [
                'onmanorama-features-orhues-saffron-seed-success',
                "Onmanorama Features ORHUES' Saffron Seed Breakthrough in Kerala",
                "Onmanorama featured ORHUES founder James Kappani's success in producing premium saffron corms indoors in Kerala's tropical climate.",
                '2026-07-27', null, null,
            ],
            [
                'manorama-online-visits-kashmiri-kesar-agri-tech-exploring-the-possibilities-of-indoor-saffron-cultivation-in-kerala-2',
                'Manorama Online Visits Kashmiri Kesar Agri Tech – Exploring the Possibilities of Indoor Saffron Cultivation in Kerala',
                'Manorama Online visits Kashmiri Kesar Agri Tech to explore the possibilities of indoor saffron cultivation in Kerala.',
                '2025-12-06', null, null,
            ],
            [
                'etv-bharat-features-orhues-indoor-saffron-thrissur',
                "ETV Bharat Features ORHUES' Indoor Saffron Success in Thrissur",
                'ETV Bharat featured ORHUES founder James Kappani and the climate-controlled room in Puthur where Kashmiri saffron now blooms.',
                '2025-11-13', null, null,
            ],
            [
                'mathrubhumi-english-features-kashmiri-kesar-agri-techs-innovative-indoor-saffron-cultivation-in-thrissur',
                "Mathrubhumi English Features Kashmiri Kesar Agri Tech's Innovative Indoor Saffron Cultivation in Thrissur",
                'Mathrubhumi English featured founder James Kappani and the indoor saffron grow room he built in the attic of his home in Thrissur, Kerala.',
                '2025-09-11', null, null,
            ],
        ];

        foreach ($rows as $i => [$slug, $title, $excerpt, $date, $cover, $body]) {
            BlogPost::create([
                'blog_category_id' => $category?->id,
                'type' => 'blog',
                'title' => $title,
                'slug' => $slug,
                'excerpt' => $excerpt,
                'body' => $body ?? '<p>' . e($excerpt) . '</p>',
                'cover_image_path' => $cover ?? $fallbackCover,
                'cover_image_alt' => $title,
                'author_name' => 'ORHUES Team',
                'is_featured' => $i === 0,
                'published_at' => $date . ' 09:00:00',
            ]);
        }
    }

    private function featuredVideos(): void
    {
        GalleryItem::where('page_section', 'gallery_featured_videos')->delete();

        $rows = [
            ['Mathrubhumi', $this->copySeedImage('assets/images/farm/farm-11.webp'), 'https://youtu.be/DMVx0PsRLLY'],
            ['Manorama', $this->copySeedImage('assets/images/farm/farm-15.webp'), 'https://youtu.be/GFKMf0acT6E'],
            ['OneIndia', $this->copySeedImage('assets/images/farm/farm-13.webp'), 'https://youtu.be/ZXEpAqd8MYQ'],
            ['Asianet', $this->copySeedImage('assets/images/farm/farm-12.webp'), 'https://youtu.be/7V-fO_3VLcU'],
            ['Zee Malayalam', $this->copySeedImage('assets/images/farm/farm-10.webp'), 'https://youtu.be/T5rcG7jcRLU'],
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

    private function homeSections(): void
    {
        $rows = [
            'who_we_are' => ['OUR STORY', 'Kashmir Saffron, Grown Indoors in Kerala', 'Orhues began in 2024 when James Kappani set out to grow saffron in a small, sealed room in Puthur, Thrissur. Today we grow, test and sell our own saffron, and train others to do the same.'],
            'media' => ['As Seen On', 'Media Coverage', "Orhues in the news: features and interviews from leading Malayalam channels and media on Kerala's first premium indoor saffron farm."],
            'testimonials' => ['IN THE NEWS', 'What the Press Says', 'Excerpts from independent news reports about our indoor saffron farm in Thrissur.'],
            'journal' => ['Blog', 'Stories from the Fields', 'News coverage, cultivation insights and updates from our indoor saffron farm.'],
        ];

        foreach ($rows as $key => [$eyebrow, $heading, $sub]) {
            PageSection::where('page_slug', 'home')->where('section_key', $key)->update([
                'eyebrow' => $eyebrow,
                'heading' => $heading,
                'subheading' => $sub,
            ]);
        }
    }

    private function technologyCards(): void
    {
        $cards = [
            'Precision Climate Control' => [
                'Precision Climate Control',
                'A chiller, humidifiers and dehumidifiers take the room through a 4°C to 35°C cycle that follows the saffron year in Kashmir, from warm summer rest to cool autumn flowering.',
            ],
            'Spectrum-Tuned LED Lighting' => [
                'Controlled Grow Lighting',
                'The room is sealed from daylight. LED and UV grow lights give the plants the light each growth stage needs, on a timer and without the heat of ordinary lamps.',
            ],
            'IoT Monitoring' => [
                'Our Own IoT Controllers',
                'ESP32-based climate and lighting controllers, designed in-house, read the sensors and adjust the room on their own. Cameras and alerts let us check the crop from anywhere.',
            ],
        ];

        foreach ($cards as $oldTitle => [$title, $description]) {
            FeatureCard::where('title', $oldTitle)->update([
                'title' => $title,
                'description' => $description,
            ]);
        }
    }

    private function navigation(): void
    {
        FooterLink::where('group', 'header_primary')->delete();

        $items = [
            ['Home', '/'],
            ['Shop', '/shop'],
            ['Our Story', '/heritage'],
            ['Our Services', '/services'],
            ['Technology', '/technology'],
            ['Blog', '/blog'],
            ['Press Release', '/press-releases'],
            ['Gallery', '/gallery'],
            ['Contact', '/contact'],
        ];

        foreach ($items as $i => [$label, $url]) {
            FooterLink::create([
                'group' => 'header_primary',
                'label' => $label,
                'route_name' => null,
                'url' => $url,
                'sort_order' => $i,
                'is_active' => true,
            ]);
        }
    }

    /**
     * The ORHUES grow-room photographs (public/assets/images/farm/farm-01 ... farm-15),
     * placed on page banners, the story/infrastructure sections, blog covers and the gallery.
     */
    private function farmPhotos(): void
    {
        $img = fn (int $n) => $this->copySeedImage(sprintf('assets/images/farm/farm-%02d.webp', $n));

        // Page banners (rows are created when a page has none yet; the views fall back to
        // their default headings for anything left empty).
        $heroes = [
            'services'       => [15, 'Training batch inside the ORHUES saffron grow room'],
            'infrastructure' => [10, 'Climate-controlled saffron grow room with stacked trays'],
            'technology'     => [4,  'Saffron flowers under full-spectrum LED grow lights'],
            'masterclass'    => [15, 'Training batch inside the ORHUES saffron grow room'],
            'gallery'        => [8,  'Saffron flowering in blue trays under grow lights'],
            'heritage'       => [11, 'Inspecting saffron flowers in the grow room'],
            'contact'        => [1,  'Saffron crocus flowers in bloom'],
        ];

        foreach ($heroes as $slug => [$n, $alt]) {
            $path = $img($n);
            if (! $path) {
                continue;
            }
            HeroSection::updateOrCreate(
                ['page_slug' => $slug],
                ['background_image_path' => $path, 'background_image_alt' => $alt, 'is_active' => true]
            );
        }

        // Section images
        PageSection::where('page_slug', 'heritage')->where('section_key', 'story')
            ->update(['image_path' => $img(14)]);
        PageSection::where('page_slug', 'infrastructure')->where('section_key', 'intro')
            ->update(['image_path' => $img(3)]);

        MasterclassCourse::query()->update(['preview_image_path' => $img(15)]);

        // Blog covers (placeholders until each article gets its own image)
        $covers = [
            'education-times-features-orhues-ai-saffron-farm' => 12,
            'samakalika-malayalam-features-orhues-indoor-saffron' => 8,
            'onmanorama-features-orhues-saffron-seed-success' => 14,
            'manorama-online-visits-kashmiri-kesar-agri-tech-exploring-the-possibilities-of-indoor-saffron-cultivation-in-kerala-2' => 15,
            'etv-bharat-features-orhues-indoor-saffron-thrissur' => 1,
            'mathrubhumi-english-features-kashmiri-kesar-agri-techs-innovative-indoor-saffron-cultivation-in-thrissur' => 3,
        ];
        foreach ($covers as $slug => $n) {
            BlogPost::where('slug', $slug)->update(['cover_image_path' => $img($n)]);
        }

        // Gallery: the new photos first, existing sample photos after them.
        GalleryItem::where('page_section', 'gallery')->increment('sort_order', 100);

        $photos = [
            [1,  'cultivation', 'Saffron crocus in full bloom'],
            [14, 'cultivation', 'Saffron flower close-up'],
            [3,  'farm',        'Vertical grow racks in full bloom'],
            [15, 'farm',        'A training batch in the grow room'],
            [4,  'cultivation', 'Flowering under full-spectrum LED strips'],
            [9,  'harvest',     'Hand-picked petals and saffron threads'],
            [10, 'farm',        'Climate-controlled grow room'],
            [11, 'farm',        'Inspecting the crop'],
            [2,  'cultivation', 'Blooms under grow lights'],
            [8,  'cultivation', 'Fresh blooms in the trays'],
            [5,  'farm',        'Racks of flowering corms'],
            [12, 'farm',        'Checking flowers on the rack'],
            [6,  'farm',        'Flowering trays, harvest stage'],
            [13, 'farm',        'Visitors at the grow room'],
            [7,  'farm',        'Saffron trays under LED lighting'],
        ];

        foreach ($photos as $i => [$n, $category, $caption]) {
            GalleryItem::create([
                'page_section' => 'gallery',
                'category' => $category,
                'media_type' => 'image',
                'image_path' => $img($n),
                'title' => $caption,
                'alt_text' => $caption,
                'caption' => $caption,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }
}
