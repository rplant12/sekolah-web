<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->string('nisn', 10)->unique();
            $table->string('nama_lengkap');
            $table->date('tanggal_lahir');
            $table->string('kelas', 30)->index();
            $table->foreignId('jurusan_id')->constrained('jurusan')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('akun_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->unique()->constrained('siswa')->cascadeOnDelete();
            $table->string('password')->nullable();
            $table->text('kode_aktivasi')->nullable(); // disimpan terenkripsi
            $table->timestamp('diaktifkan_at')->nullable();
            $table->timestamp('login_terakhir_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('kehadiran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->restrictOnDelete();
            $table->date('tanggal');
            $table->enum('status', ['hadir', 'sakit', 'izin', 'alfa']);
            $table->string('keterangan')->nullable();
            $table->timestamps();
            $table->unique(['siswa_id', 'tanggal']);
        });

        Schema::create('poin_siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->restrictOnDelete();
            $table->enum('jenis', ['pelanggaran', 'pengurangan', 'prestasi']);
            $table->unsignedInteger('poin');
            $table->string('keterangan');
            $table->date('tanggal');
            $table->timestamps();
        });

        Schema::create('perizinan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->restrictOnDelete();
            $table->enum('jenis', ['sakit', 'keperluan']);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('keterangan')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->timestamps();
        });

        Schema::create('keterlambatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa')->restrictOnDelete();
            $table->date('tanggal');
            $table->unsignedSmallInteger('menit')->nullable();
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aksi', 30);
            $table->string('nama_tabel', 50);
            $table->unsignedBigInteger('data_id')->nullable();
            $table->json('detail')->nullable();
            $table->timestamps();
        });

        Schema::create('riwayat_import', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_file');
            $table->unsignedInteger('jumlah_ditambah')->default(0);
            $table->unsignedInteger('jumlah_diperbarui')->default(0);
            $table->unsignedInteger('jumlah_gagal')->default(0);
            $table->json('detail_gagal')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['riwayat_import', 'log_aktivitas', 'keterlambatan', 'perizinan', 'poin_siswa', 'kehadiran', 'akun_siswa', 'siswa'] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
