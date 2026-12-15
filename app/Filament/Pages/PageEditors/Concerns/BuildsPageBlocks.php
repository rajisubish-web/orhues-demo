<?php

namespace App\Filament\Pages\PageEditors\Concerns;

use App\Filament\Pages\PageEditors\PageBlock;
use App\Models\Counter;
use App\Models\FeatureCard;
use App\Models\HeroSection;
use App\Models\PageSection;
use App\Models\SiteSetting;
use Filament\Forms;
use Illuminate\Support\Str;

/**
 * Block builders used by the per-page editors.
 *
 * Everything here speaks the client's language: a block is named after the band
 * they see on the live page, and the machine identifiers that scope it
 * (page_slug, section_key, section, sort_order) are supplied here rather than
 * typed into the form.
 */
trait BuildsPageBlocks
{
    /**
     * The page's hero banner (one row in hero_sections per page_slug).
     *
     * $placeholders carries the fallback copy the blade prints when the row is
     * empty, so the client can see what the page currently says without us
     * writing rows they never asked for.
     *
     * @param  array<string, string>  $placeholders
     */
    protected function hero(
        string $label = 'Hero banner',
        ?string $description = 'The first thing visitors see at the top of the page.',
        array $placeholders = [],
        array $only = [],
        bool $isFallback = false,
    ): PageBlock {
        $fields = [
            'eyebrow' => Forms\Components\TextInput::make('eyebrow')
                ->label('Small label above the headline')
                ->maxLength(120),
            'headline' => Forms\Components\TextInput::make('headline')
                ->label('Headline')
                ->maxLength(255),
            'subheadline' => Forms\Components\Textarea::make('subheadline')
                ->label('Supporting paragraph')
                ->rows(3)
                ->columnSpanFull(),
            'cta_primary_label' => Forms\Components\TextInput::make('cta_primary_label')
                ->label('Main button text')
                ->maxLength(80),
            'cta_primary_url' => Forms\Components\TextInput::make('cta_primary_url')
                ->label('Main button link')
                ->maxLength(255),
            'cta_secondary_label' => Forms\Components\TextInput::make('cta_secondary_label')
                ->label('Second button text')
                ->maxLength(80),
            'cta_secondary_url' => Forms\Components\TextInput::make('cta_secondary_url')
                ->label('Second button link')
                ->maxLength(255),
            'background_image_path' => Forms\Components\FileUpload::make('background_image_path')
                ->label('Background image')
                ->disk('public')
                ->directory('heroes')
                ->image()
                ->coverCrop(1920, 1080)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                ->deletable()
                ->openable()
                ->downloadable()
                ->columnSpanFull(),
            'background_image_alt' => Forms\Components\TextInput::make('background_image_alt')
                ->label('Image description (for screen readers)')
                ->maxLength(255),
            'is_active' => Forms\Components\Toggle::make('is_active')
                ->label('Show this hero')
                ->default(true),
        ];

        if ($only !== []) {
            $fields = array_intersect_key($fields, array_flip($only));
        }

        foreach ($placeholders as $name => $text) {
            if (isset($fields[$name]) && $fields[$name] instanceof Forms\Components\Field) {
                $fields[$name] = $fields[$name]->placeholder($text);
            }
        }

        return new PageBlock(
            type: PageBlock::TYPE_HERO,
            statePath: 'hero',
            label: $label,
            schema: array_values($fields),
            model: HeroSection::class,
            scope: ['page_slug' => static::pageSlug()],
            description: $description,
            icon: 'heroicon-o-photo',
            // HeroSection::forPage() only returns active rows, so a hero the
            // client creates here has to start switched on.
            defaults: ['is_active' => true],
            isFallback: $isFallback,
        );
    }

