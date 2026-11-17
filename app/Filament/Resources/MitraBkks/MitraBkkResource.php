<?php

namespace App\Filament\Resources\MitraBkks;

use App\Filament\Resources\MitraBkks\Pages\CreateMitraBkk;
use App\Filament\Resources\MitraBkks\Pages\EditMitraBkk;
use App\Filament\Resources\MitraBkks\Pages\ListMitraBkks;
use App\Filament\Resources\MitraBkks\Schemas\MitraBkkForm;
use App\Filament\Resources\MitraBkks\Tables\MitraBkksTable;
use App\Models\MitraBkk;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MitraBkkResource extends Resource
{
    protected static ?string $slug = 'mitra-bkk';

    protected static ?string $modelLabel = 'Mitra BKK';

    protected static ?string $pluralModelLabel = 'Mitra BKK';

    protected static ?string $model = MitraBkk::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_perusahaan';

    public static function form(Schema $schema): Schema
    {
        return MitraBkkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MitraBkksTable::configure($table);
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
            'index' => ListMitraBkks::route('/'),
            'create' => CreateMitraBkk::route('/create'),
            'edit' => EditMitraBkk::route('/{record}/edit'),
        ];
    }
}
