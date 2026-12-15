@extends('layouts.app')
@section('title', 'Ekstrakurikuler - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')
    <x-page-header title="Ekstrakurikuler" subtitle="Tempat siswa mengembangkan minat, bakat, dan karakter di luar jam pelajaran." :crumbs="['Akademik', 'Ekstrakurikuler']" />

    <div class="max-w-7xl mx-auto px-4 py-10">
        <div class="flex flex-wrap gap-2 mb-8" id="ekskulFilter">
            <button data-k="" class="ekskul-btn bg-[#0f1f38] text-white text-xs font-semibold px-4 py-2 rounded-full">Semua</button>
            @foreach ($kategoriList as $k)
                <button data-k="{{ $k }}" class="ekskul-btn bg-white border border-gray-200 text-xs font-semibold px-4 py-2 rounded-full">{{ $k }}</button>
            @endforeach
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($ekskul as $e)
                <div class="ekskul-card bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden" data-k="{{ $e->kategori }}">
                    <div class="relative h-44 bg-gradient-to-br from-[#0f1f38] to-[#1e3a8a] flex items-center justify-center">
                        @if ($e->foto)
                            <img src="{{ asset('storage/' . $e->foto) }}" alt="{{ $e->nama_ekskul }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-5xl font-black text-white/30">{{ mb_substr($e->nama_ekskul, 0, 1) }}</span>
                        @endif
                        <span class="absolute top-3 left-3 bg-amber-400 text-slate-900 text-[10px] font-bold px-3 py-1 rounded-full">{{ $e->kategori }}</span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-extrabold text-[#0f1f38] mb-1">{{ $e->nama_ekskul }}</h3>
                        @if ($e->deskripsi)<p class="text-xs text-gray-500 mb-3">{{ $e->deskripsi }}</p>@endif
                        <dl class="text-xs border-t border-gray-100 pt-3 space-y-1">
                            <div class="flex gap-3"><dt class="text-gray-400 w-14">Pembina</dt><dd class="font-medium">{{ $e->pembina }}</dd></div>
                            <div class="flex gap-3"><dt class="text-gray-400 w-14">Jadwal</dt><dd class="font-medium">{{ $e->jadwal }}</dd></div>
                        </dl>
                        @if ($e->prestasi)
                            <p class="mt-3 bg-amber-50 text-amber-800 text-xs rounded-lg px-3 py-2"><b>Prestasi:</b> {{ $e->prestasi }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-gray-400 py-10">Belum ada data ekstrakurikuler.</p>
            @endforelse
        </div>

        <div class="mt-10 bg-white rounded-2xl border border-gray-100 shadow-sm p-6 text-center">
            <h3 class="font-bold text-[#0f1f38] mb-1">Ingin bergabung?</h3>
            <p class="text-xs text-gray-500 mb-4">Pendaftaran ekstrakurikuler dilakukan melalui pembina masing-masing atau wali kelas.</p>
            <a href="{{ route('galeri') }}" class="inline-block border border-[#0f1f38] text-[#0f1f38] text-xs font-bold px-5 py-2.5 rounded-lg hover:bg-[#0f1f38] hover:text-white transition">Lihat Dokumentasi Kegiatan</a>
        </div>
    </div>

    <script>
        document.querySelectorAll('.ekskul-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.ekskul-btn').forEach(function (b) {
                    b.className = 'ekskul-btn bg-white border border-gray-200 text-xs font-semibold px-4 py-2 rounded-full';
                });
                btn.className = 'ekskul-btn bg-[#0f1f38] text-white text-xs font-semibold px-4 py-2 rounded-full';
                document.querySelectorAll('.ekskul-card').forEach(function (c) {
                    c.style.display = (!btn.dataset.k || c.dataset.k === btn.dataset.k) ? '' : 'none';
                });
            });
        });
    </script>
@endsection
