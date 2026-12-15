<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pelajaran', function (Blueprint $table) {
            $table->id();
            $table->string('hari');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('mata_pelajaran');
            $table->string('guru');
            $table->string('kelas');
            $table->string('jurusan')->nullable();
            $table->string('ruangan')->nullable();
            $table->timestamps();
        });

        Schema::create('pkl_mitra', function (Blueprint $table) {
            $table->id();
            $table->string('nama_mitra');
            $table->string('bidang');
            $table->text('deskripsi')->nullable();
            $table->string('jurusan')->nullable();
            $table->string('lokasi')->nullable();
            $table->integer('kuota')->nullable();
            $table->string('logo')->nullable();
            $table->timestamps();
        });

        Schema::create('bk_konselor', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jabatan');
            $table->string('foto')->nullable();
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });

        Schema::create('bk_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('kategori')->default('Layanan');
            $table->text('deskripsi');
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });

        Schema::create('bk_konsultasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama')->nullable();
            $table->string('kelas')->nullable();
            $table->string('kontak')->nullable();
            $table->string('kategori')->default('Pribadi');
            $table->text('pesan');
            $table->boolean('anonim')->default(false);
            $table->string('status')->default('baru');
            $table->text('balasan')->nullable();
            $table->timestamps();
        });

        Schema::create('bkk_lowongan', function (Blueprint $table) {
            $table->id();
            $table->string('posisi');
            $table->string('perusahaan');
            $table->string('tipe')->default('Full Time');
            $table->string('lokasi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->date('batas_akhir')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('bkk_agenda', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->date('tanggal');
            $table->string('tempat')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('bkk_testimoni', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('keterangan')->nullable();
            $table->text('kutipan');
            $table->timestamps();
        });

        Schema::create('program_jepang', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi_hero')->nullable();
            $table->string('durasi')->nullable();
            $table->string('jurusan_terbuka')->nullable();
            $table->string('gaji')->nullable();
            $table->string('lokasi')->nullable();
            $table->text('tentang')->nullable();
            $table->text('tujuan')->nullable();
            $table->text('persyaratan')->nullable();
            $table->text('pelatihan')->nullable();
            $table->text('tahapan')->nullable();
            $table->text('perusahaan_tujuan')->nullable();
            $table->text('faq')->nullable();
            $table->string('whatsapp')->nullable();
            $table->timestamps();
        });

        Schema::create('ppdb_gelombang', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('tahun_ajaran')->default('2027/2028');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->integer('kuota')->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('ppdb_pendaftar', function (Blueprint $table) {
            $table->id();
            $table->string('no_pendaftaran')->unique();
            $table->integer('ppdb_gelombang_id')->nullable();
            $table->string('nama');
            $table->string('nisn')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('asal_sekolah')->nullable();
            $table->string('pilihan_jurusan')->nullable();
            $table->string('no_wa');
            $table->string('email')->nullable();
            $table->text('alamat')->nullable();
            $table->string('nama_ortu')->nullable();
            $table->string('status')->default('menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('pesan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email');
            $table->string('no_telp')->nullable();
            $table->string('subjek');
            $table->text('isi');
            $table->boolean('dibaca')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan');
        Schema::dropIfExists('ppdb_pendaftar');
        Schema::dropIfExists('ppdb_gelombang');
        Schema::dropIfExists('program_jepang');
        Schema::dropIfExists('bkk_testimoni');
        Schema::dropIfExists('bkk_agenda');
        Schema::dropIfExists('bkk_lowongan');
        Schema::dropIfExists('bk_konsultasi');
        Schema::dropIfExists('bk_layanan');
        Schema::dropIfExists('bk_konselor');
        Schema::dropIfExists('pkl_mitra');
        Schema::dropIfExists('jadwal_pelajaran');
    }
};
