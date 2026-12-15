<?php

namespace Database\Seeders;

use App\Models\FeatureCard;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeatureCardSeeder extends Seeder
{
    /**
     * The sections this seeder is responsible for.
     *
     * feature_cards is shared by every page, and five of its sections —
     * our_services, technology, infrastructure_features, infrastructure_process
     * and masterclass_features — are seeded by migrations instead
     * (2026_09_21_000003 and 2026_09_28_000004), not here. An unscoped
     * `FeatureCard::query()->delete()` used to take those out too, so running
     * `db:seed` emptied the Services, Technology and Infrastructure pages.
     */
    private const OWNED_SECTIONS = [
        'home_benefits',
        'home_trust_badges',
        'services',
        'shop_trust',
        'class_glance',
        'gallery_social',
        'gallery_documentary',
        'benefit_highlights',
    ];

    public function run(): void
    {
        DB::transaction(function () {
            FeatureCard::query()->whereIn('section', self::OWNED_SECTIONS)->delete();

            $homeBenefits = [
                [
                    'slug' => 'antioxidants',
                    'icon' => 'spa',
                    'title' => 'Rich in Antioxidants',
                    'description' => 'Help protect cells from oxidative stress and support overall vitality with potent natural compounds.',
                    'body' => "Saffron's crimson threads are rich in crocin, picrocrocin and safranal — bio-active compounds that act as quiet defenders of the body's most delicate systems.\n\nResearch suggests these antioxidants help neutralise the free radicals produced by sun, stress and pollution, supporting healthy ageing from the inside.",
                    'quote_text' => 'A measured ritual, sip by sip.',
                    'purity_note' => "Saffron's most precious compounds are delicate — heat, light and time erode them. Our indoor Kerala farms allow us to harvest at the peak of the bloom and seal threads within forty-eight hours, so what you steep is as alive as the day it was picked.",
                    'ritual_steps' => [
                        ['title' => 'Morning Golden Milk', 'description' => 'Three threads bloomed in two tablespoons of warm water, then folded into hot milk with a whisper of cardamom.', 'meta' => '5 minutes · 3 threads'],
                        ['title' => 'Afternoon Tisane', 'description' => 'A slow infusion with rose petals and honey — the colour will unfurl as a deep amber within minutes.', 'meta' => '7 minutes · 4 threads'],
                        ['title' => 'Evening Rice or Risotto', 'description' => 'Threads bloomed in stock turn an ordinary grain into the kind of supper that asks to be eaten slowly.', 'meta' => '25 minutes · 6 threads'],
                    ],
                ],
                [
                    'slug' => 'positive-mood',
                    'icon' => 'mood',
                    'title' => 'Supports Positive Mood',
                    'description' => 'Promoting emotional well-being and balance through natural properties treasured in traditional practices.',
                    'body' => "Saffron has been studied for its gentle uplifting properties, helping to support emotional balance and well-being.\n\nIts warm, golden essence is woven into rituals across the world — a small luxury that lifts the everyday.",
                    'quote_text' => 'A quiet warmth, brewed slowly.',
                    'purity_note' => 'Authentic saffron supports a calm, balanced state when consumed daily — but only if its bio-actives are intact. Our indoor cultivation preserves them in full.',
                    'ritual_steps' => [
                        ['title' => 'Morning Mood Tea', 'description' => 'Two threads steeped in hot water with a slice of fresh ginger.', 'meta' => '4 minutes · 2 threads'],
                        ['title' => 'Midday Breath', 'description' => 'A small cup of warm saffron-infused water, taken slowly between calls.', 'meta' => '3 minutes · 2 threads'],
                        ['title' => 'Evening Wind-Down', 'description' => 'Warm milk with honey and three threads — sit, sip, and let the day soften.', 'meta' => '6 minutes · 3 threads'],
                    ],
                ],
                [
                    'slug' => 'skin-beauty',
                    'icon' => 'face_retouching_natural',
                    'title' => 'Skin & Beauty Support',
                    'description' => 'For a radiant and healthy appearance, saffron offers unique properties that have been part of beauty rituals for generations.',
                    'body' => "From the courts of ancient Persia to modern apothecaries, saffron has been celebrated for its skin-loving properties.\n\nIts natural compounds may support an even, luminous complexion when incorporated into a gentle daily ritual.",
                    'quote_text' => 'Beauty, brewed from the bloom.',
                    'purity_note' => 'Only pure, single-origin saffron carries the full spectrum of its skin-loving compounds. Anything less is colour without character.',
                    'ritual_steps' => [
                        ['title' => 'Saffron Face Mist', 'description' => 'Three threads infused in rose water overnight — mist morning and night.', 'meta' => 'Overnight infusion · 3 threads'],
                        ['title' => 'Golden Honey Mask', 'description' => 'Bloomed threads stirred into raw honey, applied for fifteen minutes.', 'meta' => '15 minutes · 4 threads'],
                        ['title' => 'Bedtime Tonic', 'description' => 'Warm milk with two threads, sipped before sleep for inside-out radiance.', 'meta' => '5 minutes · 2 threads'],
                    ],
                ],
                [
                    'slug' => 'enhances-flavor',
                    'icon' => 'restaurant',
                    'title' => 'Enhances Food & Flavor',
                    'description' => 'Distinctive aroma, subtle earthy flavor, and signature golden color for culinary masterpieces.',
                    'body' => "A few threads transform a dish — saffron lends colour, perfume and a quiet richness that no shortcut can match.\n\nFrom paella to biryani, from risotto to dessert, it is the world's most precious seasoning.",
                    'quote_text' => 'A few threads, a different meal.',
                    'purity_note' => 'Cheap or adulterated saffron will colour but not perfume. Single-origin, hand-harvested threads carry the full aromatic profile that chefs prize.',
                    'ritual_steps' => [
                        ['title' => 'Bloom in Warm Water', 'description' => 'Always bloom threads in two tablespoons of warm water for ten minutes before use.', 'meta' => '10 minutes · 6 threads'],
                        ['title' => 'Add at the Right Moment', 'description' => 'Stir the infusion in at the end of cooking for the brightest aroma and colour.', 'meta' => 'Last 5 minutes · — '],
                        ['title' => 'Finish with a Flourish', 'description' => 'A few whole threads scattered on top of the finished dish make the moment.', 'meta' => 'At plating · 3 threads'],
                    ],
                ],
                [
                    'slug' => 'daily-wellness',
                    'icon' => 'self_improvement',
                    'title' => 'Daily Wellness',
                    'description' => 'A premium natural ingredient seamlessly integrating into daily rituals for holistic wellness.',
                    'body' => "Small daily rituals compound over time — a few threads in your morning routine become a quiet form of self-care.\n\nA pinch of saffron is enough; consistency is everything.",
                    'quote_text' => 'A small luxury, daily.',
                    'purity_note' => 'Daily rituals only deliver when the source is consistent and pure. Our batch-tested threads make daily use simple and safe.',
                    'ritual_steps' => [
                        ['title' => 'Sunrise Sip', 'description' => 'Two threads bloomed in warm water, taken first thing.', 'meta' => '5 minutes · 2 threads'],
                        ['title' => 'Midday Pause', 'description' => 'A small glass of saffron tonic with a squeeze of lemon.', 'meta' => '4 minutes · 2 threads'],
                        ['title' => 'Evening Tonic', 'description' => 'Warm milk, cardamom and three threads — the close of the day.', 'meta' => '6 minutes · 3 threads'],
                    ],
                ],
                [
                    'slug' => 'pure-natural',
                    'icon' => 'verified',
                    'title' => 'Pure & Natural',
                    'description' => 'An unwavering focus on quality, authenticity, and sustainable sourcing for the purest experience.',
                    'body' => "Every batch of orhues saffron is lab-tested for the three signature compounds — crocin, picrocrocin and safranal — and verified against the highest international grade.\n\nNo dyes. No additives. Just the bloom, dried at the right moment.",
                    'quote_text' => 'No additives. No shortcuts.',
                    'purity_note' => 'Up to 80% of saffron sold globally is adulterated. Our chain of custody is short, transparent and independently verified.',
                    'ritual_steps' => [
                        ['title' => 'Inspect the Threads', 'description' => 'True saffron has a trumpet-shaped stigma, not a smooth strand.', 'meta' => 'Visual check · — '],
                        ['title' => 'Test the Water', 'description' => 'A few threads in cold water should release colour slowly, not instantly.', 'meta' => '5 minutes · 3 threads'],
                        ['title' => 'Smell the Bloom', 'description' => 'A honeyed, hay-like perfume is the mark of authentic saffron.', 'meta' => 'Aroma check · — '],
                    ],
                ],
            ];

            foreach ($homeBenefits as $i => $card) {
                FeatureCard::create(array_merge($card, [
                    'section' => 'home_benefits',
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]));
            }

            $services = [
                ['icon' => 'smart_display', 'title' => 'YouTube',   'eyebrow' => '84K Subscribers',  'description' => 'In-depth tours and cultivation science.'],
                ['icon' => 'photo_camera',  'title' => 'Instagram', 'eyebrow' => '120K Followers',   'description' => 'Daily glimpses of our blooming flowers.'],
                ['icon' => 'thumb_up',      'title' => 'Facebook',  'eyebrow' => '45K Likes',        'description' => 'Community updates and recipes.'],
                ['icon' => 'work',          'title' => 'LinkedIn',  'eyebrow' => '12K Connections',  'description' => 'Business insights and wholesale news.'],
            ];

            foreach ($services as $i => $card) {
                FeatureCard::create(array_merge($card, [
                    'section' => 'services',
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]));
            }

            $trustBadges = [
                ['icon' => 'verified',            'title' => '100% Pure'],
                ['icon' => 'science',             'title' => 'Lab Tested'],
                ['icon' => 'energy_savings_leaf', 'title' => 'Ethically Sourced'],
                ['icon' => 'flight',              'title' => 'Worldwide Shipping'],
            ];

            foreach ($trustBadges as $i => $card) {
                FeatureCard::create(array_merge($card, [
                    'section' => 'home_trust_badges',
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]));
            }

            $classGlance = [
                ['icon' => 'construction', 'title' => 'Practical, step-by-step training'],
                ['icon' => 'home_work', 'title' => 'Indoor saffron cultivation and farm setup guidance'],
                ['icon' => 'sensors', 'title' => 'IoT and automation fundamentals'],
                ['icon' => 'workspace_premium', 'title' => 'Certificate provided on successful completion'],
                ['icon' => 'support_agent', 'title' => 'Post-training guidance and support'],
            ];

            foreach ($classGlance as $i => $card) {
                FeatureCard::create(array_merge($card, [
                    'section' => 'class_glance',
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]));
            }

            $shopTrust = [
                ['icon' => 'verified',       'title' => '100% Pure'],
                ['icon' => 'science',        'title' => 'Quality Tested'],
                ['icon' => 'lock',           'title' => 'Secure Checkout'],
                ['icon' => 'local_shipping', 'title' => 'Fast Delivery'],
                ['icon' => 'redeem',         'title' => 'Premium Packaging'],
            ];

            foreach ($shopTrust as $i => $card) {
                FeatureCard::create(array_merge($card, [
                    'section' => 'shop_trust',
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]));
            }

            $gallerySocial = [
                ['icon' => 'smart_display', 'title' => 'YouTube',   'eyebrow' => '84K Subscribers',  'description' => 'Long-form documentaries and detailed farm updates.', 'link_url' => '#', 'link_label' => 'View Profile'],
                ['icon' => 'photo_camera',  'title' => 'Instagram', 'eyebrow' => '120K Followers',   'description' => 'Aesthetically pleasing daily life at the farm.', 'link_url' => '#', 'link_label' => 'View Profile'],
                ['icon' => 'corporate_fare','title' => 'LinkedIn',  'eyebrow' => '12K Connections',  'description' => 'Agri-tech insights and corporate partnerships.', 'link_url' => '#', 'link_label' => 'View Profile'],
            ];

            foreach ($gallerySocial as $i => $card) {
                FeatureCard::create(array_merge($card, [
                    'section' => 'gallery_social',
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]));
            }

            // Root-relative, never asset(): these land in a column the views
            // emit verbatim as a src, so calling asset() here would bake the
            // seeding machine's APP_URL into the database and follow the rows
            // to every other environment.
            $documentary = [
                ['eyebrow' => 'Episode 01', 'title' => 'The Foundation & Setup',       'image_url' => '/assets/images/kerala-indoor-saffron.webp', 'link_url' => '#'],
                ['eyebrow' => 'Episode 02', 'title' => 'Cultivation & Monitoring',     'image_url' => '/assets/images/cultivation-process.webp',  'link_url' => '#'],
                ['eyebrow' => 'Episode 03', 'title' => 'The Art of Harvesting',        'image_url' => '/assets/images/harvest-season.webp',       'link_url' => '#'],
            ];

            foreach ($documentary as $i => $card) {
                FeatureCard::create(array_merge($card, [
                    'section' => 'gallery_documentary',
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]));
            }

            $benefitHighlights = [
                ['icon' => 'science',  'title' => '150+', 'description' => 'Bio-active Compounds'],
                ['icon' => 'favorite', 'title' => '3x',   'description' => 'Concentrated Crocin'],
                ['icon' => 'eco',      'title' => '100%', 'description' => 'Pure Single Origin'],
                ['icon' => 'verified', 'title' => '48h',  'description' => 'Harvest to Vessel'],
            ];

            foreach ($benefitHighlights as $i => $card) {
                FeatureCard::create(array_merge($card, [
                    'section' => 'benefit_highlights',
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]));
            }
        });
    }
}