    /**
     * A copy band on the page (one row in page_sections, keyed by section_key).
     *
     * $fields lists which of the shared columns this band actually renders, in
     * the order the blade uses them. Pass a string for the default label or
     * [column => 'Label'] / [column => ['label' => …, 'help' => …]] to describe
     * what the column means on this particular page.
     *
     * @param  string|null  $pageSlug  normally the editor's own page, but a detail
     *                                 template (a product page, an article page) is
     *                                 not a page of its own, so its copy is kept
     *                                 under a slug like "product_show" and edited
     *                                 from the listing page's screen. benefit_detail
     *                                 established the convention.
     */
    protected function section(
        string $key,
        string $label,
        array $fields = ['eyebrow', 'heading', 'subheading'],
        ?string $description = null,
        array $placeholders = [],
        ?string $pageSlug = null,
    ): PageBlock {
        $schema = [];

        foreach ($fields as $name => $config) {
            if (is_int($name)) {
                $name = $config;
                $config = [];
            }

            if (is_string($config)) {
                $config = ['label' => $config];
            }

            $component = $this->sectionField($name, $config);

            if (isset($placeholders[$name]) && $component instanceof Forms\Components\Field) {
                $component = $component->placeholder($placeholders[$name]);
            }

            $schema[] = $component;
        }

        $pageSlug ??= static::pageSlug();

        return new PageBlock(
            type: PageBlock::TYPE_SECTION,
            // Namespaced by slug, so a band borrowed from another page_slug cannot
            // collide with a same-named band belonging to this one.
            statePath: $pageSlug === static::pageSlug()
                ? 'section.'.$key
                : 'section.'.$pageSlug.'__'.$key,
            label: $label,
            schema: $schema,
            model: PageSection::class,
            scope: ['page_slug' => $pageSlug, 'section_key' => $key],
            description: $description,
            icon: 'heroicon-o-bars-3-bottom-left',
        );
    }

    /** One shared page_sections column, rendered with page-specific wording. */
    protected function sectionField(string $name, array $config): Forms\Components\Component
    {
        $label = $config['label'] ?? match ($name) {
            'eyebrow' => 'Small label above the heading',
            'heading' => 'Heading',
            'subheading' => 'Sub-heading',
            'body' => 'Paragraph',
            'body2' => 'Second paragraph',
            'image_path' => 'Image',
            'video_url' => 'Video link',
            'cta_label' => 'Button text',
            'cta_url' => 'Button link',
            default => Str::headline($name),
        };

        $component = match ($name) {
            'eyebrow', 'heading', 'cta_label', 'cta_url' => Forms\Components\TextInput::make($name)->maxLength(255),
            'subheading' => Forms\Components\TextInput::make($name)->maxLength(255)->columnSpanFull(),
            'body', 'body2' => Forms\Components\Textarea::make($name)->rows(4)->columnSpanFull(),
            'video_url' => Forms\Components\TextInput::make($name)->maxLength(255)->columnSpanFull(),
            'image_path' => Forms\Components\FileUpload::make($name)
                ->disk('public')
                ->directory('page-sections')
                ->image()
                ->coverCrop($config['width'] ?? 1200, $config['height'] ?? 800)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                ->deletable()
                ->openable()
                ->downloadable()
                ->columnSpanFull(),
            default => Forms\Components\TextInput::make($name)->maxLength(255),
        };

        $component = $component->label($label);

        if (isset($config['help'])) {
            $component = $component->helperText($config['help']);
        }

        return $component;
    }

    /** A row of animated statistics (counters, scoped by `section`). */
    protected function counters(string $section, string $label, ?string $description = null): PageBlock
    {
        return new PageBlock(
            type: PageBlock::TYPE_REPEATER,
            statePath: 'counters.'.$section,
            label: $label,
            schema: [
                Forms\Components\Hidden::make('id'),
                Forms\Components\TextInput::make('value')
                    ->label('Number')
                    ->required()
                    ->helperText('Digits only — the site counts up to this figure.')
                    ->maxLength(20),
                Forms\Components\TextInput::make('suffix')
                    ->label('Text after the number')
                    ->helperText('e.g. "+", "%", "K+".')
                    ->maxLength(20),
                Forms\Components\TextInput::make('label')
                    ->label('Caption underneath')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('pad')
                    ->label('Pad to this many digits')
                    ->helperText('Leave empty unless you want leading zeros, e.g. 03.')
                    ->numeric(),
            ],
            model: Counter::class,
            scope: ['section' => $section],
            description: $description,
            icon: 'heroicon-o-calculator',
        );
    }

