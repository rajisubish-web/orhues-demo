<?php

namespace App\Filament\Resources\MasterclassCurriculumResource\Pages;

use App\Filament\Resources\MasterclassCurriculumResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMasterclassCurriculum extends EditRecord
{
    protected static string $resource = MasterclassCurriculumResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
