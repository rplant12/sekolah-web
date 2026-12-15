<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jurusan', function (Blueprint $table) {
            if (! Schema::hasColumn('jurusan', 'materi')) {
                $table->json('materi')->nullable()->after('prospek_karier');
            }
            if (! Schema::hasColumn('jurusan', 'fasilitas_praktik')) {
                $table->text('fasilitas_praktik')->nullable()->after('materi');
            }
        });

        // Isi awal (bisa diubah lewat Panel Admin -> Program Keahlian).
        $fasilitas = 'Laboratorium komputer dengan perangkat berspesifikasi memadai dan akses internet.';
        $awal = [
            'RPL' => ['Dasar Pemrograman', 'Pemrograman Berorientasi Objek', 'Pemrograman Web', 'Pemrograman Mobile', 'Basis Data'],
            'TJKT' => ['Administrasi Sistem Jaringan', 'Administrasi Infrastruktur Jaringan', 'Teknologi Layanan Jaringan', 'Keamanan Jaringan'],
            'DKV' => ['Desain Grafis', 'Tipografi & Layout', 'Ilustrasi Digital', 'Branding & Kemasan', 'Dasar UI/UX'],
            'PSPT' => ['Sinematografi', 'Penulisan Skenario', 'Editing Video', 'Produksi Audio', 'Teknik Siaran'],
        ];

        foreach ($awal as $singkatan => $materi) {
            DB::table('jurusan')->where('singkatan', $singkatan)->update([
                'materi' => json_encode($materi, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'fasilitas_praktik' => $fasilitas,
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('jurusan', function (Blueprint $table) {
            $table->dropColumn(['materi', 'fasilitas_praktik']);
        });
    }
};
