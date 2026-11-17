<?php

namespace App\Filament\Resources\Ekstrakurikulers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EkstrakurikulerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_ekskul')
                    ->label('Nama Ekskul')
                    ->required()
                    ->maxLength(100),
                TextInput::make('pembina')
                    ->required()
                    ->maxLength(100),
                TextInput::make('jadwal')
                    ->required()
                    ->maxLength(100),
                FileUpload::make('foto')
                    ->image()
                    ->disk('public')
                    ->directory('ekstrakurikuler'),
            ]);
    }
}