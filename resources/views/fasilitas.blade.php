@extends('layouts.app')

@section('title', 'Fasilitas Laboratorium — Portal Unit Bahasa')
@section('activeNav', 'fasilitas')

@section('content')
    <section class="bg-light-primary-container text-light-on-primary-container px-page-margin-mobile md:px-page-margin py-gutter-xl md:py-section-sm flex flex-col gap-gutter-xs md:gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-primary">Fasilitas Laboratorium</h1>
        <p class="font-body text-body-md md:text-body-lg text-light-surface-container-highest max-w-prose">
            Sarana pengujian dan pembelajaran modern yang mendukung kenyamanan peserta ujian maupun mahasiswa.
        </p>
    </section>

    <section class="px-page-margin-mobile md:px-page-margin py-gutter-lg md:py-section-sm bg-light-surface-container-low flex-1">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-gutter-md md:gap-gutter-lg">
            @forelse ($facilities as $facility)
                <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden flex flex-col">
                    @if ($facility->image)
                        <img src="{{ asset('storage/'.$facility->image) }}" alt="{{ $facility->name }}" class="w-full h-44 md:h-52 object-cover bg-light-surface-container">
                    @else
                        <div class="w-full h-36 md:h-44 bg-light-primary-container flex items-center justify-center">
                            <span class="material-symbols-outlined text-accent text-[56px]" aria-hidden="true">{{ $facility->icon ?: 'computer' }}</span>
                        </div>
                    @endif
                    <div class="p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-xs md:gap-gutter-sm">
                        <div class="flex items-center gap-gutter-sm">
                            <div class="w-10 h-10 rounded-ui bg-light-surface-container flex items-center justify-center text-light-primary shrink-0">
                                <span class="material-symbols-outlined" aria-hidden="true">{{ $facility->icon ?: 'computer' }}</span>
                            </div>
                            <h2 class="font-title text-title-md md:text-title-lg text-light-on-surface">{{ $facility->name }}</h2>
                        </div>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-body-md text-light-on-surface-variant">Belum ada fasilitas yang ditampilkan.</p>
            @endforelse
        </div>
    </section>
@endsection
