<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mitra_bkk', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan', 200);
            $table->string('bidang_keahlian', 100);
            $table->text('deskripsi');
            $table->string('warna_badge', 20)->default('navy');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mitra_bkk');
    }
};