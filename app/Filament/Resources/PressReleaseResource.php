<?php

namespace App\Filament\Resources;

use App\Filament\Pages\PageEditors\Concerns\RecordSchemas;
use App\Filament\Resources\PressReleaseResource\Pages;
use App\Models\PressRelease;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * Press coverage as a table.
 *
 * press_releases had no admin screen of any kind until now — not a resource, not
 * a page editor — so the entries seeded by migration 2026_09_22_000002 could not
 * be edited, added to or switched off from the panel. PressPageEditor covers the
 * page's own copy; this is for working through the list itself.
 */
class PressReleaseResource extends Resource
{
    use RecordSchemas;

    protected static ?string $model = PressRelease::class;

    protected static ?string $navigationGroup = 'Content Library';

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?int $navigationSort = 30;

    protected static ?string $navigationLabel = 'Press Releases';

    protected static ?string $modelLabel = 'press release';

    public static function form(Form $form): Form
    {
        // The same field set the Press Release page editor uses, so the two
        // screens cannot drift apart.
        return $form->schema((new static)->pressReleaseSchema())->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail_url')
                    ->label('Image')
                    ->height(40),
                Tables\Columns\TextColumn::make('publication')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->limit(50)
                    ->wrap(),
                Tables\Columns\IconColumn::make('is_video')
                    ->label('Video')
                    ->boolean(),
                Tables\Columns\TextColumn::make('published_on')
                    ->date('M j, Y')
                    ->sortable()
                    ->placeholder('—'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Shown')
                    ->boolean(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Shown on the site'),
                Tables\Filters\Filter::make('videos')
                    ->label('Videos only')
                    ->query(fn ($query) => $query->whereNotNull('video_url')->where('video_url', '!=', '')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPressReleases::route('/'),
            'create' => Pages\CreatePressRelease::route('/create'),
            'edit' => Pages\EditPressRelease::route('/{record}/edit'),
        ];
    }
}
