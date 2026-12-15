<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\FasilitasSekolah;
use App\Models\Galeri;
use App\Models\Guru;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function profil()
    {
        $fasilitas = FasilitasSekolah::all();

        // Struktur organisasi: kelompokkan guru/staf berdasarkan kolom "bagian".
        $urutanBagian = ['Wakil Kepala Sekolah', 'Manajemen & Administrasi', 'Kepala Program Keahlian', 'Pembina OSIS', 'Kurikulum', 'Guru Konseling (BK)', 'Staf Tata Usaha', 'Staf Perpustakaan'];
        $semua = Guru::orderBy('urutan')->get();
        $struktur = $semua->filter(fn ($g) => filled($g->bagian))->groupBy('bagian')
            ->sortBy(function ($anggota, $bagian) use ($urutanBagian) {
                $i = array_search($bagian, $urutanBagian);
                return $i === false ? 99 : $i;
            });

        // Jika admin belum mengisi "bagian", tampilkan kelompok Pimpinan saja.
        if ($struktur->isEmpty()) {
            $struktur = $semua->where('kategori', 'Pimpinan')->groupBy(fn () => 'Pimpinan');
        }

        return view('pages.profil', [
            'fasilitas' => $fasilitas,
            'struktur' => $struktur,
            'totalGuru' => $semua->count(),
        ]);
    }

    public function akademik()
    {
        $jurusanList = Jurusan::orderBy('urutan')->get();
        return view('pages.akademik', compact('jurusanList'));
    }

    public function jurusanDetail($slug)
    {
        $jurusan = Jurusan::where('slug', $slug)->firstOrFail();
        $jurusanList = Jurusan::orderBy('urutan')->get();

        return view('pages.jurusan-detail', compact('jurusan', 'jurusanList'));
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

    public function berita(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $beritaList = Berita::query()
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $q) . '%';
                $w->where('judul', 'like', $like)
                    ->orWhere('ringkasan', 'like', $like)
                    ->orWhere('kategori', 'like', $like);
            }))
            ->orderBy('tanggal', 'desc')
            ->paginate(9)
            ->withQueryString();

        // Mode "semua" dipakai saat mencari atau berpindah halaman; selain itu tampil slide.
        $modeSemua = $q !== '' || $request->has('page');

        return view('pages.berita', [
            'beritaList' => $beritaList,
            'slideBerita' => $modeSemua ? collect() : Berita::orderBy('tanggal', 'desc')->take(10)->get(),
            'q' => $q,
            'modeSemua' => $modeSemua,
        ]);
    }

    public function beritaDetail($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        return view('pages.berita-detail', compact('berita'));
    }

    public function bkkAlumni() { return redirect()->route('bkk'); }
    public function bkkIndustri() { return redirect()->route('bkk'); }
}
