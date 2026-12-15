<?php

namespace App\Filament\Pages\PageEditors;

use App\Models\PressRelease;

/**
 * Mirrors resources/views/pages/press.blade.php and HomeController::press().
 *
 * The press_releases table had no admin coverage of any kind: no page editor and
 * no resource, so the four live entries seeded by migration 2026_09_22_000002
 * were unreachable from the panel.
 */
class PressPageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationLabel = 'Press Release';

    protected static ?string $title = 'Press Release page';

    protected static ?int $navigationSort = 62;

    public static function pageSlug(): string
    {
        return 'press';
    }

    protected static function publicRoute(): ?string
    {
        return 'press';
    }

    protected function blocks(): array
    {
        return [
            $this->hero(
                description: 'The banner at the top of the Press Release page.',
                placeholders: [
                    'headline' => 'Press Release',
                    'subheadline' => 'Orhues in the news: features, interviews and coverage from the press.',
                ],
            ),

            $this->section(
                'intro',
                'Page heading',
                ['eyebrow', 'heading', 'subheading'],
                description: 'Shown above the coverage. Hidden entirely while there are no entries.',
                placeholders: [
                    'eyebrow' => 'As Seen In',
                    'heading' => 'Orhues in the News',
                ],
            ),

            $this->collection(
                PressRelease::class,
                'press',
                'Coverage',
                $this->pressReleaseSchema(),
                description: 'Drag to reorder. The News / Videos filter buttons appear automatically '
                    .'once there is at least one of each.',
                icon: 'heroicon-o-megaphone',
            ),
        ];
    }
}