    /**
     * A set of cards (feature_cards, scoped by `section`).
     *
     * $extras opts into the extended columns: 'benefit' adds the fields that
     * populate the dedicated /benefits/{slug} page.
     */
    protected function cards(
        string $section,
        string $label,
        ?string $description = null,
        array $extras = [],
        array $hide = [],
    ): PageBlock {
        $fields = [
            'id' => Forms\Components\Hidden::make('id'),
            'title' => Forms\Components\TextInput::make('title')
                ->label('Title')
                ->required()
                ->maxLength(255),
            'eyebrow' => Forms\Components\TextInput::make('eyebrow')
                ->label('Small label above the title')
                ->maxLength(255),
            'icon' => Forms\Components\TextInput::make('icon')
                ->label('Icon name')
                ->helperText('A Material Symbols name, e.g. eco or auto_awesome. Browse them at fonts.google.com/icons.')
                ->maxLength(255),
            'description' => Forms\Components\Textarea::make('description')
                ->label('Description')
                ->rows(3)
                ->columnSpanFull(),
            'image_path' => Forms\Components\FileUpload::make('image_path')
                ->label('Image')
                ->disk('public')
                ->directory('cards')
                ->image()
                // service-card renders this at aspect-[4/3].
                ->coverCrop(1200, 900)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                ->deletable()
                ->openable()
                ->downloadable()
                ->columnSpanFull(),
            'image_url' => Forms\Components\TextInput::make('image_url')
                ->label('…or an image address')
                ->helperText('Only used when no image is uploaded above. Existing cards point at '
                    .'artwork shipped with the site, e.g. /assets/images/growing-chamber.webp.')
                ->maxLength(500)
                ->columnSpanFull(),
            'link_url' => Forms\Components\TextInput::make('link_url')
                ->label('Link')
                ->maxLength(255),
            'link_label' => Forms\Components\TextInput::make('link_label')
                ->label('Link text')
                ->maxLength(255),
            'is_active' => Forms\Components\Toggle::make('is_active')
                ->label('Show on the site')
                ->default(true),
        ];

        if (in_array('benefit', $extras, true)) {
            $fields['slug'] = Forms\Components\TextInput::make('slug')
                ->label('Page address')
                ->helperText('Gives this card its own page at /benefits/… . Lowercase and dashes only; leave blank to generate from the title.')
                ->maxLength(255);
            $fields['body'] = Forms\Components\Textarea::make('body')
                ->label('"Why It Matters" text')
                ->helperText('Separate paragraphs with a blank line.')
                ->rows(6)
                ->columnSpanFull();
            $fields['quote_text'] = Forms\Components\Textarea::make('quote_text')
                ->label('Pull-quote')
                ->rows(2)
                ->columnSpanFull();
            $fields['purity_note'] = Forms\Components\Textarea::make('purity_note')
                ->label('"Why Purity Matters" text')
                ->rows(4)
                ->columnSpanFull();
            $fields['ritual_steps'] = Forms\Components\Repeater::make('ritual_steps')
                ->label('"A Daily Ritual" steps')
                ->schema([
                    Forms\Components\TextInput::make('title')->required()->maxLength(120),
                    Forms\Components\Textarea::make('description')->rows(2)->required(),
                    Forms\Components\TextInput::make('meta')
                        ->label('Caption')
                        ->helperText('e.g. "5 minutes · 3 threads".')
                        ->maxLength(120),
                ])
                ->defaultItems(0)
                ->reorderable()
                ->collapsible()
                ->collapsed()
                ->columnSpanFull();
        }

        $fields = array_diff_key($fields, array_flip($hide));

        return new PageBlock(
            type: PageBlock::TYPE_REPEATER,
            statePath: 'cards.'.$section,
            label: $label,
            schema: array_values($fields),
            model: FeatureCard::class,
            scope: ['section' => $section],
            description: $description,
            icon: 'heroicon-o-squares-2x2',
            mutate: in_array('benefit', $extras, true)
                ? fn (array $row): array => [
                    ...$row,
                    'slug' => filled($row['slug'] ?? null)
                        ? Str::slug($row['slug'])
                        : Str::slug($row['title'] ?? ''),
                ]
                : null,
        );
    }

