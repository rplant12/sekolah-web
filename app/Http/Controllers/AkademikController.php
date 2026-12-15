<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\Jurusan;
use App\Models\JadwalPelajaran;
use App\Models\PklMitra;
use Illuminate\Http\Request;

class AkademikController extends Controller
{
    public function jadwal(Request $request)
    {
        $query = JadwalPelajaran::query()
            ->when($request->filled('hari'), fn ($q) => $q->where('hari', $request->hari))
            ->when($request->filled('kelas'), fn ($q) => $q->where('kelas', $request->kelas))
            ->when($request->filled('jurusan'), fn ($q) => $q->where('jurusan', $request->jurusan))
            ->when($request->filled('q'), fn ($q) => $q->where('guru', 'like', '%' . $request->q . '%'));

        // Urutkan per hari (Senin-Sabtu) lalu jam mulai.
        $jadwal = $query->orderBy('jam_mulai')->get()
            ->sortBy(fn ($j) => array_search($j->hari, ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']) . $j->jam_mulai)
            ->values();

        return view('pages.jadwal', [
            'jadwal' => $jadwal,
            'hariList' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
            'kelasList' => JadwalPelajaran::query()->distinct()->orderBy('kelas')->pluck('kelas'),
            'jurusanList' => Jurusan::orderBy('urutan')->pluck('singkatan'),
        ]);
    }

    public function pkl()
    {
        $mitra = PklMitra::orderBy('nama_mitra')->get();

        return view('pages.pkl', [
            'mitra' => $mitra,
            'jurusanList' => Jurusan::orderBy('urutan')->pluck('singkatan'),
            'totalKuota' => $mitra->sum('kuota'),
            'totalBidang' => $mitra->pluck('bidang')->unique()->count(),
        ]);
    }

    public function ekskul()
    {
        $ekskul = Ekstrakurikuler::orderBy('nama_ekskul')->get();

        return view('pages.ekskul', [
            'ekskul' => $ekskul,
            'kategoriList' => $ekskul->pluck('kategori')->filter()->unique()->values(),
        ]);
    }
}
