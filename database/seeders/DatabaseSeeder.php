<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SiteSettingSeeder::class,
            SocialLinkSeeder::class,
            FooterLinkSeeder::class,
            HeroSectionSeeder::class,
            PageSectionSeeder::class,
            LegalPageSectionSeeder::class,
            CounterSeeder::class,
            FeatureCardSeeder::class,
            TestimonialSeeder::class,
            TeamMemberSeeder::class,
            ProductCategorySeeder::class,
            ProductSeeder::class,
            HeritageSeeder::class,
            GalleryItemSeeder::class,
            FaqCategorySeeder::class,
            FaqSeeder::class,
            BlogCategorySeeder::class,
            BlogPostSeeder::class,
            MasterclassCourseSeeder::class,
            MasterclassCurriculumSeeder::class,
            GalleryFilterSeeder::class,
            ContactSubjectSeeder::class,
            LiveContentSeeder::class,
        ]);
    }
}
