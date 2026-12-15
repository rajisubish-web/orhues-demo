<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Starter content for the new Services, Class, Infrastructure, Technology and
 * Articles pages, plus the home page's Services and Technology bands.
 *
 * Everything is inserted only when absent, so re-running on a site where the
 * client has already edited the copy never overwrites it.
 *
 * Note: the older `services` feature-card section holds the gallery's social
 * channels, so the two offerings use `our_services` instead.
 */
return new class extends Migration
{
    private const SERVICE_SECTIONS = ['our_services', 'technology', 'infrastructure_features', 'infrastructure_process'];

    private const PAGES = ['services', 'infrastructure', 'technology', 'articles'];

    private const ARTICLE_SLUGS = [
        'indoor-saffron-farming-in-kerala-beginners-guide',
        'how-to-spot-pure-saffron',
        'inside-a-climate-controlled-saffron-grow-room',
    ];

    public function up(): void
    {
        $now = now();

        DB::transaction(function () use ($now) {
            $this->cards($now);
            $this->heroes($now);
            $this->sections($now);
            $this->articles($now);
        });

        PageCache::flush();
    }

    public function down(): void
    {
        DB::table('feature_cards')->whereIn('section', self::SERVICE_SECTIONS)->delete();
        DB::table('hero_sections')->whereIn('page_slug', self::PAGES)->delete();
        DB::table('page_sections')->whereIn('page_slug', self::PAGES)->delete();
        DB::table('page_sections')->where('page_slug', 'home')->whereIn('section_key', ['services', 'technology'])->delete();
        DB::table('blog_posts')->whereIn('slug', self::ARTICLE_SLUGS)->delete();

        PageCache::flush();
    }

    private function cards($now): void
    {
        $cards = [
            'our_services' => [
                [
                    'slug' => 'class', 'icon' => 'school', 'eyebrow' => 'Hands-on training',
                    'title' => 'Class',
                    'description' => 'Offline, hands-on training in indoor saffron cultivation, from corm selection and climate control to harvest, drying and grading.',
                    'image_url' => '/assets/images/growing-chamber.webp',
                    'link_url' => '/services/class', 'link_label' => 'Explore the class',
                ],
                [
                    'slug' => 'infrastructure', 'icon' => 'domain', 'eyebrow' => 'Grow-room set-up',
                    'title' => 'Infrastructure',
                    'description' => 'Design and installation of climate-controlled saffron grow rooms: racks, lighting, cooling and monitoring built for Kerala conditions.',
                    'image_url' => '/assets/images/cultivation-process.webp',
                    'link_url' => '/services/infrastructure', 'link_label' => 'Explore infrastructure',
                ],
            ],
            'technology' => [
                ['icon' => 'thermostat', 'title' => 'Precision Climate Control', 'description' => 'Temperature and humidity cycles that recreate the Kashmir seasons indoors, day and night, all year round.'],
                ['icon' => 'wb_sunny', 'title' => 'Spectrum-Tuned LED Lighting', 'description' => 'LED arrays deliver the light each growth stage needs, without the heat of conventional lamps.'],
                ['icon' => 'sensors', 'title' => 'IoT Monitoring', 'description' => 'Sensors log temperature, humidity, CO₂ and light every minute and alert us the moment conditions drift.'],
                ['icon' => 'air', 'title' => 'Clean-Air Circulation', 'description' => 'Filtered airflow keeps the growing room free of dust, mould and pests, with no chemical sprays.'],
                ['icon' => 'water_drop', 'title' => 'Soil-Free Corm Care', 'description' => 'Corms rest in clean trays under controlled moisture, giving cleaner flowers and healthier corms every season.'],
                ['icon' => 'biotech', 'title' => 'Lab-Verified Grading', 'description' => 'Every harvest is tested for crocin, safranal and picrocrocin, so the grade on the label is the grade in the jar.'],
            ],
            'infrastructure_features' => [
                ['icon' => 'design_services', 'title' => 'Grow-Room Design', 'description' => 'Layouts planned around your space, budget and target yield, with insulation and airflow worked out first.'],
                ['icon' => 'ac_unit', 'title' => 'Climate Systems', 'description' => 'Cooling, heating and humidity control sized to hold each growth stage steady through Kerala summers.'],
                ['icon' => 'shelves', 'title' => 'Vertical Racking', 'description' => 'Food-grade multi-tier racks that multiply growing area without multiplying the floor you need.'],
                ['icon' => 'lightbulb', 'title' => 'Lighting Rigs', 'description' => 'Efficient LED fixtures mounted and timed for flowering, installed and tested before hand-over.'],
                ['icon' => 'monitoring', 'title' => 'Monitoring & Automation', 'description' => 'Sensors, controllers and phone alerts so the room runs itself, and you know the moment it doesn\'t.'],
                ['icon' => 'support_agent', 'title' => 'Training & Support', 'description' => 'Your team learns to run the room, and we stay on call through the first full season.'],
            ],
            'infrastructure_process' => [
                ['icon' => 'forum', 'title' => 'Consultation', 'description' => 'We visit or video-call to understand your space, goals and budget.'],
                ['icon' => 'architecture', 'title' => 'Design & Quote', 'description' => 'A detailed layout, equipment list and transparent quotation.'],
                ['icon' => 'construction', 'title' => 'Installation', 'description' => 'Our team builds, wires and commissions the grow room on site.'],
                ['icon' => 'verified', 'title' => 'Hand-over', 'description' => 'Testing, training and season-one support until your first harvest.'],
            ],
        ];

        foreach ($cards as $section => $rows) {
            if (DB::table('feature_cards')->where('section', $section)->exists()) {
                continue;
            }

            foreach ($rows as $i => $row) {
                DB::table('feature_cards')->insert($row + [
                    'section' => $section,
                    'sort_order' => $i,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    private function heroes($now): void
    {
        $heroes = [
            'services' => ['Our Services', 'Training and grow-room infrastructure to help you cultivate premium saffron indoors, anywhere in India.', 'growing-chamber.webp', 'Saffron growing chamber'],
            'infrastructure' => ['Infrastructure', 'Climate-controlled saffron grow rooms, designed, built and commissioned by the team that runs our own.', 'cultivation-process.webp', 'Indoor saffron cultivation racks'],
            'technology' => ['Technology', 'The systems that let us grow Kashmir-grade saffron in the heart of Kerala.', 'quality-testing.webp', 'Saffron quality testing'],
            'articles' => ['Articles', 'In-depth guides on cultivation, quality and the craft of indoor saffron.', 'saffron-threads.webp', 'Saffron threads'],
        ];

        foreach ($heroes as $slug => [$headline, $sub, $image, $alt]) {
            if (DB::table('hero_sections')->where('page_slug', $slug)->exists()) {
                continue;
            }

            DB::table('hero_sections')->insert([
                'page_slug' => $slug,
                'headline' => $headline,
                'subheadline' => $sub,
                'background_image_path' => $this->copyImage($image),
                'background_image_alt' => $alt,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function sections($now): void
    {
        $sections = [
            ['home', 'services', 'Our Services', 'Grow With Orhues', 'From hands-on training to complete grow-room set-ups, everything you need to cultivate saffron indoors.'],
            ['home', 'technology', 'Technology', 'The Science Behind Every Strand', 'Precision systems recreate the Kashmir valley indoors, so every harvest meets the same exacting standard.'],
            ['services', 'offerings', 'What We Offer', 'Two Ways to Grow With Us', 'Learn the craft in our class, or let us build the room you will grow in.'],
            ['services', 'why', 'Why Orhues', 'Built on Our Own Harvests', 'Everything we teach and install is what we use in our own grow rooms in Thrissur.'],
            ['services', 'cta', 'Get Started', 'Not Sure Where to Begin?', 'Tell us about your space and goals, and we will suggest the right path.'],
            ['infrastructure', 'intro', 'Grow-Room Set-Up', 'A Kashmir Climate, Built Indoors', 'We design and install turnkey indoor saffron facilities, from a single room to a commercial unit.'],
            ['infrastructure', 'features', 'What We Build', 'Everything Your Grow Room Needs', 'Each system is chosen and tuned for saffron, not adapted from generic hydroponics.'],
            ['infrastructure', 'process', 'How It Works', 'From First Call to First Harvest', 'A clear four-step process with one team responsible from start to finish.'],
            ['infrastructure', 'cta', 'Plan Your Grow Room', 'Ready to Build?', 'Share your space and budget and we will come back with a layout and a quote.'],
            ['technology', 'intro', 'How We Grow', 'Engineered for Purity', 'Saffron is unforgiving: a few degrees off and the flowers never come. These are the systems that keep every season on track.'],
            ['technology', 'cta', 'See It for Yourself', 'Bring This Technology Home', 'Our infrastructure team installs the same systems in grow rooms across India.'],
        ];

        $bodies = [
            'infrastructure.intro' => "Every Orhues grow room starts from the conditions saffron needs: cool, dry dormancy, a sharp autumn drop in temperature, and steady humidity through flowering.\n\nWe engineer the insulation, climate, lighting and monitoring around those cycles, then train your team to run it, so your first harvest isn't a guess.",
        ];

        foreach ($sections as $i => [$page, $key, $eyebrow, $heading, $sub]) {
            if (DB::table('page_sections')->where('page_slug', $page)->where('section_key', $key)->exists()) {
                continue;
            }

            DB::table('page_sections')->insert([
                'page_slug' => $page,
                'section_key' => $key,
                'eyebrow' => $eyebrow,
                'heading' => $heading,
                'subheading' => $sub,
                'body' => $bodies["{$page}.{$key}"] ?? null,
                'image_path' => $page === 'infrastructure' && $key === 'intro' ? $this->copyImage('growing-chamber.webp') : null,
                'sort_order' => $i,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function articles($now): void
    {
        $category = fn (string $slug) => DB::table('blog_categories')->where('slug', $slug)->value('id');

        $articles = [
            [
                'slug' => self::ARTICLE_SLUGS[0],
                'title' => "Indoor Saffron Farming in Kerala: A Beginner's Guide",
                'excerpt' => 'Saffron has always belonged to cold valleys. Here is how a climate-controlled room lets you grow it in the tropics, and what it takes to start.',
                'category' => 'cultivation',
                'image' => 'cultivation-process.webp',
                'days' => 3,
                'body' => '<p>Saffron (<em>Crocus sativus</em>) flowers only after a warm, dry summer dormancy followed by a sharp autumn drop in temperature. In Kerala, the outdoors never delivers that signal, but a well-built indoor room can.</p><h2>What the corms need</h2><p>Healthy corms, a dormancy period around 25&nbsp;°C, then a flowering window between 15 and 17&nbsp;°C with humidity held near 60&nbsp;%. Light matters less than temperature, but a steady photoperiod keeps flowering even.</p><h2>The minimum set-up</h2><ul><li>An insulated room with a reliable cooling unit</li><li>Multi-tier racks with shallow, clean trays</li><li>A humidifier / dehumidifier pair</li><li>Sensors for temperature and humidity with alerts</li></ul><h2>Your first season</h2><p>Expect the first flowers six to eight weeks after the temperature drop. Harvest in the early morning, separate the red stigmas the same day, and dry them gently. Most beginners are surprised by how little saffron each flower gives, and by how much care those few threads deserve.</p>',
            ],
            [
                'slug' => self::ARTICLE_SLUGS[1],
                'title' => 'How to Spot Pure Saffron: Five Simple Tests',
                'excerpt' => "Saffron is the world's most adulterated spice. These quick checks help you tell genuine threads from dyed fakes before you cook with them.",
                'category' => 'saffron-benefits',
                'image' => 'quality-testing.webp',
                'days' => 10,
                'body' => '<p>Because it is so valuable, saffron is often cut with dyed corn silk, safflower or even shredded paper. You do not need a lab to catch most fakes.</p><h2>1. The water test</h2><p>Drop a few threads into warm water. Real saffron releases a golden-yellow colour slowly over 10–15 minutes and the threads stay red. Fakes bleed red instantly.</p><h2>2. The shape</h2><p>Each genuine thread is trumpet-shaped, flaring at one end. Uniform, straight strands are a warning sign.</p><h2>3. The smell</h2><p>Pure saffron smells sweet and hay-like, never chemical.</p><h2>4. The taste</h2><p>It tastes slightly bitter, not sweet, even though the aroma is sweet.</p><h2>5. The rub</h2><p>Rub a moistened thread between your fingers. Real saffron leaves a yellow stain; dyed fakes leave red.</p><blockquote>Every Orhues batch is lab-graded, and the report is available on request.</blockquote>',
            ],
            [
                'slug' => self::ARTICLE_SLUGS[2],
                'title' => 'Inside a Climate-Controlled Saffron Grow Room',
                'excerpt' => 'A walk through the systems behind our harvests, from the racks and lights to the sensors that watch the room around the clock.',
                'category' => 'cultivation',
                'image' => 'growing-chamber.webp',
                'days' => 18,
                'body' => '<p>From the outside, our grow room looks like any insulated store room. Inside, every element exists to recreate a Kashmir autumn.</p><h2>Climate</h2><p>A dedicated cooling system and paired humidity controls hold each stage of the cycle within a degree. The shift from dormancy to flowering is programmed, not left to the weather.</p><h2>Racks and light</h2><p>Food-grade racks stack the corm trays five tiers high. LED strips run on timers above each tier, giving even light with almost no added heat.</p><h2>Monitoring</h2><p>Sensors on every rack report to a controller that logs readings each minute and sends an alert if anything drifts. It is the reason we can promise the same quality every season.</p><p>This is the same set-up our infrastructure team builds for growers across India.</p>',
            ],
        ];

        foreach ($articles as $article) {
            if (DB::table('blog_posts')->where('slug', $article['slug'])->exists()) {
                continue;
            }

            DB::table('blog_posts')->insert([
                'blog_category_id' => $category($article['category']),
                'type' => 'article',
                'title' => $article['title'],
                'slug' => $article['slug'],
                'excerpt' => $article['excerpt'],
                'body' => $article['body'],
                'cover_image_path' => $this->copyImage($article['image']),
                'author_name' => 'Orhues Team',
                'is_featured' => false,
                'published_at' => $now->copy()->subDays($article['days']),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /** storage is gitignored, so bundled images are copied onto the public disk first. */
    private function copyImage(string $file): ?string
    {
        $source = public_path('assets/images/'.$file);
        $dest = 'seed/'.$file;

        if (! file_exists($source)) {
            return null;
        }

        if (! Storage::disk('public')->exists($dest)) {
            Storage::disk('public')->put($dest, file_get_contents($source));
        }

        return $dest;
    }
};
