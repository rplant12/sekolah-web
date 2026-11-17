<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Ekstrakurikuler;
use App\Models\FasilitasSekolah;
use App\Models\Galeri;
use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\MitraBkk;

class PageController extends Controller
{
    public function profil()
    {
        $fasilitas = FasilitasSekolah::all();
        return view('pages.profil', compact('fasilitas'));
    }

    public function akademik()
    {
        $jurusanList = Jurusan::orderBy('urutan')->get();
        $ekskul = Ekstrakurikuler::all();
        return view('pages.akademik', compact('jurusanList', 'ekskul'));
    }

    public function galeri()
    {
        $galeriList = Galeri::orderBy('tanggal', 'desc')->paginate(9);
        return view('pages.galeri', compact('galeriList'));
    }

    public function guru()
    {
        // Mengambil pimpinan dan dewan guru dari database
        $pimpinan = Guru::where('kategori', 'Pimpinan')->orderBy('urutan')->get();
        $guruList = Guru::where('kategori', 'Guru')->orderBy('urutan')->get();

        return view('pages.guru', compact('pimpinan', 'guruList'));
    }

    public function berita()
    {
        $beritaList = Berita::orderBy('tanggal', 'desc')->paginate(6);
        return view('pages.berita', compact('beritaList'));
    }

    public function beritaDetail($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        return view('pages.berita-detail', compact('berita'));
    }

    public function bkk()
    {
        $mitra = MitraBkk::all();
        return view('pages.bkk', compact('mitra'));
    }

    public function bkkAlumni() { return redirect()->route('bkk'); }
    public function bkkIndustri() { return redirect()->route('bkk'); }
    public function siswaBaru()
    {
        $jurusanList = Jurusan::orderBy('urutan')->get();
        return view('pages.siswa-baru', compact('jurusanList'));
    }
    public function ppdb() { return view('pages.ppdb'); }
}