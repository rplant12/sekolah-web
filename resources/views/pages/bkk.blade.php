@extends('layouts.app')

@section('title', 'Bursa Kerja Khusus (BKK) - SMK INFOKOM Bogor')

@section('content')

    <!-- BANNER JUDUL BIRU TUA & BREADCRUMB -->
    <div class="bg-[#0f1f38] text-white py-12 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl font-extrabold mb-2">Bursa Kerja Khusus (BKK)</h1>
            <p class="text-xs text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a> 
                <span class="mx-2">/</span> BKK & Mitra Industri
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 py-12 space-y-16">

        <!-- PROGRAM UNGGULAN BKK -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Magang & PKL -->
            <div class="bg-white p-8 rounded-xl border border-gray-100 shadow-sm">
                <div class="w-12 h-12 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <h3 class="text-lg font-bold text-[#0f1f38] mb-2">Program Magang & PKL Industri</h3>
                <p class="text-xs text-gray-600 leading-relaxed mb-4">
                    Setiap siswa kelas XI wajib mengikuti program Praktek Kerja Lapangan (PKL) selama 6 bulan di perusahaan rekanan nasional dan multinasional untuk mempraktikkan langsung standar industri.
                </p>
                <span class="text-xs font-semibold text-blue-700">Tersalurkan ke 50+ Perusahaan Mitra &rarr;</span>
            </div>

            <!-- Alumni Jepang -->
            <div class="bg-white p-8 rounded-xl border border-gray-100 shadow-sm">
                <div class="w-12 h-12 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-plane-departure"></i>
                </div>
                <h3 class="text-lg font-bold text-[#0f1f38] mb-2">Program Karier & Magang Jepang</h3>
                <p class="text-xs text-gray-600 leading-relaxed mb-4">
                    SMK INFOKOM bekerja sama dengan lembaga penyalur resmi untuk memfasilitasi lulusan berkarier profesional dan magang bersertifikasi di Jepang, dilengkapi pelatihan bahasa & budaya.
                </p>
                <span class="text-xs font-semibold text-amber-600">Pelatihan Bahasa & Budaya Terpadu &rarr;</span>
            </div>
        </div>

        <!-- LOOP DATA MITRA BKK (DARI FILAMENT) -->
        <section id="mitra">
            <div class="mb-8">
                <span class="text-amber-600 font-bold text-xs uppercase tracking-wider block mb-1">Jejaring Dunia Usaha & Industri</span>
                <h2 class="text-2xl font-extrabold text-[#0f1f38]">Mitra Industri BKK</h2>
                <p class="text-xs text-gray-500 mt-1">Perusahaan rekanan tempat pelaksanaan PKL, rekrutmen lulusan, dan guru tamu.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($mitra as $item)
                    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-3 mb-3">
                                <h3 class="font-bold text-sm text-[#0f1f38]">{{ $item->nama_perusahaan }}</h3>

                                <!-- Badge Warna Sesuai Settingan di Filament -->
                                @php
                                    $badgeClasses = match($item->warna_badge) {
                                        'gold' => 'bg-amber-100 text-amber-800 border-amber-300',
                                        'green' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                        default => 'bg-slate-100 text-slate-800 border-slate-300', // navy/default
                                    };
                                @endphp

                                <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded border {{ $badgeClasses }} shrink-0">
                                    {{ $item->bidang_keahlian }}
                                </span>
                            </div>

                            <p class="text-xs text-gray-500 leading-relaxed mb-4">
                                {{ $item->deskripsi }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-gray-100 flex items-center gap-2 text-xs text-gray-400">
                            <i class="fa-solid fa-handshake text-slate-400"></i>
                            <span>Mitra Resmi Terverifikasi</span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-8 rounded-xl border border-dashed border-gray-300 text-center text-gray-500 text-xs">
                        Belum ada mitra industri yang diinputkan dari panel admin.
                    </div>
                @endforelse
            </div>
        </section>

    </div>

@endsection