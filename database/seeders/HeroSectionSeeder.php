<?php

namespace Database\Seeders;

use App\Models\HeroSection;
use Database\Seeders\Concerns\CopiesSeedImage;
use Illuminate\Database\Seeder;

class HeroSectionSeeder extends Seeder
{
    use CopiesSeedImage;

    public function run(): void
    {
        $heroes = [
            [
                'page_slug' => 'home',
                'eyebrow' => '100% Pure • Hand Harvested • Premium Grade',
                'headline' => "Experience the World's Most Precious Spice",
                'subheadline' => 'Authentic premium saffron sourced directly from trusted farms, delivering unmatched purity, aroma, and quality. Elevate your culinary creations.',
                'cta_primary_label' => 'Shop Premium Saffron',
                'cta_primary_url' => '/shop',
                'cta_secondary_label' => 'Learn More',
                'cta_secondary_url' => '/heritage',
                'background_image_path' => $this->copySeedImage('assets/images/saffron-crocus-bloom.webp'),
                'background_image_alt' => 'Saffron crocus flowers in bloom under grow lights',
            ],
            [
                'page_slug' => 'heritage',
                'eyebrow' => 'OUR HERITAGE',
                'headline' => 'Rooted in Tradition, Driven by Excellence',
                'subheadline' => 'A journey of passion, innovation, and dedication that brought premium saffron cultivation to Kerala.',
                'cta_primary_label' => 'Explore Our Story',
                'cta_primary_url' => '#story',
                'cta_secondary_label' => null,
                'cta_secondary_url' => null,
                'background_image_path' => $this->copySeedImage('assets/images/kerala-landscape.webp'),
                'background_image_alt' => 'Heritage Kerala landscape',
            ],
            [
                'page_slug' => 'gallery',
                'eyebrow' => 'OUR GALLERY',
                'headline' => 'Experience Our Journey Through Every Frame',
                'subheadline' => 'A visual chronicle of indoor saffron cultivation — from corm to crimson thread, captured in moments of craft and care.',
                'cta_primary_label' => null,
                'cta_primary_url' => null,
                'cta_secondary_label' => null,
                'cta_secondary_url' => null,
                'background_image_path' => $this->copySeedImage('assets/images/growing-chamber.webp'),
                'background_image_alt' => 'Indoor saffron cultivation chamber',
            ],
            [
                'page_slug' => 'shop',
                'eyebrow' => 'SHOP COLLECTION',
                'headline' => 'Luxury Saffron, Crafted by Hand',
                'subheadline' => 'Discover our curated collection of premium saffron threads, infusions, and gift sets — each batch lab-tested for purity.',
                'cta_primary_label' => 'Shop All',
                'cta_primary_url' => '#products',
                'cta_secondary_label' => null,
                'cta_secondary_url' => null,
                'background_image_path' => $this->copySeedImage('assets/images/kerala-indoor-saffron.webp'),
                'background_image_alt' => 'Indoor saffron cultivation in Kerala',
            ],
            [
                'page_slug' => 'masterclass',
                'eyebrow' => 'LEARN FROM THE EXPERT',
                'headline' => 'Master the Art of Indoor Saffron Farming',
                'subheadline' => 'A comprehensive program for aspiring growers — from corm selection to ISO Grade 1 cure, taught by the team behind orhues.',
                'cta_primary_label' => 'Enroll Now',
                'cta_primary_url' => '#enroll',
                'cta_secondary_label' => 'View Curriculum',
                'cta_secondary_url' => '#curriculum',
                'background_image_path' => $this->copySeedImage('assets/images/growing-chamber.webp'),
                'background_image_alt' => 'Indoor saffron masterclass',
            ],
            [
                'page_slug' => 'contact',
                'eyebrow' => 'GET IN TOUCH',
                'headline' => "Let's Talk Saffron",
                'subheadline' => "Whether it's wholesale, media, or culinary questions — our team is happy to help.",
                'cta_primary_label' => null,
                'cta_primary_url' => null,
                'cta_secondary_label' => null,
                'cta_secondary_url' => null,
                'background_image_path' => $this->copySeedImage('assets/images/kerala-indoor-saffron.webp'),
                'background_image_alt' => 'Contact orhues',
            ],
        ];

        foreach ($heroes as $hero) {
            HeroSection::updateOrCreate(
                ['page_slug' => $hero['page_slug']],
                array_merge($hero, ['is_active' => true])
            );
        }
    }
}
