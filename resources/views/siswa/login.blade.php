@extends('layouts.app')
@section('title', 'Portal Siswa')
@section('content')
    <div class="max-w-3xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-2">Portal Siswa</h1>
        @foreach ($errors->all() as $e) <p class="text-red-600 text-sm">{{ $e }}</p> @endforeach
        <div class="grid md:grid-cols-2 gap-4 mt-4">
        <form method="POST" action="{{ route('siswa.masuk') }}" class="space-y-3 border rounded-xl p-5">
            @csrf
            <h2 class="font-bold">Masuk</h2>
            <label class="block text-sm">NISN<input name="nisn" type="text" value="{{ old('nisn') }}" required class="mt-1 w-full border rounded-lg px-3 py-2 text-gray-900"></label>
            <label class="block text-sm">Password<input name="password" type="password" value="{{ '' }}" required class="mt-1 w-full border rounded-lg px-3 py-2 text-gray-900"></label>
            <button class="bg-amber-400 text-gray-900 font-semibold rounded-lg px-4 py-2">Masuk</button>
        </form>
        <form method="POST" action="{{ route('siswa.aktivasi') }}" class="space-y-3 border rounded-xl p-5">
            @csrf
            <h2 class="font-bold">Aktivasi akun</h2>
            <label class="block text-sm">NISN<input name="nisn" type="text" value="{{ old('nisn') }}" required class="mt-1 w-full border rounded-lg px-3 py-2 text-gray-900"></label>
            <label class="block text-sm">Tanggal lahir<input name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir') }}" required class="mt-1 w-full border rounded-lg px-3 py-2 text-gray-900"></label>
            <label class="block text-sm">Kode aktivasi<input name="kode" type="text" value="{{ old('kode') }}" required class="mt-1 w-full border rounded-lg px-3 py-2 text-gray-900"></label>
            <label class="block text-sm">Password baru (min. 8)<input name="password" type="password" value="{{ '' }}" required class="mt-1 w-full border rounded-lg px-3 py-2 text-gray-900"></label>
            <label class="block text-sm">Ulangi password<input name="password_confirmation" type="password" value="{{ '' }}" required class="mt-1 w-full border rounded-lg px-3 py-2 text-gray-900"></label>
            <button class="bg-amber-400 text-gray-900 font-semibold rounded-lg px-4 py-2">Aktifkan</button>
        </form>
        </div>
        <p class="text-sm mt-4">Lupa password? Minta admin atau wali kelas mereset akunmu, lalu aktivasi ulang dengan kode baru.</p>
    </div>
@endsection
