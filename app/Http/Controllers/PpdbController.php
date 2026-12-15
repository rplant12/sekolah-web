<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\PpdbGelombang;
use App\Models\PpdbPendaftar;
use Illuminate\Http\Request;

class PpdbController extends Controller
{
    public function index()
    {
        return view('pages.ppdb-baru', [
            'gelombang' => PpdbGelombang::where('aktif', true)
                ->whereDate('tanggal_mulai', '<=', now())
                ->whereDate('tanggal_selesai', '>=', now())
                ->orderBy('tanggal_mulai')->first(),
            'semuaGelombang' => PpdbGelombang::orderBy('tanggal_mulai')->get(),
            'jurusanList' => Jurusan::orderBy('urutan')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $gelombang = PpdbGelombang::where('aktif', true)
            ->whereDate('tanggal_mulai', '<=', now())
            ->whereDate('tanggal_selesai', '>=', now())
            ->first();

        if (! $gelombang) {
            return back()->withErrors(['umum' => 'Pendaftaran sedang ditutup.'])->withInput();
        }

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'nisn' => ['nullable', 'digits:10'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'asal_sekolah' => ['required', 'string', 'max:150'],
            'pilihan_jurusan' => ['required', 'exists:jurusan,singkatan'],
            'no_wa' => ['required', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'alamat' => ['required', 'string', 'max:500'],
            'nama_ortu' => ['required', 'string', 'max:150'],
        ]);

        $pendaftar = PpdbPendaftar::create($data + [
            'no_pendaftaran' => PpdbPendaftar::buatNomor(),
            'ppdb_gelombang_id' => $gelombang->id,
            'status' => 'menunggu',
        ]);

        return redirect()->route('ppdb.bukti', [
            'no' => $pendaftar->no_pendaftaran,
            'wa' => $pendaftar->no_wa,
        ]);
    }

    public function cek(Request $request)
    {
        if (! $request->filled('no')) {
            return view('pages.ppdb-cek', ['pendaftar' => null, 'dicari' => false]);
        }

        return view('pages.ppdb-cek', [
            'pendaftar' => $this->cari($request),
            'dicari' => true,
        ]);
    }

    public function bukti(Request $request)
    {
        $pendaftar = $this->cari($request);
        abort_unless($pendaftar, 404);

        return view('pages.ppdb-bukti', ['p' => $pendaftar]);
    }

    /** Pendaftar hanya bisa dilihat jika nomor pendaftaran DAN nomor WA cocok. */
    private function cari(Request $request): ?PpdbPendaftar
    {
        $digits = fn ($v) => preg_replace('/\D+/', '', (string) $v);
        $p = PpdbPendaftar::where('no_pendaftaran', trim((string) $request->no))->first();

        return ($p && $digits($p->no_wa) === $digits($request->wa) && $digits($request->wa) !== '') ? $p : null;
    }
}
