<?php

namespace App\Filament\Resources\FasilitasSekolahs\Pages;

use App\Filament\Resources\FasilitasSekolahs\FasilitasSekolahResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFasilitasSekolahs extends ListRecords
{
    protected static string $resource = FasilitasSekolahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
