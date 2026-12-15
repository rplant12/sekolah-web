@extends('layouts.app')

@section('title', 'Profil Sekolah - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')
    @php
        $namaSekolah = $pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor';
        $fotoKepsek = !empty($pengaturan->foto_kepsek) ? asset('storage/' . $pengaturan->foto_kepsek) : asset('img/default/guru.svg');
        $misi = collect(preg_split('/\R/', (string) ($pengaturan->misi ?? '')))
            ->map(fn ($l) => trim(preg_replace('/^\s*(\d+[\.\)]|[-•*])\s*/u', '', $l)))
            ->filter()->values();
        $fakta = array_filter([
            ['Berdiri', $pengaturan->tahun_berdiri ?? null],
            ['Akreditasi', $pengaturan->akreditasi ?? null],
            ['Siswa Aktif', $pengaturan->stat_siswa ?? null],
            ['Guru & Staf', $pengaturan->stat_guru ?? null],
            ['Program Keahlian', $pengaturan->stat_jurusan ?? null],
        ], fn ($f) => filled($f[1]));
        $kepalaNama = $pengaturan->nama_kepsek ?? 'Kepala Sekolah';
    @endphp

    <x-page-header title="Profil Sekolah" subtitle="Mengenal sejarah, arah, dan orang-orang di balik {{ $namaSekolah }}." :crumbs="['Profil']" />

    <div>

        <!-- SEJARAH -->
<div class="bg-gray-50">
<div class="max-w-6xl mx-auto px-4 py-14">
        <section id="sejarah" class="scroll-mt-24">
            <div class="text-center max-w-2xl mx-auto mb-8">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-widest">Perjalanan Kami</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0f1f38] mt-1">Sejarah Sekolah</h2>
                <span class="block w-14 h-1 bg-amber-400 rounded-full mx-auto mt-3"></span>
            </div>
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 sm:p-10">
                <div class="text-sm sm:text-[15px] text-gray-600 leading-relaxed whitespace-pre-line">{{ trim($pengaturan->sejarah ?? 'Sejarah sekolah belum diisi.') }}</div>
                @if (count($fakta))
                    <div class="mt-8 pt-6 border-t border-gray-100 grid grid-cols-2 sm:grid-cols-{{ min(count($fakta), 5) }} gap-4 text-center">
                        @foreach ($fakta as [$label, $nilai])
                            <div class="bg-slate-50 rounded-2xl py-4">
                                <p class="font-display text-xl font-extrabold text-[#0f1f38]">{{ $nilai }}</p>
                                <p class="text-[11px] text-gray-500 mt-0.5">{{ $label }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
</div>
</div>

        <!-- VISI & MISI -->
<div class="bg-slate-100 border-y border-gray-200">
<div class="max-w-6xl mx-auto px-4 py-14">
        <section id="visi-misi" class="scroll-mt-24">
            <div class="text-center max-w-2xl mx-auto mb-8">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-widest">Arah &amp; Tujuan</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0f1f38] mt-1">Visi &amp; Misi</h2>
                <span class="block w-14 h-1 bg-amber-400 rounded-full mx-auto mt-3"></span>
            </div>

            <div class="rounded-3xl bg-gradient-to-br from-[#0f1f38] to-[#1e3a8a] text-white p-8 sm:p-10 text-center shadow-lg">
                <span class="inline-flex w-12 h-12 rounded-full bg-amber-400 text-slate-900 items-center justify-center mb-3"><i class="fa-solid fa-bullseye"></i></span>
                <p class="text-xs font-bold uppercase tracking-widest text-amber-300 mb-2">Visi</p>
                <p class="font-display text-lg sm:text-xl font-semibold leading-snug max-w-3xl mx-auto">{{ $pengaturan->visi ?? 'Visi sekolah belum diisi.' }}</p>
            </div>

            @if ($misi->isNotEmpty())
                <p class="text-xs font-bold uppercase tracking-widest text-[#1e3a8a] text-center mt-10 mb-5">Misi</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach ($misi as $i => $butir)
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex gap-4 items-start">
                            <span class="shrink-0 w-9 h-9 rounded-xl bg-amber-100 text-amber-700 font-extrabold flex items-center justify-center">{{ $i + 1 }}</span>
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $butir }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
</div>
</div>

        <!-- SAMBUTAN KEPALA SEKOLAH -->
