<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            $table->string('hero_badge')->default('Sekolah Menengah Kejuruan Berbasis Industri')->after('badge_kota');
            $table->text('hero_deskripsi')->nullable()->after('hero_badge');

            // Angka Statistik
            $table->string('stat_siswa')->default('907')->after('hero_deskripsi');
            $table->string('stat_guru')->default('30')->after('stat_siswa');
            $table->string('stat_jurusan')->default('4')->after('stat_guru');
            $table->string('stat_rombel')->default('29')->after('stat_jurusan');

            // Brosur PPDB
            $table->string('brosur_ppdb')->nullable()->after('stat_rombel');
        });

        // Set nilai awal default
        DB::table('pengaturan')->where('id', 1)->update([
            'hero_badge' => 'Sekolah Menengah Kejuruan Berbasis Industri',
            'hero_deskripsi' => 'Mempersiapkan generasi muda unggul dengan keahlian vokasi digital modern: Rekayasa Perangkat Lunak, Jaringan Komputer, Desain Grafis, dan Produksi Perfilman.',
            'stat_siswa' => '907',
            'stat_guru' => '30',
            'stat_jurusan' => '4',
            'stat_rombel' => '29',
            'facebook' => 'https://facebook.com',
            'instagram' => 'https://instagram.com',
            'youtube' => 'https://youtube.com',
        ]);
    }

    public function down(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            $table->dropColumn([
                'hero_badge',
                'hero_deskripsi',
                'stat_siswa',
                'stat_guru',
                'stat_jurusan',
                'stat_rombel',
                'brosur_ppdb',
            ]);
        });
    }
};