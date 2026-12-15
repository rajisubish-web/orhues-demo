<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            Faq::query()->delete();

            $cats = FaqCategory::pluck('id', 'slug');

            $rows = [
                ['general', 'What makes orhues saffron different?', 'Our saffron is grown indoors in Kerala using climate-controlled chambers, hand-harvested at dawn, and lab-tested to exceed ISO Grade 1 for crocin, picrocrocin, and safranal.'],
                ['general', 'Where do you ship?',                   'Worldwide. India ships within 3–5 working days; international orders typically arrive within 7–14 working days via tracked courier.'],
                ['products', 'How should I store saffron?',         'Store in an airtight container away from direct sunlight, ideally between 15–22°C. Properly stored saffron retains potency for up to two years.'],
                ['products', 'Is your saffron organic?',            'Yes — our indoor cultivation uses no synthetic pesticides or fertilizers. We use organic nutrient solutions and integrated pest management.'],
                ['masterclass', 'Do I need a large space to start indoor saffron cultivation?', 'No. Indoor saffron cultivation can be started in a relatively small controlled space. During the training, we explain the space, equipment and environmental requirements based on different setup sizes.'],
                ['masterclass', 'Do I need technical or coding knowledge for the IoT automation module?', 'No prior coding experience is required. The automation module is introduced in a beginner-friendly way, with a focus on how IoT systems can be used to monitor and manage important cultivation parameters.'],
                ['masterclass', 'What kind of support is available after the training?', 'Participants receive post-training guidance based on the available support program. We also provide guidance related to cultivation setup and corm sourcing where applicable.'],
                ['masterclass', 'Will I receive a certificate after completing the training?', 'Yes. Participants who successfully complete the training will receive a training certificate.'],
                ['masterclass', 'Is the training available both online and offline?', 'Yes. We offer both a one-day offline training session and a three-day online training program.'],
                ['masterclass', 'Can beginners join the training?', 'Yes. The program is designed to take participants through the fundamentals step by step, so previous experience in saffron cultivation is not required.'],
                ['shipping', 'How long does shipping take?',        'India: 3–5 business days. International: 7–14 business days. Premium tracked shipping is included on all orders above ₹5,000.'],
                ['shipping', 'What is your return policy?',         "We accept returns within 14 days of delivery for unopened products."],
            ];

            foreach ($rows as $i => [$catSlug, $q, $a]) {
                Faq::create([
                    'faq_category_id' => $cats[$catSlug] ?? null,
                    'question' => $q,
                    'answer' => $a,
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]);
            }
        });
    }
}