<div class="bg-gray-50">
<div class="max-w-6xl mx-auto px-4 py-14">
        <section id="sambutan" class="scroll-mt-24">
            <div class="text-center max-w-2xl mx-auto mb-8">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-widest">Sambutan Pimpinan</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0f1f38] mt-1">Sambutan Kepala Sekolah</h2>
                <span class="block w-14 h-1 bg-amber-400 rounded-full mx-auto mt-3"></span>
            </div>
            <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12">
                <div class="md:col-span-4 bg-gradient-to-b from-amber-50 to-white p-8 flex flex-col items-center justify-center text-center">
                    <img src="{{ $fotoKepsek }}" onerror="this.onerror=null;this.src='{{ asset('img/default/guru.svg') }}';" alt="{{ $kepalaNama }}" class="w-44 h-56 object-cover object-top rounded-2xl border-4 border-amber-400 shadow-lg">
                    <h3 class="font-extrabold text-[#0f1f38] mt-4">{{ $kepalaNama }}</h3>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Kepala Sekolah</p>
                </div>
                <div class="md:col-span-8 p-8 sm:p-10">
                    <i class="fa-solid fa-quote-left text-3xl text-amber-300"></i>
                    <div class="mt-2 text-sm sm:text-[15px] text-gray-600 leading-relaxed whitespace-pre-line">{{ trim($pengaturan->sambutan_kepsek ?? 'Sambutan belum diisi.') }}</div>
                    <p class="mt-6 font-bold text-[#0f1f38] text-sm">{{ $kepalaNama }}</p>
                    <p class="text-xs text-gray-500">Kepala {{ $namaSekolah }}</p>
                </div>
            </div>
        </section>
</div>
</div>

        <!-- STRUKTUR ORGANISASI -->
<div class="bg-slate-100 border-y border-gray-200">
<div class="max-w-6xl mx-auto px-4 py-14">
        <section id="struktur" class="scroll-mt-24">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-widest">Manajemen Sekolah</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0f1f38] mt-1">Struktur Organisasi</h2>
                <span class="block w-14 h-1 bg-amber-400 rounded-full mx-auto mt-3"></span>
            </div>

            <div class="flex flex-col items-center">
                <!-- Kepala Sekolah -->
                <div class="bg-[#0f1f38] text-white rounded-2xl px-6 py-4 text-center w-60 shadow-lg">
                    <img src="{{ $fotoKepsek }}" onerror="this.onerror=null;this.src='{{ asset('img/default/guru.svg') }}';" alt="" class="w-16 h-16 rounded-full object-cover object-top mx-auto mb-2 border-2 border-amber-400">
                    <p class="text-[11px] font-bold text-amber-300 uppercase tracking-wider">Kepala Sekolah</p>
                    <p class="text-xs font-semibold leading-snug mt-0.5">{{ $kepalaNama }}</p>
                </div>

                @foreach ($struktur as $bagian => $anggota)
                    <span class="block w-px h-6 bg-amber-300"></span>
                    <p class="text-[11px] font-extrabold uppercase tracking-widest text-[#1e3a8a] bg-white border border-gray-200 rounded-full px-4 py-1.5">{{ $bagian }}</p>
                    <span class="block w-px h-4 bg-amber-300"></span>
                    <div class="flex flex-wrap justify-center gap-4 max-w-4xl">
                        @foreach ($anggota as $g)
                            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-4 w-40 text-center hover:-translate-y-1 hover:shadow-md transition">
                                <img src="{{ $g->foto ? asset('storage/' . $g->foto) : asset('img/default/guru.svg') }}" onerror="this.onerror=null;this.src='{{ asset('img/default/guru.svg') }}';" alt="{{ $g->nama }}" loading="lazy" class="w-16 h-16 rounded-full object-cover object-top mx-auto mb-2 border-2 border-amber-300">
                                <p class="text-xs font-bold text-[#0f1f38] leading-snug">{{ $g->nama }}</p>
                                <p class="text-[10px] text-gray-500 mt-0.5 leading-snug">{{ $g->jabatan }}</p>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('guru') }}" class="inline-block border border-[#0f1f38] text-[#0f1f38] hover:bg-[#0f1f38] hover:text-white text-xs font-bold px-6 py-3 rounded-lg transition">Lihat Daftar Lengkap Guru &amp; Staff ({{ $totalGuru }} Personel) &rarr;</a>
            </div>
        </section>
</div>
</div>

        <!-- FASILITAS -->
<div class="bg-gray-50">
<div class="max-w-6xl mx-auto px-4 py-14">
        <section id="fasilitas" class="scroll-mt-24">
            <div class="text-center max-w-2xl mx-auto mb-8">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-widest">Sarana &amp; Prasarana</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0f1f38] mt-1">Fasilitas Sekolah</h2>
                <span class="block w-14 h-1 bg-amber-400 rounded-full mx-auto mt-3"></span>
                <p class="text-xs text-gray-500 mt-3">Fasilitas praktik dan pendukung pembelajaran modern yang mendukung kurikulum berbasis industri.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($fasilitas as $item)
                    <div class="kartu bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <img src="{{ $item->foto ? asset('storage/' . $item->foto) : asset('img/default/placeholder.png') }}" onerror="this.onerror=null;this.src='{{ asset('img/default/placeholder.png') }}';" alt="{{ $item->nama_fasilitas }}" loading="lazy" class="w-full h-44 object-cover">
                        <div class="p-5">
                            <h3 class="font-bold text-sm text-[#0f1f38] mb-1.5">{{ $item->nama_fasilitas }}</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">{{ $item->deskripsi }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-8 rounded-xl border border-dashed border-gray-300 text-center text-gray-400 text-xs">Belum ada fasilitas yang dimasukkan.</div>
                @endforelse
            </div>
        </section>
</div>
</div>
    </div>
@endsection
