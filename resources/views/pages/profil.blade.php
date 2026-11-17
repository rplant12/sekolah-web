@extends('layouts.app')

@section('title', 'Profil Sekolah - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')

    <!-- BANNER JUDUL BIRU TUA & BREADCRUMB -->
    <div class="bg-[#0f1f38] text-white py-12 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl font-extrabold mb-2">Profil Sekolah</h1>
            <p class="text-xs text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a> 
                <span class="mx-2">/</span> Profil
            </p>
        </div>
    </div>

    <!-- KONTEN PROFIL DENGAN SIDEBAR NAVIGASI SCROLL -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- KOLOM UTAMA (KONTEN 3 BAGIAN) -->
            <div class="lg:col-span-8 space-y-16">

                <!-- 1. SAMBUTAN KEPALA SEKOLAH -->
                <section id="sambutan" class="scroll-mt-28">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-10">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
                            <div class="text-center md:text-left">
                                <img src="{{ !empty($pengaturan->foto_kepsek) ? asset('storage/' . $pengaturan->foto_kepsek) : asset('img/default/guru.svg') }}" 
                                     onerror="this.onerror=null;this.src='{{ asset('img/default/guru.svg') }}';"
                                     alt="{{ $pengaturan->nama_kepsek ?? 'Kepala Sekolah' }}" 
                                     class="w-44 h-44 sm:w-48 sm:h-52 object-cover object-top rounded-2xl mx-auto md:mx-0 shadow-md border-4 border-amber-400">
                                <h3 class="font-extrabold text-base text-[#0f1f38] mt-4">{{ $pengaturan->nama_kepsek ?? 'Drs. H. M. Kosasih, M.Pd' }}</h3>
                                <p class="text-xs text-amber-600 font-bold uppercase tracking-wider">Kepala Sekolah</p>
                            </div>

                            <div class="md:col-span-2 space-y-4">
                                <span class="text-amber-600 font-bold text-xs uppercase tracking-widest block">Sambutan Pimpinan</span>
                                <h2 class="text-2xl font-black text-[#0f1f38]">Mewujudkan Generasi Terampil & Berdaya Saing</h2>
                                <div class="text-xs sm:text-sm text-gray-600 leading-relaxed space-y-3">
                                    <p class="italic bg-amber-50/60 p-4 rounded-xl border-l-4 border-amber-400 text-slate-700">
                                        "{{ $pengaturan->sambutan_kepsek ?? 'Selamat datang di SMK INFOKOM Bogor. Kami berkomitmen mencetak generasi muda berakhlak mulia, unggul di bidang teknologi digital, dan siap bersaing di dunia industri global.' }}"
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 2. SEJARAH + VISI & MISI -->
                <section id="sejarah" class="scroll-mt-28 space-y-8">
                    <!-- Sejarah -->
                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm">
                        <span class="text-amber-600 font-bold text-xs uppercase tracking-widest block mb-2">Perjalanan Kami</span>
                        <h2 class="text-xl sm:text-2xl font-black text-[#0f1f38] mb-4">Sejarah Singkat Sekolah</h2>
                        <div class="text-xs sm:text-sm text-gray-600 leading-relaxed whitespace-pre-line space-y-3">
                            {{ $pengaturan->sejarah ?? 'SMK INFOKOM Bogor didirikan sebagai wujud kepedulian terhadap kebutuhan tenaga ahli di era digital.' }}
                        </div>
                    </div>

                    <!-- Visi & Misi -->
                    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm space-y-6">
                        <div>
                            <span class="text-amber-600 font-bold text-xs uppercase tracking-widest block mb-1">Panduan Arah</span>
                            <h3 class="text-lg font-bold text-[#0f1f38] mb-2 flex items-center gap-2">
                                <i class="fa-solid fa-bullseye text-amber-500 text-sm"></i> Visi Sekolah
                            </h3>
                            <p class="text-xs sm:text-sm text-gray-600 leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-100">
                                {{ $pengaturan->visi ?? 'Menjadi SMK unggulan yang menghasilkan lulusan berkarakter, berdaya saing global, dan kompeten di era digital.' }}
                            </p>
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-[#0f1f38] mb-2 flex items-center gap-2">
                                <i class="fa-solid fa-list-check text-blue-500 text-sm"></i> Misi Sekolah
                            </h3>
                            <div class="text-xs sm:text-sm text-gray-600 leading-relaxed whitespace-pre-line bg-slate-50 p-4 rounded-xl border border-slate-100">
                                {{ $pengaturan->misi ?? "1. Menyelenggarakan pendidikan vokasi berkualitas.\n2. Mengembangkan kompetensi siswa sesuai standar industri." }}
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 3. FASILITAS SEKOLAH -->
                <section id="fasilitas" class="scroll-mt-28">
                    <div class="mb-8">
                        <span class="text-amber-600 font-bold text-xs uppercase tracking-wider block mb-1">Sarana & Prasarana</span>
                        <h2 class="text-2xl font-black text-[#0f1f38]">Fasilitas Praktik & Belajar</h2>
                        <p class="text-xs text-gray-500 mt-1">Dukungan lingkungan belajar modern dan representatif.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @forelse($fasilitas as $item)
                            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden hover:-translate-y-1 transition duration-200 flex flex-col justify-between">
                                <div>
                                    <img src="{{ $item->foto ? asset('storage/' . $item->foto) : asset('img/default/placeholder.png') }}" 
                                         onerror="this.onerror=null;this.src='{{ asset('img/default/placeholder.png') }}';"
                                         alt="{{ $item->nama_fasilitas }}" 
                                         class="w-full h-44 object-cover">
                                    <div class="p-5">
                                        <h3 class="font-bold text-sm text-[#0f1f38] mb-2">{{ $item->nama_fasilitas }}</h3>
                                        <p class="text-xs text-gray-500 leading-relaxed">{{ $item->deskripsi }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full bg-white p-8 rounded-xl border border-dashed border-gray-300 text-center text-gray-400 text-xs">
                                Belum ada fasilitas yang dimasukkan.
                            </div>
                        @endforelse
                    </div>
                </section>

            </div>

            <!-- 5. SIDEBAR NAVIGASI DENGAN FITUR BUKA / TUTUP (OPEN - CLOSE) -->
            <div class="lg:col-span-4 sticky top-24 hidden lg:block">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-md overflow-hidden transition-all duration-300">
                    <!-- Header Sidebar + Tombol Buka Tutup -->
                    <div class="p-4 bg-slate-50 border-b border-gray-100 flex items-center justify-between cursor-pointer select-none" 
                         onclick="toggleProfileSidebar()">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-list-ul text-amber-500 text-sm"></i>
                            <h4 class="font-bold text-xs uppercase tracking-wider text-slate-700">Navigasi Profil</h4>
                        </div>
                        <button type="button" id="sidebarToggleBtn" class="text-xs text-slate-400 hover:text-slate-700 p-1 rounded transition">
                            <i id="sidebarIcon" class="fa-solid fa-chevron-up"></i>
                        </button>
                    </div>

                    <!-- Isi Menu Navigasi (Bisa Ciut / Buka) -->
                    <div id="sidebarMenuContent" class="p-5 space-y-2 text-xs font-semibold">
                        <a href="#sambutan" class="flex items-center gap-3 p-3 rounded-xl hover:bg-amber-50 hover:text-amber-800 text-slate-700 transition group">
                            <span class="w-8 h-8 rounded-lg bg-slate-100 group-hover:bg-amber-200 text-slate-600 group-hover:text-amber-900 flex items-center justify-center text-xs">
                                <i class="fa-solid fa-user-tie"></i>
                            </span>
                            <span>1. Sambutan Kepala Sekolah</span>
                        </a>

                        <a href="#sejarah" class="flex items-center gap-3 p-3 rounded-xl hover:bg-amber-50 hover:text-amber-800 text-slate-700 transition group">
                            <span class="w-8 h-8 rounded-lg bg-slate-100 group-hover:bg-amber-200 text-slate-600 group-hover:text-amber-900 flex items-center justify-center text-xs">
                                <i class="fa-solid fa-landmark"></i>
                            </span>
                            <span>2. Sejarah, Visi & Misi</span>
                        </a>

                        <a href="#fasilitas" class="flex items-center gap-3 p-3 rounded-xl hover:bg-amber-50 hover:text-amber-800 text-slate-700 transition group">
                            <span class="w-8 h-8 rounded-lg bg-slate-100 group-hover:bg-amber-200 text-slate-600 group-hover:text-amber-900 flex items-center justify-center text-xs">
                                <i class="fa-solid fa-building"></i>
                            </span>
                            <span>3. Fasilitas Sekolah</span>
                        </a>

                        <div class="pt-4 mt-3 border-t border-gray-100">
                            <a href="{{ route('ppdb') }}" class="w-full bg-[#0f1f38] hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider py-3 rounded-xl shadow transition text-center block">
                                Daftar PPDB Online &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Script Buka Tutup Sidebar -->
            <script>
                function toggleProfileSidebar() {
                    const menu = document.getElementById('sidebarMenuContent');
                    const icon = document.getElementById('sidebarIcon');
                    if (menu.classList.contains('hidden')) {
                        menu.classList.remove('hidden');
                        icon.classList.remove('fa-chevron-down');
                        icon.classList.add('fa-chevron-up');
                    } else {
                        menu.classList.add('hidden');
                        icon.classList.remove('fa-chevron-up');
                        icon.classList.add('fa-chevron-down');
                    }
                }
            </script>

                    <!-- Tombol Cepat PPDB di Bawah Sidebar -->
                    <div class="mt-6 pt-5 border-t border-gray-100">
                        <a href="{{ route('ppdb') }}" class="w-full bg-[#0f1f38] hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider py-3 rounded-xl shadow transition text-center block">
                            Daftar PPDB Online &rarr;
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection