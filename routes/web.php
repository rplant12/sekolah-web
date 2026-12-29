<?php

use App\Http\Controllers\AkademikController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PpdbController;
use Illuminate\Support\Facades\Route;

// Beranda (Home)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman-halaman Statis & Dinamis Utama
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/akademik', [PageController::class, 'akademik'])->name('akademik');
Route::get('/jurusan/{slug}', [PageController::class, 'jurusanDetail'])->name('jurusan.show');
Route::get('/guru', [PageController::class, 'guru'])->name('guru');
Route::get('/berita', [PageController::class, 'berita'])->name('berita.index');
Route::get('/berita/{slug}', [PageController::class, 'beritaDetail'])->name('berita.show');
Route::get('/galeri', [PageController::class, 'galeri'])->name('galeri');
Route::get('/bkk/alumni-jepang', [PageController::class, 'bkkAlumni'])->name('bkk.alumni');
Route::get('/bkk/kerja-sama-industri', [PageController::class, 'bkkIndustri'])->name('bkk.industri');

// --- Akademik
Route::get('/akademik/jadwal', [AkademikController::class, 'jadwal'])->name('jadwal');
Route::get('/akademik/ekstrakurikuler', [AkademikController::class, 'ekskul'])->name('ekskul');
Route::get('/akademik/pkl', [AkademikController::class, 'pkl'])->name('pkl');

// --- Layanan
Route::get('/layanan/bk', [LayananController::class, 'bk'])->name('bk');
Route::get('/layanan/bk/konsultasi', [LayananController::class, 'konsultasiForm'])->name('bk.konsultasi');
Route::post('/layanan/bk/konsultasi', [LayananController::class, 'konsultasiStore'])->middleware('throttle:5,1')->name('bk.konsultasi.store');
Route::post('/layanan/bk/konsultasi/cek', [LayananController::class, 'konsultasiCek'])->middleware('throttle:20,1')->name('bk.konsultasi.cek');
Route::get('/bkk', [LayananController::class, 'bkk'])->name('bkk');
Route::get('/layanan/magang-jepang', [LayananController::class, 'jepang'])->name('jepang');


// --- PPDB
Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb');
Route::post('/ppdb', [PpdbController::class, 'store'])->middleware('throttle:5,1')->name('ppdb.store');
Route::get('/ppdb/cek', [PpdbController::class, 'cek'])->middleware('throttle:30,1')->name('ppdb.cek');
Route::get('/ppdb/bukti', [PpdbController::class, 'bukti'])->middleware('throttle:30,1')->name('ppdb.bukti');

// --- Portal Siswa
Route::prefix('siswa')->name('siswa.')->controller(\App\Http\Controllers\PortalController::class)->group(function () {
    Route::view('/login', 'siswa.login')->name('login');
    Route::post('/login', 'masuk')->middleware('throttle:5,1')->name('masuk');
    Route::post('/aktivasi', 'aktivasi')->middleware('throttle:5,1')->name('aktivasi');
    Route::middleware(\App\Http\Middleware\PortalSiswa::class)->group(function () {
        Route::get('/', 'dashboard')->name('dashboard');
        Route::post('/keluar', 'keluar')->name('keluar');
    });
});
