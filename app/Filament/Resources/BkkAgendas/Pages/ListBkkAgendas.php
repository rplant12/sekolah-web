<?php

namespace App\Filament\Resources\BkkAgendas\Pages;

use App\Filament\Resources\BkkAgendas\BkkAgendaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBkkAgendas extends ListRecords
{
    protected static string $resource = BkkAgendaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
