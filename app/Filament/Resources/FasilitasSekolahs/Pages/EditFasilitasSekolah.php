<?php

namespace App\Filament\Resources\FasilitasSekolahs\Pages;

use App\Filament\Resources\FasilitasSekolahs\FasilitasSekolahResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFasilitasSekolah extends EditRecord
{
    protected static string $resource = FasilitasSekolahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
