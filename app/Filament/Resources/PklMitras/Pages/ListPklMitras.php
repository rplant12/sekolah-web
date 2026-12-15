<?php

namespace App\Filament\Resources\PklMitras\Pages;

use App\Filament\Resources\PklMitras\PklMitraResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPklMitras extends ListRecords
{
    protected static string $resource = PklMitraResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
