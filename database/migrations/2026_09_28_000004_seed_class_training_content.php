<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The Class page now sells the Indoor Saffron Cultivation Training (1-day
 * offline or 3-day online, 7 modules) instead of the old $299 online course.
 * Replace the course record, curriculum and class FAQs, and seed the formats,
 * batches, glance list and page copy the redesigned page reads. Everything
 * stays editable under Website Pages → Masterclass.
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // Course record: the title, price and tagline reach the home slide and the header popup too.
        $course = [
            'title' => 'Indoor Saffron Cultivation Training',
            'tagline' => '1-day offline or 3-day online training · from ₹8,000 + GST',
            'description' => 'A practical, step-by-step programme that takes you through the complete fundamentals of '
                .'growing saffron indoors — the crop, the materials, cultivation practice, environmental control, '
                .'IoT automation and the business basics — taught by the team that runs our own grow rooms in Thrissur.',
            'price' => 8000,
            'currency' => 'INR',
            'modules_count' => 7,
            'video_hours' => null,
            'assets_count' => 0,
            'has_certification' => true,
            'guarantee_text' => null,
            'cta_label' => 'Book Your Seat',
            'cta_url' => '#book',
            'updated_at' => $now,
        ];
        if (DB::table('masterclass_course')->exists()) {
            DB::table('masterclass_course')->where('id', DB::table('masterclass_course')->min('id'))->update($course);
        } else {
            DB::table('masterclass_course')->insert($course + ['created_at' => $now]);
        }

        // Curriculum: the 7-module programme.
        DB::table('masterclass_curriculum')->delete();
        $modules = [
            ['Understanding Saffron & the Crop', 'Crocus sativus, its growth cycle, what makes saffron valuable and why it can be grown indoors.'],
            ['Materials, Corms & Room Setup', 'Choosing and preparing corms, and the racks, trays, lighting and equipment an indoor setup needs.'],
            ['Cultivation Practices', 'Planting, care through each growth stage, nutrition, hygiene and preventing pests and disease.'],
            ['Environmental Control', 'Managing temperature, humidity, light cycles and airflow so the crop flowers on schedule.'],
            ['IoT & Automation Fundamentals', 'Sensors, controllers and dashboards that monitor and manage the key cultivation parameters — no coding needed.'],
            ['Harvesting, Drying & Grading', 'Picking flowers, separating stigmas, drying and curing, and judging quality and grade.'],
            ['Business Basics & Getting Started', 'Setup costs, scale, corm sourcing, selling your saffron and planning your first cultivation cycle.'],
        ];
        foreach ($modules as $i => [$title, $description]) {
            DB::table('masterclass_curriculum')->insert([
                'module_number' => $i + 1,
                'title' => $title,
                'description' => $description,
                'duration_label' => null,
                'sort_order' => $i + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Training formats.
        DB::table('class_formats')->delete();
        DB::table('class_formats')->insert([
            [
                'key' => 'offline', 'title' => '1-Day Offline Training', 'duration_label' => '1 day, in person',
                'time_label' => '10:00 AM – 5:00 PM', 'summary' => 'Complete 7-module practical training session',
                'price' => 10000, 'price_note' => '+ GST', 'image_path' => 'seed/growing-chamber.webp',
                'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'key' => 'online', 'title' => '3-Day Online Training', 'duration_label' => '3 evenings, live online',
                'time_label' => '7:00 PM – 9:00 PM', 'summary' => 'Complete 7-module training program',
                'price' => 8000, 'price_note' => '+ GST', 'image_path' => 'seed/cultivation-process.webp',
                'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now,
            ],
        ]);

        // Sample upcoming batches — the admin corrects dates and seats.
        if (! DB::table('class_batches')->exists()) {
            DB::table('class_batches')->insert([
                [
                    'batch_number' => 22, 'format' => 'offline', 'starts_on' => '2026-10-18', 'ends_on' => null,
                    'time_label' => '10:00 AM – 5:00 PM', 'location' => 'Orhues facility, Thrissur, Kerala',
                    'total_seats' => 12, 'seats_booked' => 7, 'status' => 'open', 'is_active' => true,
                    'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now,
                ],
                [
                    'batch_number' => 23, 'format' => 'online', 'starts_on' => '2026-10-27', 'ends_on' => '2026-10-29',
                    'time_label' => '7:00 PM – 9:00 PM', 'location' => 'Live online (Google Meet)',
                    'total_seats' => 25, 'seats_booked' => 9, 'status' => 'open', 'is_active' => true,
                    'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now,
                ],
            ]);
        }

        // "Training at a Glance".
        DB::table('feature_cards')->where('section', 'class_glance')->delete();
        $glance = [
            ['construction', 'Practical, step-by-step training'],
            ['home_work', 'Indoor saffron cultivation and farm setup guidance'],
            ['sensors', 'IoT and automation fundamentals'],
            ['workspace_premium', 'Certificate provided on successful completion'],
            ['support_agent', 'Post-training guidance and support'],
        ];
        foreach ($glance as $i => [$icon, $title]) {
            DB::table('feature_cards')->insert([
                'section' => 'class_glance', 'icon' => $icon, 'title' => $title,
                'sort_order' => $i + 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // Track-record figures.
        foreach ([
            ['masterclass.batches_completed', 'Class — batches completed', '21', 60],
            ['masterclass.students_trained', 'Class — students trained', '100', 61],
        ] as [$key, $label, $value, $sort]) {
            DB::table('site_settings')->updateOrInsert(
                ['key' => $key],
                ['group' => 'masterclass', 'label' => $label, 'value' => $value, 'type' => 'string', 'sort_order' => $sort, 'updated_at' => $now, 'created_at' => $now],
            );
        }

        // Page copy, one row per section.
        $sections = [
            'intro' => ['eyebrow' => 'Masterclass', 'heading' => 'Indoor Saffron Cultivation Training',
                'body' => 'Learn to grow saffron indoors with the team behind Orhues. Our practical training covers everything from understanding the crop and setting up a controlled grow room to automation, harvest and the business side — so you leave ready to plan your own cultivation setup.'],
            'formats' => ['eyebrow' => 'Two Ways to Learn', 'heading' => 'Choose Your Training Format'],
            'glance' => ['eyebrow' => 'Our Track Record', 'heading' => 'Training at a Glance'],
            'batches' => ['eyebrow' => 'Upcoming Training Batch', 'heading' => 'Upcoming Batches',
                'body' => 'Seats are limited so every participant gets hands-on attention. Availability below is updated by our team as bookings are confirmed.'],
            'modules' => ['eyebrow' => 'What You Will Get', 'heading' => '7-Module Training Program',
                'body' => 'The training covers the complete fundamentals of indoor saffron cultivation, from understanding the crop and required materials to cultivation practices, environmental control, automation and basic business considerations.'],
            'students' => ['eyebrow' => 'Student Experiences', 'heading' => 'Hear From Our Students',
                'body' => 'Genuine feedback from students who attended our previous batches — what they learned, and how the training helped them understand indoor farming or start their own cultivation setup.'],
            'affiliation' => ['eyebrow' => 'Upcoming Affiliation', 'heading' => 'Expanding Our Training Network',
                'body' => 'Upcoming affiliation with St. Thomas College.', 'cta_label' => 'In progress'],
            'book' => ['eyebrow' => 'Reserve Your Place', 'heading' => 'Book Your Training Seat',
                'body' => 'Fill in your details and our team will confirm your seat and share payment details. Prefer to talk first? Ask us to call you back.'],
            'certificate' => ['eyebrow' => 'Certificate', 'heading' => 'Earn Your Training Certificate',
                'body' => 'Every participant who successfully completes the training will receive an Indoor Saffron Cultivation Training Certificate.'],
            'faq' => ['eyebrow' => 'FAQ', 'heading' => 'Frequently Asked Questions'],
            'gallery' => ['eyebrow' => 'Previous Batches', 'heading' => 'Moments From Our Training'],
            'final_cta' => ['eyebrow' => 'Join the Next Batch', 'heading' => 'Ready to Learn Indoor Saffron Cultivation?',
                'body' => 'Join our upcoming training batch and learn the fundamentals of setting up and managing an indoor saffron cultivation system.'],
        ];
        $order = 1;
        foreach ($sections as $key => $fields) {
            DB::table('page_sections')->updateOrInsert(
                ['page_slug' => 'masterclass', 'section_key' => $key],
                $fields + ['sort_order' => $order++, 'updated_at' => $now, 'created_at' => $now],
            );
        }

        // Class FAQs (the FAQ page shows them too). The old online-course ones go.
        $categoryId = DB::table('faq_categories')->where('slug', 'masterclass')->value('id');
        if ($categoryId) {
            DB::table('faqs')->where('faq_category_id', $categoryId)->delete();
            $faqs = [
                ['Do I need a large space to start indoor saffron cultivation?', 'No. Indoor saffron cultivation can be started in a relatively small controlled space. During the training, we explain the space, equipment and environmental requirements based on different setup sizes.'],
                ['Do I need technical or coding knowledge for the IoT automation module?', 'No prior coding experience is required. The automation module is introduced in a beginner-friendly way, with a focus on how IoT systems can be used to monitor and manage important cultivation parameters.'],
                ['What kind of support is available after the training?', 'Participants receive post-training guidance based on the available support program. We also provide guidance related to cultivation setup and corm sourcing where applicable.'],
                ['Will I receive a certificate after completing the training?', 'Yes. Participants who successfully complete the training will receive a training certificate.'],
                ['Is the training available both online and offline?', 'Yes. We offer both a one-day offline training session and a three-day online training program.'],
                ['Can beginners join the training?', 'Yes. The program is designed to take participants through the fundamentals step by step, so previous experience in saffron cultivation is not required.'],
            ];
            foreach ($faqs as $i => [$question, $answer]) {
                DB::table('faqs')->insert([
                    'faq_category_id' => $categoryId, 'question' => $question, 'answer' => $answer,
                    'sort_order' => 20 + $i, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
            DB::table('faq_categories')->where('id', $categoryId)->update(['name' => 'Saffron Training', 'updated_at' => $now]);
        }
        // The returns answer promised a masterclass money-back guarantee.
        DB::table('faqs')->where('answer', 'like', '%Masterclass enrollment includes a 14-day money-back guarantee%')
            ->update(['answer' => 'We accept returns within 14 days of delivery for unopened products.', 'updated_at' => $now]);

        // Previous-batch gallery: our own facility photos until real event photos are uploaded.
        if (! DB::table('gallery_items')->where('page_section', 'class_batches')->exists()) {
            $photos = [
                ['seed/growing-chamber.webp', 'Indoor grow room, Thrissur'],
                ['seed/cultivation-process.webp', 'Cultivation racks'],
                ['seed/kerala-indoor-saffron.webp', 'Saffron in bloom indoors'],
                ['seed/harvest-season.webp', 'Harvest season'],
                ['seed/quality-testing.webp', 'Quality testing'],
                ['seed/saffron-threads.webp', 'Dried saffron threads'],
            ];
            foreach ($photos as $i => [$path, $caption]) {
                DB::table('gallery_items')->insert([
                    'page_section' => 'class_batches', 'category' => 'Orhues facility', 'media_type' => 'image',
                    'image_path' => $path, 'title' => $caption, 'alt_text' => $caption, 'caption' => null,
                    'sort_order' => $i + 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }

        // Services list / home "Class" card — words only.
        DB::table('feature_cards')->where(['section' => 'our_services', 'slug' => 'class'])->update([
            'eyebrow' => 'Offline & online training',
            'description' => '1-day offline or 3-day online training in indoor saffron cultivation — 7 modules, certificate included. 21 batches, 100+ students trained.',
            'updated_at' => $now,
        ]);

        PageCache::flush();
    }

    public function down(): void
    {
        DB::table('feature_cards')->where('section', 'class_glance')->delete();
        DB::table('gallery_items')->where('page_section', 'class_batches')->delete();
        DB::table('site_settings')->whereIn('key', ['masterclass.batches_completed', 'masterclass.students_trained'])->delete();
        DB::table('page_sections')->where('page_slug', 'masterclass')->where('section_key', '!=', 'enroll')->delete();
        DB::table('class_formats')->delete();

        PageCache::flush();
    }
};
