<?php

use App\Support\PageCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The remaining visible uses of "masterclass" in seeded copy — a testimonial, a
 * heritage milestone, a team bio and one image alt — now say "training".
 *
 * Kept separate from the 000001 rename because these are sentences rather than
 * labels, so each needs its own wording rather than a find-and-replace. Guarded
 * on the old text, so anything the client has already rewritten is left alone.
 */
return new class extends Migration
{
    /** @var array<int, array{table: string, column: string, old: string, new: string}> */
    private array $copy = [
        [
            'table' => 'testimonials',
            'column' => 'quote',
            'old' => 'Completing the orhues masterclass was transformative. I went from knowing nothing about cultivation to running my own small saffron operation within a year. The knowledge and support are unparalleled.',
            'new' => 'Completing the orhues training program was transformative. I went from knowing nothing about cultivation to running my own small saffron operation within a year. The knowledge and support are unparalleled.',
        ],
        [
            'table' => 'heritage_milestones',
            'column' => 'description',
            'old' => 'Launch of online masterclasses to empower a new generation of boutique farmers.',
            'new' => 'Launch of online training programs to empower a new generation of boutique farmers.',
        ],
        [
            'table' => 'team_members',
            'column' => 'bio',
            'old' => 'Anish leads cultivation, R&D, and the masterclass program. Two decades of work with rare botanicals.',
            'new' => 'Anish leads cultivation, R&D, and the training program. Two decades of work with rare botanicals.',
        ],
        [
            'table' => 'hero_sections',
            'column' => 'background_image_alt',
            'old' => 'Indoor saffron masterclass',
            'new' => 'Indoor saffron training',
        ],
    ];

    public function up(): void
    {
        $this->apply('old', 'new');
    }

    public function down(): void
    {
        $this->apply('new', 'old');
    }

    private function apply(string $from, string $to): void
    {
        foreach ($this->copy as $row) {
            DB::table($row['table'])
                ->where($row['column'], $row[$from])
                ->update([$row['column'] => $row[$to]]);
        }

        PageCache::flush();
    }
};
