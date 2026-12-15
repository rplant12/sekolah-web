@extends('layouts.app')
@section('title', 'Bursa Kerja Khusus - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')
    <x-page-header title="Bursa Kerja Khusus (BKK)" subtitle="Lembaga resmi penyaluran dan penempatan tenaga kerja lulusan yang terhubung dengan mitra Dunia Usaha dan Dunia Industri (DUDI)." :crumbs="['Layanan Karir', 'BKK']">
        <x-slot:actions>
            <a href="#lowongan" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold text-xs px-5 py-2.5 rounded-lg">Lihat Lowongan Kerja</a>
            <a href="#mitra" class="border border-white/40 hover:border-white text-white font-semibold text-xs px-5 py-2.5 rounded-lg">Mitra Industri Kami</a>
        </x-slot:actions>
    </x-page-header>

    <div class="max-w-7xl mx-auto px-4 py-10 space-y-12">
        <section id="lowongan">
            <h2 class="text-xl font-black text-[#0f1f38] mb-1">Informasi Lowongan Kerja Industri</h2>
            <p class="text-xs text-gray-500 mb-5">Peluang karir khusus siswa tingkat akhir dan alumni.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse ($lowongan as $l)
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex flex-col">
                        <div class="flex justify-between text-[10px] mb-2"><span class="bg-amber-50 text-amber-700 font-bold px-2.5 py-1 rounded-full">{{ $l->tipe }}</span><span class="text-gray-400">{{ $l->lokasi }}</span></div>
                        <h3 class="font-bold text-[#0f1f38]">{{ $l->posisi }}</h3>
                        <p class="text-xs font-semibold text-[#1e3a8a] mb-2">{{ $l->perusahaan }}</p>
                        <p class="text-xs text-gray-500 flex-1">{{ \Illuminate\Support\Str::limit($l->deskripsi, 140) }}</p>
                        @if ($l->batas_akhir)<p class="text-[11px] text-red-600 font-semibold mt-3">Batas: {{ $l->batas_akhir->translatedFormat('d F Y') }}</p>@endif
                    </div>
                @empty
                    <p class="col-span-full text-center text-gray-400 py-8">Belum ada lowongan aktif.</p>
                @endforelse
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-[#0f1f38] mb-4">Agenda Rekrutmen & Seleksi Kerja</h3>
                <div class="space-y-3">
                    @forelse ($agenda as $a)
                        <div class="bg-slate-50 border border-gray-100 rounded-xl p-4 text-xs">
                            <span class="bg-amber-100 text-amber-700 font-bold px-2 py-0.5 rounded-full text-[10px]">Mendatang</span>
                            <p class="font-bold text-[#0f1f38] mt-2">{{ $a->judul }}</p>
                            <p class="text-gray-500">{{ $a->tanggal->translatedFormat('d F Y') }}@if ($a->tempat) | {{ $a->tempat }}@endif @if ($a->keterangan) ({{ $a->keterangan }})@endif</p>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400">Belum ada agenda.</p>
                    @endforelse
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-[#0f1f38] mb-4">Jejak Alumni</h3>
                <div class="space-y-4">
                    @forelse ($testimoni as $t)
                        <blockquote class="border-l-4 border-amber-400 pl-4 text-xs">
                            <p class="italic text-gray-600">&ldquo;{{ $t->kutipan }}&rdquo;</p>
                            <p class="font-bold mt-1">{{ $t->nama }} <span class="font-normal text-gray-400">&mdash; {{ $t->keterangan }}</span></p>
                        </blockquote>
                    @empty
                        <p class="text-xs text-gray-400">Belum ada testimoni.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <section id="mitra">
            <div class="text-center max-w-2xl mx-auto mb-8">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-widest">Dunia Usaha &amp; Dunia Industri</span>
                <h2 class="text-2xl font-extrabold text-[#0f1f38] mt-1">Mitra Kerja Sama Industri</h2>
                <span class="block w-14 h-1 bg-amber-400 rounded-full mx-auto mt-3"></span>
            </div>

            @if ($mitra->isEmpty())
                <p class="text-center text-gray-400 text-sm">Belum ada mitra.</p>
            @else
                @php
                    // Satu "putaran" minimal 4 kartu agar selalu memenuhi lebar layar; ditampilkan 2x supaya loop mulus.
                    $ulang = (int) ceil(4 / max(1, $mitra->count()));
                    $putaran = collect(range(1, $ulang))->flatMap(fn () => $mitra->all());
                    $warna = ['navy' => 'bg-blue-50 text-blue-700', 'amber' => 'bg-amber-100 text-amber-700', 'green' => 'bg-emerald-50 text-emerald-700', 'red' => 'bg-red-50 text-red-700'];
                @endphp
                <div class="marquee max-w-5xl mx-auto py-2">
                    <div class="marquee-track" style="--durasi: {{ max(20, $putaran->count() * 7) }}s">
                        @foreach ([1, 2] as $salinan)
                            @foreach ($putaran as $m)
                                <div class="marquee-item" @if ($salinan === 2) aria-hidden="true" @endif>
                                    <div class="h-full bg-white rounded-2xl border border-gray-200 shadow-sm p-6 text-center">
                                        <span class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-gradient-to-br from-[#0f1f38] to-[#1e3a8a] text-amber-300 font-display font-extrabold text-xl flex items-center justify-center">{{ mb_strtoupper(mb_substr($m->nama_perusahaan, 0, 1)) }}</span>
                                        <h3 class="font-bold text-sm text-[#0f1f38] leading-snug">{{ $m->nama_perusahaan }}</h3>
                                        <span class="inline-block mt-2 text-[10px] font-bold px-2.5 py-1 rounded-full {{ $warna[$m->warna_badge] ?? 'bg-slate-100 text-slate-600' }}">{{ $m->bidang_keahlian }}</span>
                                        <p class="text-xs text-gray-500 mt-3 leading-relaxed line-clamp-3">{{ $m->deskripsi }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <div class="bg-gradient-to-br from-[#0f1f38] to-[#1e3a8a] text-white rounded-2xl p-8 text-center">
            <h3 class="text-xl font-extrabold mb-2">Perusahaan Anda Ingin Bermitra?</h3>
            <p class="text-sm text-gray-300 mb-5">Kami siap memfasilitasi rekrutmen tenaga kerja vokasi, penyaluran magang, dan PKL.</p>
            @if (!empty($pengaturan) && $pengaturan->waNomor())
                <a href="{{ $pengaturan->waUrl("Assalamu'alaikum, kami dari perusahaan ingin bermitra / merekrut lulusan melalui BKK " . ($pengaturan->nama_sekolah ?? 'sekolah') . '.') }}" target="_blank" rel="noopener" class="bg-amber-400 text-slate-900 font-bold text-xs px-6 py-3 rounded-lg inline-block"><i class="fa-brands fa-whatsapp mr-1"></i> Hubungi Hotline Hubinmas / BKK</a>
            @endif
        </div>
    </div>
@endsection
