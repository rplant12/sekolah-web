<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))</title>

    <!-- 4. Favicon Logo Sekolah di Tab Browser -->
    <link rel="icon" type="image/png" href="{{ !empty($pengaturan->logo) ? asset('storage/' . $pengaturan->logo) : asset('img/default/logo.svg') }}">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-50 text-slate-800 font-sans antialiased flex flex-col min-h-screen">

    <!-- 1. TOP BAR KONTAK -->
    <div id="topBar" class="bg-[#0f1f38] text-gray-300 text-xs py-2 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-4">
                <span><i class="fa-solid fa-phone mr-1 text-amber-400"></i> {{ $pengaturan->telepon ?? '0251-8348108' }}</span>
                <span>•</span>
                <span><i class="fa-solid fa-envelope mr-1 text-amber-400"></i> {{ $pengaturan->email ?? 'smk.infokom@gmail.com' }}</span>
            </div>
            <div class="flex items-center gap-3 text-xs">
                @if(!empty($pengaturan->facebook))
                    <a href="{{ $pengaturan->facebook }}" target="_blank" class="hover:text-amber-400 transition"><i class="fa-brands fa-facebook-f"></i></a>
                    <span>•</span>
                @endif
                @if(!empty($pengaturan->instagram))
                    <a href="{{ $pengaturan->instagram }}" target="_blank" class="hover:text-amber-400 transition"><i class="fa-brands fa-instagram"></i></a>
                    <span>•</span>
                @endif
                @if(!empty($pengaturan->youtube))
                    <a href="{{ $pengaturan->youtube }}" target="_blank" class="hover:text-amber-400 transition"><i class="fa-brands fa-youtube"></i></a>
                @endif
            </div>
        </div>
    </div>

    <!-- 1. NAVBAR DENGAN SMART AUTO-HIDE PADA SCROLL -->
    <header id="mainNavbar" class="bg-white/95 backdrop-blur-md sticky top-0 z-50 shadow-sm border-b border-gray-100 transition-transform duration-300 ease-in-out">
        <div class="max-w-7xl mx-auto px-4 py-2.5 flex items-center justify-between">
            <!-- Brand Logo + Teks -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <img src="{{ !empty($pengaturan->logo) ? asset('storage/' . $pengaturan->logo) : asset('img/default/logo.svg') }}" 
                     onerror="this.onerror=null;this.src='{{ asset('img/default/logo.svg') }}';"
                     alt="Logo" class="w-11 h-11 object-contain rounded">
                <div class="flex flex-col">
                    <span class="text-base sm:text-lg font-black tracking-tight text-[#0f1f38] group-hover:text-amber-600 transition leading-tight">
                        {{ $pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor' }}
                    </span>
                    <span class="text-[10px] text-gray-400 font-semibold tracking-wider uppercase">Sekolah Menengah Kejuruan</span>
                </div>
            </a>

            <!-- Navigasi Desktop -->
            <nav class="hidden lg:flex items-center gap-6 text-sm font-medium text-slate-700">
                <a href="{{ route('home') }}" class="hover:text-[#0f1f38] transition {{ request()->routeIs('home') ? 'text-[#0f1f38] font-bold' : '' }}">Beranda</a>

                <div class="relative group">
                    <button class="flex items-center gap-1 hover:text-[#0f1f38] transition py-2">
                        Profil <i class="fa-solid fa-chevron-down text-[10px]"></i>
                    </button>
                    <div class="absolute left-0 top-full hidden group-hover:block bg-white shadow-xl rounded-md py-2 w-48 border border-gray-100">
                        <a href="{{ route('profil') }}#sambutan" class="block px-4 py-2 hover:bg-slate-50 text-xs">Sambutan Kepala Sekolah</a>
                        <a href="{{ route('profil') }}#sejarah" class="block px-4 py-2 hover:bg-slate-50 text-xs">Sejarah & Visi Misi</a>
                        <a href="{{ route('profil') }}#fasilitas" class="block px-4 py-2 hover:bg-slate-50 text-xs">Fasilitas Sekolah</a>
                    </div>
                </div>

                <div class="relative group">
                    <button class="flex items-center gap-1 hover:text-[#0f1f38] transition py-2">
                        Akademik <i class="fa-solid fa-chevron-down text-[10px]"></i>
                    </button>
                    <div class="absolute left-0 top-full hidden group-hover:block bg-white shadow-xl rounded-md py-2 w-48 border border-gray-100">
                        <a href="{{ route('akademik') }}#jurusan" class="block px-4 py-2 hover:bg-slate-50 text-xs">Program Keahlian</a>
                        <a href="{{ route('akademik') }}#ekskul" class="block px-4 py-2 hover:bg-slate-50 text-xs">Ekstrakurikuler</a>
                    </div>
                </div>

                <a href="{{ route('guru') }}" class="hover:text-[#0f1f38] transition {{ request()->routeIs('guru') ? 'text-[#0f1f38] font-bold' : '' }}">Guru & Staff</a>
                <a href="{{ route('berita.index') }}" class="hover:text-[#0f1f38] transition {{ request()->routeIs('berita.*') ? 'text-[#0f1f38] font-bold' : '' }}">Berita</a>
                <a href="{{ route('galeri') }}" class="hover:text-[#0f1f38] transition {{ request()->routeIs('galeri') ? 'text-[#0f1f38] font-bold' : '' }}">Galeri</a>
                <a href="{{ route('bkk') }}" class="hover:text-[#0f1f38] transition {{ request()->routeIs('bkk') ? 'text-[#0f1f38] font-bold' : '' }}">BKK</a>
                <a href="{{ route('siswa-baru') }}" class="hover:text-[#0f1f38] transition {{ request()->routeIs('siswa-baru') ? 'text-[#0f1f38] font-bold' : '' }}">Siswa Baru</a>
            </nav>

            <!-- Tombol PPDB & Hamburger Mobile -->
            <div class="flex items-center gap-3">
                <a href="{{ route('ppdb') }}" class="bg-[#0f1f38] hover:bg-slate-800 text-white text-xs font-bold uppercase tracking-wider px-5 py-2.5 rounded shadow-sm hover:shadow transition">
                    PPDB Online
                </a>
                <button onclick="document.getElementById('mobileNav').classList.toggle('hidden')" class="lg:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
            </div>
        </div>

        <!-- Menu Mobile -->
        <div id="mobileNav" class="hidden lg:hidden border-t border-gray-100 bg-white px-4 py-4 space-y-3 text-sm">
            <a href="{{ route('home') }}" class="block font-semibold text-slate-700">Beranda</a>
            <a href="{{ route('profil') }}" class="block font-semibold text-slate-700">Profil</a>
            <a href="{{ route('akademik') }}" class="block font-semibold text-slate-700">Akademik</a>
            <a href="{{ route('guru') }}" class="block font-semibold text-slate-700">Guru & Staff</a>
            <a href="{{ route('berita.index') }}" class="block font-semibold text-slate-700">Berita</a>
            <a href="{{ route('galeri') }}" class="block font-semibold text-slate-700">Galeri</a>
            <a href="{{ route('bkk') }}" class="block font-semibold text-slate-700">BKK</a>
            <a href="{{ route('siswa-baru') }}" class="block font-semibold text-slate-700">Siswa Baru</a>
        </div>
    </header>

    <!-- KONTEN HALAMAN -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- FOOTER LENGKAP MAPS & THUMBNAIL BERITA -->
    <footer class="bg-[#0f1f38] text-gray-300 pt-14 pb-8 border-t-4 border-amber-400">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ !empty($pengaturan->logo) ? asset('storage/' . $pengaturan->logo) : asset('img/default/logo.svg') }}" 
                         onerror="this.onerror=null;this.src='{{ asset('img/default/logo.svg') }}';"
                         alt="Logo" class="w-10 h-10 object-contain rounded bg-white p-0.5">
                    <div>
                        <h3 class="text-white font-bold text-base leading-tight">{{ $pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor' }}</h3>
                        <span class="text-[10px] text-amber-400 font-semibold tracking-wider uppercase">Sekolah Menengah Kejuruan</span>
                    </div>
                </div>
                <p class="text-xs text-gray-400 leading-relaxed mb-5">
                    {{ $pengaturan->hero_deskripsi ?? 'Mengembangkan potensi peserta didik lewat kejuruan unggulan di bidang teknologi informasi, komunikasi visual, serta broadcasting.' }}
                </p>
                <div class="flex items-center gap-3 text-sm">
                    @if(!empty($pengaturan->facebook))
                        <a href="{{ $pengaturan->facebook }}" target="_blank" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-amber-400 hover:text-slate-900 transition"><i class="fa-brands fa-facebook-f"></i></a>
                    @endif
                    @if(!empty($pengaturan->instagram))
                        <a href="{{ $pengaturan->instagram }}" target="_blank" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-amber-400 hover:text-slate-900 transition"><i class="fa-brands fa-instagram"></i></a>
                    @endif
                    @if(!empty($pengaturan->youtube))
                        <a href="{{ $pengaturan->youtube }}" target="_blank" class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center hover:bg-amber-400 hover:text-slate-900 transition"><i class="fa-brands fa-youtube"></i></a>
                    @endif
                </div>
            </div>

            <div>
                <h3 class="text-white font-bold text-base mb-3 flex items-center gap-2">
                    <i class="fa-solid fa-location-dot text-amber-400 text-sm"></i> Lokasi & Kontak
                </h3>
                <div class="w-full h-32 rounded-xl overflow-hidden mb-3 border border-slate-700 shadow-md">
                    <iframe class="w-full h-full" frameborder="0" scrolling="no" src="https://maps.google.com/maps?q=SMK+INFOKOM+Bogor&t=&z=15&ie=UTF8&iwloc=&output=embed"></iframe>
                </div>
                <ul class="text-xs space-y-1.5 text-gray-400">
                    <li class="flex items-start gap-1.5">
                        <strong class="text-gray-200 shrink-0">Alamat:</strong>
                        <span>{{ $pengaturan->alamat ?? 'Jl. Letjen Ibrahim Adjie No. 178, Kota Bogor' }}</span>
                    </li>
                    <li><strong class="text-gray-200">Telepon:</strong> {{ $pengaturan->telepon ?? '0251-8348108' }}</li>
                    <li><strong class="text-gray-200">Email:</strong> {{ $pengaturan->email ?? 'smk.infokom@gmail.com' }}</li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-bold text-base mb-3">Tautan Cepat</h3>
                <ul class="text-xs space-y-2 text-gray-400">
                    <li><a href="{{ route('home') }}" class="hover:text-amber-400 transition">&rarr; Beranda</a></li>
                    <li><a href="{{ route('profil') }}" class="hover:text-amber-400 transition">&rarr; Profil Sekolah</a></li>
                    <li><a href="{{ route('akademik') }}" class="hover:text-amber-400 transition">&rarr; Program Keahlian</a></li>
                    <li><a href="{{ route('guru') }}" class="hover:text-amber-400 transition">&rarr; Guru & Staff</a></li>
                    <li><a href="{{ route('berita.index') }}" class="hover:text-amber-400 transition">&rarr; Berita Sekolah</a></li>
                    <li><a href="{{ route('galeri') }}" class="hover:text-amber-400 transition">&rarr; Galeri Dokumentasi</a></li>
                    <li><a href="{{ route('bkk') }}" class="hover:text-amber-400 transition">&rarr; BKK & Mitra Industri</a></li>
                    <li><a href="{{ route('ppdb') }}" class="hover:text-amber-400 text-amber-400 font-semibold transition">&rarr; PPDB Online</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-bold text-base mb-3">Berita Terbaru</h3>
                <div class="space-y-3.5">
                    @forelse ($beritaTerbaru ?? [] as $item)
                        <a href="{{ route('berita.show', $item->slug) }}" class="flex items-center gap-3 group">
                            <img src="{{ $item->gambar ? asset('storage/' . $item->gambar) : asset('img/default/placeholder.png') }}" 
                                 onerror="this.onerror=null;this.src='{{ asset('img/default/placeholder.png') }}';"
                                 alt="{{ $item->judul }}" 
                                 class="w-14 h-14 rounded-lg object-cover shrink-0 border border-slate-700 group-hover:border-amber-400 group-hover:scale-105 transition duration-200">
                            <div class="flex-1 min-w-0">
                                <span class="text-[10px] text-amber-400 font-semibold block mb-0.5">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                </span>
                                <span class="text-xs text-gray-300 group-hover:text-amber-400 line-clamp-2 font-medium leading-snug transition">
                                    {{ $item->judul }}
                                </span>
                            </div>
                        </a>
                    @empty
                        <p class="text-xs text-gray-500 italic">Belum ada berita terbaru.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 pt-6 border-t border-slate-800 text-center text-xs text-gray-500 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>&copy; {{ date('Y') }} {{ $pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor' }}. All rights reserved.</span>
            <span class="text-gray-400">Teknologi Informasi • Multimedia Kreatif • Broadcasting</span>
        </div>
    </footer>

    <!-- SCRIPT SMART AUTO-HIDE NAVBAR SAAT SCROLL KE BAWAH -->
    <script>
        let lastScrollTop = 0;
        const navbar = document.getElementById('mainNavbar');

        window.addEventListener('scroll', function() {
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            // Jika scroll ke bawah dan sudah lewat 80px, sembunyikan navbar ke atas
            if (scrollTop > lastScrollTop && scrollTop > 80) {
                navbar.classList.add('-translate-y-full');
            } else {
                // Jika scroll ke atas, munculkan kembali navbar secara halus
                navbar.classList.remove('-translate-y-full');
            }
            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
        }, false);
    </script>

</body>
</html>