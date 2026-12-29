<?php

namespace App\Filament\Resources;

use App\Models\LogAktivitas;
use App\Models\Siswa;
use App\Models\Jurusan;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RiwayatAktivitasResource extends Resource
{
    protected static ?string $model = LogAktivitas::class;
    protected static ?string $navigationLabel = 'Riwayat Aktivitas';
    protected static ?string $modelLabel = 'Riwayat Aktivitas';
    protected static ?string $pluralModelLabel = 'Riwayat Aktivitas';
    protected static \UnitEnum|string|null $navigationGroup = 'Kesiswaan';
    protected static ?int $navigationSort = 6;

    public static function canCreate(): bool { return false; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('id', 'desc')
            ->columns([TextColumn::make('created_at'), TextColumn::make('aksi'), TextColumn::make('nama_tabel'), TextColumn::make('data_id'), TextColumn::make('user_id')])
            ->filters([])
            ->recordActions([]);
    }

    public static function getPages(): array
    {
        return ['index' => RiwayatAktivitasResource\Kelola::route('/')];
    }
}
