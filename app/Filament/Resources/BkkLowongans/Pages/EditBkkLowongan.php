<?php

namespace App\Filament\Resources\BkkLowongans\Pages;

use App\Filament\Resources\BkkLowongans\BkkLowonganResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBkkLowongan extends EditRecord
{
    protected static string $resource = BkkLowonganResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
