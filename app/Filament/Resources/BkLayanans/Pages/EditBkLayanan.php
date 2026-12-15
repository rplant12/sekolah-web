<?php

namespace App\Filament\Resources\BkLayanans\Pages;

use App\Filament\Resources\BkLayanans\BkLayananResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBkLayanan extends EditRecord
{
    protected static string $resource = BkLayananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
