<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))</title>

    <link rel="icon" type="image/png" href="{{ !empty($pengaturan->logo) ? asset('storage/' . $pengaturan->logo) : asset('img/default/logo.svg') }}">

    {{-- Terapkan tema tersimpan sebelum halaman tampil (mencegah kedip) --}}
    <script>
        try {
            var t = localStorage.getItem('tema');
            if (!t) { t = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'; }
            document.documentElement.setAttribute('data-theme', t);
        } catch (e) {}
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/tema.css') }}">
</head>
<body class="bg-gray-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @php
        $logoUrl = !empty($pengaturan->logo) ? asset('storage/' . $pengaturan->logo) : asset('img/default/logo.svg');
        $namaSekolah = $pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor';
        $nav = fn (...$r) => request()->routeIs(...$r) ? 'aktif text-[#0f1f38] font-bold' : '';
    @endphp

    <!-- NAVBAR (sembunyi saat scroll turun, muncul saat scroll naik) -->
    <header id="mainNavbar" class="bg-white/95 backdrop-blur-md sticky top-0 z-50 shadow-sm border-b border-gray-100 transition-transform duration-300 ease-in-out">
        <div class="max-w-7xl mx-auto px-4 py-2.5 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                <img src="{{ $logoUrl }}" onerror="this.onerror=null;this.src='{{ asset('img/default/logo.svg') }}';" alt="Logo" class="w-10 h-10 object-contain">
                <div class="flex flex-col leading-tight">
                    <span class="font-display text-sm sm:text-base font-bold text-[#0f1f38]">{{ $namaSekolah }}</span>
                    <span class="text-[10px] font-bold text-[#1e3a8a] uppercase tracking-wide">Informasi dan Komunikasi</span>
                    <span class="text-[10px] text-gray-400 hidden sm:block">Portal Sekolah &amp; PPDB Online</span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-5 text-[13px] font-medium text-slate-600">
                <a href="{{ route('home') }}" class="nav-link {{ $nav('home') }}">Beranda</a>

                <div class="relative group">
                    <a href="{{ route('profil') }}" class="nav-link {{ $nav('profil') }}">Profil</a>
                </div>

                <div class="relative group">
                    <button class="nav-link flex items-center gap-1 {{ $nav('akademik', 'jadwal', 'ekskul', 'pkl', 'jurusan.*') }}">Akademik <i class="fa-solid fa-chevron-down text-[9px]"></i></button>
                    <div class="absolute left-0 top-full pt-2 hidden group-hover:block w-56">
                        <div class="bg-white shadow-xl rounded-lg py-2 border border-gray-100">
                            <a href="{{ route('akademik') }}" class="block px-4 py-2 hover:bg-slate-50 text-xs">Program Keahlian</a>
                            <a href="{{ route('jadwal') }}" class="block px-4 py-2 hover:bg-slate-50 text-xs">Jadwal Pelajaran</a>
                            <a href="{{ route('ekskul') }}" class="block px-4 py-2 hover:bg-slate-50 text-xs">Ekstrakurikuler</a>
                            <a href="{{ route('pkl') }}" class="block px-4 py-2 hover:bg-slate-50 text-xs">PKL &amp; Mitra Industri</a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('guru') }}" class="nav-link {{ $nav('guru') }}">Guru &amp; Staff</a>
                <a href="{{ route('berita.index') }}" class="nav-link {{ $nav('berita.*') }}">Berita</a>
                <a href="{{ route('galeri') }}" class="nav-link {{ $nav('galeri') }}">Galeri</a>

                <div class="relative group">
                    <button class="nav-link flex items-center gap-1 {{ $nav('bk', 'bk.*', 'bkk', 'jepang') }}">Layanan <i class="fa-solid fa-chevron-down text-[9px]"></i></button>
                    <div class="absolute left-0 top-full pt-2 hidden group-hover:block w-56">
                        <div class="bg-white shadow-xl rounded-lg py-2 border border-gray-100">
                            <a href="{{ route('bk') }}" class="block px-4 py-2 hover:bg-slate-50 text-xs">Bimbingan &amp; Konseling (BK)</a>
                            <a href="{{ route('bk.konsultasi') }}" class="block px-4 py-2 hover:bg-slate-50 text-xs">Konsultasi BK Online</a>
                            <a href="{{ route('bkk') }}" class="block px-4 py-2 hover:bg-slate-50 text-xs">Bursa Kerja Khusus (BKK)</a>
                            <a href="{{ route('jepang') }}" class="block px-4 py-2 hover:bg-slate-50 text-xs">Magang Jepang</a>
                        </div>
                    </div>
                </div>

            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('ppdb') }}" class="hidden sm:inline-block bg-amber-400 hover:bg-amber-500 text-slate-900 text-xs font-bold uppercase tracking-wider px-4 py-2.5 rounded-lg shadow-sm transition">PPDB Online</a>

                <!-- Tombol Tema -->
                <button id="temaToggle" type="button" aria-label="Ganti mode terang/gelap" class="w-9 h-9 rounded-full border border-gray-200 text-slate-600 hover:bg-slate-50 flex items-center justify-center">
                    <i class="fa-solid fa-moon" id="temaIkon"></i>
                </button>

                <!-- Tombol Bergantian: Back (saat di siswa) ATAU Profil (saat di beranda) -->
                @if(request()->is('siswa*'))
                    <a href="{{ route('home') }}" title="Kembali ke Beranda" class="w-9 h-9 rounded-full border border-gray-200 text-slate-600 hover:bg-slate-50 flex items-center justify-center transition" aria-label="Kembali ke Beranda">
                        <i class="fa-solid fa-arrow-left text-sm"></i>
                    </a>
                @else
                    <a href="{{ url('/siswa/login') }}" title="Portal Siswa" class="w-9 h-9 rounded-full border border-gray-200 text-slate-600 hover:bg-slate-50 flex items-center justify-center transition" aria-label="Portal Siswa">
                        <i class="fa-solid fa-user text-sm"></i>
                    </a>
                @endif

                <!-- Tombol Hamburger Mobile -->
                <button onclick="document.getElementById('mobileNav').classList.toggle('hidden')" class="lg:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100" aria-label="Menu">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
            </div>

        <div id="mobileNav" class="hidden lg:hidden border-t border-gray-100 bg-white px-4 py-4 space-y-2.5 text-sm">
            <a href="{{ route('home') }}" class="block font-semibold text-slate-700">Beranda</a>
            <a href="{{ route('profil') }}" class="block font-semibold text-slate-700">Profil</a>
            <a href="{{ route('akademik') }}" class="block font-semibold text-slate-700">Program Keahlian</a>
            <a href="{{ route('jadwal') }}" class="block pl-4 text-slate-600">Jadwal Pelajaran</a>
            <a href="{{ route('ekskul') }}" class="block pl-4 text-slate-600">Ekstrakurikuler</a>
            <a href="{{ route('pkl') }}" class="block pl-4 text-slate-600">PKL &amp; Mitra</a>
            <a href="{{ route('guru') }}" class="block font-semibold text-slate-700">Guru &amp; Staff</a>
            <a href="{{ route('berita.index') }}" class="block font-semibold text-slate-700">Berita</a>
            <a href="{{ route('galeri') }}" class="block font-semibold text-slate-700">Galeri</a>
            <a href="{{ route('bk') }}" class="block font-semibold text-slate-700">Bimbingan Konseling</a>
            <a href="{{ route('bkk') }}" class="block font-semibold text-slate-700">BKK</a>
            <a href="{{ route('jepang') }}" class="block font-semibold text-slate-700">Magang Jepang</a>
            <a href="{{ route('ppdb') }}" class="block text-center bg-amber-400 text-slate-900 font-bold uppercase tracking-wider text-xs py-3 rounded-lg">PPDB Online</a>
            <a href="{{ url('/siswa/login') }}" class="block text-center border-2 border-amber-400 text-slate-800 font-bold uppercase tracking-wider text-xs py-2.5 rounded-lg">
                <i class="fa-solid fa-user mr-1.5"></i> Portal Siswa
            </a>
            <a href="{{ route('ppdb') }}" class="block text-center bg-amber-400 text-slate-900 font-bold uppercase tracking-wider text-xs py-3 rounded-lg">PPDB Online</a>
        </div>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- FOOTER 5 KOLOM -->
    <footer class="site-footer bg-[#0f1f38] text-gray-300 pt-14 pb-6">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 mb-10">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ $logoUrl }}" onerror="this.onerror=null;this.src='{{ asset('img/default/logo.svg') }}';" alt="Logo" class="w-10 h-10 object-contain">
                    <div class="leading-tight">
                        <h3 class="text-white font-bold text-sm">{{ $namaSekolah }}</h3>
                        <span class="text-[10px] text-gray-400 uppercase tracking-wider">{{ $pengaturan->badge_kota ?? 'Kota Bogor' }}</span>
                    </div>
                </div>
                <p class="text-xs text-gray-400 leading-relaxed mb-5">Membentuk generasi unggul, berkarakter, siap kerja dan berdaya saing global{{ !empty($pengaturan->tahun_berdiri) ? ' sejak ' . $pengaturan->tahun_berdiri : '' }}.</p>
                <div class="flex items-center gap-2 text-sm">
                    @foreach (['facebook' => 'fa-facebook-f', 'instagram' => 'fa-instagram', 'youtube' => 'fa-youtube'] as $kolom => $ikon)
                        @if (!empty($pengaturan->{$kolom}))
                            <a href="{{ $pengaturan->{$kolom} }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($kolom) }}" class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center hover:bg-amber-400 hover:text-slate-900 transition"><i class="fa-brands {{ $ikon }}"></i></a>
                        @endif
                    @endforeach
                    @php
                        // Nomor WA sekolah: kolom WhatsApp -> Hubinmas -> Telepon (dari Pengaturan admin).
                        $waFooter = $waUrl ?? null;
                        if (! $waFooter) {
                            $n = preg_replace('/\D+/', '', (string) ($pengaturan->telepon ?? '0857-8029-0646'));
                            $n = str_starts_with($n, '0') ? '62' . substr($n, 1) : $n;
                            $waFooter = 'https://wa.me/' . $n . '?text=' . rawurlencode('Assalamu\'alaikum, saya ingin bertanya mengenai informasi di ' . $namaSekolah . '.');
                        }
                    @endphp
                    <a href="{{ $waFooter }}" target="_blank" rel="noopener" aria-label="Chat WhatsApp sekolah" title="Chat WhatsApp" class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center hover:bg-emerald-500 hover:text-white transition"><i class="fa-brands fa-whatsapp"></i></a>
                    @if (!empty($pengaturan->tiktok))
                        <a href="{{ $pengaturan->tiktok }}" target="_blank" rel="noopener" aria-label="TikTok" class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center hover:bg-amber-400 hover:text-slate-900 transition"><i class="fa-brands fa-tiktok"></i></a>
                    @endif
                </div>
            </div>

            <div>
                <h3 class="text-white font-bold text-sm mb-4">Informasi Sekolah</h3>
                <ul class="text-xs space-y-2.5 text-gray-400">
                    <li><a href="{{ route('profil') }}" class="hover:text-amber-400 transition">Profil &amp; Visi Misi</a></li>
                    <li><a href="{{ route('akademik') }}" class="hover:text-amber-400 transition">Program Keahlian</a></li>
                    <li><a href="{{ route('ekskul') }}" class="hover:text-amber-400 transition">Ekstrakurikuler</a></li>
                    <li><a href="{{ route('pkl') }}" class="hover:text-amber-400 transition">PKL &amp; Mitra Industri</a></li>
                    <li><a href="{{ route('guru') }}" class="hover:text-amber-400 transition">Tenaga Pendidik</a></li>
                    <li><a href="{{ route('berita.index') }}" class="hover:text-amber-400 transition">Berita &amp; Prestasi</a></li>
                    <li><a href="{{ route('galeri') }}" class="hover:text-amber-400 transition">Galeri Kegiatan</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-bold text-sm mb-4">Layanan Khusus</h3>
                <ul class="text-xs space-y-2.5 text-gray-400">
                    <li><a href="{{ route('bk') }}" class="hover:text-amber-400 transition">Bimbingan &amp; Konseling (BK)</a></li>
                    <li><a href="{{ route('bkk') }}" class="hover:text-amber-400 transition">Bursa Kerja Khusus (BKK)</a></li>
                    <li><a href="{{ route('jepang') }}" class="hover:text-amber-400 transition">Magang Jepang</a></li>
                    <li><a href="{{ route('ppdb') }}" class="hover:text-amber-400 transition">Pendaftaran Siswa Baru (PPDB)</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-bold text-sm mb-4">Lokasi</h3>
                @php
                    $alamatPeta = $pengaturan->alamat ?? 'Jl. Letjen Ibrahim Adjie No. 178, Kota Bogor';
                    $petaSrc = null;
                    // Pakai kode embed dari Pengaturan admin jika ada (hanya src Google Maps yang diterima).
                    if (!empty($pengaturan->peta_embed) && preg_match('/src=["\']([^"\']+)["\']/i', $pengaturan->peta_embed, $m)
                        && preg_match('#^https://(www\.)?google\.[a-z.]+/maps/#i', html_entity_decode($m[1]))) {
                        $petaSrc = html_entity_decode($m[1]);
                    }
                    $petaSrc ??= 'https://www.google.com/maps?q=' . rawurlencode($namaSekolah . ' ' . $alamatPeta) . '&output=embed';
                    $petaLink = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($namaSekolah . ' ' . $alamatPeta);
                @endphp
                <div class="rounded-xl overflow-hidden border border-white/10 bg-white/5">
                    <iframe src="{{ $petaSrc }}" title="Lokasi {{ $namaSekolah }}" class="w-full h-40 block" style="border:0" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <a href="{{ $petaLink }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 mt-3 text-xs text-amber-400 hover:text-amber-300 font-semibold transition"><i class="fa-solid fa-location-dot"></i> Buka di Google Maps</a>
            </div>

            <div>
                <h3 class="text-white font-bold text-sm mb-4">Kontak Kami</h3>
                <ul class="text-xs space-y-2.5 text-gray-400">
                    <li><strong class="text-gray-200">Alamat:</strong> {{ $pengaturan->alamat ?? 'Jl. Letjen Ibrahim Adjie No. 178, Kota Bogor' }}</li>
                    <li><strong class="text-gray-200">Telepon:</strong> {{ $pengaturan->telepon ?? '0251-8348108' }}</li>
                    @if (!empty($pengaturan->hubinmas))<li><strong class="text-gray-200">Hubinmas:</strong> <span class="text-amber-400 font-semibold">{{ $pengaturan->hubinmas }}</span></li>@endif
                    <li><strong class="text-gray-200">Email:</strong> {{ $pengaturan->email ?? 'smk.infokom@gmail.com' }}</li>
                    @if (!empty($pengaturan->jam_operasional))<li><strong class="text-gray-200">Jam:</strong> {{ $pengaturan->jam_operasional }}</li>@endif
                </ul>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 pt-5 border-t border-white/10 text-xs text-gray-500 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>&copy; {{ date('Y') }} {{ $namaSekolah }}. Seluruh hak cipta dilindungi.</span>
            <span>Portal Sekolah Resmi</span>
        </div>
    </footer>

    <script>
        // Navbar: sembunyi saat scroll turun, muncul saat scroll naik
        (function () {
            var last = 0, nav = document.getElementById('mainNavbar');
            window.addEventListener('scroll', function () {
                var y = window.pageYOffset || document.documentElement.scrollTop;
                if (y > last && y > 80) { nav.classList.add('-translate-y-full'); } else { nav.classList.remove('-translate-y-full'); }
                last = y <= 0 ? 0 : y;
            }, false);
        })();

        // Toggle mode terang/gelap
        (function () {
            var root = document.documentElement, ikon = document.getElementById('temaIkon');
            function sinkron() { ikon.className = root.getAttribute('data-theme') === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon'; }
            document.getElementById('temaToggle').addEventListener('click', function () {
                var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-theme', next);
                try { localStorage.setItem('tema', next); } catch (e) {}
                sinkron();
            });
            sinkron();
        })();
    </script>
</body>
</html>
