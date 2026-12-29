<?php

namespace App\Http\Middleware;

use App\Models\Siswa;
use Closure;
use Illuminate\Http\Request;

class PortalSiswa
{
    public function handle(Request $request, Closure $next)
    {
        $siswa = Siswa::with('akun', 'jurusan')->find($request->session()->get('siswa_id'));
        // Sesi gugur jika password direset atau diganti
        if (! $siswa?->akun?->password || ! hash_equals(hash('sha256', $siswa->akun->password), (string) $request->session()->get('siswa_cap'))) {
            $request->session()->forget(['siswa_id', 'siswa_cap']);
            return redirect()->route('siswa.login');
        }
        $request->attributes->set('siswa', $siswa);
        return $next($request)->header('Cache-Control', 'no-store');
    }
}
