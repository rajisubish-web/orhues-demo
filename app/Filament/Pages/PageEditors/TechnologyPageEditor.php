<?php

namespace App\Filament\Pages\PageEditors;

/** Mirrors resources/views/pages/technology.blade.php and HomeController::technology(). */
class TechnologyPageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    protected static ?string $navigationLabel = 'Technology';

    protected static ?string $title = 'Technology page';

    protected static ?int $navigationSort = 40;

    public static function pageSlug(): string
    {
        return 'technology';
    }

    protected static function publicRoute(): ?string
    {
        return 'technology';
    }

    protected function blocks(): array
    {
        return [
            $this->hero(
                description: 'The banner at the top of the Technology page.',
                placeholders: [
                    'headline' => 'Technology',
                    'subheadline' => 'The climate, lighting and monitoring systems behind Orhues indoor saffron.',
                ],
            ),

            $this->section(
                'intro',
                'Page heading',
                ['eyebrow', 'heading', 'subheading'],
                placeholders: [
                    'eyebrow' => 'How We Grow',
                    'heading' => 'Engineered for Purity',
                ],
            ),

            // This block owns the section; the Services and Home pages each show
            // the first three of the same list.
            $this->cards(
                'technology',
                'Technology cards',
                description: 'Every card shows on this page. The home and Services pages show the first three.',
                hide: ['image_url', 'image_path'],
            ),

            $this->section(
                'cta',
                'Closing call to action',
                [
                    'eyebrow',
                    'heading',
                    'subheading',
                    'cta_label' => 'Button text',
                    'cta_url' => ['label' => 'Button link', 'help' => 'Leave blank to point at the Infrastructure page.'],
                ],
                description: 'The orange band at the foot of the page.',
                placeholders: [
                    'eyebrow' => 'Get in touch',
                    'heading' => 'Bring This Technology Home',
                    'cta_label' => 'Explore Infrastructure',
                ],
            ),
        ];
    }
}
