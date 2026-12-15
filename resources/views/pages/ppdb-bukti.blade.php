@extends('layouts.app')
@section('title', 'Bukti Pendaftaran ' . $p->no_pendaftaran)

@section('content')
    <div class="max-w-2xl mx-auto px-4 py-10">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8" id="bukti">
            <div class="text-center border-b border-gray-200 pb-4 mb-5">
                <p class="text-xs text-gray-500">{{ $pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor' }}</p>
                <h1 class="text-xl font-black text-[#0f1f38]">BUKTI PENDAFTARAN PPDB</h1>
                <p class="text-lg font-black tracking-wider text-amber-600 mt-1">{{ $p->no_pendaftaran }}</p>
            </div>
            <dl class="grid grid-cols-3 gap-y-2 text-sm">
                @foreach ([['Nama', $p->nama], ['NISN', $p->nisn ?: '-'], ['Jenis Kelamin', $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'], ['TTL', $p->tempat_lahir . ', ' . optional($p->tanggal_lahir)->translatedFormat('d F Y')], ['Asal Sekolah', $p->asal_sekolah], ['Pilihan Jurusan', $p->pilihan_jurusan], ['No. WhatsApp', $p->no_wa], ['Orang Tua/Wali', $p->nama_ortu], ['Gelombang', optional($p->gelombang)->nama ?? '-'], ['Status', strtoupper($p->status)]] as [$l, $v])
                    <dt class="text-gray-500">{{ $l }}</dt><dd class="col-span-2 font-semibold">: {{ $v }}</dd>
                @endforeach
            </dl>
            <p class="text-[11px] text-gray-400 mt-6">Simpan nomor pendaftaran ini. Panitia akan menghubungi melalui WhatsApp untuk verifikasi berkas.</p>
        </div>
        <div class="text-center mt-5 print:hidden"><button onclick="window.print()" class="bg-[#0f1f38] text-white text-xs font-bold px-6 py-3 rounded-lg">Cetak Bukti</button></div>
    </div>
@endsection
