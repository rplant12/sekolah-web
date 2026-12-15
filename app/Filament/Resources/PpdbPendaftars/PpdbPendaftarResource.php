<?php

namespace App\Filament\Resources\PpdbPendaftars;

use App\Filament\Resources\PpdbPendaftars\Pages\EditPpdbPendaftar;
use App\Filament\Resources\PpdbPendaftars\Pages\ListPpdbPendaftars;
use App\Models\PpdbPendaftar;
use App\Models\Jurusan;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PpdbPendaftarResource extends Resource
{
    protected static ?string $model = PpdbPendaftar::class;

    protected static ?string $modelLabel = 'Pendaftar PPDB';

    protected static ?string $pluralModelLabel = 'Pendaftar PPDB';

    protected static ?string $slug = 'ppdb-pendaftar';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserPlus;

    protected static string|UnitEnum|null $navigationGroup = 'PPDB';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                TextInput::make('no_pendaftaran')->label('No Pendaftaran')->required()->disabled()->dehydrated(false)->maxLength(255),
                TextInput::make('nama')->label('Nama')->required()->maxLength(255),
                TextInput::make('nisn')->label('Nisn')->maxLength(255),
                Select::make('jenis_kelamin')->label('Jenis Kelamin')->options(['L' => 'L', 'P' => 'P']),
                TextInput::make('tempat_lahir')->label('Tempat Lahir')->maxLength(255),
                DatePicker::make('tanggal_lahir')->label('Tanggal Lahir'),
                TextInput::make('asal_sekolah')->label('Asal Sekolah')->maxLength(255),
                Select::make('pilihan_jurusan')->label('Pilihan Jurusan')->options(fn () => Jurusan::orderBy('urutan')->pluck('singkatan', 'singkatan')->all()),
                TextInput::make('no_wa')->label('No Wa')->required()->maxLength(255),
                TextInput::make('email')->label('Email')->maxLength(255),
                Textarea::make('alamat')->label('Alamat')->rows(4)->columnSpanFull(),
                TextInput::make('nama_ortu')->label('Nama Ortu')->maxLength(255),
                Select::make('status')->label('Status')->options(['menunggu' => 'menunggu', 'diverifikasi' => 'diverifikasi', 'diterima' => 'diterima', 'ditolak' => 'ditolak']),
                Textarea::make('catatan')->label('Catatan')->rows(4)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no_pendaftaran')->label('No Pendaftaran')->searchable()->sortable(),
                TextColumn::make('nama')->label('Nama')->searchable()->sortable(),
                TextColumn::make('nisn')->label('Nisn')->searchable()->sortable(),
                TextColumn::make('jenis_kelamin')->label('Jenis Kelamin')->searchable()->sortable(),
                TextColumn::make('asal_sekolah')->label('Asal Sekolah')->searchable()->sortable(),
                TextColumn::make('pilihan_jurusan')->label('Pilihan Jurusan')->searchable()->sortable(),
                TextColumn::make('no_wa')->label('No Wa')->searchable()->sortable(),
                TextColumn::make('status')->label('Status')->badge()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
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
            'index' => ListPpdbPendaftars::route('/'),
            'edit' => EditPpdbPendaftar::route('/{record}/edit'),
        ];
    }
}
