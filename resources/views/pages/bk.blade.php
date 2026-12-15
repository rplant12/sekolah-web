@extends('layouts.app')
@section('title', 'Bimbingan dan Konseling - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')
    <x-page-header title="Bimbingan dan Konseling (BK)" subtitle="Sahabat siswa dalam meraih prestasi, kesehatan mental yang tangguh, serta kesiapan karir. Layanan bersifat terbuka, ramah, dan terjamin kerahasiaannya." :crumbs="['Layanan Siswa', 'BK']">
        <x-slot:actions>
            <a href="{{ route('bk.konsultasi') }}" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold text-xs px-5 py-2.5 rounded-lg">Ajukan Konsultasi Online</a>
            <a href="#layanan" class="border border-white/40 hover:border-white text-white font-semibold text-xs px-5 py-2.5 rounded-lg">Lihat Layanan BK</a>
        </x-slot:actions>
    </x-page-header>

    <div class="max-w-7xl mx-auto px-4 py-10 space-y-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="text-lg font-black text-[#0f1f38] mb-3">Tentang Layanan BK</h2>
                <p class="text-sm text-gray-600 leading-relaxed mb-3">Layanan Bimbingan dan Konseling berlandaskan asas keterbukaan dan kerahasiaan penuh. Setiap siswa berhak didengarkan, didukung, dan diarahkan tanpa penghakiman.</p>
                <p class="text-sm text-gray-600 leading-relaxed mb-5">Kami hadir tidak hanya saat siswa menghadapi kendala, tetapi juga aktif memfasilitasi pengembangan minat, bakat vokasi, dan kesiapan karir.</p>
                <a href="{{ route('bk.konsultasi') }}" class="bg-[#0f1f38] text-white text-xs font-bold px-5 py-2.5 rounded-lg inline-block">Mulai Konsultasi Rahasia &rarr;</a>
            </div>
            <div class="bg-white rounded-2xl border-l-4 border-amber-400 shadow-sm p-6">
                <h3 class="font-bold text-[#0f1f38] mb-4">Konselor Profesional Sekolah</h3>
                <ul class="space-y-4">
                    @forelse ($konselor as $k)
                        <li class="flex items-center gap-3">
                            @if ($k->foto)
                                <img src="{{ asset('storage/' . $k->foto) }}" class="w-11 h-11 rounded-full object-cover ring-2 ring-amber-300" alt="">
                            @else
                                <span class="w-11 h-11 rounded-full bg-slate-100 text-[#1e3a8a] font-bold flex items-center justify-center ring-2 ring-amber-300">{{ mb_substr($k->nama, 0, 1) }}</span>
                            @endif
                            <div><p class="font-bold text-sm text-[#0f1f38]">{{ $k->nama }}</p><p class="text-xs text-gray-500">{{ $k->jabatan }}</p></div>
                        </li>
                    @empty
                        <li class="text-xs text-gray-400">Data konselor belum diisi.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <section id="layanan">
            <h2 class="text-xl font-black text-[#0f1f38] mb-1">Bidang Layanan Unggulan BK</h2>
            <p class="text-xs text-gray-500 mb-5">Layanan komprehensif yang dapat diakses oleh seluruh siswa dan orang tua murid.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($layanan as $l)
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                        <span class="bg-emerald-50 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-full">{{ $l->kategori }}</span>
                        <h3 class="font-bold text-[#0f1f38] mt-3 mb-1">{{ $l->judul }}</h3>
                        <p class="text-xs text-gray-500">{{ $l->deskripsi }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-[#0f1f38] mb-2">Jadwal Pelayanan Konseling</h3>
                <p class="text-xs text-gray-500 mb-3">Siswa dapat menemui guru BK di ruang konseling pada waktu berikut:</p>
                <div class="overflow-x-auto"><table class="w-full text-xs">
                    <thead class="bg-[#0f1f38] text-white"><tr><th class="text-left px-3 py-2">Hari</th><th class="text-left px-3 py-2">Jam</th><th class="text-left px-3 py-2">Tempat</th></tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr><td class="px-3 py-2">Senin - Kamis</td><td class="px-3 py-2">07.30 - 15.30 WIB</td><td class="px-3 py-2">Ruang Konseling</td></tr>
                        <tr><td class="px-3 py-2">Jumat</td><td class="px-3 py-2">07.30 - 11.30 &amp; 13.00 - 15.00 WIB</td><td class="px-3 py-2">Ruang Konseling</td></tr>
                        <tr><td class="px-3 py-2">Sabtu / Darurat</td><td class="px-3 py-2">Via formulir online</td><td class="px-3 py-2">Sistem konsultasi</td></tr>
                    </tbody>
                </table></div>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h3 class="font-bold text-[#0f1f38] mb-3">Tanya Jawab Bimbingan Konseling</h3>
                <div class="space-y-4 text-xs">
                    <div><p class="font-bold">Apakah cerita saya aman dan tidak disebarluaskan?</p><p class="text-gray-500">Sangat aman. Guru BK terikat kode etik kerahasiaan konseling.</p></div>
                    <div><p class="font-bold">Apakah BK hanya untuk siswa yang melanggar aturan?</p><p class="text-gray-500">Tidak. BK adalah tempat mengembangkan potensi, merencanakan karir, hingga konsultasi cara belajar efektif.</p></div>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-[#0f1f38] to-[#1e3a8a] text-white rounded-2xl p-8 text-center">
            <h3 class="text-xl font-extrabold mb-2">Punya Masalah Belajar, Karir, atau Pribadi?</h3>
            <p class="text-sm text-gray-300 mb-5">Ceritakan kepada Guru BK melalui formulir online rahasia. Kamu juga bisa memilih mode anonim.</p>
            <a href="{{ route('bk.konsultasi') }}" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold text-xs px-6 py-3 rounded-lg inline-block">Ajukan Konsultasi Sekarang &rarr;</a>
        </div>
    </div>
@endsection
