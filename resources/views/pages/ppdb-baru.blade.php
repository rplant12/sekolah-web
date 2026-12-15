@extends('layouts.app')
@section('title', 'PPDB Online - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')
    <x-page-header :title="'PPDB Online ' . ($gelombang->tahun_ajaran ?? ($pengaturan->tahun_ppdb ?? ''))" subtitle="Daftar online, pantau status, dan cetak bukti pendaftaran." :crumbs="['PPDB']">
        <x-slot:actions>
            <a href="{{ route('ppdb.cek') }}" class="border border-white/40 hover:border-white text-white font-semibold text-xs px-5 py-2.5 rounded-lg">Cek Status Pendaftaran</a>
            @if (!empty($pengaturan->brosur_ppdb))
                <a href="{{ asset('storage/' . $pengaturan->brosur_ppdb) }}" download class="bg-amber-400 text-slate-900 font-bold text-xs px-5 py-2.5 rounded-lg">Unduh Brosur</a>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="max-w-5xl mx-auto px-4 py-10 grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kolom Kiri: Formulir -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            @if ($gelombang)
                <p class="text-xs bg-emerald-50 text-emerald-700 inline-block font-bold px-3 py-1 rounded-full mb-3">
                    {{ $gelombang->nama }} dibuka s/d {{ $gelombang->tanggal_selesai->translatedFormat('d F Y') }}
                </p>
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-4 text-xs">
                        <ul class="list-disc pl-4">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('ppdb.store') }}" class="space-y-4">
                    @csrf
                    @php($in = 'w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300 bg-white')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold mb-1">Nama Lengkap</label>
                            <input name="nama" value="{{ old('nama') }}" required class="{{ $in }}">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">NISN (10 digit, opsional)</label>
                            <input name="nisn" value="{{ old('nisn') }}" maxlength="10" class="{{ $in }}">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Jenis Kelamin</label>
                            <select name="jenis_kelamin" required class="{{ $in }}">
                                <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Tempat Lahir</label>
                            <input name="tempat_lahir" value="{{ old('tempat_lahir') }}" required class="{{ $in }}">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required class="{{ $in }}">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Asal Sekolah (SMP/MTs)</label>
                            <input name="asal_sekolah" value="{{ old('asal_sekolah') }}" required class="{{ $in }}">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Pilihan Program Keahlian</label>
                            <select name="pilihan_jurusan" required class="{{ $in }}">
                                <option value="">-- Pilih --</option>
                                @foreach ($jurusanList as $j)
                                    <option value="{{ $j->singkatan }}" @selected(old('pilihan_jurusan') === $j->singkatan)>
                                        {{ $j->nama_jurusan }} ({{ $j->singkatan }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">No. WhatsApp Aktif</label>
                            <input name="no_wa" value="{{ old('no_wa') }}" required class="{{ $in }}">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1">Email (opsional)</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="{{ $in }}">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold mb-1">Nama Orang Tua / Wali</label>
                            <input name="nama_ortu" value="{{ old('nama_ortu') }}" required class="{{ $in }}">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold mb-1">Alamat Lengkap</label>
                            <textarea name="alamat" rows="3" required class="{{ $in }}">{{ old('alamat') }}</textarea>
                        </div>
                    </div>
                    <button class="bg-[#0f1f38] hover:bg-slate-800 text-white text-xs font-bold uppercase tracking-wider px-6 py-3 rounded-lg">
                        Kirim Pendaftaran
                    </button>
                </form>
            @else
                <div class="text-center py-10">
                    <p class="font-bold text-[#0f1f38]">Pendaftaran sedang ditutup.</p>
                    <p class="text-xs text-gray-500 mt-1">Pantau jadwal gelombang di samping atau hubungi panitia.</p>
                </div>
            @endif
        </div>

        <!-- Kolom Kanan: Jadwal & WA -->
        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                <h3 class="font-bold text-[#0f1f38] mb-3 text-sm">Jadwal Gelombang</h3>
                <ul class="space-y-2 text-xs">
                    @forelse ($semuaGelombang as $g)
                        <li class="bg-slate-50 rounded-lg p-3">
                            <b>{{ $g->nama }}</b> <span class="text-gray-400">({{ $g->tahun_ajaran }})</span><br>
                            {{ $g->tanggal_mulai->translatedFormat('d M Y') }} &ndash; {{ $g->tanggal_selesai->translatedFormat('d M Y') }}
                            @if ($g->kuota) 
                                <br><span class="text-gray-500">Kuota {{ $g->kuota }}</span>
                            @endif
                        </li>
                    @empty
                        <li class="text-gray-400">Belum ada jadwal.</li>
                    @endforelse
                </ul>
            </div>

            <a href="https://wa.me/qr/ENF4YRSRIHI4G1?text={{ urlencode("Assalamu'alaikum, saya ingin bertanya tentang PPDB SMK INFOKOM Bogor.") }}" 
                target="_blank" 
                rel="noopener" 
                class="block text-center bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 rounded-xl transition text-xs shadow-sm">
                <i class="fa-brands fa-whatsapp mr-1 text-sm"></i> Hubungi WhatsApp PPDB
            </a>
        </div>
    </div>
@endsection