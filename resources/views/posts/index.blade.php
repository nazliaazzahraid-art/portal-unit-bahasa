@extends('layouts.app')

@section('title', 'Berita & Pengumuman — Portal Unit Bahasa')
@section('activeNav', 'berita')

@section('content')
    <section class="bg-light-primary-container text-light-on-primary-container px-page-margin-mobile md:px-page-margin py-gutter-xl md:py-section-sm flex flex-col gap-gutter-xs md:gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-primary">Berita &amp; Pengumuman</h1>
        <p class="font-body text-body-md md:text-body-lg text-light-surface-container-highest max-w-prose">
            Informasi kegiatan akademik, kerja sama sertifikasi, serta pengumuman resmi layanan UPT Bahasa.
        </p>
    </section>

    <section class="px-page-margin-mobile md:px-page-margin py-gutter-lg md:py-section-sm bg-light-surface-container-low flex-1">
        <div class="max-w-7xl mx-auto flex flex-col md:grid md:grid-cols-12 md:gap-gutter-xl md:items-start gap-gutter-lg md:gap-0">
            <div class="order-2 md:order-1 md:col-span-5 flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-xs bg-light-surface-container-lowest p-gutter-xs rounded-ui border border-light-outline-variant" role="group" aria-label="Filter kategori">
                    @foreach (['all' => 'Semua', 'berita' => 'Berita', 'pengumuman' => 'Pengumuman'] as $value => $label)
                        <a href="{{ route('posts.index', ['type' => $value]) }}"
                           @class([
                               'flex-1 text-center px-gutter-sm py-gutter-xs rounded-sm font-label text-label-md transition-colors duration-150',
                               'bg-light-primary text-light-on-primary' => $type === $value,
                               'text-light-on-surface-variant hover:bg-light-surface-container' => $type !== $value,
                           ])
                           @if ($type === $value) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                </div>

                <div class="flex flex-col gap-gutter-sm">
                    @forelse ($posts as $post)
                        <a href="{{ route('posts.show', $post->slug) }}"
                           @class([
                               'rounded-md p-gutter-md flex flex-col gap-gutter-xs transition-colors duration-150',
                               'border-2 border-light-primary bg-light-surface-container-lowest' => $featured && $post->slug === $featured->slug,
                               'border border-light-outline-variant bg-light-surface-container-lowest hover:border-light-primary' => ! $featured || $post->slug !== $featured->slug,
                           ])>
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span @class([
                                    'inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-sm',
                                    'bg-light-surface-container text-light-primary' => $post->type === 'berita',
                                    'bg-light-secondary-container text-light-on-secondary-container' => $post->type === 'pengumuman',
                                ])>{{ $post->type === 'berita' ? 'Berita' : 'Pengumuman' }}</span>
                                <span class="font-label text-label-md text-light-on-surface-variant tabular-nums">{{ $post->formatted_published_date }}</span>
                            </div>
                            <h2 @class([
                                'font-title text-title-md',
                                'text-light-primary' => $featured && $post->slug === $featured->slug,
                                'text-light-on-surface' => ! $featured || $post->slug !== $featured->slug,
                            ])>{{ $post->title }}</h2>
                        </a>
                    @empty
                        <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg text-body-md text-light-on-surface-variant">
                            Belum ada konten pada kategori ini.
                        </div>
                    @endforelse
                </div>
            </div>

            @if ($featured)
                <article class="order-1 md:order-2 md:col-span-7 rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden flex flex-col">
                    @if ($featured->image)
                        <img src="{{ asset('storage/'.$featured->image) }}" alt="{{ $featured->title }}" class="w-full h-48 md:h-72 object-cover bg-light-surface-container">
                    @else
                        <div class="w-full h-36 md:h-64 bg-light-primary-container flex items-center justify-center">
                            <span class="material-symbols-outlined text-accent text-[56px]" aria-hidden="true">article</span>
                        </div>
                    @endif
                    <div class="p-gutter-md md:p-gutter-xl flex flex-col gap-gutter-sm md:gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <span @class([
                                'inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-sm md:text-label-md',
                                'bg-light-surface-container text-light-primary' => $featured->type === 'berita',
                                'bg-light-secondary-container text-light-on-secondary-container' => $featured->type === 'pengumuman',
                            ])>{{ $featured->type_label }}</span>
                            <span class="font-label text-label-sm md:text-label-md text-light-on-surface-variant tabular-nums">{{ $featured->formatted_published_date }} • Oleh Humas UPT Bahasa</span>
                        </div>
                        <h2 class="font-headline text-headline-sm md:text-headline-md text-light-primary text-balance">{{ $featured->title }}</h2>
                        <div class="flex flex-col gap-gutter-sm md:gap-gutter-md font-body text-body-md md:text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                            @foreach (array_slice($featured->paragraphs(), 0, 2) as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                        <a href="{{ route('posts.show', $featured->slug) }}" class="mt-gutter-xs inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
                            <span>Baca selengkapnya</span>
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </article>
            @endif
        </div>
    </section>
@endsection
