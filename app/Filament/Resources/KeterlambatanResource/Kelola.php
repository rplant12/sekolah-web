<?php

namespace App\Filament\Resources\KeterlambatanResource;

use App\Filament\Resources\KeterlambatanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class Kelola extends ManageRecords
{
    protected static string $resource = KeterlambatanResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
