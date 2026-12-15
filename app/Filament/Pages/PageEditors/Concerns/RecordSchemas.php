<?php

namespace App\Filament\Pages\PageEditors\Concerns;

use App\Models\BlogCategory;
use App\Models\FaqCategory;
use App\Models\GalleryFilter;
use App\Models\GalleryItem;
use App\Models\ProductCategory;
use Filament\Forms;
use Illuminate\Support\Str;

/**
 * Field sets for the records that appear as lists inside a page editor.
 *
 * These mirror the schemas of the original per-model Resources (which remain
 * reachable by URL), relabelled for a non-technical editor and trimmed of the
 * bookkeeping columns the page editor fills in itself (sort_order, section,
 * page_slug).
 */
trait RecordSchemas
{
    protected function testimonialSchema(): array
    {
        return [
            Forms\Components\TextInput::make('name')->label('Person')->required()->maxLength(255),
            Forms\Components\TextInput::make('role')->label('Role or location')->maxLength(255),
            Forms\Components\Textarea::make('quote')->label('What they said')->required()->rows(3)->columnSpanFull(),
            Forms\Components\FileUpload::make('avatar_path')
                ->label('Photo')
                ->disk('public')
                ->directory('testimonials')
                ->image()
                ->avatar()
                ->coverCrop(400, 400)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                ->deletable()
                ->openable()
                ->downloadable(),
            Forms\Components\Select::make('rating')
                ->label('Star rating')
                ->options([1 => '★', 2 => '★★', 3 => '★★★', 4 => '★★★★', 5 => '★★★★★'])
                ->default(5)
                ->required(),
            Forms\Components\Toggle::make('is_featured')
                ->label('Also show on the home page')
                ->helperText('The home page shows featured quotes only; the Testimonials page shows all of them.')
                ->default(true),
        ];
    }

    protected function teamMemberSchema(): array
    {
        return [
            Forms\Components\TextInput::make('name')->label('Name')->required()->maxLength(255),
            Forms\Components\TextInput::make('role')->label('Job title')->required()->maxLength(255),
            Forms\Components\Textarea::make('bio')->label('Short biography')->rows(4)->columnSpanFull(),
            Forms\Components\FileUpload::make('photo_path')
                ->label('Photo')
                ->disk('public')
                ->directory('team')
                ->image()
                ->avatar()
                ->coverCrop(600, 600)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                ->deletable()
                ->openable()
                ->downloadable(),
            Forms\Components\KeyValue::make('socials')
                ->label('Social profiles')
                ->keyLabel('Platform')
                ->valueLabel('Link')
                ->keyPlaceholder('instagram')
                ->valuePlaceholder('https://…')
                ->helperText('Use instagram, linkedin, twitter, facebook or youtube to get the matching icon.')
                ->reorderable()
                ->columnSpanFull(),
            Forms\Components\Toggle::make('is_active')->label('Show on the site')->default(true),
        ];
    }

