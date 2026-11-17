<?php

namespace App\Filament\Resources\MitraBkks\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MitraBkkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_perusahaan')
                    ->label('Nama Perusahaan')
                    ->required()
                    ->maxLength(200),
                TextInput::make('bidang_keahlian')
                    ->label('Bidang Keahlian')
                    ->required()
                    ->maxLength(100),
                Textarea::make('deskripsi')
                    ->required()
                    ->columnSpanFull(),
                Select::make('warna_badge')
                    ->label('Warna Badge')
                    ->options([
                        'navy' => 'Navy (biru tua)',
                        'gold' => 'Gold (emas)',
                        'green' => 'Green (hijau)',
                    ])
                    ->default('navy')
                    ->required(),
            ]);
    }
}