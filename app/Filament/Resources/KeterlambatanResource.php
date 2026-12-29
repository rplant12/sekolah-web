<?php

namespace App\Filament\Resources;

use App\Models\Keterlambatan;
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

class KeterlambatanResource extends Resource
{
    protected static ?string $model = Keterlambatan::class;
    protected static ?string $navigationLabel = 'Keterlambatan Siswa';
    protected static ?string $modelLabel = 'Keterlambatan Siswa';
    protected static ?string $pluralModelLabel = 'Keterlambatan Siswa';
    protected static \UnitEnum|string|null $navigationGroup = 'Kesiswaan';
    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool { return true; }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([Select::make('siswa_id')->label('Siswa')->relationship('siswa', 'nama_lengkap')->searchable(['nama_lengkap', 'nisn'])->required(), DatePicker::make('tanggal')->required(), TextInput::make('menit')->integer()->minValue(1)->maxValue(600), TextInput::make('keterangan')->maxLength(255)]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('id', 'desc')
            ->columns([TextColumn::make('siswa.nisn')->label('NISN')->searchable(), TextColumn::make('siswa.nama_lengkap')->label('Nama')->searchable(), TextColumn::make('siswa.kelas')->label('Kelas'), TextColumn::make('tanggal'), TextColumn::make('menit'), TextColumn::make('keterangan')])
            ->filters([SelectFilter::make('kelas')->options(fn () => Siswa::orderBy('kelas')->pluck('kelas', 'kelas')->all())->query(fn ($query, array $data) => $query->when($data['value'], fn ($q, $v) => $q->whereRelation('siswa', 'kelas', $v))),
                SelectFilter::make('jurusan')->options(fn () => Jurusan::pluck('singkatan', 'id')->all())->query(fn ($query, array $data) => $query->when($data['value'], fn ($q, $v) => $q->whereRelation('siswa', 'jurusan_id', $v)))])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => KeterlambatanResource\Kelola::route('/')];
    }
}
