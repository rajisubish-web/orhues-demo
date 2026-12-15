<?php

namespace App\Filament\Pages\PageEditors;

use App\Models\TeamMember;

/** Mirrors resources/views/pages/team.blade.php and HomeController::team(). */
class TeamPageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Team';

    protected static ?string $title = 'Team page';

    protected static ?int $navigationSort = 80;

    public static function pageSlug(): string
    {
        return 'team';
    }

    protected static function publicRoute(): ?string
    {
        return 'team';
    }

    protected function blocks(): array
    {
        return [
            $this->hero(
                'Page header',
                description: 'Leave a field blank to keep the wording the page uses today (shown in grey).',
                placeholders: [
                    'eyebrow' => 'MEET THE TEAM',
                    'headline' => 'Our Team',
                    'subheadline' => 'The people behind our saffron — cultivating, curating, and sharing it with the world.',
                ],
                only: ['eyebrow', 'headline', 'subheadline', 'cta_primary_label', 'cta_primary_url', 'is_active'],
            ),

            $this->section(
                'intro',
                'Introduction',
                ['eyebrow', 'heading', 'body' => 'Paragraphs'],
                description: 'An optional band between the header and the photos. Leave it empty to omit it entirely.',
            ),

            $this->collection(
                TeamMember::class,
                'members',
                'Team members',
                $this->teamMemberSchema(),
                icon: 'heroicon-o-users',
            ),
        ];
    }
}
