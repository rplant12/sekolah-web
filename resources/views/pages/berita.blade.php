@extends('layouts.app')

@section('title', 'Berita & Informasi - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')

    <!-- BANNER JUDUL BIRU TUA & BREADCRUMB -->
    <div class="bg-[#0f1f38] text-white py-12 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl font-extrabold mb-2">Berita & Informasi Sekolah</h1>
            <p class="text-xs text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a> 
                <span class="mx-2">/</span> Berita
            </p>
        </div>
    </div>

    <!-- DAFTAR BERITA -->
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            @forelse ($beritaList as $item)
                <article class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md hover:-translate-y-1 transition duration-200">
                    <div>
                        <!-- Foto Berita -->
                        <a href="{{ route('berita.show', $item->slug) }}" class="block relative">
                            <img src="{{ $item->gambar ? asset('storage/' . $item->gambar) : asset('img/default/placeholder.png') }}" 
                                 onerror="this.onerror=null;this.src='{{ asset('img/default/placeholder.png') }}';"
                                 alt="{{ $item->judul }}" 
                                 class="w-full h-48 object-cover">

                            @if ($item->tipe === 'link' && !empty($item->url_sumber))
                                @if (str_contains($item->url_sumber, 'instagram.com'))
                                    <div class="absolute top-3 right-3 bg-gradient-to-r from-purple-600 via-pink-600 to-amber-500 text-white text-[11px] font-bold px-2.5 py-1 rounded-full shadow flex items-center gap-1.5">
                                        <i class="fa-brands fa-instagram text-sm"></i> Instagram
                                    </div>
                                @elseif (str_contains($item->url_sumber, 'youtu'))
                                    <div class="absolute top-3 right-3 bg-red-600 text-white text-[11px] font-bold px-2.5 py-1 rounded-full shadow flex items-center gap-1.5">
                                        <i class="fa-brands fa-youtube text-sm"></i> YouTube
                                    </div>
                                @endif
                            @endif
                        </a>

                        <div class="p-6">
                            <div class="flex items-center justify-between text-[11px] text-gray-400 mb-2">
                                <span><i class="fa-regular fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</span>
                                <span class="capitalize px-2 py-0.5 rounded text-[10px] font-bold {{ $item->tipe === 'link' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $item->tipe === 'link' ? 'Tautan Media' : 'Artikel' }}
                                </span>
                            </div>

                            <h2 class="font-bold text-base text-[#0f1f38] mb-3 line-clamp-2 hover:text-amber-600 transition">
                                <a href="{{ route('berita.show', $item->slug) }}">
                                    {{ $item->judul }}
                                </a>
                            </h2>

                            <p class="text-xs text-gray-500 leading-relaxed line-clamp-3 mb-4">
                                {{ $item->ringkasan }}
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-2 border-t border-gray-50">
                        <a href="{{ route('berita.show', $item->slug) }}" class="text-xs font-bold text-[#0f1f38] hover:text-amber-600 inline-flex items-center gap-1">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-white p-12 rounded-xl border border-dashed border-gray-300 text-center text-gray-500 text-xs">
                    Belum ada publikasi berita atau artikel terbaru.
                </div>
            @endforelse
        </div>

        <!-- PAGINATION -->
        <div class="mt-8">
            {{ $beritaList->links() }}
        </div>
    </div>

@endsection