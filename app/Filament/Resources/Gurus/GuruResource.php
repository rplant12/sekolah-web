<?php

namespace App\Filament\Resources\Gurus;

use App\Filament\Resources\Gurus\Pages\CreateGuru;
use App\Filament\Resources\Gurus\Pages\EditGuru;
use App\Filament\Resources\Gurus\Pages\ListGurus;
use App\Models\Guru;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class GuruResource extends Resource
{
    protected static ?string $model = Guru::class;

    protected static ?string $slug = 'guru';

    protected static ?string $modelLabel = 'Guru & Staff';

    protected static ?string $pluralModelLabel = 'Guru & Staff';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama')
                ->label('Nama Lengkap & Gelar')
                ->required(),
            TextInput::make('jabatan')
                ->label('Jabatan / Mata Pelajaran')
                ->required(),
            TextInput::make('mapel')
                ->label('Mata Pelajaran / Bidang (opsional)'),
            TextInput::make('bagian')
                ->label('Bagian pada Struktur Organisasi')
                ->helperText('Contoh: Wakil Kepala Sekolah, Manajemen & Administrasi, Kepala Program Keahlian, Guru Konseling (BK)')
                ->datalist(['Wakil Kepala Sekolah', 'Manajemen & Administrasi', 'Kepala Program Keahlian', 'Pembina OSIS', 'Kurikulum', 'Guru Konseling (BK)', 'Staf Tata Usaha', 'Staf Perpustakaan']),
            Select::make('kategori')
                ->label('Kategori')
                ->options([
                    'Pimpinan' => 'Pimpinan & Manajemen',
                    'Guru' => 'Dewan Guru Pengajar',
                ])
                ->default('Guru')
                ->required(),
            FileUpload::make('foto')
                ->label('Foto Guru')
                ->image()
                ->disk('public')
                ->directory('guru'),
            TextInput::make('urutan')
                ->label('Nomor Urut Tampil')
                ->numeric()
                ->default(1)
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl(fn () => asset('img/default/guru.svg')),
                TextColumn::make('nama')
                    ->searchable(),
                TextColumn::make('jabatan'),
                TextColumn::make('kategori')
                    ->badge(),
                TextColumn::make('urutan')
                    ->sortable(),
            ])
            ->defaultSort('urutan')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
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
            'index' => ListGurus::route('/'),
            'create' => CreateGuru::route('/create'),
            'edit' => EditGuru::route('/{record}/edit'),
        ];
    }
}
