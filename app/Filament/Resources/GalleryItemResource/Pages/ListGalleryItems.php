<?php

namespace App\Filament\Resources\GalleryItemResource\Pages;

use App\Filament\Resources\GalleryItemResource;
use App\Models\GalleryItem;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListGalleryItems extends ListRecords
{
    protected static string $resource = GalleryItemResource::class;

    public function getTabs(): array
    {
        $tabs = ['all' => Tab::make('All sections')];

        foreach (GalleryItemResource::SECTIONS as $key => $label) {
            $tabs[$key] = Tab::make($label)
                ->modifyQueryUsing(fn (Builder $query) => $query->where('page_section', $key));
        }

        return $tabs;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),

            Actions\Action::make('bulkUpload')
                ->label('Upload multiple images')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('primary')
                ->modalHeading('Upload multiple gallery images')
                ->modalDescription('Drop several images at once — one gallery item will be created per file.')
                ->form([
                    Forms\Components\Select::make('page_section')
                        ->label('Where these images should appear')
                        ->options([
                            'gallery' => 'Home — "A Glimpse Into Our World" / Gallery page',
                            'heritage' => 'Heritage page',
                            'home' => 'Home — other',
                        ])
                        ->default('gallery')
                        ->required(),
                    Forms\Components\TextInput::make('category')
                        ->helperText('Optional grouping tag applied to every uploaded image.')
                        ->maxLength(255),
                    Forms\Components\FileUpload::make('images')
                        ->label('Images')
                        ->disk('public')
                        ->directory('gallery')
                        ->image()
                        ->multiple()
                        ->reorderable()
                        ->boundedSize(1200)
                        ->maxFiles(50)
                        ->maxSize(20480)
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                        ->helperText('Pick or drop up to 50 images. JPG / PNG / WEBP / GIF, up to 20 MB each.')
                        ->required()
                        ->columnSpanFull(),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Publish immediately')
                        ->default(true),
                ])
                ->action(function (array $data): void {
                    $paths = array_values((array) ($data['images'] ?? []));
                    if (empty($paths)) {
                        return;
                    }

                    $baseOrder = (int) (GalleryItem::where('page_section', $data['page_section'])->max('sort_order') ?? 0);

                    foreach ($paths as $i => $path) {
                        GalleryItem::create([
                            'page_section' => $data['page_section'],
                            'category' => $data['category'] ?? null,
                            'media_type' => 'image',
                            'image_path' => $path,
                            'sort_order' => $baseOrder + $i + 1,
                            'is_active' => (bool) ($data['is_active'] ?? true),
                        ]);
                    }

                    Notification::make()
                        ->title(count($paths).' images added to the gallery')
                        ->success()
                        ->send();
                }),
        ];
    }
}
