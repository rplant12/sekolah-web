<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambah kolom baru ke tabel lama. Aman dijalankan ulang:
 * kolom yang sudah ada di database dilewati.
 */
return new class extends Migration
{
    /** @var array<string, array<string, callable>> */
    private function kolom(): array
    {
        return [
            'ekstrakurikuler' => [
                'kategori' => fn (Blueprint $t) => $t->string('kategori', 50)->default('Umum'),
                'deskripsi' => fn (Blueprint $t) => $t->text('deskripsi')->nullable(),
                'prestasi' => fn (Blueprint $t) => $t->string('prestasi')->nullable(),
            ],
            'guru' => [
                // Untuk bagan Struktur Organisasi
                'bagian' => fn (Blueprint $t) => $t->string('bagian', 100)->nullable(),
                'mapel' => fn (Blueprint $t) => $t->string('mapel')->nullable(),
            ],
            'berita' => [
                'kategori' => fn (Blueprint $t) => $t->string('kategori', 50)->default('Kegiatan'),
            ],
            'pengaturan' => [
                'whatsapp' => fn (Blueprint $t) => $t->string('whatsapp', 30)->nullable(),
                'hubinmas' => fn (Blueprint $t) => $t->string('hubinmas', 30)->nullable(),
                'tiktok' => fn (Blueprint $t) => $t->string('tiktok')->nullable(),
                'tahun_berdiri' => fn (Blueprint $t) => $t->string('tahun_berdiri', 4)->nullable(),
                'akreditasi' => fn (Blueprint $t) => $t->string('akreditasi', 20)->nullable(),
                'tahun_ppdb' => fn (Blueprint $t) => $t->string('tahun_ppdb', 20)->nullable(),
                'peta_embed' => fn (Blueprint $t) => $t->text('peta_embed')->nullable(),
            ],
        ];
    }

    public function up(): void
    {
        foreach ($this->kolom() as $tabel => $daftar) {
            foreach ($daftar as $nama => $definisi) {
                if (Schema::hasColumn($tabel, $nama)) {
                    continue;
                }

                Schema::table($tabel, fn (Blueprint $t) => $definisi($t));
            }
        }
    }

    public function down(): void
    {
        foreach ($this->kolom() as $tabel => $daftar) {
            foreach (array_keys($daftar) as $nama) {
                if (Schema::hasColumn($tabel, $nama)) {
                    Schema::table($tabel, fn (Blueprint $t) => $t->dropColumn($nama));
                }
            }
        }
    }
};
