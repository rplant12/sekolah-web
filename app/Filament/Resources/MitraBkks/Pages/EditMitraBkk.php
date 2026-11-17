<?php

namespace App\Filament\Resources\MitraBkks\Pages;

use App\Filament\Resources\MitraBkks\MitraBkkResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMitraBkk extends EditRecord
{
    protected static string $resource = MitraBkkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
