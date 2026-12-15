@extends('layouts.app')

@section('title', 'Berita & Informasi - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')
    <x-page-header title="Berita & Informasi Sekolah" subtitle="Kabar kegiatan, prestasi, dan pengumuman terbaru." :crumbs="['Berita']" />

    <div class="max-w-7xl mx-auto px-4 py-12">

        <!-- PENCARIAN -->
        <form method="GET" action="{{ route('berita.index') }}" class="max-w-xl mx-auto mb-10 flex gap-2">
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari berita (judul, isi ringkas, kategori)..." class="w-full text-sm pl-11 pr-4 py-3 rounded-xl border border-gray-300 bg-white focus:outline-none focus:border-[#0f1f38]">
            </div>
            <button class="bg-[#0f1f38] hover:bg-slate-800 text-white text-xs font-bold px-6 rounded-xl">Cari</button>
        </form>

        @if (!$modeSemua)
            <!-- SLIDE BERITA TERBARU -->
            <section>
                <div class="flex items-end justify-between mb-5 gap-3">
                    <div>
                        <span class="text-amber-600 font-bold text-xs uppercase tracking-wider">Terbaru</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-[#0f1f38]">Berita Terkini</h2>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" id="slidePrev" class="w-10 h-10 rounded-full border border-gray-300 bg-white hover:bg-[#0f1f38] hover:text-white transition" aria-label="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></button>
                        <button type="button" id="slideNext" class="w-10 h-10 rounded-full border border-gray-300 bg-white hover:bg-[#0f1f38] hover:text-white transition" aria-label="Berikutnya"><i class="fa-solid fa-chevron-right"></i></button>
                    </div>
                </div>

                @if ($slideBerita->isEmpty())
                    <div class="bg-white p-12 rounded-xl border border-dashed border-gray-300 text-center text-gray-500 text-xs">Belum ada publikasi berita atau artikel terbaru.</div>
                @else
                    <div id="slideBerita" class="flex gap-6 overflow-x-auto snap-x snap-mandatory scroll-smooth no-scrollbar pb-4 -mx-1 px-1">
                        @foreach ($slideBerita as $item)
                            @include('partials.berita-card', ['item' => $item, 'class' => 'snap-start shrink-0 w-[85%] sm:w-[46%] lg:w-[31.5%]'])
                        @endforeach
                    </div>
                @endif

                <div class="text-center mt-8">
                    <a href="{{ route('berita.index', ['page' => 1]) }}" class="inline-block bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold text-xs uppercase tracking-wider px-8 py-3 rounded-lg shadow transition">Lihat Semua Berita &darr;</a>
                </div>
            </section>

            <script>
                (function () {
                    var s = document.getElementById('slideBerita'); if (!s) { return; }
                    function langkah() { var k = s.querySelector('article'); return k ? k.offsetWidth + 24 : 300; }
                    document.getElementById('slidePrev').addEventListener('click', function () { s.scrollBy({ left: -langkah(), behavior: 'smooth' }); });
                    document.getElementById('slideNext').addEventListener('click', function () { s.scrollBy({ left: langkah(), behavior: 'smooth' }); });
                })();
            </script>
        @else
            <!-- SEMUA BERITA / HASIL PENCARIAN -->
            <section id="semua-berita">
                <div class="flex items-center justify-between mb-6 gap-3 flex-wrap">
                    <h2 class="text-xl font-extrabold text-[#0f1f38]">
                        @if ($q !== '') Hasil pencarian &ldquo;{{ $q }}&rdquo; <span class="text-sm font-medium text-gray-400">({{ $beritaList->total() }} berita)</span>
                        @else Semua Berita <span class="text-sm font-medium text-gray-400">({{ $beritaList->total() }})</span> @endif
                    </h2>
                    <a href="{{ route('berita.index') }}" class="text-xs font-bold text-[#0f1f38] hover:text-amber-600"><i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke slide berita</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    @forelse ($beritaList as $item)
                        @include('partials.berita-card', ['item' => $item])
                    @empty
                        <div class="col-span-full bg-white p-12 rounded-xl border border-dashed border-gray-300 text-center text-gray-500 text-xs">
                            Tidak ada berita yang cocok{{ $q !== '' ? ' dengan kata kunci tersebut' : '' }}.
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">{{ $beritaList->links() }}</div>
            </section>
        @endif
    </div>
@endsection
