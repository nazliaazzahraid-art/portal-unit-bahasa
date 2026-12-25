<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin ? Portal Unit Bahasa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface-container-low text-light-on-surface font-body antialiased">
@php
    $nav = [
        ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'key' => 'dashboard'],
        ['label' => 'Kelola Jadwal Tes', 'icon' => 'calendar_month', 'route' => 'admin.jadwal-tes.index', 'key' => 'jadwal-tes'],
        ['label' => 'Berita & Pengumuman', 'icon' => 'newspaper', 'route' => 'admin.berita.index', 'key' => 'berita'],
        ['label' => 'Program Studi', 'icon' => 'school', 'route' => 'admin.program-studi.index', 'key' => 'program-studi'],
        ['label' => 'Fasilitas', 'icon' => 'apartment', 'route' => 'admin.fasilitas.index', 'key' => 'fasilitas'],
        ['label' => 'Profil', 'icon' => 'account_circle', 'route' => 'admin.profil.edit', 'key' => 'profil'],
    ];
    $active = trim($__env->yieldContent('activeAdmin'));
@endphp
<div class="min-h-screen flex" x-data="{ menuOpen: false, confirmDelete: { open: false, action: '', name: '' } }" @keydown.escape.window="menuOpen = false; confirmDelete.open = false">
    <aside class="hidden lg:flex w-64 min-h-screen bg-light-primary text-light-on-primary flex-col justify-between shrink-0">
        <div class="flex flex-col gap-gutter-xl p-gutter-lg">
            <div class="flex items-center gap-gutter-sm">
                <div class="w-10 h-10 rounded-ui bg-light-primary-container flex items-center justify-center text-accent">
                    <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">translate</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline text-title-md text-light-on-primary leading-tight">UPT Bahasa</span>
                    <span class="font-label text-label-sm text-light-surface-container-highest">Panel Admin</span>
                </div>
            </div>
            <nav aria-label="Menu Admin" class="flex flex-col gap-gutter-xs">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}" @class([
                        'flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-ui font-label text-label-lg transition-colors duration-150',
                        'bg-accent text-on-accent' => $active === $item['key'],
                        'text-light-surface-container-highest hover:bg-light-primary-container' => $active !== $item['key'],
                    ]) @if($active === $item['key']) aria-current="page" @endif>
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>
        <div class="p-gutter-lg border-t border-light-primary-container flex flex-col gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
                <div class="w-9 h-9 rounded-full bg-light-primary-container flex items-center justify-center font-label text-label-md text-accent">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}</div>
                <div class="flex flex-col min-w-0">
                    <span class="font-label text-label-md text-light-on-primary truncate">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <span class="font-label text-label-sm text-light-surface-container-highest truncate">{{ auth()->user()->email ?? '' }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-gutter-xs font-label text-label-md text-accent hover:underline mt-gutter-xs">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-20 bg-light-primary lg:bg-light-surface text-light-on-primary lg:text-light-on-surface border-b border-light-primary-container lg:border-light-outline-variant">
            <div class="h-16 px-page-margin-mobile lg:px-gutter-xl flex items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm lg:hidden">
                    <div class="w-9 h-9 rounded-ui bg-light-primary-container flex items-center justify-center text-accent">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">translate</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-headline text-title-md text-light-on-primary leading-tight">Admin UPT Bahasa</span>
                        <span class="font-label text-label-sm text-light-surface-container-highest">@yield('header', 'Panel Admin')</span>
                    </div>
                </div>
                <h1 class="hidden lg:block font-headline text-headline-sm text-light-primary">@yield('header', 'Dashboard Admin')</h1>
                <div class="hidden lg:flex items-center gap-gutter-md">
                    @yield('headerActions')
                    <span class="font-label text-label-md text-light-on-surface-variant">Semester Genap 2026/2027</span>
                </div>
                <div class="lg:hidden flex items-center gap-gutter-xs">
                    @yield('headerActions')
                    <button type="button" @click="menuOpen = !menuOpen" class="inline-flex items-center justify-center w-11 h-11 rounded-ui bg-light-primary-container text-light-on-primary" :aria-expanded="menuOpen.toString()" aria-label="Buka menu admin">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true" x-text="menuOpen ? 'close' : 'menu'"></span>
                    </button>
                </div>
            </div>
            <nav x-show="menuOpen" x-cloak class="lg:hidden bg-light-primary border-t border-light-primary-container px-page-margin-mobile py-gutter-md flex flex-col gap-gutter-xs">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}" @class([
                        'px-gutter-sm py-gutter-sm rounded-ui font-label text-label-lg',
                        'bg-accent text-on-accent' => $active === $item['key'],
                        'text-light-surface-container-highest' => $active !== $item['key'],
                    ])>{{ $item['label'] }}</a>
                @endforeach
                <form method="POST" action="{{ route('logout') }}" class="px-gutter-sm py-gutter-sm">
                    @csrf
                    <button type="submit" class="font-label text-label-lg text-accent">Keluar</button>
                </form>
            </nav>
        </header>

        <main class="p-page-margin-mobile md:p-gutter-xl flex flex-col gap-gutter-lg">
            @if (session('status'))
                <div role="status" class="rounded-ui border border-success-container bg-success-container px-gutter-md py-gutter-sm font-body text-body-md text-on-success-container">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="rounded-ui border border-light-error-container bg-light-error-container px-gutter-md py-gutter-sm font-body text-body-md text-light-on-error-container">
                    <ul class="list-disc pl-gutter-lg">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    <div x-show="confirmDelete.open" x-cloak class="fixed inset-0 z-50 bg-light-on-surface/50 flex items-center justify-center p-gutter-lg" role="dialog" aria-modal="true" aria-label="Konfirmasi hapus">
        <div class="w-full max-w-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-md" @click.outside="confirmDelete.open = false">
            <div class="flex items-center gap-gutter-sm text-light-error">
                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">warning</span>
                <h2 class="font-headline text-title-lg text-light-on-surface">Konfirmasi Hapus</h2>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant">Apakah Anda yakin ingin menghapus <span class="font-title text-light-on-surface" x-text="confirmDelete.name"></span>? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="flex items-center justify-end gap-gutter-sm pt-gutter-xs">
                <button type="button" @click="confirmDelete.open = false" class="px-gutter-md py-gutter-xs min-h-[40px] rounded-ui border border-light-outline-variant text-light-on-surface font-label text-label-lg">Batal</button>
                <form :action="confirmDelete.action" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-gutter-md py-gutter-xs min-h-[40px] rounded-ui bg-light-error text-light-on-error font-label text-label-lg">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
