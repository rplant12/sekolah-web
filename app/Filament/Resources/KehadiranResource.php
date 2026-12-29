<?php

namespace App\Filament\Resources;

use App\Models\Kehadiran;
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

class KehadiranResource extends Resource
{
    protected static ?string $model = Kehadiran::class;
    protected static ?string $navigationLabel = 'Kehadiran Siswa';
    protected static ?string $modelLabel = 'Kehadiran Siswa';
    protected static ?string $pluralModelLabel = 'Kehadiran Siswa';
    protected static \UnitEnum|string|null $navigationGroup = 'Kesiswaan';
    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool { return true; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([Select::make('siswa_id')->label('Siswa')->relationship('siswa', 'nama_lengkap')->searchable(['nama_lengkap', 'nisn'])->required(), DatePicker::make('tanggal')->required()->rule(fn ($get, $record) => function ($attribute, $value, $fail) use ($get, $record) {
            if (Kehadiran::where('siswa_id', $get('siswa_id'))->whereDate('tanggal', $value)->whereKeyNot($record?->id ?? 0)->exists()) $fail('Kehadiran tanggal ini sudah ada.');
        }), Select::make('status')->options(['hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alfa' => 'Alfa'])->required(), TextInput::make('keterangan')->maxLength(255)]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('id', 'desc')
            ->columns([TextColumn::make('siswa.nisn')->label('NISN')->searchable(), TextColumn::make('siswa.nama_lengkap')->label('Nama')->searchable(), TextColumn::make('siswa.kelas')->label('Kelas'), TextColumn::make('tanggal'), TextColumn::make('status'), TextColumn::make('keterangan')])
            ->filters([SelectFilter::make('kelas')->options(fn () => Siswa::orderBy('kelas')->pluck('kelas', 'kelas')->all())->query(fn ($query, array $data) => $query->when($data['value'], fn ($q, $v) => $q->whereRelation('siswa', 'kelas', $v))),
                SelectFilter::make('jurusan')->options(fn () => Jurusan::pluck('singkatan', 'id')->all())->query(fn ($query, array $data) => $query->when($data['value'], fn ($q, $v) => $q->whereRelation('siswa', 'jurusan_id', $v)))])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => KehadiranResource\Kelola::route('/')];
    }
}
