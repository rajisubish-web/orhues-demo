<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            Testimonial::query()->delete();

            $rows = [
                [
                    'name' => 'Julian Vance',
                    'role' => "Executive Chef, L'Aura",
                    'quote' => "The aroma and potency of orhues saffron have entirely transformed our tasting menus. It is unequivocally the most vibrant and authentic thread I have sourced in my twenty years in the culinary industry.",
                    'rating' => 5,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Elena Rostova',
                    'role' => 'Masterclass Graduate',
                    'quote' => 'Completing the orhues masterclass was transformative. I went from knowing nothing about cultivation to running my own small saffron operation within a year. The knowledge and support are unparalleled.',
                    'rating' => 5,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Marcus Lin',
                    'role' => 'Saffron Enthusiast',
                    'quote' => 'A truly artisanal product. From the exquisite packaging to the deep crimson threads inside, every detail speaks of quality. It elevates my home cooking to an experience of pure luxury.',
                    'rating' => 5,
                    'sort_order' => 3,
                ],
            ];

            foreach ($rows as $row) {
                Testimonial::create(array_merge($row, ['is_featured' => true]));
            }
        });
    }
}
