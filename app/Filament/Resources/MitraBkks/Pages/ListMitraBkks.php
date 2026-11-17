<?php

namespace App\Filament\Resources\MitraBkks\Pages;

use App\Filament\Resources\MitraBkks\MitraBkkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMitraBkks extends ListRecords
{
    protected static string $resource = MitraBkkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
