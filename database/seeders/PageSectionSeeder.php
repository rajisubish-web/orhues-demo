<?php

namespace Database\Seeders;

use App\Models\PageSection;
use Illuminate\Database\Seeder;

class PageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            // Home page section intros
            ['home', 'who_we_are', 'OUR STORY', 'Crafted with Passion, Defined by Excellence', 'From the ancient saffron fields of inspiration to your kitchen, every thread tells a story of dedication and luxury.', 1],
            ['home', 'benefits',   'WHY CHOOSE ORHUES', 'Our Sacred Saffron Benefits', 'Three pillars that define every batch of orhues saffron.', 2],
            ['home', 'media',      'IN THE SPOTLIGHT', 'Follow Our Saffron Journey', 'In-depth tours, daily glimpses, and stories from our cultivation chambers.', 3],
            ['home', 'gallery',    'OUR GALLERY', 'A Glimpse Into Our World', 'From cultivation chambers to harvest mornings — the heart of orhues in pictures.', 4],
            ['home', 'masterclass','MASTERCLASS', 'Master the Art of Indoor Saffron Farming', 'Twelve modules, five hours of HD video, and certification on completion.', 5],
            ['home', 'masterclass_enroll', 'Limited Enrollment', 'Start Your Cultivation Journey', null, 6],
            ['home', 'testimonials','VOICES', 'What Our Customers Say', 'Stories from chefs, students, and saffron lovers around the world.', 7],
            ['home', 'journal',    'FROM THE JOURNAL', 'Stories from the Fields', 'Insights into cultivation, recipes, wellness, and the global saffron trade.', 8],

            // Heritage page
            ['heritage', 'story',     'OUR BEGINNINGS', 'Where Our Story Began', "Our founder's vision was simple yet audacious: to cultivate the world's most precious spice in the lush terrains of Kerala.", 1],
            ['heritage', 'milestones','THE JOURNEY', 'Milestones of Our Journey', null, 2],
            ['heritage', 'values',    'WHAT WE STAND FOR', 'The Values That Guide Us', null, 3],
            ['heritage', 'kerala',    'KERALA HERITAGE', 'Inspired by Kerala, Crafted for the World', 'We honor the spirit of our land while adopting the most sophisticated technologies of tomorrow. Our facility is a testament to what is possible when heritage meets innovation.', 4],
            ['heritage', 'founder',   'THE VISIONARY', 'A Vision That Continues to Grow', null, 5],
            ['heritage', 'gallery',   'BEHIND THE FILAMENT', 'Harvest & Cultivation', 'A glimpse into the patient craft that brings our saffron to life.', 6],
            ['heritage', 'closing',   'OUR PROMISE', 'Preserving Tradition, Creating the Future', null, 7],

            // Gallery page
            ['gallery', 'featured_video_intro', null, "Inside Kerala's First Premium Indoor Saffron Farm", 'Watch our cinematic story of innovation, soil-less cultivation, and the passion that brings the purest saffron to your table.', 1],
            ['gallery', 'gallery_intro', 'OUR GALLERY', 'A Glimpse Into Our World', null, 2],
            ['gallery', 'documentary_intro', null, 'Farm Documentary Series', null, 3],
            ['gallery', 'cta', null, 'Want to See More Behind the Scenes?', 'Join our community of saffron enthusiasts and get exclusive looks at our innovative cultivation techniques and culinary inspirations.', 4],

            // Blog page
            ['blog', 'hero', 'FROM THE JOURNAL', 'Stories from the Fields', 'Insights into cultivation, recipes, wellness, and the global saffron trade.', 1],

            // Masterclass page
            ['masterclass', 'enroll', 'Limited Enrollment', 'Start Your Cultivation Journey', null, 1],

            // Contact page
            ['contact', 'hero',  null, 'Get in Touch', "We're here to answer your questions, assist with orders, and share our passion for premium saffron.", 1],
            ['contact', 'phone', null, 'Business Phone', null, 2],
            ['contact', 'email', null, 'Business Email', null, 3],
            ['contact', 'social', null, 'Connect', null, 4],

            // Benefits page
            ['benefits', 'cta', null, 'Ready to Experience Premium Saffron?', null, 1],

            // Benefit Detail (shared template)
            ['benefit_detail', 'hero', "Benefit · Nature's Gold", null, null, 1],
            ['benefit_detail', 'why_matters', 'Why It Matters', 'A Quiet Defense, Brewed by Nature', null, 2],
            ['benefit_detail', 'daily_ritual', 'A Daily Ritual', 'Three Quiet Ways to Begin', null, 3],
            ['benefit_detail', 'purity', 'Why Purity Matters', 'The Benefit Is Only as Good as the Saffron That Holds It', null, 4],
            ['benefit_detail', 'related', 'Explore More', 'Related Benefits of Saffron', null, 5],
            ['benefit_detail', 'closing', null, 'Begin Your :title Ritual Today', null, 6],
        ];

        $extras = [
            'heritage.story' => [
                'body' => "By blending ancestral knowledge of the land with modern vertical farming techniques, we've successfully adapted the saffron crocus to a climate once thought impossible for its growth.",
                'body2' => 'True heritage is built through dedication, patience, and the pursuit of excellence.',
            ],
            'heritage.founder' => [
                'body'  => "Our mission extends beyond the harvest. We are committed to creating a legacy of agricultural excellence that inspires local farmers and provides the world with the finest saffron ever tasted.\n\n\"We don't just sell saffron; we sell the result of thousands of hours of dedication, scientific rigor, and a deep love for our cultural heritage.\"",
                'body2' => 'orhues Founder',
            ],
            'heritage.closing' => [
                'cta_label' => 'Explore Our Products',
                'cta_url'   => '/shop',
                'body2'     => 'Learn Our Story',
            ],
            'gallery.cta' => [
                'cta_label' => 'Visit YouTube Channel',
                'cta_url'   => '#',
                'body2'     => 'Follow Us on Instagram',
            ],
            'masterclass.enroll' => [
                'cta_label' => 'Enroll Now',
                'cta_url'   => '/masterclass',
            ],
            'benefits.cta' => [
                'cta_label' => 'Shop Now',
                'cta_url'   => '/shop',
                'body2'     => 'Learn More',
            ],
            'benefit_detail.hero' => [
                'cta_label' => 'Shop Pure Saffron',
                'cta_url'   => '/shop',
            ],
            'benefit_detail.purity' => [
                'cta_label' => 'Visit Our Farms',
                'cta_url'   => '/heritage',
            ],
            'benefit_detail.related' => [
                'cta_label' => 'All Benefits',
                'cta_url'   => '/benefits',
            ],
            'benefit_detail.closing' => [
                'cta_label' => 'Shop Pure Saffron',
                'cta_url'   => '/shop',
            ],
        ];

        foreach ($sections as $i => [$page, $key, $eyebrow, $heading, $subheading, $sort]) {
            $payload = [
                'eyebrow'    => $eyebrow,
                'heading'    => $heading,
                'subheading' => $subheading,
                'sort_order' => $sort,
            ];

            $extraKey = $page.'.'.$key;
            if (isset($extras[$extraKey])) {
                $payload += $extras[$extraKey];
            }

            PageSection::updateOrCreate(
                ['page_slug' => $page, 'section_key' => $key],
                $payload
            );
        }
    }
}
