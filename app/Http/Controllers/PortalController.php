<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PortalController extends Controller
{
    public function masuk(Request $request)
    {
        $d = $request->validate(['nisn' => 'required|digits:10', 'password' => 'required|string']);
        $siswa = Siswa::with('akun')->where('nisn', $d['nisn'])->first();
        if (! $siswa?->akun?->password || ! Hash::check($d['password'], $siswa->akun->password)) {
            return back()->withErrors(['nisn' => 'NISN atau password salah.'])->onlyInput('nisn');
        }
        return $this->mulai($request, $siswa);
    }

    public function aktivasi(Request $request)
    {
        $d = $request->validate(['nisn' => 'required|digits:10', 'tanggal_lahir' => 'required|date', 'kode' => 'required|string', 'password' => 'required|string|min:8|confirmed']);
        $siswa = Siswa::with('akun')->where('nisn', $d['nisn'])->whereDate('tanggal_lahir', $d['tanggal_lahir'])->first();
        $kode = $siswa?->akun?->kode_aktivasi;
        if (! $kode || ! hash_equals($kode, strtoupper(trim($d['kode'])))) {
            return back()->withErrors(['nisn' => 'Data aktivasi tidak cocok.'])->onlyInput('nisn');
        }
        $siswa->akun->update(['password' => $d['password'], 'kode_aktivasi' => null, 'diaktifkan_at' => now()]);
        return $this->mulai($request, $siswa);
    }

    private function mulai(Request $request, Siswa $siswa)
    {
        $request->session()->regenerate();
        $request->session()->put(['siswa_id' => $siswa->id, 'siswa_cap' => hash('sha256', $siswa->akun->password)]);
        $siswa->akun->update(['login_terakhir_at' => now()]);
        return redirect()->route('siswa.dashboard');
    }

    public function dashboard(Request $request)
    {
        return view('siswa.dashboard', ['siswa' => $request->attributes->get('siswa')]);
    }

    public function keluar(Request $request)
    {
        $request->session()->forget(['siswa_id', 'siswa_cap']);
        $request->session()->regenerateToken();
        return redirect()->route('siswa.login');
    }
}
