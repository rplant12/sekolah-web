<?php

namespace App\Filament\Resources\ProgramJepangs\Pages;

use App\Filament\Resources\ProgramJepangs\ProgramJepangResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProgramJepang extends EditRecord
{
    protected static string $resource = ProgramJepangResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
