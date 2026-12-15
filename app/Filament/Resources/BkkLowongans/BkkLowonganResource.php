<?php

namespace App\Filament\Resources\BkkLowongans;

use App\Filament\Resources\BkkLowongans\Pages\EditBkkLowongan;
use App\Filament\Resources\BkkLowongans\Pages\ListBkkLowongans;
use App\Filament\Resources\BkkLowongans\Pages\CreateBkkLowongan;
use App\Models\BkkLowongan;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class BkkLowonganResource extends Resource
{
    protected static ?string $model = BkkLowongan::class;

    protected static ?string $modelLabel = 'Lowongan Kerja';

    protected static ?string $pluralModelLabel = 'Lowongan Kerja';

    protected static ?string $slug = 'bkk-lowongan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static string|UnitEnum|null $navigationGroup = 'Layanan';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'posisi';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                TextInput::make('posisi')->label('Posisi')->required()->maxLength(255),
                TextInput::make('perusahaan')->label('Perusahaan')->required()->maxLength(255),
                Select::make('tipe')->label('Tipe')->options(['Full Time' => 'Full Time', 'Part Time' => 'Part Time', 'Kontrak' => 'Kontrak', 'Magang' => 'Magang']),
                TextInput::make('lokasi')->label('Lokasi')->maxLength(255),
                Textarea::make('deskripsi')->label('Deskripsi')->rows(4)->columnSpanFull(),
                DatePicker::make('batas_akhir')->label('Batas Akhir'),
                Toggle::make('aktif')->label('Aktif'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('posisi')->label('Posisi')->searchable()->sortable(),
                TextColumn::make('perusahaan')->label('Perusahaan')->searchable()->sortable(),
                TextColumn::make('tipe')->label('Tipe')->badge()->sortable(),
                TextColumn::make('lokasi')->label('Lokasi')->searchable()->sortable(),
                TextColumn::make('batas_akhir')->label('Batas Akhir')->date('d M Y')->sortable(),
                IconColumn::make('aktif')->label('Aktif')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBkkLowongans::route('/'),
            'create' => CreateBkkLowongan::route('/create'),
            'edit' => EditBkkLowongan::route('/{record}/edit'),
        ];
    }
}
