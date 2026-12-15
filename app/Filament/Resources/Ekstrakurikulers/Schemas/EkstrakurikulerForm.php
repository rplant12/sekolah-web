<?php

namespace App\Filament\Resources\Ekstrakurikulers\Schemas;

use App\Models\Ekstrakurikuler;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EkstrakurikulerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_ekskul')
                    ->label('Nama Ekskul')
                    ->required()
                    ->maxLength(100),

                Select::make('kategori')
                    ->label('Kategori')
                    ->options(function ($state, $get) {
                        // 1. Opsi standar
                        $options = [
                            'Teknologi' => 'Teknologi',
                            'Kepemimpinan' => 'Kepemimpinan',
                            'Olahraga' => 'Olahraga',
                            'Seni & Budaya' => 'Seni & Budaya',
                            'Keagamaan' => 'Keagamaan',
                            'Umum' => 'Umum',
                        ];

                        // 2. Ambil dari database jika sudah ada yang pernah disimpan
                        $dariDb = Ekstrakurikuler::query()
                            ->whereNotNull('kategori')
                            ->distinct()
                            ->pluck('kategori', 'kategori')
                            ->toArray();

                        $merged = array_merge($options, $dariDb);

                        // 3. PENTING: Daftarkan teks yang baru diketik/dipilih agar validasi lolos!
                        $current = $state ?? $get('kategori');
                        if (!empty($current) && is_string($current)) {
                            $merged[$current] = $current;
                        }

                        return $merged;
                    })
                    ->searchable()
                    ->default('Umum')
                    ->required()
                    ->createOptionForm([
                        TextInput::make('kategori_baru')
                            ->label('Nama Kategori Baru')
                            ->placeholder('Contoh: Organisasi, PMR, dll')
                            ->required(),
                    ])
                    ->createOptionUsing(function (array $data): string {
                        return $data['kategori_baru'];
                    }),

                Textarea::make('deskripsi')->rows(3)->columnSpanFull(),
                TextInput::make('pembina')
                    ->required()
                    ->maxLength(100),
                TextInput::make('jadwal')
                    ->required()
                    ->maxLength(100),
                TextInput::make('prestasi')->label('Prestasi (opsional)')->maxLength(255),
                FileUpload::make('foto')
                    ->image()
                    ->disk('public')
                    ->directory('ekstrakurikuler'),
            ]);
    }
}