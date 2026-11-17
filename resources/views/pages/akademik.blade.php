@extends('layouts.app')

@section('title', 'Akademik & Ekstrakurikuler - SMK INFOKOM Bogor')

@section('content')

    <!-- BANNER JUDUL BIRU TUA & BREADCRUMB -->
    <div class="bg-[#0f1f38] text-white py-12 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl font-extrabold mb-2">Akademik & Kesiswaan</h1>
            <p class="text-xs text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a> 
                <span class="mx-2">/</span> Akademik
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12 space-y-16">

      <!-- 1. PROGRAM KEAHLIAN UNGGULAN (DARI DATABASE & ADMIN) -->
        <section id="jurusan">
            <div class="mb-8">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-wider block mb-1">Kurikulum Kejuruan</span>
                <h2 class="text-2xl font-extrabold text-[#0f1f38]">4 Program Keahlian</h2>
                <p class="text-xs text-gray-500 mt-1">Kurikulum berbasis industri yang dirancang untuk kebutuhan dunia kerja masa kini.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse ($jurusanList as $item)
                    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-200 flex flex-col justify-between">
                        <div>
                            <!-- Foto / Logo Jurusan -->
                           <!-- Showcase Logo Jurusan -->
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

                            <span class="inline-block px-2.5 py-0.5 rounded bg-amber-50 text-amber-700 font-bold text-xs mb-2">
                                {{ $item->singkatan }}
                            </span>
                            <h3 class="font-bold text-sm text-[#0f1f38] mb-2 leading-snug">{{ $item->nama_jurusan }}</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">
                                {{ $item->deskripsi }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-8 rounded-xl border border-dashed border-gray-200 text-center text-xs text-gray-400">
                        Belum ada data program keahlian.
                    </div>
                @endforelse
            </div>
        </section>
        <!-- 2. LOOP DATA EKSTRAKURIKULER (DARI FILAMENT) -->
        <section id="ekskul">
            <div class="mb-8">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-wider block mb-1">Pengembangan Karakter</span>
                <h2 class="text-2xl font-extrabold text-[#0f1f38]">Ekstrakurikuler & Organisasi</h2>
                <p class="text-xs text-gray-500 mt-1">Wadah pengembangan bakat, kepemimpinan, dan kreativitas siswa.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse ($ekskul as $item)
                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden flex flex-col hover:-translate-y-1 transition duration-200">
                        <!-- Foto Ekskul Anti-Rusak -->
                        <img src="{{ $item->foto ? asset('storage/' . $item->foto) : 'https://images.unsplash.com/photo-1526676037777-05a232554f77?w=600&auto=format&fit=crop&q=80' }}" 
                             onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1526676037777-05a232554f77?w=600&auto=format&fit=crop&q=80';"
                             alt="{{ $item->nama_ekskul }}" 
                             class="w-full h-44 object-cover">
                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-bold text-sm text-[#0f1f38] mb-2">{{ $item->nama_ekskul }}</h3>
                                <div class="space-y-1 text-xs text-gray-500">
                                    <p class="flex items-center gap-2">
                                        <i class="fa-solid fa-user-tie text-slate-400 w-4"></i>
                                        <span>Pembina: <strong class="text-slate-700">{{ $item->pembina }}</strong></span>
                                    </p>
                                    <p class="flex items-center gap-2">
                                        <i class="fa-regular fa-calendar-check text-slate-400 w-4"></i>
                                        <span>Jadwal: {{ $item->jadwal }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-8 rounded-xl border border-dashed border-gray-300 text-center text-gray-500 text-xs">
                        Belum ada data ekstrakurikuler yang dimasukkan melalui panel admin.
                    </div>
                @endforelse
            </div>
        </section>

    </div>

@endsection