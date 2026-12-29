<?php

namespace App\Providers;

use App\Models\Berita;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Perintah artisan tidak perlu menyentuh database.
        if ($this->app->runningInConsole()) {
            return;
        }

        try {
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
        } catch (Throwable $e) {
            report($e);
        }
    }
}