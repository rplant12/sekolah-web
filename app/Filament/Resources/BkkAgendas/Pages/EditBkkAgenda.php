<?php

namespace App\Filament\Resources\BkkAgendas\Pages;

use App\Filament\Resources\BkkAgendas\BkkAgendaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBkkAgenda extends EditRecord
{
    protected static string $resource = BkkAgendaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
