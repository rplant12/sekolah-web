<?php

namespace App\Filament\Resources\FasilitasSekolahs;

use App\Filament\Resources\FasilitasSekolahs\Pages\CreateFasilitasSekolah;
use App\Filament\Resources\FasilitasSekolahs\Pages\EditFasilitasSekolah;
use App\Filament\Resources\FasilitasSekolahs\Pages\ListFasilitasSekolahs;
use App\Filament\Resources\FasilitasSekolahs\Schemas\FasilitasSekolahForm;
use App\Filament\Resources\FasilitasSekolahs\Tables\FasilitasSekolahsTable;
use App\Models\FasilitasSekolah;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FasilitasSekolahResource extends Resource
{
    protected static ?string $slug = 'fasilitas-sekolah';

    protected static ?string $modelLabel = 'Fasilitas Sekolah';

    protected static ?string $pluralModelLabel = 'Fasilitas Sekolah';

    protected static ?string $model = FasilitasSekolah::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_fasilitas';

    public static function form(Schema $schema): Schema
    {
        return FasilitasSekolahForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FasilitasSekolahsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFasilitasSekolahs::route('/'),
            'create' => CreateFasilitasSekolah::route('/create'),
            'edit' => EditFasilitasSekolah::route('/{record}/edit'),
        ];
    }
}
