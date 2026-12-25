@extends('layouts.app')

@section('title', 'Program Bahasa — Portal Unit Bahasa')
@section('activeNav', 'program')

@section('content')
    <section class="bg-light-primary-container text-light-on-primary-container px-page-margin-mobile md:px-page-margin py-gutter-xl md:py-section-sm flex flex-col gap-gutter-xs md:gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-primary">Program Bahasa &amp; Pendampingan</h1>
        <p class="font-body text-body-md md:text-body-lg text-light-surface-container-highest max-w-prose">
            Program terstruktur yang disesuaikan untuk kebutuhan fakultas, persiapan studi lanjut, dan sertifikasi profesi.
        </p>
    </section>

    <section class="px-page-margin-mobile md:px-page-margin py-gutter-lg md:py-section-sm bg-light-surface-container-low flex-1">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-lg md:gap-gutter-xl">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-sm md:gap-gutter-lg">
                @forelse ($programs as $program)
                    <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-xs md:gap-gutter-sm">
                        <span class="material-symbols-outlined text-light-primary text-headline-md" aria-hidden="true">{{ $program->icon ?: 'school' }}</span>
                        <span class="font-label text-label-sm text-light-secondary">{{ $program->degree }}</span>
                        <h2 class="font-title text-title-md md:text-title-lg text-light-on-surface">{{ $program->name }}</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
                    </article>
                @empty
                    <p class="col-span-full text-body-md text-light-on-surface-variant">Belum ada program yang tersedia.</p>
                @endforelse
            </div>

            <div class="rounded-md bg-light-primary text-light-on-primary p-gutter-lg md:p-gutter-xl flex flex-col md:flex-row md:items-center md:justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-sm md:text-headline-md">Siap menguji kemahiran bahasa Anda?</h2>
                    <p class="font-body text-body-md text-light-surface-container-highest">Periksa jadwal sesi ujian, tarif resmi, dan kuota yang tersedia.</p>
                </div>
                <a href="{{ route('jadwal-tes') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded-ui bg-accent text-on-accent font-label text-label-lg shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">calendar_month</span>
                    <span>Lihat Jadwal Tes</span>
                </a>
            </div>
        </div>
    </section>
@endsection
