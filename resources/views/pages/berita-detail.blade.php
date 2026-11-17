@extends('layouts.app')

@section('title', $berita->judul . ' - SMK INFOKOM Bogor')

@section('content')

    <!-- BANNER JUDUL BIRU TUA & BREADCRUMB -->
    <div class="bg-[#0f1f38] text-white py-12 px-4 border-b border-slate-800">
        <div class="max-w-4xl mx-auto">
            <p class="text-xs text-gray-400 mb-3">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a> 
                <span class="mx-2">/</span>
                <a href="{{ route('berita.index') }}" class="hover:text-amber-400 transition">Berita</a> 
                <span class="mx-2">/</span> Detail
            </p>
            <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight mb-3">{{ $berita->judul }}</h1>
            <div class="text-xs text-amber-400 flex items-center gap-4">
                <span><i class="fa-regular fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($berita->tanggal)->format('d F Y') }}</span>
                <span>•</span>
                <span class="uppercase tracking-wider">Tipe: {{ $berita->tipe }}</span>
            </div>
        </div>
    </div>

    <!-- ISI BERITA LENGKAP -->
    <article class="max-w-4xl mx-auto px-4 py-12">
        <div class="bg-white p-6 sm:p-10 rounded-2xl border border-gray-100 shadow-sm">
            @if ($berita->gambar)
                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="w-full max-h-[460px] object-cover rounded-xl mb-8">
            @endif

            <div class="border-l-4 border-amber-400 pl-4 py-1 mb-8 italic text-gray-600 text-sm bg-amber-50/50 rounded-r">
                {{ $berita->ringkasan }}
            </div>

            <!-- Konten Rich Editor dari Filament -->
            <div class="prose max-w-none text-slate-700 text-sm leading-relaxed space-y-4">
                {!! $berita->isi !!}
            </div>

            @if ($berita->url_sumber)
                <div class="mt-8 pt-6 border-t border-gray-100">
                    <a href="{{ $berita->url_sumber }}" target="_blank" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold px-4 py-2.5 rounded transition">
                        Buka Tautan Sumber Asli <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                </div>
            @endif
        </div>
    </article>

@endsection