<?php

namespace App\Filament\Resources\BkkTestimonis\Pages;

use App\Filament\Resources\BkkTestimonis\BkkTestimoniResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBkkTestimonis extends ListRecords
{
    protected static string $resource = BkkTestimoniResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