    /**
     * Any other list of records shown on this page (products, posts, team, …).
     *
     * $rowQuery narrows which rows the block owns beyond $scope — the legal pages
     * use it to keep the intro row out of the clause list. $uniqueColumns names
     * the columns the table indexes uniquely, so a duplicate is renamed rather
     * than aborting the whole save; "slug" is detected automatically.
     *
     * @param  class-string  $model
     * @param  array<int, string>  $uniqueColumns
     */
    protected function collection(
        string $model,
        string $key,
        string $label,
        array $schema,
        array $scope = [],
        ?string $description = null,
        ?string $icon = 'heroicon-o-list-bullet',
        bool $writesSortOrder = true,
        ?\Closure $mutate = null,
        array $uniqueColumns = [],
        ?\Closure $rowQuery = null,
    ): PageBlock {
        return new PageBlock(
            type: PageBlock::TYPE_REPEATER,
            statePath: 'list.'.$key,
            label: $label,
            schema: [Forms\Components\Hidden::make('id'), ...$schema],
            model: $model,
            scope: $scope,
            description: $description,
            icon: $icon,
            writesSortOrder: $writesSortOrder,
            mutate: $mutate,
            uniqueColumns: $uniqueColumns,
            rowQuery: $rowQuery,
        );
    }

    /**
     * A single record that is never listed (e.g. the masterclass course).
     *
     * @param  class-string  $model
     */
    protected function singleton(
        string $model,
        string $key,
        string $label,
        array $schema,
        ?string $description = null,
        ?string $icon = 'heroicon-o-document-text',
    ): PageBlock {
        return new PageBlock(
            type: PageBlock::TYPE_SINGLETON,
            statePath: 'single.'.$key,
            label: $label,
            schema: $schema,
            model: $model,
            description: $description,
            icon: $icon,
        );
    }

    /**
     * Site-wide settings that only affect this page.
     *
     * $keys maps a site_settings key to its label, or to a
     * [label, type, help] descriptor. Keys are created on save if missing.
     *
     * @param  array<string, string|array>  $keys
     */
    protected function settings(string $label, array $keys, ?string $description = null): PageBlock
    {
        $schema = [];
        $types = [];

        foreach ($keys as $key => $config) {
            if (is_string($config)) {
                $config = ['label' => $config];
            }

            $name = static::escapeSettingKey($key);
            $type = $config['type'] ?? 'string';
            $types[$key] = $type;

            $component = match ($type) {
                'text' => Forms\Components\Textarea::make($name)->rows(3)->columnSpanFull(),
                'image' => Forms\Components\FileUpload::make($name)
                    ->disk('public')
                    ->directory('settings')
                    ->image()
                    ->boundedSize(1600)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'])
                    ->deletable()
                    ->openable()
                    ->downloadable()
                    ->columnSpanFull(),
                'boolean' => Forms\Components\Toggle::make($name),
                default => Forms\Components\TextInput::make($name)->maxLength(500),
            };

            $component = $component->label($config['label'] ?? Str::headline(Str::afterLast($key, '.')));

            if (isset($config['help'])) {
                $component = $component->helperText($config['help']);
            }

            // Shown in grey when the field is empty — the template's own wording,
            // so "leave blank to keep what the site says today" is visible rather
            // than just promised in the helper text.
            if (isset($config['placeholder']) && $component instanceof Forms\Components\Field) {
                $component = $component->placeholder($config['placeholder']);
            }

            $schema[] = $component;
        }

        return new PageBlock(
            type: PageBlock::TYPE_SETTINGS,
            statePath: 'settings',
            label: $label,
            schema: $schema,
            settingKeys: $types,
            description: $description,
            icon: 'heroicon-o-adjustments-horizontal',
        );
    }

    /** site_settings keys contain dots, which Filament would read as nesting. */
    protected static function escapeSettingKey(string $key): string
    {
        return SiteSetting::escapeKey($key);
    }
}
