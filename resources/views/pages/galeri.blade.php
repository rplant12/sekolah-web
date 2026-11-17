@extends('layouts.app')

@section('title', 'Galeri Kegiatan - SMK INFOKOM Bogor')

@section('content')

    <div class="bg-[#0f1f38] text-white py-12 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl font-extrabold mb-2">Galeri Kegiatan Sekolah</h1>
            <p class="text-xs text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a> 
                <span class="mx-2">/</span> Galeri
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @forelse ($galeriList as $item)
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden flex flex-col hover:-translate-y-1 transition duration-200">
                    @if ($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->judul }}" class="w-full h-52 object-cover">
                    @else
                        <div class="w-full h-52 bg-gradient-to-br from-slate-100 to-slate-200 flex flex-col items-center justify-center text-slate-400">
                            <i class="fa-solid fa-camera text-3xl mb-2 text-slate-300"></i>
                            <span class="text-xs font-semibold">Foto Dokumentasi</span>
                        </div>
                    @endif
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-amber-50 text-amber-700 mb-2 inline-block">
                                {{ $item->kategori }}
                            </span>
                            <h3 class="font-bold text-sm text-[#0f1f38] line-clamp-2 mb-2">{{ $item->judul }}</h3>
                        </div>
                        <span class="text-[11px] text-gray-400 flex items-center gap-1.5 pt-2 border-t border-gray-50">
                            <i class="fa-regular fa-calendar text-slate-400"></i>
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d F Y') }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-12 rounded-xl border border-dashed border-gray-300 text-center text-gray-500 text-xs">
                    Belum ada dokumentasi galeri yang diunggah.
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $galeriList->links() }}
        </div>
    </div>

@endsection