<?php

namespace App\Filament\Pages\PageEditors;

use App\Models\HeritageMilestone;
use App\Models\TeamMember;

/** Mirrors resources/views/pages/heritage.blade.php and HomeController::heritage(). */
class HeritagePageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Heritage';

    protected static ?string $title = 'Heritage page';

    protected static ?int $navigationSort = 20;

    public static function pageSlug(): string
    {
        return 'heritage';
    }

    protected static function publicRoute(): ?string
    {
        return 'heritage';
    }

    protected function blocks(): array
    {
        return [
            $this->hero(
                description: 'The banner at the top of the Heritage page.',
                placeholders: ['headline' => 'A Legacy of Excellence'],
            ),

            $this->section(
                'story',
                'Our beginnings',
                [
                    'eyebrow',
                    'heading',
                    'subheading',
                    'body' => 'Main paragraphs',
                    'body2' => ['label' => 'Highlighted quote', 'help' => 'Shown as a large pull-quote beside the text.'],
                    'image_path' => ['label' => 'Image', 'width' => 1000, 'height' => 1200],
                ],
            ),

            $this->section('milestones', 'Timeline heading', ['eyebrow', 'heading', 'subheading']),

            $this->collection(
                HeritageMilestone::class,
                'milestones',
                'Timeline entries',
                $this->milestoneSchema(),
                description: 'Each entry becomes one step on the timeline, in the order listed here.',
                icon: 'heroicon-o-flag',
            ),

            // The Values band and the Heritage gallery used to sit here. The page
            // redesign dropped both sections: heritage.blade.php reads only story,
            // milestones, kerala and founder, and HomeController::heritage() does
            // not even load HeritageValue or the heritage gallery items. Editing
            // them therefore changed nothing on the site, which is worse than not
            // offering them. The rows are still in the database (4 values, 7
            // images) should the sections ever come back.

            $this->section(
                'kerala',
                'Kerala banner',
                [
                    'eyebrow',
                    'heading',
                    'subheading',
                    'image_path' => ['label' => 'Background image', 'width' => 1920, 'height' => 900],
                ],
                description: 'The wide photo band with statistics across it.',
            ),

            $this->counters('kerala_stats', 'Kerala banner statistics'),

            $this->section(
                'founder',
                "Founder's note",
                [
                    'eyebrow',
                    'heading',
                    'body' => 'Main paragraphs',
                    'body2' => ['label' => 'Attribution line', 'help' => 'The name or title printed under the text.'],
                    'image_path' => ['label' => 'Portrait', 'width' => 900, 'height' => 1100],
                ],
            ),

            $this->section(
                'team',
                'Team heading',
                ['eyebrow', 'heading', 'subheading'],
                description: 'The wording above the team photos at the foot of the page.',
                placeholders: [
                    'eyebrow' => 'Our Team',
                    'heading' => 'The People Behind Orhues',
                ],
            ),

            $this->collection(
                TeamMember::class,
                'members',
                'Team members',
                $this->teamMemberSchema(),
                description: 'Shown at the foot of this page and on the Team page — the same list drives both.',
                icon: 'heroicon-o-user-group',
            ),

            // A closing call-to-action band used to be declared here, but the
            // redesigned page ends on the team grid and never reads a `closing`
            // section, so the fields could not do anything.
        ];
    }
}
