@extends('layouts.app')

@section('title', 'Guru & Tenaga Pendidik - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')

    <div class="bg-[#0f1f38] text-white py-12 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl font-extrabold mb-2">Guru dan Tenaga Pendidik</h1>
            <p class="text-xs text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a> 
                <span class="mx-2">/</span> Guru & Staff
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12 space-y-16">

        <!-- 1. PIMPINAN SEKOLAH -->
        <section id="pimpinan">
            <div class="mb-8">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-wider block mb-1">Manajemen Sekolah</span>
                <h2 class="text-2xl font-black text-[#0f1f38]">Pimpinan & Kepala Bagian</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse ($pimpinan as $item)
                    <div class="bg-white p-6 rounded-2xl border-2 border-slate-300 shadow-sm text-center hover:shadow-md hover:-translate-y-1 transition duration-200 flex flex-col justify-between">
                        <div>
                            <div class="w-32 h-40 mx-auto mb-4 rounded-xl overflow-hidden bg-slate-50 border-2 border-amber-400 shadow-sm">
                                <img src="{{ $item->foto ? asset('storage/' . $item->foto) : asset('img/default/guru.svg') }}" 
                                     onerror="this.onerror=null;this.src='{{ asset('img/default/guru.svg') }}';"
                                     alt="{{ $item->nama }}" 
                                     class="w-full h-full object-cover object-top">
                            </div>
                            <h3 class="font-bold text-sm text-[#0f1f38] mb-1 leading-snug">{{ $item->nama }}</h3>
                        </div>
                        <p class="text-xs text-amber-600 font-semibold mt-2 pt-2 border-t-2 border-slate-200">{{ $item->jabatan }}</p>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 italic col-span-full">Belum ada data pimpinan.</p>
                @endforelse
            </div>
        </section>

        <!-- 2. DEWAN GURU -->
        <section id="dewan-guru">
            <div class="mb-8">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-wider block mb-1">Tenaga Pengajar</span>
                <h2 class="text-2xl font-black text-[#0f1f38]">Dewan Guru & Tenaga Kependidikan</h2>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse ($guruList as $item)
                    <div class="bg-white p-5 rounded-2xl border-2 border-slate-300 shadow-sm text-center hover:shadow-md hover:-translate-y-1 transition duration-200 flex flex-col justify-between">
                        <div>
                            <div class="w-28 h-36 mx-auto mb-3 rounded-xl overflow-hidden bg-slate-50 border-2 border-slate-300 shadow-sm">
                                <img src="{{ $item->foto ? asset('storage/' . $item->foto) : asset('img/default/guru.svg') }}" 
                                     onerror="this.onerror=null;this.src='{{ asset('img/default/guru.svg') }}';"
                                     alt="{{ $item->nama }}" 
                                     class="w-full h-full object-cover object-top">
                            </div>
                            <h4 class="font-bold text-xs text-[#0f1f38] mb-1 line-clamp-2 leading-snug">{{ $item->nama }}</h4>
                        </div>
                        <p class="text-[11px] text-gray-500 line-clamp-1 mt-1 pt-2 border-t-2 border-slate-200">{{ $item->jabatan }}</p>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 italic col-span-full">Belum ada data dewan guru.</p>
                @endforelse
            </div>
        </section>

    </div>

@endsection
