@extends('layouts.app')

@section('title', 'Program Keahlian - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')
    <x-page-header title="Program Keahlian" subtitle="Kurikulum berbasis industri yang dirancang untuk kebutuhan dunia kerja masa kini." :crumbs="['Akademik']" />

    <div class="max-w-6xl mx-auto px-4 py-12">
        <section id="jurusan">
            <div class="mb-8">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-wider block mb-1">Kurikulum Kejuruan</span>
                <h2 class="text-2xl font-extrabold text-[#0f1f38]">{{ $jurusanList->count() }} Program Keahlian</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse ($jurusanList as $item)
                    @php
                        // Poin singkat: materi pokok; jika belum diisi pakai kompetensi (dipotong).
                        $poin = count($item->materiList())
                            ? $item->materiList()
                            : array_map(fn ($k) => \Illuminate\Support\Str::limit($k, 48), $item->kompetensiList());
                        $poin = array_slice($poin, 0, 4);
                    @endphp
                    <a href="{{ route('jurusan.show', $item->slug) }}" class="kartu group bg-white rounded-3xl border border-gray-100 shadow-sm p-7 flex flex-col">
                        <div class="w-28 h-28 mx-auto rounded-full bg-white border-4 border-amber-400 shadow-md overflow-hidden flex items-center justify-center">
                            <img src="{{ $item->logo ? asset('storage/' . $item->logo) : asset('img/default/placeholder.png') }}"
                                 onerror="this.onerror=null;this.src='{{ asset('img/default/placeholder.png') }}';"
                                 alt="Logo {{ $item->singkatan }}" loading="lazy" class="w-full h-full object-contain">
                        </div>

                        <div class="text-center mt-5">
                            <span class="inline-block px-3 py-1 rounded-full bg-amber-100 text-amber-700 font-bold text-[11px]">{{ $item->singkatan }}</span>
                            <h3 class="font-extrabold text-lg text-[#0f1f38] mt-2 leading-snug">{{ $item->nama_jurusan }}</h3>
                            <p class="text-sm text-gray-500 leading-relaxed mt-2">{{ $item->deskripsi }}</p>
                        </div>

                        @if (count($poin))
                            <ul class="mt-5 space-y-2.5 text-sm text-gray-600">
                                @foreach ($poin as $p)
                                    <li class="flex items-center gap-3"><span class="w-1.5 h-1.5 rounded-sm bg-amber-400 shrink-0"></span>{{ $p }}</li>
                                @endforeach
                            </ul>
                        @endif

                        <span class="mt-auto pt-6">
                            <span class="block w-full text-center bg-[#0f1f38] group-hover:bg-slate-800 text-white font-bold text-sm py-3 rounded-lg transition">Selengkapnya &rarr;</span>
                        </span>
                    </a>
                @empty
                    <div class="col-span-full bg-white p-8 rounded-xl border border-dashed border-gray-200 text-center text-xs text-gray-400">
                        Belum ada data program keahlian.
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
