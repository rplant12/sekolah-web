@extends('layouts.app')

@section('title', 'PPDB Online - SMK INFOKOM Bogor')

@section('content')
    <!-- BANNER JUDUL BIRU TUA & BREADCRUMB -->
    <div class="bg-[#0f1f38] text-white py-12 px-4 border-b border-slate-800">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-3xl font-extrabold mb-2">PPDB Online Tahun Ajaran 2026/2027</h1>
            <p class="text-xs text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a> 
                <span class="mx-2">/</span> PPDB Online
            </p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 py-12 space-y-12">
        <!-- PENGANTAR PENDAFTARAN -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-gray-100 shadow-sm">
            <span class="text-amber-600 font-bold text-xs uppercase tracking-widest block mb-2">Formulir Pendaftaran</span>
            <h2 class="text-xl sm:text-2xl font-black text-[#0f1f38] mb-4">Penerimaan Peserta Didik Baru</h2>
            <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-6">
                Silakan lengkapi data awal calon siswa di bawah ini. Panitia PPDB SMK INFOKOM Bogor akan segera menghubungi Anda untuk tahap verifikasi berkas dan tes peminatan.
            </p>

            <!-- FORMULIR PENDAFTARAN AWAL -->
            <form action="#" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap Siswa</label>
                        <input type="text" placeholder="Masukkan nama lengkap" class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300 focus:outline-none focus:border-[#0f1f38]" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp Aktif</label>
                        <input type="tel" placeholder="Contoh: 081234567890" class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300 focus:outline-none focus:border-[#0f1f38]" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Asal Sekolah (SMP/MTs)</label>
                        <input type="text" placeholder="Contoh: SMPN 1 Bogor" class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300 focus:outline-none focus:border-[#0f1f38]" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Pilihan Program Keahlian</label>
                        <select class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300 focus:outline-none focus:border-[#0f1f38] bg-white" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <option value="RPL">Rekayasa Perangkat Lunak (RPL)</option>
                            <option value="TJKT">Teknik Jaringan Komputer & Telekomunikasi (TJKT)</option>
                            <option value="DKV">Desain Komunikasi Visual (DKV)</option>
                            <option value="PSPT">Broadcasting & Perfilman (PSPT)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Domisili</label>
                    <textarea rows="3" placeholder="Masukkan alamat tempat tinggal saat ini" class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300 focus:outline-none focus:border-[#0f1f38]" required></textarea>
                </div>

                <div class="pt-2">
                    <button type="button" class="w-full sm:w-auto bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold text-xs uppercase tracking-wider px-8 py-3 rounded-lg shadow transition">
                        Kirim Formulir Pendaftaran &rarr;
                    </button>
                </div>
            </form>
        </div>

        <!-- BANTUAN KONTAK PPDB -->
        <div class="bg-slate-100 rounded-xl p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h3 class="font-bold text-sm text-[#0f1f38]">Butuh bantuan pendaftaran?</h3>
                <p class="text-xs text-gray-500">Hubungi panitia PPDB langsung melalui WhatsApp center.</p>
            </div>
            <a href="https://wa.me/6281200000000" target="_blank" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-lg shadow transition">
                <i class="fa-brands fa-whatsapp text-sm"></i> Chat Panitia PPDB
            </a>
        </div>
    </div>
@endsection