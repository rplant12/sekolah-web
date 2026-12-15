@extends('layouts.app')
@section('title', 'PKL & Mitra Industri - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')
    <x-page-header title="Praktik Kerja Lapangan (PKL)" subtitle="Siswa belajar langsung di dunia usaha dan dunia industri (DUDI) mitra sekolah." :crumbs="['Akademik', 'PKL & Mitra Industri']">
        <x-slot:actions>
            <a href="#mitra" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold text-xs px-5 py-2.5 rounded-lg">Lihat Tempat PKL</a>
            <a href="#alur" class="border border-white/40 hover:border-white text-white font-semibold text-xs px-5 py-2.5 rounded-lg">Alur PKL</a>
        </x-slot:actions>
    </x-page-header>

    <div class="max-w-7xl mx-auto px-4 py-10 space-y-12">
        <div class="grid grid-cols-3 gap-4 text-center">
            @foreach ([[$mitra->count(), 'Mitra Industri'], [$totalBidang, 'Bidang Usaha'], [$totalKuota ?: '-', 'Total Kuota Siswa']] as [$n, $l])
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-2xl font-black text-[#0f1f38]">{{ $n }}</p><p class="text-xs text-gray-500">{{ $l }}</p>
                </div>
            @endforeach
        </div>

        <section id="alur">
            <h2 class="text-xl font-black text-[#0f1f38] mb-1">Alur PKL</h2>
            <p class="text-xs text-gray-500 mb-5">Tahapan pelaksanaan PKL dari persiapan hingga sertifikasi.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ([['Pembekalan', 'Siswa dibekali etika kerja, K3, dan kesiapan teknis.'], ['Penempatan', 'Sekolah dan mitra menyepakati penempatan sesuai kompetensi.'], ['Pelaksanaan', 'Siswa praktik langsung dengan pendampingan pembimbing industri.'], ['Monitoring', 'Guru pembimbing memantau dan mengunjungi tempat PKL.'], ['Penilaian', 'Laporan PKL dan penilaian industri menjadi bagian nilai siswa.'], ['Sertifikasi', 'Siswa yang tuntas menerima sertifikat PKL dari mitra.']] as $i => [$t, $d])
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                        <span class="inline-flex w-7 h-7 items-center justify-center rounded-lg bg-[#1e3a8a] text-white text-xs font-bold mb-2">{{ $i + 1 }}</span>
                        <h3 class="font-bold text-[#0f1f38] text-sm">{{ $t }}</h3><p class="text-xs text-gray-500 mt-1">{{ $d }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="mitra">
            <h2 class="text-xl font-black text-[#0f1f38] mb-1">Tempat PKL & Mitra Industri</h2>
            <div class="flex flex-wrap gap-2 my-4">
                <button data-j="" class="pkl-btn bg-[#0f1f38] text-white text-xs font-semibold px-4 py-2 rounded-full">Semua Jurusan</button>
                @foreach ($jurusanList as $j)
                    <button data-j="{{ $j }}" class="pkl-btn bg-white border border-gray-200 text-xs font-semibold px-4 py-2 rounded-full">{{ $j }}</button>
                @endforeach
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse ($mitra as $m)
                    <div class="pkl-card bg-white rounded-2xl border border-gray-100 shadow-sm p-5" data-j="{{ strtoupper($m->jurusan) }}">
                        <div class="flex items-center gap-3 mb-3">
                            @if ($m->logo)
                                <img src="{{ asset('storage/' . $m->logo) }}" class="w-11 h-11 rounded-lg object-cover" alt="">
                            @else
                                <span class="w-11 h-11 rounded-lg bg-slate-100 text-[#1e3a8a] font-black flex items-center justify-center">{{ mb_substr($m->nama_mitra, 0, 1) }}</span>
                            @endif
                            <div><h3 class="font-bold text-sm text-[#0f1f38] leading-tight">{{ $m->nama_mitra }}</h3><p class="text-[11px] text-gray-400">{{ $m->bidang }}</p></div>
                        </div>
                        @if ($m->deskripsi)<p class="text-xs text-gray-500 mb-3">{{ $m->deskripsi }}</p>@endif
                        <dl class="text-xs border-t border-gray-100 pt-3 space-y-1">
                            @if ($m->jurusan)<div class="flex gap-3"><dt class="text-gray-400 w-14">Jurusan</dt><dd>{{ $m->jurusan }}</dd></div>@endif
                            @if ($m->lokasi)<div class="flex gap-3"><dt class="text-gray-400 w-14">Lokasi</dt><dd>{{ $m->lokasi }}</dd></div>@endif
                            @if ($m->kuota)<div class="flex gap-3"><dt class="text-gray-400 w-14">Kuota</dt><dd>{{ $m->kuota }} siswa</dd></div>@endif
                        </dl>
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-400 py-10">Belum ada mitra PKL.</p>
                @endforelse
            </div>
        </section>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 text-center">
            <h3 class="font-bold text-[#0f1f38] mb-1">Perusahaan Anda ingin menjadi mitra PKL?</h3>
            <p class="text-xs text-gray-500 mb-4">Hubungi sekolah untuk menjalin kerja sama penerimaan siswa PKL.</p>
            @if (!empty($pengaturan) && $pengaturan->waUrl("Assalamu'alaikum, perusahaan kami tertarik menjadi mitra PKL " . ($pengaturan->nama_sekolah ?? 'sekolah') . '.'))
                <a href="{{ $pengaturan->waUrl("Assalamu'alaikum, perusahaan kami tertarik menjadi mitra PKL " . ($pengaturan->nama_sekolah ?? 'sekolah') . '.') }}" target="_blank" rel="noopener" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-5 py-2.5 rounded-lg inline-block"><i class="fa-brands fa-whatsapp mr-1"></i> Hubungi via WhatsApp</a>
            @endif
            <a href="{{ route('bkk') }}" class="border border-[#0f1f38] text-[#0f1f38] text-xs font-bold px-5 py-2.5 rounded-lg ml-2">Bursa Kerja Khusus</a>
        </div>
    </div>

    <script>
        document.querySelectorAll('.pkl-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.pkl-btn').forEach(function (b) { b.className = 'pkl-btn bg-white border border-gray-200 text-xs font-semibold px-4 py-2 rounded-full'; });
                btn.className = 'pkl-btn bg-[#0f1f38] text-white text-xs font-semibold px-4 py-2 rounded-full';
                document.querySelectorAll('.pkl-card').forEach(function (c) {
                    c.style.display = (!btn.dataset.j || c.dataset.j.indexOf(btn.dataset.j.toUpperCase()) !== -1) ? '' : 'none';
                });
            });
        });
    </script>
@endsection
