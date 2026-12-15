<?php

namespace App\Filament\Resources\MasterclassCurriculumResource\Pages;

use App\Filament\Resources\MasterclassCurriculumResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterclassCurricula extends ListRecords
{
    protected static string $resource = MasterclassCurriculumResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
