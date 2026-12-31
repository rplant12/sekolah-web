<?php

namespace App\Filament\Resources\DataSiswaResource;

use App\Filament\Resources\DataSiswaResource;
use Filament\Resources\Pages\ManageRecords;

class Kelola extends ManageRecords
{
    protected static string $resource = DataSiswaResource::class;

    protected function getHeaderActions(): array
    {
        // Dikosongkan agar tombol oranye besar di pojok atas hilang
        return [];
    }
}