@extends('layouts.app')

@section('title', $post->title.' — Portal Unit Bahasa')
@section('activeNav', 'berita')

@section('content')
    <section class="bg-light-primary-container text-light-on-primary-container px-page-margin-mobile md:px-page-margin py-gutter-xl md:py-section-sm flex flex-col gap-gutter-sm">
        <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-surface-container-highest hover:text-light-on-primary w-fit">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Berita &amp; Pengumuman</span>
        </a>
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-primary text-balance">{{ $post->title }}</h1>
        <div class="flex flex-wrap items-center gap-gutter-sm">
            <span @class([
                'inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-md',
                'bg-light-surface-container text-light-primary' => $post->type === 'berita',
                'bg-light-secondary-container text-light-on-secondary-container' => $post->type === 'pengumuman',
            ])>{{ $post->type_label }}</span>
            <span class="font-label text-label-md text-light-surface-container-highest tabular-nums">{{ $post->formatted_published_date }} • Oleh Humas UPT Bahasa</span>
        </div>
    </section>

    <section class="px-page-margin-mobile md:px-page-margin py-gutter-lg md:py-section-sm bg-light-surface-container-low flex-1">
        <div class="max-w-7xl mx-auto grid grid-cols-12 gap-gutter-lg md:gap-gutter-xl items-start">
            <article class="col-span-12 lg:col-span-8 rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden flex flex-col">
                @if ($post->image)
                    <img src="{{ asset('storage/'.$post->image) }}" alt="{{ $post->title }}" class="w-full h-56 md:h-80 object-cover bg-light-surface-container">
                @else
                    <div class="w-full h-40 md:h-64 bg-light-primary-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-accent text-[64px]" aria-hidden="true">article</span>
                    </div>
                @endif
                <div class="p-gutter-md md:p-gutter-xl flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-sm md:text-headline-md text-light-primary text-balance">{{ $post->title }}</h2>
                    <div class="flex flex-col gap-gutter-md font-body text-body-md md:text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                        @foreach ($post->paragraphs() as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                    <a href="{{ route('posts.index') }}" class="mt-gutter-sm inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline w-fit">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
                        <span>Semua berita &amp; pengumuman</span>
                    </a>
                </div>
            </article>

            <aside class="col-span-12 lg:col-span-4 rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-sm text-light-primary">Lainnya</h2>
                <div class="flex flex-col gap-gutter-sm">
                    @foreach ($related as $item)
                        <a href="{{ route('posts.show', $item->slug) }}" class="rounded-ui border border-light-outline-variant p-gutter-sm flex flex-col gap-gutter-xs hover:border-light-primary transition-colors duration-150">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="font-label text-label-sm text-light-primary">{{ $item->type_label }}</span>
                                <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">{{ $item->formatted_published_date }}</span>
                            </div>
                            <h3 class="font-title text-title-md text-light-on-surface">{{ $item->title }}</h3>
                        </a>
                    @endforeach
                </div>
            </aside>
        </div>
    </section>
@endsection
