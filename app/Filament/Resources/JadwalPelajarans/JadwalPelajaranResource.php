<?php

namespace App\Filament\Resources\JadwalPelajarans;

use App\Filament\Resources\JadwalPelajarans\Pages\EditJadwalPelajaran;
use App\Filament\Resources\JadwalPelajarans\Pages\ListJadwalPelajarans;
use App\Filament\Resources\JadwalPelajarans\Pages\CreateJadwalPelajaran;
use App\Models\JadwalPelajaran;
use App\Models\Jurusan;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class JadwalPelajaranResource extends Resource
{
    protected static ?string $model = JadwalPelajaran::class;

    protected static ?string $modelLabel = 'Jadwal Pelajaran';

    protected static ?string $pluralModelLabel = 'Jadwal Pelajaran';

    protected static ?string $slug = 'jadwal-pelajaran';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Akademik';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'mata_pelajaran';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                Select::make('hari')->label('Hari')->options(['Senin' => 'Senin', 'Selasa' => 'Selasa', 'Rabu' => 'Rabu', 'Kamis' => 'Kamis', 'Jumat' => 'Jumat', 'Sabtu' => 'Sabtu'])->required(),
                TimePicker::make('jam_mulai')->label('Jam Mulai')->required()->seconds(false),
                TimePicker::make('jam_selesai')->label('Jam Selesai')->required()->seconds(false),
                TextInput::make('mata_pelajaran')->label('Mata Pelajaran')->required()->maxLength(255),
                TextInput::make('guru')->label('Guru Pengampu')->required()->maxLength(255),
                TextInput::make('kelas')->label('Kelas (mis. X RPL 1)')->required()->maxLength(255),
                Select::make('jurusan')->label('Jurusan')->options(fn () => Jurusan::orderBy('urutan')->pluck('singkatan', 'singkatan')->all()),
                TextInput::make('ruangan')->label('Ruangan')->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('hari')->label('Hari')->searchable()->sortable(),
                TextColumn::make('jam_mulai')->label('Jam Mulai')->searchable()->sortable(),
                TextColumn::make('jam_selesai')->label('Jam Selesai')->searchable()->sortable(),
                TextColumn::make('mata_pelajaran')->label('Mata Pelajaran')->searchable()->sortable(),
                TextColumn::make('guru')->label('Guru Pengampu')->searchable()->sortable(),
                TextColumn::make('kelas')->label('Kelas')->searchable()->sortable(),
                TextColumn::make('jurusan')->label('Jurusan')->searchable()->sortable(),
                TextColumn::make('ruangan')->label('Ruangan')->searchable()->sortable(),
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
            'index' => ListJadwalPelajarans::route('/'),
            'create' => CreateJadwalPelajaran::route('/create'),
            'edit' => EditJadwalPelajaran::route('/{record}/edit'),
        ];
    }
}
