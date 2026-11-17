<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah')->default('SMK INFOKOM Bogor');
            $table->string('badge_kota')->default('Bogor');
            $table->string('logo')->nullable();
            $table->string('telepon')->default('0251-8348108');
            $table->string('email')->default('smk.infokom@gmail.com');
            $table->string('alamat')->default('Jl. Letjen Ibrahim Adjie No. 178, Kota Bogor');
            $table->string('jam_operasional')->default('Senin - Jumat (07.00 - 16.00 WIB)');
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('youtube')->nullable();
            $table->timestamps();
        });

        // Masukkan 1 data baris awal (default)
        DB::table('pengaturan')->insert([
            'nama_sekolah' => 'SMK INFOKOM Bogor',
            'badge_kota' => 'Bogor',
            'telepon' => '0251-8348108',
            'email' => 'smk.infokom@gmail.com',
            'alamat' => 'Jl. Letjen Ibrahim Adjie No. 178, Kota Bogor',
            'jam_operasional' => 'Senin - Jumat (07.00 - 16.00 WIB)',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
    }
};