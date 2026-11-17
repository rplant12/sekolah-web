<?php

namespace App\Filament\Resources\FasilitasSekolahs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FasilitasSekolahForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_fasilitas')
                    ->label('Nama Fasilitas')
                    ->required()
                    ->maxLength(150),
                Textarea::make('deskripsi')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('foto')
                    ->image()
                    ->disk('public')
                    ->directory('fasilitas'),
            ]);
    }
}