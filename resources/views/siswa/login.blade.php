@extends('layouts.app')

@section('title', 'Portal Siswa')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-10 px-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 p-6 sm:p-8">
        
        <!-- Header Judul -->
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-slate-800">Portal Siswa</h2>
            <p class="text-xs text-slate-500 mt-1">SMK INFOKOM BOGOR</p>
        </div>

        <!-- Notifikasi Error / Sukses -->
        @if(session('success'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tab Pilihan: Masuk / Aktivasi -->
        <div class="flex rounded-xl bg-slate-100 p-1 mb-6">
            <button type="button" id="tabBtnLogin" onclick="tampilkanForm('login')" class="w-1/2 py-2 text-xs font-bold rounded-lg transition bg-white text-slate-800 shadow-sm">
                Masuk
            </button>
            <button type="button" id="tabBtnAktivasi" onclick="tampilkanForm('aktivasi')" class="w-1/2 py-2 text-xs font-bold rounded-lg transition text-slate-500 hover:text-slate-800">
                Aktivasi Akun
            </button>
        </div>

        <!-- FORM 1: MASUK (LOGIN) -->
        <div id="formLogin">
            <form action="{{ url('/siswa/login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">NISN</label>
                    <input type="text" name="nisn" value="{{ old('nisn') }}" required placeholder="Masukkan NISN Anda"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" required placeholder="Masukkan Password"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold text-sm shadow-sm transition">
                    Masuk ke Portal
                </button>
            </form>

            <div class="mt-5 text-center">
                <p class="text-xs text-slate-500">
                    Belum aktivasi akun? 
                    <button type="button" onclick="tampilkanForm('aktivasi')" class="font-bold text-amber-500 hover:underline">
                        Aktivasi sekarang
                    </button>
                </p>
            </div>
        </div>

        <!-- FORM 2: AKTIVASI AKUN -->
        <div id="formAktivasi" class="hidden">
            <form action="{{ url('/siswa/aktivasi') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">NISN</label>
                    <input type="text" name="nisn" required placeholder="Contoh: 0081234567"
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" required
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode Aktivasi</label>
                    <input type="text" name="kode_aktivasi" required placeholder="Kode dari Wali Kelas/Admin"
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password Baru (min. 8 karakter)</label>
                    <input type="password" name="password" required placeholder="Buat password baru"
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ulangi Password</label>
                    <input type="password" name="password_confirmation" required placeholder="Ulangi password baru"
                        class="w-full px-3.5 py-2 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold text-sm shadow-sm transition">
                    Aktifkan Akun
                </button>
            </form>

            <div class="mt-5 text-center">
                <p class="text-xs text-slate-500">
                    Sudah punya akun? 
                    <button type="button" onclick="tampilkanForm('login')" class="font-bold text-amber-500 hover:underline">
                        Masuk di sini
                    </button>
                </p>
            </div>
        </div>

    </div>
</div>

<script>
    function tampilkanForm(tipe) {
        const formLogin = document.getElementById('formLogin');
        const formAktivasi = document.getElementById('formAktivasi');
        const btnLogin = document.getElementById('tabBtnLogin');
        const btnAktivasi = document.getElementById('tabBtnAktivasi');

        if (tipe === 'login') {
            formLogin.classList.remove('hidden');
            formAktivasi.classList.add('hidden');
            
            btnLogin.className = "w-1/2 py-2 text-xs font-bold rounded-lg transition bg-white text-slate-800 shadow-sm";
            btnAktivasi.className = "w-1/2 py-2 text-xs font-bold rounded-lg transition text-slate-500 hover:text-slate-800";
        } else {
            formLogin.classList.add('hidden');
            formAktivasi.classList.remove('hidden');

            btnAktivasi.className = "w-1/2 py-2 text-xs font-bold rounded-lg transition bg-white text-slate-800 shadow-sm";
            btnLogin.className = "w-1/2 py-2 text-xs font-bold rounded-lg transition text-slate-500 hover:text-slate-800";
        }
    }
</script>
@endsection