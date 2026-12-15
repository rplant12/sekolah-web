@extends('layouts.app')
@section('title', 'Cek Status PPDB - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')
    <x-page-header title="Cek Status Pendaftaran" subtitle="Masukkan nomor pendaftaran dan nomor WhatsApp yang didaftarkan." :crumbs="['PPDB', 'Cek Status']" />

    <div class="max-w-xl mx-auto px-4 py-10">
        <form method="GET" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
            <div><label class="block text-xs font-semibold mb-1">Nomor Pendaftaran</label><input name="no" value="{{ request('no') }}" placeholder="PPDB-2027-0001" required class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300"></div>
            <div><label class="block text-xs font-semibold mb-1">No. WhatsApp</label><input name="wa" value="{{ request('wa') }}" required class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300"></div>
            <button class="bg-[#0f1f38] text-white text-xs font-bold px-6 py-3 rounded-lg">Cek Status</button>
        </form>

        @if ($dicari)
            <div class="mt-6 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 text-sm">
                @if ($pendaftar)
                    <p class="text-xs text-gray-400">{{ $pendaftar->no_pendaftaran }}</p>
                    <p class="font-extrabold text-[#0f1f38] text-lg">{{ $pendaftar->nama }}</p>
                    <p class="mt-2">Status: <b class="uppercase {{ ['diterima' => 'text-emerald-600', 'ditolak' => 'text-red-600'][$pendaftar->status] ?? 'text-amber-600' }}">{{ $pendaftar->status }}</b></p>
                    @if ($pendaftar->catatan)<p class="text-xs text-gray-500 mt-2">Catatan panitia: {{ $pendaftar->catatan }}</p>@endif
                    <a href="{{ route('ppdb.bukti', ['no' => $pendaftar->no_pendaftaran, 'wa' => request('wa')]) }}" class="inline-block mt-4 border border-[#0f1f38] text-[#0f1f38] text-xs font-bold px-4 py-2 rounded-lg">Lihat / Cetak Bukti</a>
                @else
                    <p class="text-red-600 text-xs">Data tidak ditemukan. Pastikan nomor pendaftaran dan nomor WhatsApp sudah benar.</p>
                @endif
            </div>
        @endif
    </div>
@endsection
