<?php

namespace App\Filament\Resources;

use App\Models\Siswa;
use App\Models\Jurusan;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DataSiswaResource extends Resource
{
    protected static ?string $model = Siswa::class;
    protected static ?string $navigationLabel = 'Data Siswa';
    protected static ?string $modelLabel = 'Data Siswa';
    protected static ?string $pluralModelLabel = 'Data Siswa';
    protected static \UnitEnum|string|null $navigationGroup = 'Kesiswaan';
    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return true;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nisn')
                ->label('NISN')
                ->required()
                ->length(10),

            TextInput::make('nama_lengkap')
                ->label('Nama Lengkap')
                ->required(),

            DatePicker::make('tanggal_lahir')
                ->label('Tanggal Lahir')
                ->required(),

            TextInput::make('kelas')
                ->label('Kelas')
                ->placeholder('Contoh: XII RPL 1')
                ->required(),

            Select::make('jurusan_id')
                ->label('Jurusan')
                ->options(fn () => Jurusan::pluck('singkatan', 'id')->all())
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('nisn')->searchable(),
                TextColumn::make('nama_lengkap')->searchable(),
                TextColumn::make('kelas'),
                TextColumn::make('jurusan.singkatan')->label('Jurusan'),
                TextColumn::make('akun.kode_aktivasi')->label('Kode aktivasi')->placeholder('Sudah aktif'),
            ])
            ->filters([
                // Kosong agar ikon corong tidak muncul
            ])
            ->toolbarActions([
                // Di sini kuncinya: otomatis jadi satu baris sejajar di samping Search!
                CreateAction::make()
                    ->icon('heroicon-m-plus')
                    ->iconButton()
                    ->tooltip('Tambah Siswa'),
            ])
            ->recordActions([
                Action::make('reset')
                    ->label('Reset password')
                    ->requiresConfirmation()
                    ->action(fn (Siswa $record) => $record->resetAkun()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => DataSiswaResource\Kelola::route('/'),
        ];
    }
}