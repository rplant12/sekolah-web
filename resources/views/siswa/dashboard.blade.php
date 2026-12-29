@extends('layouts.app')
@section('title', 'Dashboard Siswa')
@section('content')
@php
    $hadir = $siswa->kehadiran()->latest('tanggal')->get();
    $poin = $siswa->poin()->latest('tanggal')->get();
    $total = max(0, $poin->where('jenis', 'pelanggaran')->sum('poin') - $poin->where('jenis', 'pengurangan')->sum('poin'));
    $izin = $siswa->perizinan()->latest('tanggal_mulai')->get();
    $telat = $siswa->keterlambatan()->latest('tanggal')->get();
    $bagian = [
        'Riwayat absensi' => $hadir->map(fn ($r) => "$r->tanggal: $r->status $r->keterangan"),
        'Poin pelanggaran dan prestasi' => $poin->map(fn ($r) => "$r->tanggal: $r->jenis $r->poin, $r->keterangan"),
        'Perizinan' => $izin->map(fn ($r) => "$r->tanggal_mulai s/d $r->tanggal_selesai: $r->jenis ($r->status) $r->keterangan"),
        'Keterlambatan (' . $telat->count() . ' kali)' => $telat->map(fn ($r) => "$r->tanggal: $r->menit menit $r->keterangan"),
    ];
@endphp
<div class="max-w-4xl mx-auto px-4 py-8 space-y-4">
    <div class="border rounded-xl p-5">
        <h1 class="text-xl font-bold">{{ $siswa->nama_lengkap }}</h1>
        <p class="text-sm">NISN {{ $siswa->nisn }} | {{ $siswa->kelas }} | {{ $siswa->jurusan->nama_jurusan }}</p>
        <p class="text-sm mt-2">@foreach (['hadir', 'sakit', 'izin', 'alfa'] as $s) {{ ucfirst($s) }}: <b>{{ $hadir->where('status', $s)->count() }}</b> &nbsp; @endforeach Total poin pelanggaran: <b>{{ $total }}</b></p>
        <form method="POST" action="{{ route('siswa.keluar') }}" class="mt-3">@csrf <button class="text-sm underline">Keluar</button></form>
    </div>
    @foreach ($bagian as $judul => $baris)
        <details class="border rounded-xl p-4" open>
            <summary class="font-semibold cursor-pointer">{{ $judul }}</summary>
            <ul class="text-sm mt-2 space-y-1">@forelse ($baris as $b) <li>{{ $b }}</li> @empty <li>Belum ada data.</li> @endforelse</ul>
        </details>
    @endforeach
</div>
@endsection
