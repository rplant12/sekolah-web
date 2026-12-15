@extends('layouts.app')
@section('title', $jepang->judul . ' - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')
    @php($wa = preg_replace('/\D+/', '', $jepang->whatsapp ?: ($pengaturan->whatsapp ?? '')))
    <x-page-header :title="$jepang->judul" :subtitle="$jepang->deskripsi_hero" :crumbs="['Program Unggulan', 'Magang Jepang']">
        <x-slot:actions>
            <a href="#syarat" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold text-xs px-5 py-2.5 rounded-lg">Persyaratan Peserta</a>
            <a href="#tahapan" class="border border-white/40 hover:border-white text-white font-semibold text-xs px-5 py-2.5 rounded-lg">Tahapan Seleksi</a>
            @if ($wa)<a href="https://wa.me/{{ $wa }}?text={{ rawurlencode("Assalamu'alaikum, saya ingin berkonsultasi tentang program magang Jepang.") }}" target="_blank" rel="noopener" class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs px-5 py-2.5 rounded-lg">Konsultasi WhatsApp</a>@endif
        </x-slot:actions>
    </x-page-header>

    <div class="max-w-6xl mx-auto px-4 py-10 space-y-10">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ([['Durasi Kontrak', $jepang->durasi], ['Jurusan Terbuka', $jepang->jurusan_terbuka], ['Standar Gaji', $jepang->gaji], ['Lokasi Penempatan', $jepang->lokasi]] as [$l, $v])
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 text-center"><p class="text-[11px] text-gray-400">{{ $l }}</p><p class="font-bold text-[#0f1f38] text-sm mt-1">{{ $v }}</p></div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-black text-[#0f1f38] mb-3">Tentang Program</h2>
                <p class="text-sm text-gray-600 leading-relaxed">{{ $jepang->tentang }}</p>
            </div>
            <div class="bg-white rounded-2xl border-l-4 border-amber-400 shadow-sm p-6">
                <h2 class="font-black text-[#0f1f38] mb-3">Tujuan & Manfaat Program</h2>
                <ul class="space-y-2 text-sm text-gray-600">@foreach ($jepang->baris('tujuan') as $t)<li class="flex gap-2"><span class="text-amber-500">&#10003;</span>{{ $t }}</li>@endforeach</ul>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" id="syarat">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-black text-[#0f1f38] mb-3">Persyaratan Calon Peserta</h2>
                <ol class="space-y-2 text-xs">@foreach ($jepang->baris('persyaratan') as $i => $t)<li class="bg-slate-50 border border-gray-100 rounded-lg px-3 py-2">{{ $i + 1 }}. {{ $t }}</li>@endforeach</ol>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-black text-[#0f1f38] mb-3">Pelatihan Bahasa & Pra-Keberangkatan</h2>
                <p class="text-sm text-gray-600 leading-relaxed">{{ $jepang->pelatihan }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6" id="tahapan">
            <h2 class="font-black text-[#0f1f38] mb-1">Tahapan Seleksi & Alur Pendaftaran</h2>
            <p class="text-xs text-gray-500 mb-4">Alur transparan dari pendaftaran berkas hingga terbang ke Jepang.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach ($jepang->baris('tahapan') as $i => $t)
                    <div class="bg-slate-50 border border-gray-100 rounded-xl p-4 text-xs"><span class="inline-flex w-6 h-6 rounded-full bg-[#0f1f38] text-white font-bold items-center justify-center mb-2">{{ $i + 1 }}</span><p>Tahap {{ $i + 1 }}: {{ $t }}</p></div>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6"><h2 class="font-black text-[#0f1f38] mb-3">Tempat / Perusahaan Tujuan</h2><p class="text-sm text-gray-600">{{ $jepang->perusahaan_tujuan }}</p></div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="font-black text-[#0f1f38] mb-3">Tanya Jawab (FAQ)</h2>
                <div class="space-y-3 text-xs">@foreach ($jepang->faqItems() as $f)<div><p class="font-bold">Q: {{ $f['q'] }}</p><p class="text-gray-500">A: {{ $f['a'] }}</p></div>@endforeach</div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-[#0f1f38] to-[#1e3a8a] text-white rounded-2xl p-8 text-center">
            <h3 class="text-xl font-extrabold mb-2">Siap Meraih Karir Impian ke Jepang?</h3>
            <p class="text-sm text-gray-300 mb-5">Daftarkan diri dan ikuti seleksi program magang internasional resmi.</p>
            @if ($wa)<a href="https://wa.me/{{ $wa }}?text={{ rawurlencode("Assalamu'alaikum, saya ingin bertanya tentang program magang Jepang.") }}" target="_blank" rel="noopener" class="bg-amber-400 text-slate-900 font-bold text-xs px-6 py-3 rounded-lg inline-block"><i class="fa-brands fa-whatsapp mr-1"></i> Hubungi Tim Hubinmas</a>@endif
            <a href="{{ route('ppdb') }}" class="border border-white/40 text-white font-bold text-xs px-6 py-3 rounded-lg inline-block ml-2">Daftar Siswa Baru</a>
        </div>
    </div>
@endsection
