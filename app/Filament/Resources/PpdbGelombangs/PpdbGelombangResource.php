<?php

namespace App\Filament\Resources\PpdbGelombangs;

use App\Filament\Resources\PpdbGelombangs\Pages\EditPpdbGelombang;
use App\Filament\Resources\PpdbGelombangs\Pages\ListPpdbGelombangs;
use App\Filament\Resources\PpdbGelombangs\Pages\CreatePpdbGelombang;
use App\Models\PpdbGelombang;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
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

class PpdbGelombangResource extends Resource
{
    protected static ?string $model = PpdbGelombang::class;

    protected static ?string $modelLabel = 'Gelombang PPDB';

    protected static ?string $pluralModelLabel = 'Gelombang PPDB';

    protected static ?string $slug = 'ppdb-gelombang';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    protected static string|UnitEnum|null $navigationGroup = 'PPDB';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                TextInput::make('nama')->label('Nama Gelombang (mis. Gelombang 1)')->required()->maxLength(255),
                TextInput::make('tahun_ajaran')->label('Tahun Ajaran')->required()->maxLength(255),
                DatePicker::make('tanggal_mulai')->label('Tanggal Mulai')->required(),
                DatePicker::make('tanggal_selesai')->label('Tanggal Selesai')->required(),
                TextInput::make('kuota')->label('Kuota')->numeric(),
                Textarea::make('keterangan')->label('Keterangan')->rows(4)->columnSpanFull(),
                Toggle::make('aktif')->label('Aktif'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')->label('Nama Gelombang')->searchable()->sortable(),
                TextColumn::make('tahun_ajaran')->label('Tahun Ajaran')->searchable()->sortable(),
                TextColumn::make('tanggal_mulai')->label('Tanggal Mulai')->date('d M Y')->sortable(),
                TextColumn::make('tanggal_selesai')->label('Tanggal Selesai')->date('d M Y')->sortable(),
                TextColumn::make('kuota')->label('Kuota')->searchable()->sortable(),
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
            'index' => ListPpdbGelombangs::route('/'),
            'create' => CreatePpdbGelombang::route('/create'),
            'edit' => EditPpdbGelombang::route('/{record}/edit'),
        ];
    }
}
