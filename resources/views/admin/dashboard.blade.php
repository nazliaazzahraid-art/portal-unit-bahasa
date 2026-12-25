@extends('layouts.admin')

@section('title', 'Dashboard Admin ? Portal Unit Bahasa')
@section('activeAdmin', 'dashboard')
@section('header', 'Dashboard Admin')

@section('content')
<section aria-label="Ringkasan Statistik" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-lg">
    <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface-variant">Total Sesi Jadwal</span>
        <span class="font-display text-headline-lg text-light-primary tabular-nums">{{ $totalTests }}</span>
        <span class="font-body text-body-md text-light-on-surface-variant">Periode aktif 2026/2027</span>
    </div>
    <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface-variant">Status Dibuka</span>
        <span class="font-display text-headline-lg text-success tabular-nums">{{ $openTests }}</span>
        <span class="font-body text-body-md text-light-on-surface-variant">Sesi aktif menerima peserta</span>
    </div>
    <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface-variant">Sisa Kuota Kursi</span>
        <span class="font-display text-headline-lg text-light-primary tabular-nums">{{ $remainingQuota }}</span>
        <span class="font-body text-body-md text-light-on-surface-variant">Dari total {{ $totalQuota }} kursi</span>
    </div>
    <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-light-on-surface-variant">Berita &amp; Pengumuman</span>
        <span class="font-display text-headline-lg text-light-primary tabular-nums">{{ $totalPosts }}</span>
        <span class="font-body text-body-md text-light-on-surface-variant">{{ $recentAnnouncements }} pengumuman resmi</span>
    </div>
</section>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter-lg items-start">
    <section class="xl:col-span-8 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between gap-gutter-sm">
            <h2 class="font-headline text-title-lg text-light-primary">Jadwal Tes Terdekat</h2>
            <a href="{{ route('admin.jadwal-tes.index') }}" class="font-label text-label-md text-light-primary hover:underline">Kelola semua jadwal</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-light-surface-container border-b border-light-outline-variant">
                    <tr>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Nama Tes</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Tanggal</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Kuota</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($upcomingTests as $test)
                        <tr>
                            <td class="px-gutter-md py-gutter-sm font-title text-title-md text-light-on-surface">{{ $test->name }}</td>
                            <td class="px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $test->formatted_test_date }}</td>
                            <td class="px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $test->quota_summary }}</td>
                            <td class="px-gutter-md py-gutter-sm">
                                <span @class([
                                    'inline-flex px-gutter-sm py-gutter-xs rounded-full font-label text-label-md',
                                    'bg-success-container text-on-success-container' => $test->isOpen(),
                                    'bg-light-error-container text-light-on-error-container' => ! $test->isOpen(),
                                ])>{{ $test->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-gutter-md py-gutter-lg font-body text-body-md text-light-on-surface-variant">Belum ada jadwal tes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="xl:col-span-4 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
        <h2 class="font-headline text-title-lg text-light-primary">Aktivitas Terbaru</h2>
        <ul class="flex flex-col gap-gutter-md divide-y divide-light-outline-variant">
            @forelse ($recentPosts as $post)
                <li class="flex flex-col gap-gutter-xs">
                    <a href="{{ route('posts.show', $post->slug) }}" class="font-body text-body-md text-light-on-surface hover:underline">{{ $post->title }}</a>
                    <span class="font-label text-label-sm text-light-on-surface-variant">{{ $post->formatted_published_date }} &middot; {{ $post->type_label }}</span>
                </li>
            @empty
                <li class="font-body text-body-md text-light-on-surface-variant">Belum ada konten terbit.</li>
            @endforelse
        </ul>
    </section>
</div>
@endsection
