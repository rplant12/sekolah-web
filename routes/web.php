<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Beranda (Home)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman-halaman Statis & Dinamis Utama
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/akademik', [PageController::class, 'akademik'])->name('akademik');
Route::get('/guru', [PageController::class, 'guru'])->name('guru');
Route::get('/berita', [PageController::class, 'berita'])->name('berita.index');
Route::get('/berita/{slug}', [PageController::class, 'beritaDetail'])->name('berita.show');
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri');
Route::get('/bkk', [PageController::class, 'bkk'])->name('bkk');
Route::get('/bkk/alumni-jepang', [PageController::class, 'bkkAlumni'])->name('bkk.alumni');
Route::get('/bkk/kerja-sama-industri', [PageController::class, 'bkkIndustri'])->name('bkk.industri');
Route::get('/siswa-baru', [PageController::class, 'siswaBaru'])->name('siswa-baru');
Route::get('/ppdb', [PageController::class, 'ppdb'])->name('ppdb');