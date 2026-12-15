@extends('layouts.app')
@section('title', 'Jadwal Pelajaran - ' . ($pengaturan->nama_sekolah ?? 'SMK INFOKOM Bogor'))

@section('content')
    <x-page-header title="Jadwal Pelajaran & Mengajar Guru" subtitle="Pantau jadwal jam pelajaran per kelas dan jadwal mengajar guru." :crumbs="['Akademik', 'Jadwal']" />

    <div class="max-w-7xl mx-auto px-4 py-10 space-y-6">
        <form method="GET" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Hari</label>
                <select name="hari" class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300 bg-white">
                    <option value="">Semua Hari</option>
                    @foreach ($hariList as $h)<option value="{{ $h }}" @selected(request('hari') === $h)>{{ $h }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kelas</label>
                <select name="kelas" class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300 bg-white">
                    <option value="">Semua Kelas</option>
                    @foreach ($kelasList as $k)<option value="{{ $k }}" @selected(request('kelas') === $k)>{{ $k }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jurusan</label>
                <select name="jurusan" class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300 bg-white">
                    <option value="">Semua Jurusan</option>
                    @foreach ($jurusanList as $j)<option value="{{ $j }}" @selected(request('jurusan') === $j)>{{ $j }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Cari Nama Guru</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik nama guru..." class="w-full text-xs px-3 py-2.5 rounded-lg border border-gray-300">
            </div>
            <div class="flex gap-2">
                <button class="bg-[#0f1f38] hover:bg-slate-800 text-white text-xs font-bold px-5 py-2.5 rounded-lg">Filter</button>
                <a href="{{ route('jadwal') }}" class="border border-gray-300 text-xs font-bold px-4 py-2.5 rounded-lg hover:bg-gray-50">Reset</a>
            </div>
        </form>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-[#0f1f38] text-white">
                    <tr>
                        <th class="px-4 py-3">Hari</th><th class="px-4 py-3">Jam</th><th class="px-4 py-3">Mata Pelajaran</th>
                        <th class="px-4 py-3">Guru Pengampu</th><th class="px-4 py-3">Kelas / Jurusan</th><th class="px-4 py-3">Ruangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($jadwal as $j)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3"><span class="bg-amber-100 text-amber-700 font-bold px-3 py-1 rounded-full">{{ $j->hari }}</span></td>
                            <td class="px-4 py-3 font-semibold whitespace-nowrap">{{ \Illuminate\Support\Str::of($j->jam_mulai)->substr(0, 5) }} - {{ \Illuminate\Support\Str::of($j->jam_selesai)->substr(0, 5) }}</td>
                            <td class="px-4 py-3 font-bold text-[#0f1f38]">{{ $j->mata_pelajaran }}</td>
                            <td class="px-4 py-3">{{ $j->guru }}</td>
                            <td class="px-4 py-3">{{ $j->kelas }} @if ($j->jurusan)<span class="text-gray-400">({{ $j->jurusan }})</span>@endif</td>
                            <td class="px-4 py-3 text-gray-500">{{ $j->ruangan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-gray-400">Jadwal tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
