@extends('layouts.app')

@section('title', ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor') . ' - Portal Sekolah & PPDB Online')

@section('content')
    @php
        $heroBg = !empty($pengaturan->hero_background) ? asset('storage/' . $pengaturan->hero_background) : null;
        $tahunBerdiri = (int) ($pengaturan->tahun_berdiri ?? 0);
        $usia = $tahunBerdiri > 1900 ? now()->year - $tahunBerdiri : null;
        $statistik = [
            [$pengaturan->stat_siswa ?? '900', '+', 'Siswa aktif'],
            [$pengaturan->stat_guru ?? '30', '+', 'Guru & staf'],
            [$pengaturan->stat_jurusan ?? '4', '', 'Kompetensi keahlian'],
            [$pengaturan->stat_rombel ?? '29', '', 'Rombongan belajar'],
        ];
    @endphp

    <!-- HERO -->
    <section class="relative text-white overflow-hidden bg-gradient-to-br from-[#0f1f38] via-[#13294b] to-[#1e3a8a]">
        @if ($heroBg)
            <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('{{ $heroBg }}')"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#0f1f38] via-[#0f1f38]/80 to-transparent"></div>
        @endif
        <div class="relative max-w-7xl mx-auto px-4 pt-14 pb-28 sm:pt-20 sm:pb-32">
            <div class="flex flex-wrap gap-2 mb-5">
                @if (!empty($pengaturan->tahun_ppdb))
                    <span class="text-[11px] font-semibold bg-white/10 border border-white/20 rounded-full px-3 py-1"><span class="text-amber-400">&bull;</span> PPDB {{ $pengaturan->tahun_ppdb }} dibuka</span>
                @endif
                @if (!empty($pengaturan->akreditasi))
                    <span class="text-[11px] font-semibold bg-white/10 border border-white/20 rounded-full px-3 py-1"><span class="text-amber-400">&#9733;</span> Terakreditasi {{ $pengaturan->akreditasi }}</span>
                @endif
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight max-w-2xl">Membentuk Generasi <span class="text-amber-400">Unggul</span>, Siap Kerja &amp; Berdaya Saing</h1>
            <p class="mt-4 text-sm sm:text-base text-gray-300 max-w-xl">{{ $pengaturan->hero_deskripsi ?? 'Keahlian praktis, sertifikasi kompetensi, dan pengalaman industri sejak hari pertama di bangku sekolah.' }}</p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('ppdb') }}" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold text-xs sm:text-sm px-6 py-3 rounded-lg shadow-lg transition">Daftar PPDB Online</a>
                <a href="{{ route('profil') }}" class="border border-white/40 hover:border-white hover:bg-white/10 text-white font-semibold text-xs sm:text-sm px-6 py-3 rounded-lg transition">Profil Sekolah</a>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 -mt-16 relative z-10 space-y-5">
        <!-- STATISTIK -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($statistik as [$angka, $tanda, $label])
                <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-5 text-center">
                    <p class="font-display text-2xl sm:text-3xl font-extrabold text-[#0f1f38]">{{ $angka }}{{ $tanda }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- SAMBUTAN KEPALA SEKOLAH -->
    <section class="max-w-7xl mx-auto px-4 mt-16">
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-5 items-center">
            <div class="md:col-span-2 p-8 flex justify-center bg-gradient-to-br from-amber-50 to-white">
                <div class="relative">
                    <img src="{{ !empty($pengaturan->foto_kepsek) ? asset('storage/' . $pengaturan->foto_kepsek) : asset('img/default/guru.svg') }}"
                         onerror="this.onerror=null;this.src='{{ asset('img/default/guru.svg') }}';"
                         alt="{{ $pengaturan->nama_kepsek ?? 'Kepala Sekolah' }}" class="w-56 h-72 object-cover rounded-2xl border-4 border-amber-400 shadow-lg">
                    <div class="absolute -bottom-3 left-3 right-3 bg-[#0f1f38] text-white rounded-lg px-3 py-2 text-center">
                        <p class="text-xs font-bold leading-tight">{{ $pengaturan->nama_kepsek ?? 'Kepala Sekolah' }}</p>
                        <p class="text-[10px] text-gray-300">Kepala {{ $pengaturan->nama_sekolah ?? 'Sekolah' }}</p>
                    </div>
                </div>
            </div>
            <div class="md:col-span-3 p-8 md:pr-12">
                <span class="text-[10px] font-bold uppercase tracking-widest bg-amber-100 text-amber-700 rounded-full px-3 py-1">Sambutan Kepala Sekolah</span>
                <h2 class="text-2xl font-extrabold text-[#0f1f38] mt-3 mb-3">Selamat datang di {{ $pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor' }}</h2>
                <p class="text-sm text-gray-600 leading-relaxed">{{ \Illuminate\Support\Str::limit($pengaturan->sambutan_kepsek ?? '', 320) }}</p>
                <a href="{{ route('profil') }}#sambutan" class="inline-block mt-5 bg-[#0f1f38] hover:bg-slate-800 text-white text-xs font-bold px-5 py-2.5 rounded-lg transition">Baca Selengkapnya &rarr;</a>
            </div>
        </div>
    </section>

    <!-- TENTANG -->
    <section class="max-w-7xl mx-auto px-4 mt-16 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
        <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-[#0f1f38] to-[#1e3a8a] h-72 lg:h-80 flex items-end">
            @if ($heroBg)<img src="{{ $heroBg }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-60">@endif
            <div class="relative m-5 bg-[#0f1f38]/90 text-white rounded-xl px-4 py-3 text-xs">
                @if ($usia)<span class="font-display text-xl font-extrabold text-amber-400 mr-1">{{ $usia }}</span> Tahun berdiri &amp; berkembang mendidik bangsa
                @else Mencetak lulusan siap kerja &amp; siap wirausaha @endif
            </div>
        </div>
        <div>
            <h2 class="text-2xl font-extrabold text-[#0f1f38] mb-3">Tentang {{ $pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor' }}</h2>
            <p class="text-sm text-gray-600 leading-relaxed mb-6">{{ \Illuminate\Support\Str::limit($pengaturan->sejarah ?? '', 380) }}</p>
            <a href="{{ route('profil') }}" class="inline-block bg-[#0f1f38] hover:bg-slate-800 text-white text-xs font-bold px-5 py-2.5 rounded-lg transition">Selengkapnya Tentang Kami</a>
        </div>
    </section>

    <!-- PROGRAM KEAHLIAN -->
    <section class="max-w-7xl mx-auto px-4 mt-16">
        <div class="flex items-end justify-between mb-6 gap-4">
            <div><h2 class="text-2xl font-extrabold text-[#0f1f38]">Program Keahlian</h2><p class="text-xs text-gray-500 mt-1">Pilihan kompetensi keahlian unggulan berbasis industri.</p></div>
            <a href="{{ route('akademik') }}" class="text-xs font-bold border border-[#0f1f38] text-[#0f1f38] rounded-lg px-4 py-2 hover:bg-[#0f1f38] hover:text-white transition shrink-0">Lihat Semua</a>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($jurusanList as $j)
                <a href="{{ $j->slug ? route('jurusan.show', $j->slug) : route('akademik') }}" class="kartu bg-white rounded-2xl border border-gray-100 shadow-sm p-5 text-center">
                    <img src="{{ $j->logo ? asset('storage/' . $j->logo) : asset('img/default/placeholder.png') }}" alt="{{ $j->singkatan }}" class="w-16 h-16 rounded-full object-cover mx-auto ring-2 ring-amber-300 mb-3">
                    <span class="text-[10px] font-bold bg-amber-100 text-amber-700 rounded-full px-2.5 py-0.5">{{ $j->singkatan }}</span>
                    <h3 class="text-sm font-bold text-[#0f1f38] mt-2 leading-snug">{{ $j->nama_jurusan }}</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ \Illuminate\Support\Str::limit($j->deskripsi, 70) }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <!-- BANNER PPDB -->
    <section class="max-w-7xl mx-auto px-4 mt-16">
        <div class="bg-gradient-to-r from-amber-400 to-yellow-300 rounded-2xl px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-slate-900">
                <h3 class="text-lg sm:text-xl font-extrabold">Penerimaan Peserta Didik Baru {{ $pengaturan->tahun_ppdb ?? '' }} telah dibuka</h3>
                <p class="text-xs sm:text-sm text-slate-800">Daftarkan diri sekarang dan jadilah bagian dari {{ $pengaturan->nama_sekolah ?? 'sekolah kami' }}. Proses cepat, sepenuhnya online.</p>
            </div>
            <div class="flex gap-2 shrink-0">
                <a href="{{ route('ppdb') }}" class="bg-[#0f1f38] text-white text-xs font-bold px-6 py-3 rounded-lg hover:bg-slate-800 transition">Daftar Sekarang</a>
                @if (!empty($pengaturan->brosur_ppdb))<a href="{{ asset('storage/' . $pengaturan->brosur_ppdb) }}" download class="bg-white/70 text-slate-900 text-xs font-bold px-5 py-3 rounded-lg hover:bg-white transition">Brosur</a>@endif
            </div>
        </div>
    </section>

    <!-- BERITA -->
    <section class="max-w-7xl mx-auto px-4 mt-16">
        <div class="flex items-end justify-between mb-6 gap-4">
            <div><h2 class="text-2xl font-extrabold text-[#0f1f38]">Berita &amp; Pengumuman Terbaru</h2><p class="text-xs text-gray-500 mt-1">Kabar kegiatan, prestasi, dan informasi akademik.</p></div>
            <a href="{{ route('berita.index') }}" class="text-xs font-bold border border-[#0f1f38] text-[#0f1f38] rounded-lg px-4 py-2 hover:bg-[#0f1f38] hover:text-white transition shrink-0">Lihat Semua Berita</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($beritaTerbaru as $b)
                <a href="{{ route('berita.show', $b->slug) }}" class="kartu bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col">
                    <img src="{{ $b->coverUrl() }}" onerror="this.onerror=null;this.src='{{ asset('img/default/placeholder.png') }}';" alt="{{ $b->judul }}" class="w-full h-44 object-cover">
                    <div class="p-5 flex-1 flex flex-col">
                        <p class="text-[11px] text-gray-400 mb-1">{{ \Carbon\Carbon::parse($b->tanggal)->translatedFormat('d F Y') }} <span class="text-amber-500 font-bold">&middot; {{ $b->kategori ?: 'Kegiatan' }}</span></p>
                        <h3 class="font-bold text-[#0f1f38] leading-snug mb-2">{{ $b->judul }}</h3>
                        <p class="text-xs text-gray-500 flex-1">{{ \Illuminate\Support\Str::limit($b->ringkasan, 100) }}</p>
                        <span class="mt-4 inline-block self-start border border-[#0f1f38] text-[#0f1f38] text-xs font-bold rounded-lg px-4 py-1.5">Baca Selengkapnya</span>
                    </div>
                </a>
            @empty
                <p class="col-span-full text-center text-gray-400 py-8 text-sm">Belum ada berita.</p>
            @endforelse
        </div>
    </section>

    <!-- GALERI -->
    <section class="max-w-7xl mx-auto px-4 mt-16 mb-16">
        <div class="flex items-end justify-between mb-6 gap-4">
            <div><h2 class="text-2xl font-extrabold text-[#0f1f38]">Galeri Kegiatan</h2><p class="text-xs text-gray-500 mt-1">Momen kegiatan belajar, lomba, dan acara keluarga besar sekolah.</p></div>
            <a href="{{ route('galeri') }}" class="text-xs font-bold border border-[#0f1f38] text-[#0f1f38] rounded-lg px-4 py-2 hover:bg-[#0f1f38] hover:text-white transition shrink-0">Lihat Semua Galeri</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @forelse ($galeriList as $g)
                <a href="{{ route('galeri') }}" class="kartu relative rounded-2xl overflow-hidden group block h-52">
                    <img src="{{ $g->foto ? asset('storage/' . $g->foto) : asset('img/default/placeholder.png') }}" alt="{{ $g->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 to-transparent p-4 text-white"><p class="text-xs font-bold leading-tight">{{ $g->judul }}</p><p class="text-[10px] text-gray-300">{{ $g->kategori }}</p></div>
                </a>
            @empty
                <p class="col-span-full text-center text-gray-400 py-8 text-sm">Belum ada foto.</p>
            @endforelse
        </div>
    </section>
@endsection