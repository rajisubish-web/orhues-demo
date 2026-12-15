<?php

namespace Database\Seeders;

use App\Models\ContactSubject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactSubjectSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            ContactSubject::query()->delete();

            $subjects = [
                'General Inquiry',
                'Order Support',
                'Wholesale Application',
                'Media Request',
            ];

            foreach ($subjects as $i => $label) {
                ContactSubject::create([
                    'label' => $label,
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]);
            }
        });
    }
}
