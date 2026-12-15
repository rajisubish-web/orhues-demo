<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryFilterResource\Pages;
use App\Models\GalleryFilter;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GalleryFilterResource extends Resource
{
    protected static ?string $model = GalleryFilter::class;

    protected static ?string $navigationGroup = 'Content Library';

    protected static ?string $navigationIcon = 'heroicon-o-funnel';

    protected static ?int $navigationSort = 45;

    protected static ?string $navigationLabel = 'Gallery Filters';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('label')
                ->required()
                ->maxLength(60)
                ->helperText('Button label shown on the Gallery page (e.g. "Indoor Farm").'),
            Forms\Components\TextInput::make('slug')
                ->required()
                ->maxLength(60)
                ->helperText('Must match the category value on Gallery Items (e.g. "farm"). Use "all" for the show-everything button.'),
            Forms\Components\TextInput::make('sort_order')->numeric()->default(0),
            Forms\Components\Toggle::make('is_active')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label')->searchable(),
                Tables\Columns\TextColumn::make('slug')->searchable(),
                Tables\Columns\TextColumn::make('sort_order')->numeric()->sortable(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalleryFilters::route('/'),
            'create' => Pages\CreateGalleryFilter::route('/create'),
            'edit' => Pages\EditGalleryFilter::route('/{record}/edit'),
        ];
    }
}
