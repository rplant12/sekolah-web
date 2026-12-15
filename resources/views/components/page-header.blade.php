@props(['title', 'subtitle' => null, 'crumbs' => []])
<div class="bg-gradient-to-br from-[#0f1f38] via-[#13294b] to-[#1e3a8a] text-white py-12 px-4">
    <div class="max-w-7xl mx-auto">
        <p class="text-xs text-gray-300 mb-2">
            <a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a>
            @foreach ($crumbs as $c)
                <span class="mx-1">/</span> {{ $c }}
            @endforeach
        </p>
        <h1 class="text-2xl sm:text-3xl font-extrabold">{{ $title }}</h1>
        @if ($subtitle)
            <p class="text-sm text-gray-300 mt-2 max-w-2xl">{{ $subtitle }}</p>
        @endif
        @isset($actions)
            <div class="mt-5 flex flex-wrap gap-3">{{ $actions }}</div>
        @endisset
    </div>
</div>
