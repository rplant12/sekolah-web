<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Jurusan
        Schema::create('jurusan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jurusan');
            $table->string('singkatan', 10);
            $table->text('deskripsi');
            $table->string('logo')->nullable();
            $table->integer('urutan')->default(1);
            $table->timestamps();
        });

        // Data awal 4 Jurusan SMK INFOKOM
        DB::table('jurusan')->insert([
            [
                'nama_jurusan' => 'Rekayasa Perangkat Lunak',
                'singkatan' => 'RPL',
                'deskripsi' => 'Pengembangan web modern, aplikasi mobile, basis data, dan algoritma pemrograman.',
                'urutan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jurusan' => 'Teknik Jaringan Komputer & Telekomunikasi',
                'singkatan' => 'TJKT',
                'deskripsi' => 'Administrasi server jaringan, mikrotik routerboard, fiber optic, dan cloud infrastructure.',
                'urutan' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jurusan' => 'Desain Komunikasi Visual',
                'singkatan' => 'DKV',
                'deskripsi' => 'Desain grafis periklanan, ilustrasi digital vektor/3D, branding visual, dan packaging produk.',
                'urutan' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_jurusan' => 'Broadcasting & Perfilman',
                'singkatan' => 'PSPT',
                'deskripsi' => 'Produksi program siaran televisi, sinematografi kamera, penulisan skenario, dan live stream.',
                'urutan' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 2. Tabel Galeri
        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('foto')->nullable();
            $table->string('kategori')->default('Kegiatan Siswa');
            $table->date('tanggal');
            $table->timestamps();
        });

        // Data awal 3 Galeri
        DB::table('galeri')->insert([
            [
                'judul' => 'Praktikum Coding & Desain Web Lab Komputer',
                'kategori' => 'Praktikum',
                'tanggal' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Pelatihan Kedisiplinan & Karakter Kepemimpinan',
                'kategori' => 'Kesiswaan',
                'tanggal' => now()->subDays(2),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Karya Pameran Kreatif Desain & Multimedia',
                'kategori' => 'Prestasi',
                'tanggal' => now()->subDays(5),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 3. Tambahkan field Sambutan & Foto Kepsek ke tabel Pengaturan
        Schema::table('pengaturan', function (Blueprint $table) {
            $table->string('nama_kepsek')->default('Drs. H. M. Kosasih, M.Pd')->after('badge_kota');
            $table->string('foto_kepsek')->nullable()->after('nama_kepsek');
            $table->text('sambutan_kepsek')->nullable()->after('foto_kepsek');
        });

        DB::table('pengaturan')->where('id', 1)->update([
            'sambutan_kepsek' => 'Selamat datang di SMK INFOKOM Bogor. Kami berkomitmen mencetak generasi muda berakhlak mulia, unggul di bidang teknologi digital, dan siap bersaing di dunia industri global.',
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('jurusan');
        Schema::dropIfExists('galeri');
        Schema::table('pengaturan', function (Blueprint $table) {
            $table->dropColumn(['nama_kepsek', 'foto_kepsek', 'sambutan_kepsek']);
        });
    }
};