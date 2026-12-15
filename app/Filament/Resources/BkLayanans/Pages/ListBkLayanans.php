<?php

namespace App\Filament\Resources\BkLayanans\Pages;

use App\Filament\Resources\BkLayanans\BkLayananResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBkLayanans extends ListRecords
{
    protected static string $resource = BkLayananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