    protected function productSchema(): array
    {
        return [
            Forms\Components\TextInput::make('name')
                ->label('Product name')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set, $get) => filled($get('slug'))
                    ? null
                    : $set('slug', Str::slug((string) $state))),
            Forms\Components\Select::make('product_category_id')
                ->label('Category')
                ->options(fn () => ProductCategory::orderBy('name')->pluck('name', 'id'))
                ->searchable()
                ->preload(),
            Forms\Components\TextInput::make('slug')
                ->label('Web address')
                ->helperText('Lowercase and dashes. Generated from the name if left blank.')
                ->maxLength(255),
            Forms\Components\TextInput::make('short_description')->label('One-line description')->maxLength(255),
            Forms\Components\Textarea::make('description')->label('Full description')->rows(3)->columnSpanFull(),
            Forms\Components\Textarea::make('how_to_use')
                ->label('How to use')
                ->helperText('One step per line. Shown as numbered steps on the product page; leave empty to hide the section.')
                ->rows(4)
                ->columnSpanFull(),
            Forms\Components\TextInput::make('price')->label('Price')->required()->numeric()->default(0),
            Forms\Components\TextInput::make('currency')->label('Currency')->required()->maxLength(8)->default('INR'),
            Forms\Components\TextInput::make('weight')->label('Weight / size')->maxLength(255),
            Forms\Components\FileUpload::make('image_path')
                ->label('Product photo')
                ->disk('public')
                ->directory('products')
                ->image()
                ->coverCrop(800, 1000)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                ->deletable()
                ->openable()
                ->downloadable()
                ->columnSpanFull(),
            Forms\Components\FileUpload::make('gallery')
                ->label('Extra photos')
                ->helperText('Up to two more photos, shown as thumbnails under the main photo on the product page. Drag to reorder.')
                ->disk('public')
                ->directory('products')
                ->image()
                ->multiple()
                ->maxFiles(2)
                ->reorderable()
                // Same shape and cap as the main product photo above. Without the
                // macro this field had no size limit and no resize at all — the
                // one uncapped upload in the panel.
                ->coverCrop(800, 1000)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->openable()
                ->downloadable()
                ->columnSpanFull(),
            Forms\Components\Toggle::make('is_best_seller')->label('"Best Seller" tag')->helperText('Shows a Best Seller tag on the product photo.')->default(false),
            Forms\Components\Toggle::make('is_latest')->label('"Latest" tag')->helperText('Shows a Latest tag on the product photo.')->default(false),
            Forms\Components\TextInput::make('stock')->label('Units in stock')->numeric(),
            Forms\Components\TextInput::make('rating')->label('Star rating shown')->numeric(),
            Forms\Components\TextInput::make('review_count')->label('Number of reviews shown')->numeric()->default(0),
            Forms\Components\Toggle::make('is_featured')->label('Feature on the home page')->default(false),
            Forms\Components\Toggle::make('is_active')->label('Show in the shop')->default(true),
        ];
    }

    protected function productCategorySchema(): array
    {
        return [
            Forms\Components\TextInput::make('name')->label('Category name')->required()->maxLength(255),
            Forms\Components\TextInput::make('slug')
                ->label('Web address')
                ->helperText('Generated from the name if left blank.')
                ->maxLength(255),
            Forms\Components\Textarea::make('description')->label('Description')->rows(2)->columnSpanFull(),
            Forms\Components\Toggle::make('is_active')->label('Show as a filter')->default(true),
        ];
    }

    protected function blogPostSchema(): array
    {
        return [
            Forms\Components\TextInput::make('title')
                ->label('Title')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set, $get) => filled($get('slug'))
                    ? null
                    : $set('slug', Str::slug((string) $state))),
            Forms\Components\Select::make('blog_category_id')
                ->label('Category')
                ->options(fn () => BlogCategory::orderBy('name')->pluck('name', 'id'))
                ->searchable()
                ->preload(),
            Forms\Components\TextInput::make('slug')
                ->label('Web address')
                ->helperText('Generated from the title if left blank.')
                ->maxLength(255),
            Forms\Components\TextInput::make('author_name')->label('Author')->maxLength(255),
            Forms\Components\Textarea::make('excerpt')->label('Summary shown on the card')->rows(2)->columnSpanFull(),
            Forms\Components\RichEditor::make('body')
                ->label('Article')
                // Without these three, an image inserted into an article is written
                // to the private `local` disk and renders broken on the live page.
                ->fileAttachmentsDisk('public')
                ->fileAttachmentsDirectory('blog/inline')
                ->fileAttachmentsVisibility('public')
                // Only the formatting .prose-orhues actually styles. Left to its
                // defaults the editor also offers h1, code blocks and strike,
                // which render unstyled on the article page.
                ->toolbarButtons([
                    'bold', 'italic', 'underline', 'link',
                    'h2', 'h3', 'blockquote', 'bulletList', 'orderedList',
                    'attachFiles', 'undo', 'redo',
                ])
                ->columnSpanFull(),
            Forms\Components\FileUpload::make('cover_image_path')
                ->label('Cover image')
                ->disk('public')
                ->directory('blog')
                ->image()
                ->coverCrop(1200, 750)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                ->deletable()
                ->openable()
                ->downloadable()
                ->columnSpanFull(),
            Forms\Components\TextInput::make('cover_image_alt')
                ->label('Cover image description (for screen readers)')
                ->maxLength(255)
                ->columnSpanFull(),
            Forms\Components\DateTimePicker::make('published_at')
                ->label('Publish date')
                ->helperText('The post only appears on the site once this date has passed. Leave blank to keep it hidden.'),
            Forms\Components\Toggle::make('is_featured')->label('Feature as the large card')->default(false),

            // Collapsed by default: three fields most posts never need should not
            // make the everyday writing form longer.
            Forms\Components\Fieldset::make('Search and social preview')
                ->schema([
                    Forms\Components\TextInput::make('seo_title')
                        ->label('Title for Google')
                        ->helperText('Leave blank to use the headline above.')
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('meta_description')
                        ->label('Description for Google')
                        ->helperText('Around 155 characters reads best; Google trims what is longer. '
                            .'Leave blank to use the card summary.')
                        ->maxLength(320)
                        ->rows(2)
                        ->columnSpanFull(),
                    Forms\Components\FileUpload::make('og_image_path')
                        ->label('Share image')
                        ->helperText('Shown when the post is shared on WhatsApp, Facebook or LinkedIn. '
                            .'Leave blank to use the cover image.')
                        ->disk('public')
                        ->directory('blog/share')
                        ->image()
                        // 1200x630 is the size every social network crops to.
                        ->coverCrop(1200, 630)
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->deletable()
                        ->openable()
                        ->columnSpanFull(),
                ])
                ->columnSpanFull(),
        ];
    }

    protected function blogCategorySchema(): array
    {
        return [
            Forms\Components\TextInput::make('name')->label('Category name')->required()->maxLength(255),
            Forms\Components\TextInput::make('slug')
                ->label('Web address')
                ->helperText('Generated from the name if left blank.')
                ->maxLength(255),
        ];
    }

    /**
     * @param  bool  $filterable  the gallery page filters these items by tag, so
     *                            offer the buttons rather than a free-text box
     */
    protected function galleryItemSchema(bool $videos = false, bool $filterable = false): array
    {
        return [
            Forms\Components\Hidden::make('media_type')->default($videos ? 'video' : 'image'),
            Forms\Components\TextInput::make('title')->label('Title')->maxLength(255),
            $filterable
                ? Forms\Components\Select::make('category')
                    ->label('Filter tag')
                    ->options(fn (): array => $this->galleryFilterOptions())
                    ->native(false)
                    ->searchable()
                    ->placeholder('No tag — only shows under "All"')
                    ->helperText('Which filter button this image appears under on the gallery page.')
                : Forms\Components\TextInput::make('category')
                    ->label('Filter tag')
                    ->helperText('Not used on this page — the gallery page is the only one with filter buttons.')
                    ->maxLength(255),
            ...($videos
                ? [
                    // Deliberately not ->url(): existing rows use "#" as a
                    // placeholder, and a strict rule would block the client from
                    // saving anything else on the page until they fixed them all.
                    Forms\Components\TextInput::make('video_url')
                        ->label('Video link')
                        ->helperText('YouTube, Vimeo or a direct MP4 link. Leave blank to show the '
                            .'thumbnail with no play action.')
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Forms\Components\FileUpload::make('thumbnail_path')
                        ->label('Thumbnail')
                        ->disk('public')
                        ->directory('gallery/thumbnails')
                        ->image()
                        ->coverCrop(1280, 720)
                        ->maxSize(20480)
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                        ->deletable()
                        ->openable()
                        ->downloadable()
                        ->columnSpanFull(),
                ]
                : [
                    Forms\Components\FileUpload::make('image_path')
                        ->label('Image')
                        ->disk('public')
                        ->directory('gallery')
                        ->image()
                        ->imageEditor()
                        ->boundedSize(1200)
                        ->maxSize(20480)
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                        ->helperText('JPG, PNG, WEBP or GIF up to 20 MB.')
                        ->deletable()
                        ->openable()
                        ->downloadable()
                        ->columnSpanFull(),
                ]),
            Forms\Components\TextInput::make('alt_text')
                ->label('Image description (for screen readers)')
                ->maxLength(255),
            Forms\Components\Textarea::make('caption')->label('Caption')->rows(2)->columnSpanFull(),
            Forms\Components\Toggle::make('is_active')->label('Show on the site')->default(true),
        ];
    }

    /**
     * The filter buttons, plus any tag already saved against an item.
     *
     * A Select silently blanks a value it has no option for, so every tag in the
     * data has to be offered even when no button carries it — otherwise opening
     * a page and saving it would quietly strip the odd one out.
     *
     * @return array<string, string>
     */
    protected function galleryFilterOptions(): array
    {
        $options = GalleryFilter::query()
            ->where('slug', '!=', 'all')   // "All" is the reset button, not a tag
            ->orderBy('sort_order')
            ->pluck('label', 'slug')
            ->all();

        $orphans = GalleryItem::query()
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->reject(fn (string $tag): bool => isset($options[$tag]));

        foreach ($orphans as $tag) {
            $options[$tag] = $tag.' — no button for this tag';
        }

        return $options;
    }

    protected function faqSchema(): array
    {
        return [
            Forms\Components\Select::make('faq_category_id')
                ->label('Category')
                ->options(fn () => FaqCategory::orderBy('sort_order')->pluck('name', 'id'))
                ->searchable()
                ->preload()
                ->required(),
            Forms\Components\Toggle::make('is_active')->label('Show on the site')->default(true),
            Forms\Components\TextInput::make('question')->label('Question')->required()->maxLength(255)->columnSpanFull(),
            Forms\Components\Textarea::make('answer')->label('Answer')->required()->rows(4)->columnSpanFull(),
        ];
    }

    protected function faqCategorySchema(): array
    {
        return [
            Forms\Components\TextInput::make('name')->label('Category name')->required()->maxLength(255),
            Forms\Components\TextInput::make('slug')
                ->label('Web address')
                ->helperText('Generated from the name if left blank.')
                ->maxLength(255),
        ];
    }

    /**
     * A press cutting or coverage video on the Press Release page.
     *
     * press_releases had no admin screen at all until now — the four live entries
     * were put there by migration 2026_09_22_000002 and could not be edited.
     */
    protected function pressReleaseSchema(): array
    {
        return [
            Forms\Components\TextInput::make('publication')
                ->label('Publication')
                ->helperText('The outlet that ran it, e.g. "The Hindu".')
                ->required()
                ->maxLength(255),
            Forms\Components\DatePicker::make('published_on')
                ->label('Date published')
                ->helperText('Printed on the card. Also orders entries that share a position.'),
            Forms\Components\TextInput::make('title')->label('Headline')->required()->maxLength(255)->columnSpanFull(),
            Forms\Components\Textarea::make('excerpt')->label('Short summary')->rows(3)->columnSpanFull(),
            Forms\Components\FileUpload::make('logo_path')
                ->label('Publication logo')
                ->disk('public')
                ->directory('press/logos')
                ->image()
                // Free crop: mastheads are every shape there is.
                ->boundedSize(400)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'])
                ->deletable()
                ->openable(),
            Forms\Components\FileUpload::make('image_path')
                ->label('Card image')
                ->helperText('Leave blank on a video entry to use the video’s own thumbnail.')
                ->disk('public')
                ->directory('press')
                ->image()
                // 16:9, matching the YouTube thumbnail this falls back to.
                ->coverCrop(1200, 675)
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                ->deletable()
                ->openable(),
            Forms\Components\TextInput::make('link_url')
                ->label('Link to the article')
                ->helperText('Leave blank if this entry is a video.')
                ->maxLength(500)
                ->columnSpanFull(),
            Forms\Components\TextInput::make('video_url')
                ->label('Video link')
                ->helperText('A YouTube or Vimeo link. Filling this makes the entry a video, shown under the "Videos" filter.')
                ->maxLength(500)
                ->columnSpanFull(),
            Forms\Components\TextInput::make('link_label')
                ->label('Button text')
                ->placeholder('Read more')
                ->helperText('Leave blank for “Read more”, or “Watch video” on a video entry.')
                ->maxLength(40),
            Forms\Components\Toggle::make('is_active')->label('Show on the site')->default(true),
        ];
    }

    protected function milestoneSchema(): array
    {
        return [
            Forms\Components\TextInput::make('year')->label('Year')->required()->maxLength(10),
            Forms\Components\TextInput::make('title')->label('Title')->required()->maxLength(255),
            Forms\Components\Textarea::make('description')->label('Description')->required()->rows(3)->columnSpanFull(),
        ];
    }

    protected function heritageValueSchema(): array
    {
        return [
            Forms\Components\TextInput::make('icon')
                ->label('Icon name')
                ->helperText('A Material Symbols name, e.g. spa. Browse them at fonts.google.com/icons.')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('title')->label('Title')->required()->maxLength(255),
            Forms\Components\Textarea::make('description')->label('Description')->required()->rows(3)->columnSpanFull(),
        ];
    }

    protected function curriculumSchema(): array
    {
        return [
            Forms\Components\TextInput::make('module_number')->label('Module number')->numeric()->required()->default(1),
            Forms\Components\TextInput::make('duration_label')->label('Duration')->helperText('e.g. "22 min".')->maxLength(255),
            Forms\Components\TextInput::make('title')->label('Module title')->required()->maxLength(255)->columnSpanFull(),
            Forms\Components\Textarea::make('description')->label('What it covers')->rows(2)->columnSpanFull(),
        ];
    }

    protected function galleryFilterSchema(): array
    {
        return [
            Forms\Components\TextInput::make('label')->label('Button text')->required()->maxLength(60),
            Forms\Components\TextInput::make('slug')
                ->label('Matching tag')
                ->helperText('Must match the filter tag on your gallery images. Use "all" for the show-everything button.')
                ->required()
                ->maxLength(60),
            Forms\Components\Toggle::make('is_active')->label('Show this button')->default(true),
        ];
    }

    protected function contactSubjectSchema(): array
    {
        return [
            Forms\Components\TextInput::make('label')->label('Option text')->required()->maxLength(120),
            Forms\Components\Toggle::make('is_active')->label('Show in the dropdown')->default(true),
        ];
    }

    /** Fill a blank slug from the row's name/title so new rows never fail to save. */
    protected function slugFrom(string $source): \Closure
    {
        return fn (array $row): array => [
            ...$row,
            'slug' => filled($row['slug'] ?? null)
                ? Str::slug((string) $row['slug'])
                : Str::slug((string) ($row[$source] ?? '')),
        ];
    }
}
