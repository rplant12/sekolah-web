@extends('layouts.app')

@section('title', 'Beranda - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')

    <!-- 2. SEKSI HERO DENGAN FOTO BACKGROUND CUSTOM + LAYER BIRU TRANSPARAN TIPIS -->
    <!-- SEKSI 1: HERO DENGAN BACKGROUND FOTO DINAMIS & OVERLAY BIRU -->
    <section class="relative bg-[#0f1f38] text-white py-20 sm:py-28 px-4 overflow-hidden border-b border-slate-800 bg-cover bg-center"
             style="{{ !empty($pengaturan->hero_background) ? "background-image: url('" . asset('storage/' . $pengaturan->hero_background) . "');" : "background-image: url('https://images.unsplash.com/photo-1562774053-701939374585?w=1600&auto=format&fit=crop&q=80');" }}">
        
        <!-- Layer Biru Tipis (Overlay) Agar Teks Tetap Sangat Terbaca -->
        <div class="absolute inset-0 bg-[#0f1f38]/85 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10 text-center sm:text-left">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-400/10 border border-amber-400/30 text-amber-400 text-xs font-bold tracking-widest uppercase mb-4 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                {{ $pengaturan->hero_badge ?? 'Sekolah Menengah Kejuruan Berbasis Industri' }}
            </span>
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight mb-4 leading-tight drop-shadow">
                {{ $pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor' }}
            </h1>
            <p class="text-gray-200 text-sm sm:text-base max-w-2xl leading-relaxed mb-8 drop-shadow">
                {{ $pengaturan->hero_deskripsi ?? 'Mempersiapkan generasi muda unggul dengan keahlian vokasi digital modern: Rekayasa Perangkat Lunak, Jaringan Komputer, Desain Grafis, dan Produksi Perfilman.' }}
            </p>
            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-4">
                <a href="{{ route('ppdb') }}" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold px-6 py-3 rounded-lg text-xs uppercase tracking-wider shadow-lg transition">
                    Daftar PPDB Online &rarr;
                </a>
                <a href="{{ route('profil') }}" class="border border-white/50 hover:border-white text-white font-semibold px-6 py-3 rounded-lg text-xs uppercase tracking-wider backdrop-blur-sm transition">
                    Tentang Sekolah
                </a>
            </div>
        </div>
    </section>

    <!-- SEKSI 2: SAMBUTAN KEPALA SEKOLAH -->
    <section class="max-w-7xl mx-auto px-4 py-12">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 flex flex-col md:flex-row items-center gap-6 sm:gap-8">
            <div class="shrink-0">
                <img src="{{ !empty($pengaturan->foto_kepsek) ? asset('storage/' . $pengaturan->foto_kepsek) : asset('img/default/guru.svg') }}" 
                     onerror="this.onerror=null;this.src='{{ asset('img/default/guru.svg') }}';"
                     alt="{{ $pengaturan->nama_kepsek ?? 'Kepala Sekolah' }}" 
                     class="w-28 h-28 sm:w-36 sm:h-36 object-cover rounded-2xl shadow-md border-2 border-amber-400">
            </div>

            <div class="flex-1 text-center md:text-left">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-wider block mb-1">Sambutan Pimpinan</span>
                <h3 class="text-lg sm:text-xl font-bold text-[#0f1f38] mb-2">{{ $pengaturan->nama_kepsek ?? 'Drs. H. M. Kosasih, M.Pd' }}</h3>
                <p class="text-xs sm:text-sm text-gray-600 leading-relaxed italic mb-4">
                    "{{ $pengaturan->sambutan_kepsek ?? 'Selamat datang di SMK INFOKOM Bogor. Kami berkomitmen mencetak generasi muda berkarakter mandiri, kompeten di era digital, dan siap kerja langsung di dunia industri.' }}"
                </p>
                <a href="{{ route('profil') }}#sambutan" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0f1f38] hover:text-amber-600 transition">
                    Lanjut Baca Selengkapnya <i class="fa-solid fa-arrow-right text-[11px]"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- SEKSI 3: 4 ANGKA STATISTIK -->
    <section class="bg-[#0f1f38] text-white py-12 px-4 border-y border-slate-800">
        <div class="max-w-7xl mx-auto grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-3xl sm:text-4xl font-extrabold text-amber-400 mb-1">{{ $pengaturan->stat_siswa ?? '907' }}</div>
                <div class="text-xs uppercase tracking-wider text-gray-300 font-semibold">Siswa Aktif</div>
            </div>
            <div>
                <div class="text-3xl sm:text-4xl font-extrabold text-amber-400 mb-1">{{ $pengaturan->stat_guru ?? '30' }}</div>
                <div class="text-xs uppercase tracking-wider text-gray-300 font-semibold">Guru & Tenaga Pendidik</div>
            </div>
            <div>
                <div class="text-3xl sm:text-4xl font-extrabold text-amber-400 mb-1">{{ $pengaturan->stat_jurusan ?? '4' }}</div>
                <div class="text-xs uppercase tracking-wider text-gray-300 font-semibold">Program Keahlian</div>
            </div>
            <div>
                <div class="text-3xl sm:text-4xl font-extrabold text-amber-400 mb-1">{{ $pengaturan->stat_rombel ?? '29' }}</div>
                <div class="text-xs uppercase tracking-wider text-gray-300 font-semibold">Rombongan Belajar</div>
            </div>
        </div>
    </section>

    <!-- SEKSI 4: 4 PROGRAM KEAHLIAN -->
    <section id="jurusan" class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-8">
            <div>
                <span class="text-amber-600 font-bold text-xs uppercase tracking-wider block mb-1">Keahlian Siap Kerja</span>
                <h2 class="text-2xl font-black text-[#0f1f38]">4 Program Keahlian</h2>
            </div>
            <a href="{{ route('akademik') }}#jurusan" class="text-xs font-bold text-[#0f1f38] hover:text-amber-600 transition inline-flex items-center gap-1">
                Detail Kurikulum &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse ($jurusanList as $item)
                <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-200 flex flex-col justify-between">
                    <div>
                        <div class="h-36 w-full rounded-xl bg-gradient-to-b from-slate-50 to-slate-100 flex items-center justify-center p-4 mb-4 border border-slate-200/80">
                            @if ($item->logo)
                                <img src="{{ asset('storage/' . $item->logo) }}" 
                                     onerror="this.onerror=null;this.src='{{ asset('img/default/placeholder.png') }}';"
                                     alt="{{ $item->singkatan }}" 
                                     class="max-h-24 max-w-[85%] object-contain drop-shadow-sm hover:scale-105 transition duration-200">
                            @else
                                <span class="font-black text-[#0f1f38] text-2xl tracking-wider">{{ $item->singkatan }}</span>
                            @endif
                        </div>

                        <span class="inline-block px-2.5 py-0.5 rounded bg-amber-50 text-amber-700 font-bold text-[11px] mb-2">
                            {{ $item->singkatan }}
                        </span>
                        <h3 class="font-bold text-sm text-[#0f1f38] mb-2 leading-snug">{{ $item->nama_jurusan }}</h3>
                        <p class="text-xs text-gray-500 leading-relaxed mb-4">
                            {{ $item->deskripsi }}
                        </p>
                    </div>

                    <a href="{{ route('akademik') }}#jurusan" class="text-xs font-semibold text-[#0f1f38] hover:text-amber-600 pt-3 border-t border-gray-50 flex items-center justify-between">
                        <span>Pelajari Jurusan</span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                </div>
            @empty
                <p class="text-xs text-gray-400 italic col-span-full">Belum ada jurusan yang diinput.</p>
            @endforelse
        </div>
    </section>

    <!-- 3. SEKSI 5: BERITA SEKOLAH (TULISAN UTAMA BISA DIKLIK MENUJU /berita) -->
    <section id="berita" class="max-w-7xl mx-auto px-4 py-8 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-8">
            <div>
                <span class="text-amber-600 font-bold text-xs uppercase tracking-wider block mb-1">Kabar & Informasi</span>
                <!-- Tulisan Utama Bisa Diklik Langsung Pindah Halaman -->
                <h2 class="text-2xl font-black text-[#0f1f38]">
                    <a href="{{ route('berita.index') }}" class="hover:text-amber-600 transition inline-flex items-center gap-2">
                        Berita Sekolah Terbaru 
                    </a>
                </h2>
            </div>
            <a href="{{ route('berita.index') }}" class="text-xs font-bold text-[#0f1f38] hover:text-amber-600 transition inline-flex items-center gap-1">
                Semua Berita &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($beritaTerbaru as $item)
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden flex flex-col justify-between hover:-translate-y-1 transition duration-200">
                    <div>
                        <a href="{{ route('berita.show', $item->slug) }}" class="block">
                            <img src="{{ $item->gambar ? asset('storage/' . $item->gambar) : asset('img/default/placeholder.png') }}" 
                                 onerror="this.onerror=null;this.src='{{ asset('img/default/placeholder.png') }}';"
                                 alt="{{ $item->judul }}" 
                                 class="w-full h-44 object-cover">
                        </a>

                        <div class="p-5">
                            <div class="flex items-center justify-between text-[11px] mb-2">
                                <span class="text-amber-600 font-semibold">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                </span>
                                <span class="capitalize px-2 py-0.5 rounded text-[10px] font-bold {{ $item->tipe === 'link' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $item->tipe === 'link' ? 'Media' : 'Artikel' }}
                                </span>
                            </div>

                            <h3 class="font-bold text-sm text-[#0f1f38] mb-2 line-clamp-2 hover:text-amber-600 transition">
                                <a href="{{ route('berita.show', $item->slug) }}">
                                    {{ $item->judul }}
                                </a>
                            </h3>

                            <p class="text-xs text-gray-500 leading-relaxed line-clamp-2">
                                {{ $item->ringkasan }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 pb-5">
                        <a href="{{ route('berita.show', $item->slug) }}" class="text-xs font-semibold text-[#0f1f38] hover:text-amber-600 inline-flex items-center gap-1">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-8 rounded-xl border border-dashed border-gray-200 text-center text-xs text-gray-400">
                    Belum ada publikasi berita.
                </div>
            @endforelse
        </div>
    </section>

    <!-- 3. SEKSI 6: GALERI AKTIVITAS SISWA (TULISAN UTAMA BISA DIKLIK MENUJU /galeri) -->
    <section id="galeri" class="max-w-7xl mx-auto px-4 py-8 mb-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-8">
            <div>
                <span class="text-amber-600 font-bold text-xs uppercase tracking-wider block mb-1">Dokumentasi</span>
                <!-- Tulisan Utama Bisa Diklik Langsung Pindah Halaman -->
                <h2 class="text-2xl font-black text-[#0f1f38]">
                    <a href="{{ route('galeri') }}" class="hover:text-amber-600 transition inline-flex items-center gap-2">
                        Galeri Aktivitas Siswa
                    </a>
                </h2>
            </div>
            <a href="{{ route('galeri') }}" class="text-xs font-bold text-[#0f1f38] hover:text-amber-600 transition inline-flex items-center gap-1">
                Lihat Galeri Lengkap &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse ($galeriList as $item)
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden hover:-translate-y-1 transition duration-200 flex flex-col justify-between">
                    <div>
                        <a href="{{ route('galeri') }}" class="block">
                            <img src="{{ $item->foto ? asset('storage/' . $item->foto) : asset('img/default/placeholder.png') }}" 
                                 onerror="this.onerror=null;this.src='{{ asset('img/default/placeholder.png') }}';"
                                 alt="{{ $item->judul }}" 
                                 class="w-full h-48 object-cover">
                        </a>
                        <div class="p-5">
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-amber-50 text-amber-700 mb-2 inline-block">
                                {{ $item->kategori }}
                            </span>
                            <h3 class="font-bold text-sm text-[#0f1f38] line-clamp-2 leading-snug">{{ $item->judul }}</h3>
                        </div>
                    </div>
                    <div class="px-5 pb-4 text-[11px] text-gray-400">
                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d F Y') }}
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-8 rounded-xl border border-dashed border-gray-200 text-center text-xs text-gray-400">
                    Belum ada foto galeri.
                </div>
            @endforelse
        </div>
    </section>

    <!-- SEKSI 7: BANNER PPDB DENGAN GAMBAR BROSUR -->
    <section class="bg-[#0f1f38] text-white py-16 px-4 border-t border-slate-800 overflow-hidden">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            
            <div class="lg:col-span-7 text-center lg:text-left">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-400/10 border border-amber-400/30 text-amber-400 text-xs font-bold tracking-widest uppercase mb-4">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                    PPDB TAHUN AJARAN 2026/2027
                </span>
                <h2 class="text-2xl sm:text-4xl font-black mb-4 leading-tight">
                    Penerimaan Peserta Didik Baru SMK INFOKOM Bogor
                </h2>
                <p class="text-gray-300 text-xs sm:text-sm leading-relaxed mb-6">
                    Pendaftaran gelombang awal telah dibuka! Kuota kelas terbatas untuk program keahlian RPL, TJKT, DKV, dan Broadcasting.
                </p>

                <ul class="space-y-2.5 text-xs text-gray-300 mb-8 max-w-lg mx-auto lg:mx-0 text-left">
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-circle-check text-amber-400 text-sm"></i>
                        <span>Potongan biaya formulir & sarana untuk gelombang early bird</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-circle-check text-amber-400 text-sm"></i>
                        <span>Jaminan penempatan kelas jurusan pilihan tanpa seleksi ulang</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="fa-solid fa-circle-check text-amber-400 text-sm"></i>
                        <span>Fasilitas seragam praktik & modul pembelajaran digital</span>
                    </li>
                </ul>

                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4">
                    <a href="{{ route('ppdb') }}" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold text-xs uppercase tracking-wider px-6 py-3.5 rounded-xl shadow-lg transition">
                        Daftar Online Sekarang &rarr;
                    </a>
                    
                    @if (!empty($pengaturan->brosur_ppdb))
                        <a href="{{ asset('storage/' . $pengaturan->brosur_ppdb) }}" download class="border border-white/40 hover:border-white text-white font-semibold text-xs uppercase tracking-wider px-6 py-3.5 rounded-xl transition inline-flex items-center gap-2">
                            Unduh Brosur <i class="fa-solid fa-download"></i>
                        </a>
                    @else
                        <a href="{{ route('siswa-baru') }}#persyaratan" class="border border-white/40 hover:border-white text-white font-semibold text-xs uppercase tracking-wider px-6 py-3.5 rounded-xl transition">
                            Syarat & Jadwal
                        </a>
                    @endif
                </div>
            </div>

            <!-- Poster Brosur di Samping Kanan -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative group max-w-sm w-full">
                    <div class="absolute -inset-1 bg-gradient-to-r from-amber-400 to-amber-600 rounded-2xl blur-lg opacity-30 group-hover:opacity-50 transition duration-300"></div>
                    <div class="relative bg-slate-800 rounded-2xl p-3 border border-slate-700 shadow-2xl">
                        @if (!empty($pengaturan->brosur_ppdb) && !str_ends_with(strtolower($pengaturan->brosur_ppdb), '.pdf'))
                            <img src="{{ asset('storage/' . $pengaturan->brosur_ppdb) }}" alt="Brosur PPDB" class="w-full h-80 sm:h-96 object-cover rounded-xl shadow">
                        @else
                            <img src="{{ asset('img/default/placeholder.png') }}" alt="Brosur PPDB" class="w-full h-80 sm:h-96 object-cover rounded-xl shadow opacity-90">
                        @endif

                        <div class="absolute bottom-6 left-6 right-6 bg-[#0f1f38]/90 backdrop-blur-sm p-3.5 rounded-xl border border-white/10 text-center">
                            <span class="text-[11px] text-amber-400 font-bold uppercase tracking-wider block mb-0.5">Dokumen Resmi</span>
                            <span class="text-xs text-white font-semibold">Brosur & Panduan Pendaftaran Siswa Baru</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

@endsection