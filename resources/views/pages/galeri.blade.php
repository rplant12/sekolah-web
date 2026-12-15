@extends('layouts.app')

@section('title', 'Galeri Kegiatan - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')
    <x-page-header title="Galeri Kegiatan Sekolah" subtitle="Klik sebuah album untuk melihat semua fotonya." :crumbs="['Galeri']" />

    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @forelse ($galeriList as $item)
                @php($fotos = $item->semuaFotoUrl())
                <button type="button"
                        class="galeri-card text-left bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden flex flex-col hover:-translate-y-1 hover:shadow-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-amber-400"
                        data-judul="{{ $item->judul }}"
                        data-fotos="{{ json_encode($fotos) }}"
                        @disabled(empty($fotos))>
                    <div class="relative">
                        @if (!empty($fotos))
                            <img src="{{ $fotos[0] }}" alt="{{ $item->judul }}" loading="lazy" class="w-full h-52 object-cover">
                            @if (count($fotos) > 1)
                                <span class="absolute top-3 right-3 bg-black/65 text-white text-[11px] font-bold px-2.5 py-1 rounded-full flex items-center gap-1.5">
                                    <i class="fa-regular fa-images"></i> {{ count($fotos) }} foto
                                </span>
                            @endif
                        @else
                            <div class="w-full h-52 bg-gradient-to-br from-slate-100 to-slate-200 flex flex-col items-center justify-center text-slate-400">
                                <i class="fa-solid fa-camera text-3xl mb-2 text-slate-300"></i>
                                <span class="text-xs font-semibold">Foto Dokumentasi</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between w-full">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-amber-50 text-amber-700 mb-2 inline-block">{{ $item->kategori }}</span>
                            <h3 class="font-bold text-sm text-[#0f1f38] line-clamp-2 mb-2">{{ $item->judul }}</h3>
                        </div>
                        <span class="text-[11px] text-gray-400 flex items-center gap-1.5 pt-2 border-t border-gray-100">
                            <i class="fa-regular fa-calendar text-slate-400"></i> {{ $item->tanggal->translatedFormat('d F Y') }}
                        </span>
                    </div>
                </button>
            @empty
                <div class="col-span-full bg-white p-12 rounded-xl border border-dashed border-gray-300 text-center text-gray-500 text-xs">Belum ada dokumentasi galeri yang diunggah.</div>
            @endforelse
        </div>

        <div class="mt-8">{{ $galeriList->links() }}</div>
    </div>

    <!-- POP-UP SLIDE -->
    <div id="lb" class="fixed inset-0 z-[100] hidden bg-black/90 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="Galeri foto">
        <button type="button" id="lbTutup" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/10 hover:bg-white/25 text-white text-lg" aria-label="Tutup"><i class="fa-solid fa-xmark"></i></button>
        <div class="absolute top-4 left-4 text-white text-sm font-semibold max-w-[70%]">
            <p id="lbJudul" class="truncate"></p>
            <p id="lbHitung" class="text-xs text-gray-300 font-normal"></p>
        </div>
        <button type="button" id="lbPrev" class="absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 text-white" aria-label="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></button>
        <button type="button" id="lbNext" class="absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 text-white" aria-label="Berikutnya"><i class="fa-solid fa-chevron-right"></i></button>
        <div class="h-full flex items-center justify-center px-16 py-20" id="lbPanggung">
            <img id="lbFoto" src="" alt="" class="max-h-full max-w-full object-contain rounded-lg shadow-2xl select-none">
        </div>
        <div id="lbThumb" class="absolute bottom-3 inset-x-0 flex justify-center gap-2 px-4 overflow-x-auto no-scrollbar"></div>
    </div>

    <script>
        (function () {
            var lb = document.getElementById('lb'), foto = document.getElementById('lbFoto'),
                judul = document.getElementById('lbJudul'), hitung = document.getElementById('lbHitung'),
                thumb = document.getElementById('lbThumb'), list = [], i = 0, x0 = null;

            function tampil() {
                foto.src = list[i];
                hitung.textContent = (i + 1) + ' / ' + list.length;
                document.getElementById('lbPrev').style.display = document.getElementById('lbNext').style.display = list.length > 1 ? '' : 'none';
                Array.prototype.forEach.call(thumb.children, function (t, n) { t.style.opacity = n === i ? '1' : '.45'; t.style.outline = n === i ? '2px solid #fbbf24' : 'none'; });
            }
            function buka(el) {
                list = JSON.parse(el.getAttribute('data-fotos') || '[]');
                if (!list.length) { return; }
                i = 0; judul.textContent = el.getAttribute('data-judul');
                thumb.innerHTML = '';
                if (list.length > 1) {
                    list.forEach(function (u, n) {
                        var t = document.createElement('img'); t.src = u; t.loading = 'lazy';
                        t.className = 'h-12 w-16 object-cover rounded cursor-pointer shrink-0';
                        t.addEventListener('click', function () { i = n; tampil(); });
                        thumb.appendChild(t);
                    });
                }
                lb.classList.remove('hidden'); document.body.style.overflow = 'hidden'; tampil();
            }
            function tutup() { lb.classList.add('hidden'); document.body.style.overflow = ''; foto.src = ''; }
            function geser(d) { i = (i + d + list.length) % list.length; tampil(); }

            document.querySelectorAll('.galeri-card').forEach(function (c) { c.addEventListener('click', function () { buka(c); }); });
            document.getElementById('lbTutup').addEventListener('click', tutup);
            document.getElementById('lbPrev').addEventListener('click', function () { geser(-1); });
            document.getElementById('lbNext').addEventListener('click', function () { geser(1); });
            lb.addEventListener('click', function (e) { if (e.target === lb || e.target.id === 'lbPanggung') { tutup(); } });
            document.addEventListener('keydown', function (e) {
                if (lb.classList.contains('hidden')) { return; }
                if (e.key === 'Escape') { tutup(); } else if (e.key === 'ArrowLeft') { geser(-1); } else if (e.key === 'ArrowRight') { geser(1); }
            });
            // Geser dengan jari (HP)
            lb.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
            lb.addEventListener('touchend', function (e) {
                if (x0 === null) { return; }
                var dx = e.changedTouches[0].clientX - x0; x0 = null;
                if (Math.abs(dx) > 50 && list.length > 1) { geser(dx < 0 ? 1 : -1); }
            });
        })();
    </script>
@endsection
