@extends('layouts.app')
@section('title', 'Konsultasi BK Online - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')
    <x-page-header title="Konsultasi BK Online" subtitle="Ceritakan masalahmu secara rahasia. Pilih mode anonim jika tidak ingin identitasmu dicatat." :crumbs=" ['Layanan Siswa', 'BK', 'Konsultasi']" />

    <div class="max-w-4xl mx-auto px-4 py-10 grid grid-cols-1 lg:grid-cols-5 gap-6">
        <div class="lg:col-span-3 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            @if (session('kode'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 mb-5 text-sm">
                    <p class="font-bold">Konsultasi terkirim.</p>
                    <p class="mt-1">Simpan kode tiket Anda untuk memantau balasan:</p>
                    <p class="text-xl font-black tracking-wider mt-1">{{ session('kode') }}</p>
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-5 text-xs"><ul class="list-disc pl-4">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            <form method="POST" action="{{ route('bk.konsultasi.store') }}" class="space-y-4">
                @csrf
                <label class="flex items-center gap-2 text-xs font-semibold text-slate-700"><input type="checkbox" name="anonim" value="1" @checked(old('anonim'))> Kirim secara anonim (nama, kelas, dan kontak tidak disimpan)</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><label class="block text-xs font-semibold mb-1">Nama</label><input name="nama" value="{{ old('nama') }}" class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300"></div>
                    <div><label class="block text-xs font-semibold mb-1">Kelas</label><input name="kelas" value="{{ old('kelas') }}" placeholder="mis. XI RPL 1" class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><label class="block text-xs font-semibold mb-1">Kontak (WA/Email, opsional)</label><input name="kontak" value="{{ old('kontak') }}" class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300"></div>
                    <div><label class="block text-xs font-semibold mb-1">Kategori</label>
                        <select name="kategori" required class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300 bg-white">
                            @foreach (['Belajar', 'Karir', 'Pribadi', 'Sosial', 'Lainnya'] as $k)<option @selected(old('kategori') === $k)>{{ $k }}</option>@endforeach
                        </select></div>
                </div>
                <div><label class="block text-xs font-semibold mb-1">Ceritamu</label><textarea name="pesan" rows="6" required minlength="10" class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300">{{ old('pesan') }}</textarea></div>
                <button class="bg-[#0f1f38] hover:bg-slate-800 text-white text-xs font-bold px-6 py-3 rounded-lg">Kirim Konsultasi</button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 self-start">
            <h3 class="font-bold text-[#0f1f38] mb-2">Cek Balasan</h3>
            <p class="text-xs text-gray-500 mb-3">Masukkan kode tiket untuk melihat status dan balasan Guru BK.</p>
            <form method="POST" action="{{ route('bk.konsultasi.cek') }}" class="flex gap-2">
                @csrf
                <input name="kode" value="{{ old('kode') }}" placeholder="BK-251120-XXXXX" class="flex-1 text-xs px-3 py-2.5 rounded-lg border border-gray-300">
                <button class="bg-amber-400 text-slate-900 text-xs font-bold px-4 rounded-lg">Cek</button>
            </form>
            @if (session('hasil'))
                @php($h = session('hasil'))
                <div class="mt-4 text-xs rounded-xl bg-slate-50 border border-gray-100 p-4">
                    @if (!empty($h['tidak_ditemukan']))
                        <p class="text-red-600">Kode tiket tidak ditemukan.</p>
                    @else
                        <p>Tiket <b>{{ $h['kode'] }}</b> &mdash; status: <b class="uppercase">{{ $h['status'] }}</b></p>
                        <p class="mt-2 text-gray-600">{{ $h['balasan'] ?: 'Belum ada balasan. Mohon menunggu.' }}</p>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
