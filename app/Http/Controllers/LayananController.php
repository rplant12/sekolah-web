<?php

namespace App\Http\Controllers;

use App\Models\BkKonsultasi;
use App\Models\BkKonselor;
use App\Models\BkLayanan;
use App\Models\BkkAgenda;
use App\Models\BkkLowongan;
use App\Models\BkkTestimoni;
use App\Models\MitraBkk;
use App\Models\ProgramJepang;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    public function bk()
    {
        return view('pages.bk', [
            'konselor' => BkKonselor::orderBy('urutan')->get(),
            'layanan' => BkLayanan::orderBy('urutan')->get(),
        ]);
    }

    public function konsultasiForm()
    {
        return view('pages.konsultasi');
    }

    public function konsultasiStore(Request $request)
    {
        $data = $request->validate([
            'nama' => ['nullable', 'string', 'max:100'],
            'kelas' => ['nullable', 'string', 'max:50'],
            'kontak' => ['nullable', 'string', 'max:100'],
            'kategori' => ['required', 'in:Belajar,Karir,Pribadi,Sosial,Lainnya'],
            'pesan' => ['required', 'string', 'min:10', 'max:3000'],
            'anonim' => ['nullable', 'boolean'],
        ]);

        $anonim = (bool) ($data['anonim'] ?? false);

        $konsultasi = BkKonsultasi::create([
            'kode' => 'BK-' . now()->format('ymd') . '-' . strtoupper(Str::random(5)),
            'nama' => $anonim ? null : ($data['nama'] ?? null),
            'kelas' => $anonim ? null : ($data['kelas'] ?? null),
            'kontak' => $anonim ? null : ($data['kontak'] ?? null),
            'kategori' => $data['kategori'],
            'pesan' => $data['pesan'],
            'anonim' => $anonim,
            'status' => 'baru',
        ]);

        return redirect()->route('bk.konsultasi')->with('kode', $konsultasi->kode);
    }

    public function konsultasiCek(Request $request)
    {
        $request->validate(['kode' => ['required', 'string', 'max:30']]);

        $konsultasi = BkKonsultasi::where('kode', trim($request->kode))->first();

        return back()->withInput()->with('hasil', $konsultasi
            ? ['status' => $konsultasi->status, 'balasan' => $konsultasi->balasan, 'kode' => $konsultasi->kode]
            : ['tidak_ditemukan' => true]);
    }

    public function bkk()
    {
        return view('pages.bkk', [
            'mitra' => MitraBkk::all(),
            'lowongan' => BkkLowongan::where('aktif', true)
                ->where(fn ($q) => $q->whereNull('batas_akhir')->orWhere('batas_akhir', '>=', now()->toDateString()))
                ->orderBy('batas_akhir')->get(),
            'agenda' => BkkAgenda::where('tanggal', '>=', now()->toDateString())->orderBy('tanggal')->get(),
            'testimoni' => BkkTestimoni::latest()->get(),
        ]);
    }

    public function jepang()
    {
        return view('pages.jepang', ['jepang' => ProgramJepang::firstOrFail()]);
    }
}
