<?php

namespace App\Filament\Resources\BkkTestimonis\Pages;

use App\Filament\Resources\BkkTestimonis\BkkTestimoniResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBkkTestimoni extends EditRecord
{
    protected static string $resource = BkkTestimoniResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
