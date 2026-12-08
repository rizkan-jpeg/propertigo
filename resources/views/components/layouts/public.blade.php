@props(['title' => null, 'description' => null])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · ' : '' }}PropertiGo — cari rumah & jadwalkan survei</title>
    <meta name="description" content="{{ $description ?? 'PropertiGo: cari rumah, apartemen, ruko, dan tanah, simpan favorit, lalu jadwalkan survei dengan agen. Proyek portofolio dengan data contoh.' }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="{{ config('kit.fonts') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-paper text-ink">
<p class="bg-ink px-4 py-1.5 text-center text-[11px] font-medium text-white/80">{{ config('kit.demo_notice') }}</p>
<header class="border-b border-line bg-paper/90 backdrop-blur">
    <div class="mx-auto flex max-w-[1240px] items-center justify-between px-6 py-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="grid size-9 place-items-center rounded-xl bg-ink text-white"><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-5h4v5" stroke="#d9653b"/></svg></span>
            <span class="text-xl font-extrabold tracking-tight">Properti<span class="text-accent">Go</span></span>
        </a>
        <nav class="flex items-center gap-1 text-sm sm:gap-4">
            <a href="{{ route('listings.index', ['purpose' => 'sale']) }}" class="hidden px-2 py-1 font-medium text-muted hover:text-ink sm:inline">Dijual</a>
            <a href="{{ route('listings.index', ['purpose' => 'rent']) }}" class="hidden px-2 py-1 font-medium text-muted hover:text-ink sm:inline">Disewa</a>
            <a href="{{ route('home') }}#kpr" class="hidden px-2 py-1 font-medium text-muted hover:text-ink lg:inline">Simulasi KPR</a>
            @auth
                <a href="{{ route(auth()->user()->homeRoute()) }}" class="btn btn-primary btn-sm px-4">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-2 py-1 font-medium text-muted hover:text-ink">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm px-4">Daftar</a>
            @endauth
        </nav>
    </div>
</header>
@if (session('ok') || session('error'))<div class="mx-auto max-w-[1240px] px-6 pt-6 [&>div]:mb-0"><x-flash /></div>@endif
{{ $slot }}
<footer class="mt-20 bg-ink text-white/60">
    <div class="mx-auto grid max-w-[1240px] gap-6 px-6 py-10 text-sm sm:grid-cols-[1.5fr_1fr_1fr]">
        <div><p class="text-lg font-extrabold text-white">Properti<span class="text-accent">Go</span></p><p class="mt-2 max-w-sm">Proyek portofolio Laravel oleh Rizkan Aziz. Listing, harga, dan agen adalah data contoh.</p></div>
        <div><p class="font-semibold text-white">Jelajahi</p><a class="mt-2 block hover:text-white" href="{{ route('listings.index', ['type' => 'rumah']) }}">Rumah</a><a class="block hover:text-white" href="{{ route('listings.index', ['type' => 'apartemen']) }}">Apartemen</a><a class="block hover:text-white" href="{{ route('listings.index', ['type' => 'ruko']) }}">Ruko</a></div>
        <div><p class="font-semibold text-white">Kredit</p><p class="mt-2">Foto properti: Unsplash. Simulasi KPR bersifat perkiraan.</p></div>
    </div>
</footer>
</body>
</html>
