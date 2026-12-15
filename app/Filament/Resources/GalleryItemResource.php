<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryItemResource\Pages;
use App\Models\GalleryItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GalleryItemResource extends Resource
{
    protected static ?string $model = GalleryItem::class;

    protected static ?string $navigationGroup = 'Content Library';

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?int $navigationSort = 40;

    protected static ?string $navigationLabel = 'Gallery Images';

    public const SECTIONS = [
        'gallery' => 'Home glimpse / Gallery page',
        'heritage' => 'Heritage page',
        'gallery_featured_videos' => 'Gallery featured videos',
        'home' => 'Home — other',
    ];

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Placement')
                    ->schema([
                        Forms\Components\Select::make('page_section')
                            ->label('Where this image appears')
                            ->options([
                                'gallery' => 'Home — "A Glimpse Into Our World" / Gallery page',
                                'heritage' => 'Heritage page',
                                'home' => 'Home — other',
                            ])
                            ->default('gallery')
                            ->helperText('Use "Home — A Glimpse Into Our World" for the homepage glimpse strip. The first three active items in sort order are shown there.')
                            ->required(),
                        Forms\Components\Select::make('media_type')
                            ->options(['image' => 'Image', 'video' => 'Video'])
                            ->default('image')
                            ->required()
                            ->live(),
                        Forms\Components\TextInput::make('category')
                            ->helperText('Optional grouping tag, e.g. cultivation / harvest / products / lab / farm.')
                            ->maxLength(255),
                    ])->columns(3),

                Forms\Components\Section::make('Image')
                    ->schema([
                        Forms\Components\FileUpload::make('image_path')
                            ->label('Image file')
                            ->disk('public')
                            ->directory('gallery')
                            ->image()
                            ->imageEditor()
                            ->boundedSize(1200)
                            ->maxSize(20480)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                            ->helperText('JPG / PNG / WEBP / GIF, up to 20 MB.')
                            ->deletable()
                            ->openable()
                            ->downloadable()
                            ->required(fn (Forms\Get $get): bool => $get('media_type') === 'image')
                            ->columnSpanFull(),
                    ])
                    ->visible(fn (Forms\Get $get): bool => $get('media_type') === 'image'),

                Forms\Components\Section::make('Video')
                    ->schema([
                        Forms\Components\TextInput::make('video_url')
                            ->label('Video URL')
                            ->helperText('YouTube / Vimeo / MP4 link.')
                            ->url()
                            ->required(fn (Forms\Get $get): bool => $get('media_type') === 'video')
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('thumbnail_path')
                            ->label('Video thumbnail')
                            ->disk('public')
                            ->directory('gallery/thumbnails')
                            ->image()
                            ->coverCrop(1280, 720)
                            ->maxSize(20480)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                            ->deletable()
                            ->openable()
                            ->downloadable(),
                    ])
                    ->columns(2)
                    ->visible(fn (Forms\Get $get): bool => $get('media_type') === 'video'),

                Forms\Components\Section::make('Caption & Settings')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('alt_text')
                            ->label('Alt text')
                            ->helperText('Describes the image for screen readers and SEO.')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('caption')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('sort_order')
                            ->helperText('Lower numbers appear first. The first 3 active items show on the homepage.')
                            ->required()
                            ->numeric()
                            ->default(0),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Visible on the site')
                            ->default(true)
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')->disk('public')->label('Image'),
                Tables\Columns\TextColumn::make('page_section')
                    ->searchable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('media_type')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('video_url')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('thumbnail_path')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('alt_text')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('page_section')->label('Section')->options(self::SECTIONS),
                Tables\Filters\SelectFilter::make('media_type')->options([
                    'image' => 'Image',
                    'video' => 'Video',
                ]),
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalleryItems::route('/'),
            'create' => Pages\CreateGalleryItem::route('/create'),
            'edit' => Pages\EditGalleryItem::route('/{record}/edit'),
        ];
    }
}
