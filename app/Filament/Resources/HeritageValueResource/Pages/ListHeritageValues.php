<?php

namespace App\Filament\Resources\HeritageValueResource\Pages;

use App\Filament\Resources\HeritageValueResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHeritageValues extends ListRecords
{
    protected static string $resource = HeritageValueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
