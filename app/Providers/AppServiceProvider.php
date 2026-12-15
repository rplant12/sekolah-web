<?php

namespace App\Providers;

use App\Models\Berita;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Bagikan variabel Pengaturan ke semua view
        if (Schema::hasTable('pengaturan')) {
            $pengaturan = Pengaturan::first();
            View::share('pengaturan', $pengaturan);
            View::share('waUrl', $pengaturan?->waUrl());
        }

        // Bagikan 3 Berita Terbaru untuk Footer ke semua view otomatis
        if (Schema::hasTable('berita')) {
            View::share('beritaTerbaru', Berita::orderBy('tanggal', 'desc')->take(3)->get());
        }
    }
}
