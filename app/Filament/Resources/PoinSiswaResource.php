<?php

namespace App\Filament\Resources;

use App\Models\PoinSiswa;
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

class PoinSiswaResource extends Resource
{
    protected static ?string $model = PoinSiswa::class;
    protected static ?string $navigationLabel = 'Poin Siswa';
    protected static ?string $modelLabel = 'Poin Siswa';
    protected static ?string $pluralModelLabel = 'Poin Siswa';
    protected static \UnitEnum|string|null $navigationGroup = 'Kesiswaan';
    protected static ?int $navigationSort = 5;

    public static function canCreate(): bool { return true; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([Select::make('siswa_id')->label('Siswa')->relationship('siswa', 'nama_lengkap')->searchable(['nama_lengkap', 'nisn'])->required(), Select::make('jenis')->options(['pelanggaran' => 'Pelanggaran', 'pengurangan' => 'Pengurangan', 'prestasi' => 'Prestasi'])->required(), TextInput::make('poin')->integer()->minValue(1)->maxValue(1000)->required(), TextInput::make('keterangan')->required()->maxLength(255), DatePicker::make('tanggal')->required()]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('id', 'desc')
            ->columns([TextColumn::make('siswa.nisn')->label('NISN')->searchable(), TextColumn::make('siswa.nama_lengkap')->label('Nama')->searchable(), TextColumn::make('siswa.kelas')->label('Kelas'), TextColumn::make('tanggal'), TextColumn::make('jenis'), TextColumn::make('poin'), TextColumn::make('keterangan')])
            ->filters([SelectFilter::make('kelas')->options(fn () => Siswa::orderBy('kelas')->pluck('kelas', 'kelas')->all())->query(fn ($query, array $data) => $query->when($data['value'], fn ($q, $v) => $q->whereRelation('siswa', 'kelas', $v))),
                SelectFilter::make('jurusan')->options(fn () => Jurusan::pluck('singkatan', 'id')->all())->query(fn ($query, array $data) => $query->when($data['value'], fn ($q, $v) => $q->whereRelation('siswa', 'jurusan_id', $v)))])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => PoinSiswaResource\Kelola::route('/')];
    }
}
