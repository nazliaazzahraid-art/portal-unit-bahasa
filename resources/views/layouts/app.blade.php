<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Unit Bahasa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
@php
    $navItems = [
        ['label' => 'Beranda', 'footer_label' => 'Beranda', 'url' => route('home'), 'key' => 'beranda'],
        ['label' => 'Jadwal Tes', 'footer_label' => 'Jadwal Tes Bahasa', 'url' => route('jadwal-tes'), 'key' => 'jadwal-tes'],
        ['label' => 'Berita & Pengumuman', 'footer_label' => 'Berita & Pengumuman', 'url' => route('posts.index'), 'key' => 'berita'],
        ['label' => 'Program', 'footer_label' => 'Program Bahasa', 'url' => route('program'), 'key' => 'program'],
        ['label' => 'Fasilitas', 'footer_label' => 'Fasilitas Laboratorium', 'url' => route('fasilitas'), 'key' => 'fasilitas'],
    ];
    $activeNav = trim($__env->yieldContent('activeNav'));
@endphp
<div class="min-h-screen flex flex-col" x-data="{ menuOpen: false }" @keydown.escape.window="menuOpen = false" @resize.window="if (window.innerWidth >= 1024) menuOpen = false">
    <header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile md:px-page-margin h-16 md:h-20 flex items-center justify-between gap-gutter-sm md:gap-gutter-lg">
            <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded-ui">
                <div class="w-9 h-9 md:w-10 md:h-10 rounded-ui bg-light-primary flex items-center justify-center text-accent shrink-0">
                    <span class="material-symbols-outlined text-title-lg md:text-headline-md" aria-hidden="true">translate</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline text-title-md text-light-primary leading-tight">UPT Bahasa</span>
                    <span class="font-label text-label-sm text-light-on-surface-variant md:hidden">Univ. Nusantara</span>
                    <span class="hidden md:inline font-label text-label-sm text-light-on-surface-variant">Universitas Nusantara</span>
                </div>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg">
                @foreach ($navItems as $item)
                    <a href="{{ $item['url'] }}"
                       @class([
                           'font-label text-label-lg border-b-2 py-1 transition-colors duration-150',
                           'text-light-primary border-accent' => $activeNav === $item['key'],
                           'text-light-on-surface-variant border-transparent hover:text-light-primary' => $activeNav !== $item['key'],
                       ])
                       @if ($activeNav === $item['key']) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
            </nav>

            <div class="hidden lg:flex items-center gap-gutter-sm">
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-[40px] rounded-ui border border-light-outline-variant bg-light-surface text-light-primary font-label text-label-lg transition-colors duration-150 hover:bg-light-surface-container">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">admin_panel_settings</span>
                    <span>Login Admin</span>
                </a>
            </div>

            <button type="button"
                    @click="menuOpen = !menuOpen"
                    :aria-expanded="menuOpen.toString()"
                    aria-controls="mobile-menu"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-ui border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container">
                <span x-show="!menuOpen" class="material-symbols-outlined text-headline-sm" aria-hidden="true">menu</span>
                <span x-show="menuOpen" x-cloak class="material-symbols-outlined text-headline-sm" aria-hidden="true">close</span>
            </button>
        </div>

        <nav id="mobile-menu"
             x-show="menuOpen"
             x-cloak
             x-transition.opacity.duration.150ms
             aria-label="Menu Mobile"
             class="lg:hidden border-t border-light-outline-variant bg-light-surface px-page-margin-mobile py-gutter-md flex flex-col gap-gutter-xs">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                   @click="menuOpen = false"
                   @class([
                       'px-gutter-sm py-gutter-sm rounded-ui font-label text-label-lg',
                       'bg-light-surface-container text-light-primary' => $activeNav === $item['key'],
                       'text-light-on-surface-variant' => $activeNav !== $item['key'],
                   ])
                   @if ($activeNav === $item['key']) aria-current="page" @endif>{{ $item['label'] }}</a>
            @endforeach
            <a href="{{ route('login') }}" @click="menuOpen = false" class="mt-gutter-xs inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-[44px] rounded-ui border border-light-outline-variant text-light-primary font-label text-label-lg">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                <span>Login Admin</span>
            </a>
        </nav>
    </header>

    <main class="flex-1 flex flex-col">
        @yield('content')
    </main>

    <footer class="bg-light-primary text-light-on-primary pt-section-sm pb-gutter-xl">
        <div class="hidden md:block">
            <div class="max-w-7xl mx-auto px-page-margin grid grid-cols-12 gap-gutter-xl pb-gutter-xl border-b border-light-primary-container">
                <div class="col-span-5 flex flex-col gap-gutter-sm">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-accent" aria-hidden="true">translate</span>
                        <span class="font-headline text-title-lg text-light-on-primary">UPT Bahasa Universitas Nusantara</span>
                    </div>
                    <p class="font-body text-body-md text-light-surface-container-highest max-w-sm">
                        Gedung Rektorat Sayap Timur Lt. 3, Jl. Pendidikan Raya No. 12, Kampus Terpadu.
                    </p>
                </div>

                <div class="col-span-3 flex flex-col gap-gutter-sm">
                    <h2 class="font-label text-label-md text-accent uppercase tracking-wider">Navigasi</h2>
                    <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-surface-container-highest">
                        @foreach ($navItems as $item)
                            @if ($item['key'] !== 'beranda')
                                <li><a href="{{ $item['url'] }}" class="hover:text-light-on-primary">{{ $item['footer_label'] }}</a></li>
                            @endif
                        @endforeach
                    </ul>
                </div>

                <div class="col-span-4 flex flex-col gap-gutter-sm">
                    <h2 class="font-label text-label-md text-accent uppercase tracking-wider">Layanan &amp; Kontak</h2>
                    <p class="font-body text-body-md text-light-surface-container-highest">Senin – Jumat: 08.00 – 16.00 WIB</p>
                    <p class="font-body text-body-md text-light-surface-container-highest">uptbahasa@nusantara.ac.id • (021) 555-0194</p>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-accent hover:underline mt-gutter-xs">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">lock</span>
                        <span>Portal Login Admin</span>
                    </a>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-page-margin pt-gutter-lg flex items-center justify-between font-label text-label-md text-light-surface-container-highest">
                <span>© 2027 UPT Bahasa Universitas Nusantara. Hak cipta dilindungi.</span>
                <span>Portal Resmi Unit Bahasa</span>
            </div>
        </div>

        <div class="md:hidden px-page-margin-mobile flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-accent" aria-hidden="true">translate</span>
                <span class="font-headline text-title-md text-light-on-primary">UPT Bahasa Universitas Nusantara</span>
            </div>
            <p class="font-body text-body-md text-light-surface-container-highest">
                Gedung Rektorat Sayap Timur Lt. 3 • Senin–Jumat 08.00–16.00 WIB
            </p>
            <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-accent">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">lock</span>
                <span>Portal Login Admin</span>
            </a>
            <span class="pt-gutter-sm border-t border-light-primary-container font-label text-label-sm text-light-surface-container-highest">
                © 2027 UPT Bahasa Universitas Nusantara
            </span>
        </div>
    </footer>
</div>
</body>
</html>
