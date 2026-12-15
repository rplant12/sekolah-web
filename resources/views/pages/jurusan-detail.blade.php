@extends('layouts.app')

@section('title', $jurusan->nama_jurusan . ' - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')
    @php
        $kompetensi = $jurusan->kompetensiList();
        $prospek = $jurusan->prospekKarierList();
        $materi = $jurusan->materiList();
        $akreditasi = $pengaturan->akreditasi ?? 'A';
        $info = [
            ['Masa Studi', '3 Tahun', ''],
            ['Akreditasi', 'Grade ' . $akreditasi . ' (BAN-SM)', 'text-emerald-600'],
            ['Standar Mutu', 'BNSP & DUDI', ''],
            ['Orientasi', 'Kerja & Kuliah', ''],
        ];
    @endphp

    <x-page-header :title="$jurusan->nama_jurusan" :subtitle="$jurusan->deskripsi" :crumbs="['Akademik', $jurusan->singkatan]" />

    <div class="max-w-6xl mx-auto px-4 py-12 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- SIDEBAR -->
        <aside class="lg:col-span-4 lg:sticky lg:top-24 bg-white rounded-2xl border border-gray-100 border-t-4 border-t-amber-400 shadow-sm p-6">
            <div class="w-28 h-28 mx-auto rounded-full bg-white border-4 border-amber-400 shadow-md overflow-hidden flex items-center justify-center">
                <img src="{{ $jurusan->logo ? asset('storage/' . $jurusan->logo) : asset('img/default/placeholder.png') }}"
                     onerror="this.onerror=null;this.src='{{ asset('img/default/placeholder.png') }}';"
                     alt="Logo {{ $jurusan->singkatan }}" class="w-full h-full object-contain">
            </div>
            <div class="text-center mt-4">
                <p class="text-sm text-gray-500">{{ $jurusan->singkatan }}</p>
                <h2 class="font-extrabold text-lg text-[#0f1f38] leading-snug">{{ $jurusan->nama_jurusan }}</h2>
                <p class="text-xs text-gray-500 leading-relaxed mt-2">{{ $jurusan->deskripsi }}</p>
            </div>

            <dl class="mt-5 bg-slate-50 border border-slate-100 rounded-xl px-4 py-1 text-xs">
                @foreach ($info as [$label, $nilai, $warna])
                    <div class="flex items-center justify-between gap-3 py-2.5 {{ ! $loop->last ? 'border-b border-dashed border-gray-200' : '' }}">
                        <dt class="text-gray-500">{{ $label }}</dt>
                        <dd class="font-bold text-right {{ $warna ?: 'text-[#0f1f38]' }}">{{ $nilai }}</dd>
                    </div>
                @endforeach
            </dl>

            <a href="{{ route('ppdb') }}" class="block text-center mt-5 bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold text-sm py-3 rounded-xl transition">Daftar di Jurusan Ini &rarr;</a>
            <a href="{{ route('akademik') }}#jurusan" class="block text-center mt-3 border border-[#1e3a8a] text-[#1e3a8a] hover:bg-slate-50 font-bold text-sm py-2.5 rounded-xl transition">&larr; Lihat Semua Jurusan</a>
        </aside>

        <!-- KONTEN -->
        <div class="lg:col-span-8 space-y-6">

            <!-- PROFIL -->
            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8">
                <div class="flex items-center gap-4 pb-5 border-b border-gray-100">
                    <span class="w-11 h-11 rounded-xl bg-slate-100 text-[#1e3a8a] flex items-center justify-center shrink-0"><i class="fa-solid fa-book"></i></span>
                    <div>
                        <h2 class="font-extrabold text-lg text-[#0f1f38] leading-tight">Profil &amp; Gambaran Program</h2>
                        <p class="text-xs text-gray-500">Membentuk talenta vokasi siap bersaing di era digital</p>
                    </div>
                </div>
                <div class="mt-6 text-sm sm:text-[15px] text-gray-600 leading-relaxed [&_p]:mb-3 [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5">
                    {!! $jurusan->deskripsi_lengkap ?: e($jurusan->deskripsi) !!}
                </div>
            </section>

            <!-- KOMPETENSI & PROSPEK -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="flex items-center gap-4 pb-4 border-b border-gray-100">
                        <span class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0"><i class="fa-regular fa-star"></i></span>
                        <div>
                            <h2 class="font-extrabold text-lg text-[#0f1f38] leading-tight">Kompetensi Utama</h2>
                            <p class="text-xs text-gray-500">Keahlian inti yang dikuasai siswa</p>
                        </div>
                    </div>
                    <ul class="mt-5 space-y-3">
                        @forelse ($kompetensi as $poin)
                            <li class="flex items-start gap-3 bg-slate-50 border border-slate-100 rounded-xl px-3.5 py-2.5 text-sm text-gray-600">
                                <span class="w-5 h-5 mt-0.5 rounded-full bg-amber-400 text-slate-900 text-[10px] font-bold flex items-center justify-center shrink-0"><i class="fa-solid fa-check"></i></span>
                                <span>{{ $poin }}</span>
                            </li>
                        @empty
                            <li class="text-xs text-gray-400 italic">Belum diisi. Lengkapi lewat Panel Admin &rarr; Program Keahlian.</li>
                        @endforelse
                    </ul>
                </section>

                <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                    <div class="flex items-center gap-4 pb-4 border-b border-gray-100">
                        <span class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0"><i class="fa-solid fa-briefcase"></i></span>
                        <div>
                            <h2 class="font-extrabold text-lg text-[#0f1f38] leading-tight">Prospek Karier &amp; Kerja</h2>
                            <p class="text-xs text-gray-500">Peluang profesi dan dunia usaha</p>
                        </div>
                    </div>
                    <ul class="mt-5 space-y-3">
                        @forelse ($prospek as $poin)
                            <li class="flex items-start gap-3 bg-slate-50 border border-slate-100 rounded-xl px-3.5 py-3 text-sm font-semibold text-[#0f1f38]">
                                <span class="w-1.5 h-1.5 mt-2 rounded-full bg-[#0f1f38] shrink-0"></span>
                                <span>{{ $poin }}</span>
                            </li>
                        @empty
                            <li class="text-xs text-gray-400 italic">Belum diisi. Lengkapi lewat Panel Admin &rarr; Program Keahlian.</li>
                        @endforelse
                    </ul>
                </section>
            </div>

            <!-- MATERI POKOK -->
            @if (count($materi))
                <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-4 pb-5 border-b border-gray-100">
                        <span class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0"><i class="fa-solid fa-layer-group"></i></span>
                        <div>
                            <h2 class="font-extrabold text-lg text-[#0f1f38] leading-tight">Materi Pembelajaran Pokok</h2>
                            <p class="text-xs text-gray-500">Kurikulum vokasi berbasis proyek nyata</p>
                        </div>
                    </div>
                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach ($materi as $i => $nama)
                            <div class="flex items-center gap-3 bg-slate-50 border border-slate-100 rounded-xl px-3.5 py-3.5 text-sm text-gray-600">
                                <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 text-xs font-extrabold flex items-center justify-center shrink-0">{{ sprintf('%02d', $i + 1) }}</span>
                                <span>{{ $nama }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- FASILITAS PRAKTIK -->
            @if (filled($jurusan->fasilitas_praktik))
                <section class="bg-white rounded-2xl border border-gray-100 border-l-4 border-l-amber-400 shadow-sm p-6 sm:p-8">
                    <div class="flex items-center gap-4 pb-5 border-b border-gray-100">
                        <span class="w-11 h-11 rounded-xl bg-slate-100 text-[#1e3a8a] flex items-center justify-center shrink-0"><i class="fa-solid fa-desktop"></i></span>
                        <div>
                            <h2 class="font-extrabold text-lg text-[#0f1f38] leading-tight">Fasilitas Praktik &amp; Laboratorium</h2>
                            <p class="text-xs text-gray-500">Didukung peralatan mutakhir standar industri kerja</p>
                        </div>
                    </div>
                    <div class="mt-5 bg-slate-50 border border-dashed border-gray-200 rounded-xl px-5 py-6 text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ trim($jurusan->fasilitas_praktik) }}</div>
                </section>
            @endif
        </div>
    </div>
@endsection
