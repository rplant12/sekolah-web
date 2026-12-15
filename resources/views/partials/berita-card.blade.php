{{-- Kartu berita. Variabel: $item, $class (opsional, lebar saat dipakai di slide) --}}
<article class="{{ $class ?? '' }} bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md hover:-translate-y-1 transition duration-200">
    <div>
        <a href="{{ route('berita.show', $item->slug) }}" class="block relative">
            <img src="{{ $item->coverUrl() }}" onerror="this.onerror=null;this.src='{{ asset('img/default/placeholder.png') }}';" alt="{{ $item->judul }}" loading="lazy" class="w-full h-48 object-cover">

            @if ($item->isYoutube())
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <span class="w-12 h-12 rounded-full bg-red-600/90 text-white flex items-center justify-center shadow-lg"><i class="fa-solid fa-play pl-0.5"></i></span>
                </div>
            @endif

            @if ($item->tipe === 'link' && !empty($item->url_sumber))
                @if (str_contains($item->url_sumber, 'instagram.com'))
                    <div class="absolute top-3 right-3 bg-gradient-to-r from-purple-600 via-pink-600 to-amber-500 text-white text-[11px] font-bold px-2.5 py-1 rounded-full shadow flex items-center gap-1.5"><i class="fa-brands fa-instagram text-sm"></i> Instagram</div>
                @elseif (str_contains($item->url_sumber, 'youtu'))
                    <div class="absolute top-3 right-3 bg-red-600 text-white text-[11px] font-bold px-2.5 py-1 rounded-full shadow flex items-center gap-1.5"><i class="fa-brands fa-youtube text-sm"></i> YouTube</div>
                @endif
            @endif
        </a>

        <div class="p-6">
            <div class="flex items-center justify-between text-[11px] text-gray-400 mb-2">
                <span><i class="fa-regular fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') }}</span>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">{{ $item->kategori ?: 'Kegiatan' }}</span>
            </div>
            <h2 class="font-bold text-base text-[#0f1f38] mb-3 line-clamp-2 hover:text-amber-600 transition">
                <a href="{{ route('berita.show', $item->slug) }}">{{ $item->judul }}</a>
            </h2>
            <p class="text-xs text-gray-500 leading-relaxed line-clamp-3 mb-4">{{ $item->ringkasan }}</p>
        </div>
    </div>

    <div class="px-6 pb-6 pt-3 border-t border-gray-100">
        <a href="{{ route('berita.show', $item->slug) }}" class="text-xs font-bold text-[#0f1f38] hover:text-amber-600 inline-flex items-center gap-1">Baca Selengkapnya &rarr;</a>
    </div>
</article>
