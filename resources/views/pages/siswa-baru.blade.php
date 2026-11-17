@extends('layouts.app')

@section('title', 'Informasi Siswa Baru - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')

    <div class="bg-[#0f1f38] text-white py-12 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl font-extrabold mb-2">Informasi Siswa Baru</h1>
            <p class="text-xs text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a> 
                <span class="mx-2">/</span> Siswa Baru
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12 space-y-16">

        <!-- 1. SELAMAT DATANG -->
        <section class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm text-center max-w-4xl mx-auto">
            <span class="text-amber-600 font-bold text-xs uppercase tracking-widest block mb-2">Selamat Datang Calon Infokomers</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#0f1f38] mb-4">Wujudkan Karier Impianmu Bersama Kami</h2>
            <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-6">
                Selamat datang calon peserta didik baru di SMK INFOKOM Bogor. Temukan keahlian potensialmu melalui program pembelajaran vokasi berbasis praktik nyata dan standar industri.
            </p>
            <a href="{{ route('ppdb') }}" class="inline-block bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-lg shadow transition">
                Daftar Online Sekarang &rarr;
            </a>
        </section>

        <!-- 2. PILIHAN KEAHLIAN (DISAMAKAN DENGAN BERANDA & LOGO BESAR) -->
        <section id="pilihan-keahlian">
            <div class="mb-8">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-wider block mb-1">Kurikulum Kejuruan</span>
                <h2 class="text-2xl font-black text-[#0f1f38]">Pilihan Program Keahlian</h2>
                <p class="text-xs text-gray-500 mt-1">4 Program keahlian unggulan berstandar industri siap kerja.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse ($jurusanList as $item)
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition duration-200 flex flex-col justify-between">
                        <div>
                            <!-- Area Showcase Logo Besar & Jelas -->
                            <div class="h-36 w-full rounded-xl bg-gradient-to-b from-slate-50 to-slate-100 flex items-center justify-center p-4 mb-4 border border-slate-200/80">
                                @if ($item->logo)
                                    <img src="{{ asset('storage/' . $item->logo) }}" 
                                         onerror="this.onerror=null;this.src='{{ asset('img/default/placeholder.png') }}';"
                                         alt="{{ $item->singkatan }}" 
                                         class="max-h-24 max-w-[85%] object-contain drop-shadow-sm hover:scale-105 transition duration-200">
                                @else
                                    <span class="font-black text-[#0f1f38] text-2xl tracking-wider">{{ $item->singkatan }}</span>
                                @endif
                            </div>

                            <span class="inline-block px-2.5 py-0.5 rounded bg-amber-50 text-amber-700 font-bold text-[11px] mb-2">
                                {{ $item->singkatan }}
                            </span>
                            <h3 class="font-bold text-sm text-[#0f1f38] mb-2 leading-snug">{{ $item->nama_jurusan }}</h3>
                            <p class="text-xs text-gray-500 leading-relaxed">
                                {{ $item->deskripsi }}
                            </p>
                        </div>

                        <div class="pt-4 mt-4 border-t border-gray-50">
                            <a href="{{ route('akademik') }}#jurusan" class="text-xs font-semibold text-[#0f1f38] hover:text-amber-600 flex items-center justify-between">
                                <span>Lihat Kurikulum</span>
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-8 rounded-xl border border-dashed border-gray-200 text-center text-xs text-gray-400">
                        Belum ada program keahlian yang terdaftar.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- 3. PERSYARATAN & JADWAL PPDB -->
        <section id="persyaratan">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Persyaratan Dokumen -->
                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
                    <h3 class="font-bold text-lg text-[#0f1f38] mb-4">Persyaratan Pendaftaran</h3>
                    <ul class="space-y-3 text-xs text-gray-600">
                        <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-500 mt-0.5"></i> Mengisi formulir pendaftaran online/offline.</li>
                        <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-500 mt-0.5"></i> Fotokopi Ijazah / Surat Keterangan Lulus (SKL) SMP/MTs (2 lembar).</li>
                        <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-500 mt-0.5"></i> Fotokopi Kartu Keluarga (KK) & Akta Kelahiran (2 lembar).</li>
                        <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-500 mt-0.5"></i> Pas foto 3x4 latar belakang merah (3 lembar).</li>
                        <li class="flex items-start gap-2"><i class="fa-solid fa-check text-emerald-500 mt-0.5"></i> Surat Keterangan Sehat & Bebas Buta Warna (khusus DKV & PSPT).</li>
                    </ul>
                </div>

                <!-- Jadwal PPDB -->
                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
                    <h3 class="font-bold text-lg text-[#0f1f38] mb-4">Jadwal Gelombang Pendaftaran</h3>
                    <div class="space-y-4 text-xs">
                        <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200">
                            <strong class="text-amber-900 block font-semibold mb-0.5">Gelombang 1 (Early Bird)</strong>
                            <p class="text-amber-800">November - Februari 2026 (Potongan Formulir & Biaya Sarana)</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200">
                            <strong class="text-blue-900 block font-semibold mb-0.5">Gelombang 2</strong>
                            <p class="text-blue-800">Maret - Mei 2026</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                            <strong class="text-slate-900 block font-semibold mb-0.5">Gelombang 3</strong>
                            <p class="text-slate-800">Juni - Juli 2026 (Selama Kuota Masih Ada)</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. TAHAPAN PENDAFTARAN -->
        <section id="tahapan">
            <div class="mb-8 text-center">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-wider block mb-1">Alur Proses</span>
                <h2 class="text-2xl font-black text-[#0f1f38]">4 Tahapan Pendaftaran</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-center">
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="w-10 h-10 mx-auto rounded-full bg-[#0f1f38] text-white font-bold flex items-center justify-center mb-3">1</div>
                    <h4 class="font-bold text-sm text-[#0f1f38] mb-1">Daftar Online</h4>
                    <p class="text-xs text-gray-500">Isi biodata melalui menu PPDB Online di web ini.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="w-10 h-10 mx-auto rounded-full bg-[#0f1f38] text-white font-bold flex items-center justify-center mb-3">2</div>
                    <h4 class="font-bold text-sm text-[#0f1f38] mb-1">Verifikasi Berkas</h4>
                    <p class="text-xs text-gray-500">Kirim atau bawa dokumen persyaratan ke sekretariat PPDB.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="w-10 h-10 mx-auto rounded-full bg-[#0f1f38] text-white font-bold flex items-center justify-center mb-3">3</div>
                    <h4 class="font-bold text-sm text-[#0f1f38] mb-1">Tes Minat & Bakat</h4>
                    <p class="text-xs text-gray-500">Wawancara penjurusan dan tes kesehatan dasar.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="w-10 h-10 mx-auto rounded-full bg-amber-400 text-slate-900 font-bold flex items-center justify-center mb-3">4</div>
                    <h4 class="font-bold text-sm text-[#0f1f38] mb-1">Daftar Ulang</h4>
                    <p class="text-xs text-gray-500">Penyelesaian administrasi dan pengukuran seragam.</p>
                </div>
            </div>
        </section>

    </div>

@endsection