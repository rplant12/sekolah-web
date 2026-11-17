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
            $table->longText('sejarah')->nullable()->after('sambutan_kepsek');
            $table->text('visi')->nullable()->after('sejarah');
            $table->text('misi')->nullable()->after('visi');
        });

        // Isi data awal sejarah, visi, dan misi default
        DB::table('pengaturan')->where('id', 1)->update([
            'sejarah' => 'SMK INFOKOM Bogor didirikan untuk menjawab kebutuhan tenaga terampil di bidang teknologi informasi dan multimedia kreatif. Sejak berdirinya, sekolah ini terus berkembang dengan menghadirkan fasilitas praktikum berstandar industri dan kurikulum yang selaras dengan dunia kerja global.',
            'visi' => 'Menjadi Sekolah Menengah Kejuruan unggulan yang berkarakter, berdaya saing global, dan terdepan dalam penguasaan teknologi digital dan komunikasi visual.',
            'misi' => "1. Menyelenggarakan pembelajaran berbasis proyek (Project Based Learning) dan standar industri.\n2. Membentuk karakter peserta didik yang disiplin, mandiri, dan berakhlak mulia.\n3. Menjalin kerja sama strategis dengan dunia usaha dan dunia industri (DUDI) nasional maupun internasional.\n4. Membekali siswa dengan sertifikasi keahlian profesi yang diakui secara global.",
        ]);
    }

    public function down(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            $table->dropColumn(['sejarah', 'visi', 'misi']);
        });
    }
};