<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guru', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jabatan');
            $table->string('kategori')->default('Guru'); // Pimpinan / Guru
            $table->string('foto')->nullable();
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });

        // Masukkan data awal guru & pimpinan
        DB::table('guru')->insert([
            ['nama' => 'Drs. H. M. Kosasih, M.Pd', 'jabatan' => 'Kepala Sekolah', 'kategori' => 'Pimpinan', 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Ahmad Fauzi, S.Kom', 'jabatan' => 'Wakasek Kurikulum', 'kategori' => 'Pimpinan', 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Siti Rahmawati, S.Pd', 'jabatan' => 'Bimbingan Konseling (BK)', 'kategori' => 'Pimpinan', 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Budi Santoso, S.E', 'jabatan' => 'Kepala Tata Usaha', 'kategori' => 'Pimpinan', 'urutan' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Rian Hidayat, S.Kom', 'jabatan' => 'Guru Produktif RPL', 'kategori' => 'Guru', 'urutan' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Deni Prasetyo, M.T', 'jabatan' => 'Guru Produktif TJKT', 'kategori' => 'Guru', 'urutan' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Maya Indah, S.Sn', 'jabatan' => 'Guru Produktif DKV', 'kategori' => 'Guru', 'urutan' => 7, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Fajar Pratama, S.Tr.Sn', 'jabatan' => 'Guru Broadcasting (PSPT)', 'kategori' => 'Guru', 'urutan' => 8, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('guru');
    }
};