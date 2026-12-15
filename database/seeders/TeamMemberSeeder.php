<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Database\Seeders\Concerns\CopiesSeedImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamMemberSeeder extends Seeder
{
    use CopiesSeedImage;

    public function run(): void
    {
        DB::transaction(function () {
            TeamMember::query()->delete();

            $rows = [
                [
                    'name' => 'Anish Menon',
                    'role' => 'Founder & Master Cultivator',
                    'bio' => 'Anish leads cultivation, R&D, and the masterclass program. Two decades of work with rare botanicals.',
                    'photo_path' => $this->copySeedImage('assets/images/grade-a-sample.webp'),
                    'socials' => ['linkedin' => '#'],
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Priya Raghav',
                    'role' => 'Head of Quality & Lab',
                    'bio' => 'Priya runs the ISO Grade testing protocol — every batch passes through her hands before shipping.',
                    'photo_path' => $this->copySeedImage('assets/images/quality-testing.webp'),
                    'socials' => ['linkedin' => '#'],
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Devika S.',
                    'role' => 'Customer Care Lead',
                    'bio' => 'Devika answers every customer inquiry personally — wholesale, media, or culinary.',
                    'photo_path' => $this->copySeedImage('assets/images/packaging.webp'),
                    'socials' => ['linkedin' => '#'],
                    'sort_order' => 3,
                ],
            ];

            foreach ($rows as $row) {
                TeamMember::create(array_merge($row, ['is_active' => true]));
            }
        });
    }
}
