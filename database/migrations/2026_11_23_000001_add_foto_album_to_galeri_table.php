<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('galeri', 'foto_album')) {
            Schema::table('galeri', function (Blueprint $table) {
                // Daftar path foto tambahan untuk popup slide
                $table->json('foto_album')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('galeri', 'foto_album')) {
            Schema::table('galeri', fn (Blueprint $table) => $table->dropColumn('foto_album'));
        }
    }
};
