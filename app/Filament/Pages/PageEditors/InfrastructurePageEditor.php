<?php

namespace App\Filament\Pages\PageEditors;

/**
 * Mirrors resources/views/pages/infrastructure.blade.php and
 * HomeController::infrastructure().
 *
 * Like the Services page, this went live with its content in the database but no
 * screen to edit it.
 */
class InfrastructurePageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationLabel = 'Infrastructure';

    protected static ?string $title = 'Infrastructure page';

    protected static ?int $navigationSort = 32;

    public static function pageSlug(): string
    {
        return 'infrastructure';
    }

    protected static function publicRoute(): ?string
    {
        return 'infrastructure';
    }

    protected function blocks(): array
    {
        return [
            $this->hero(
                description: 'The banner at the top of the Infrastructure page.',
                placeholders: [
                    'headline' => 'Infrastructure',
                    'subheadline' => 'Climate-controlled indoor saffron grow rooms designed, built and commissioned by Orhues.',
                ],
            ),

            $this->section(
                'intro',
                'Overview band',
                [
                    'eyebrow',
                    'heading',
                    'subheading' => 'Lead paragraph',
                    'body' => ['label' => 'Further paragraphs', 'help' => 'Separate paragraphs with a blank line.'],
                    // The template renders this at aspect-[5/4] on a large screen.
                    'image_path' => ['label' => 'Photo', 'width' => 1200, 'height' => 960],
                    'cta_label' => 'Main button text',
                    'cta_url' => ['label' => 'Main button link', 'help' => 'Leave blank to scroll down to the enquiry band.'],
                    'body2' => [
                        'label' => 'Second button text',
                        'help' => 'This button always links to the Training page. Leave blank to hide it.',
                    ],
                ],
                description: 'The photo-and-copy band under the banner.',
                placeholders: [
                    'eyebrow' => 'Grow-Room Set-Up',
                    'heading' => 'A Kashmir Climate, Built Indoors',
                    'cta_label' => 'Plan Your Grow Room',
                    'body2' => 'Learn in Our Training',
                ],
            ),

            $this->section(
                'features',
                '"What We Build" heading',
                ['eyebrow', 'heading', 'subheading'],
                placeholders: [
                    'eyebrow' => 'What We Build',
                    'heading' => 'Everything Your Grow Room Needs',
                ],
            ),

            $this->cards(
                'infrastructure_features',
                'What we build — cards',
                description: 'One card per item you install. Three or six look best.',
                hide: ['image_url', 'image_path', 'link_url', 'link_label'],
            ),

            $this->section(
                'process',
                '"How It Works" heading',
                ['eyebrow', 'heading', 'subheading'],
                placeholders: [
                    'eyebrow' => 'How It Works',
                    'heading' => 'From First Call to First Harvest',
                ],
            ),

            $this->cards(
                'infrastructure_process',
                'How it works — steps',
                description: 'Numbered automatically in the order listed here. Four fit the row exactly.',
                hide: ['image_url', 'image_path', 'link_url', 'link_label'],
            ),

            $this->section(
                'cta',
                'Closing call to action',
                [
                    'eyebrow',
                    'heading',
                    'subheading',
                    'cta_label' => 'Button text',
                    'cta_url' => ['label' => 'Button link', 'help' => 'Leave blank to point at the Contact page.'],
                ],
                description: 'The orange band at the foot of the page.',
                placeholders: [
                    'eyebrow' => 'Get in touch',
                    'heading' => 'Ready to Build?',
                    'cta_label' => 'Request a Quote',
                ],
            ),
        ];
    }
}
