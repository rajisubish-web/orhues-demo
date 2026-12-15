<?php

namespace App\Filament\Pages\PageEditors;

use App\Models\PageSection;
use Filament\Forms;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/**
 * Mirrors resources/views/pages/legal.blade.php and HomeController::legalView().
 *
 * A legal page is an "intro" page-section for the header plus any number of
 * further page-sections rendered in order as the article body. The section_key
 * each body row needs is generated here — it is a database identifier, not
 * something the client should have to invent.
 */
abstract class BaseLegalPageEditor extends BasePageEditor
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public function getSubheading(): ?string
    {
        return 'The header, then each numbered clause in the order it appears on the page.';
    }

    protected function blocks(): array
    {
        return [
            $this->section(
                'intro',
                'Page header',
                [
                    'eyebrow',
                    'heading',
                    'subheading',
                    'image_path' => ['label' => 'Banner image', 'width' => 1920, 'height' => 1080],
                    'body2' => [
                        'label' => 'Banner image description (for screen readers)',
                        'help' => 'Leave blank for "Kerala landscape".',
                    ],
                ],
                description: 'Shown above the document. The heading falls back to the page name, '
                    .'and the banner to the bundled Kerala landscape photo.',
            ),

            $this->settings('When the page has no clauses yet', [
                'legal.empty_title' => ['label' => 'Small label', 'help' => 'Blank: "Coming Soon".'],
                'legal.empty_body' => ['label' => 'Message', 'type' => 'text', 'help' => 'Blank: "This page is being prepared. Please check back soon."'],
            ], description: 'Shared by all three legal pages, and only shown while one has no clauses.'),

            $this->collection(
                PageSection::class,
                'clauses',
                'Sections',
                [
                    Forms\Components\Hidden::make('section_key'),
                    Forms\Components\TextInput::make('heading')->label('Section heading')->maxLength(255),
                    Forms\Components\TextInput::make('subheading')->label('Sub-heading')->maxLength(255),
                    Forms\Components\Textarea::make('body')
                        ->label('Text')
                        ->helperText('Line breaks are preserved exactly as you type them.')
                        ->rows(8)
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('body2')->label('Closing note')->rows(3)->columnSpanFull(),
                    Forms\Components\TextInput::make('cta_label')->label('Button text'),
                    Forms\Components\TextInput::make('cta_url')->label('Button link'),
                ],
                scope: ['page_slug' => static::pageSlug()],
                // The intro row shares this page_slug but belongs to the header
                // block above, so the clause list must not own — or delete — it.
                rowQuery: fn (Builder $query): Builder => $query->where('section_key', '!=', 'intro'),
                // page_sections is unique on (page_slug, section_key).
                uniqueColumns: ['section_key'],
                description: 'Drag to reorder. Delete a section to remove it from the page.',
                icon: 'heroicon-o-bars-3',
                mutate: fn (array $row): array => [
                    ...$row,
                    'section_key' => filled($row['section_key'] ?? null)
                        ? $row['section_key']
                        : 'clause_'.Str::lower(Str::random(10)),
                ],
            ),
        ];
    }
}
