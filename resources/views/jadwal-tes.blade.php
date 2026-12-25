@extends('layouts.app')

@section('title', 'Jadwal Tes Bahasa — Portal Unit Bahasa')
@section('activeNav', 'jadwal-tes')

@section('content')
    <section class="bg-light-primary-container text-light-on-primary-container px-page-margin-mobile md:px-page-margin py-gutter-xl md:py-section-sm flex flex-col gap-gutter-xs md:gap-gutter-sm">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-primary">Jadwal Tes Bahasa</h1>
        <p class="font-body text-body-md md:text-body-lg text-light-surface-container-highest max-w-prose md:hidden">
            Cek jadwal, tarif resmi, kuota kursi, dan batas pendaftaran setiap sesi ujian.
        </p>
        <p class="hidden md:block font-body text-body-lg text-light-surface-container-highest max-w-prose">
            Informasi resmi jadwal pelaksanaan tes kemahiran bahasa, tarif, kuota kursi, batas akhir pendaftaran, dan status sesi.
        </p>
    </section>

    <section class="px-page-margin-mobile md:px-page-margin py-gutter-lg md:py-section-sm bg-light-surface-container-low flex-1">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-md md:gap-gutter-lg" x-data="scheduleFilters(@js($type), @js($status))">
            <div class="flex flex-col gap-gutter-sm md:bg-light-surface-container-lowest md:p-gutter-md md:rounded-md md:border md:border-light-outline-variant">
                <div class="flex flex-wrap items-center justify-between gap-gutter-xs md:gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-gutter-xs md:gap-gutter-sm" role="group" aria-label="Filter jenis tes">
                        <span class="hidden md:inline font-label text-label-md text-light-on-surface-variant mr-gutter-xs">Jenis Tes:</span>
                        @foreach ($typeOptions as $value => $label)
                            <button type="button"
                                    @click="setType(@js($value))"
                                    :aria-pressed="type === @js($value)"
                                    :class="type === @js($value)
                                        ? 'bg-light-primary text-light-on-primary border border-light-primary'
                                        : 'border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:bg-light-surface-container'"
                                    class="px-gutter-md py-gutter-xs min-h-[36px] rounded-full font-label text-label-md transition-colors duration-150 cursor-pointer">{{ $label }}</button>
                        @endforeach
                    </div>
                    <span class="hidden md:inline font-label text-label-md text-light-on-surface-variant tabular-nums">Menampilkan {{ $tests->count() }} jadwal</span>
                </div>
                <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-wrap items-center gap-gutter-xs md:gap-gutter-sm" role="group" aria-label="Filter status pendaftaran">
                    <span class="font-label text-label-md text-light-on-surface-variant mr-gutter-xs">Status:</span>
                    @foreach ($statusOptions as $value => $label)
                        <button type="button"
                                @click="setStatus(@js($value))"
                                :aria-pressed="status === @js($value)"
                                :class="status === @js($value)
                                    ? 'bg-light-primary text-light-on-primary border border-light-primary'
                                    : 'border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:bg-light-surface-container'"
                                class="px-gutter-md py-gutter-xs min-h-[36px] rounded-full font-label text-label-md transition-colors duration-150 cursor-pointer">{{ $label }}</button>
                    @endforeach
                </div>
            </div>

            <div id="schedule-grid" class="grid grid-cols-1 gap-gutter-md md:grid-cols-2 lg:grid-cols-3 md:gap-gutter-lg items-stretch">
                @forelse ($tests as $test)
                    <article id="test-{{ $test->id }}" data-type="{{ $test->type }}" data-status="{{ $test->status }}" class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md flex flex-col gap-gutter-sm md:h-full md:p-gutter-lg md:gap-gutter-md md:justify-between">
                        <div class="flex flex-col gap-gutter-sm md:gap-gutter-md">
                            <header class="flex items-start justify-between gap-gutter-sm">
                                <div class="flex flex-col gap-gutter-xs">
                                    <span class="font-label text-label-lg md:text-label-md text-light-secondary">{{ $test->type_label }}</span>
                                    <h2 class="font-headline text-headline-sm text-light-on-surface text-balance md:font-title md:text-title-lg">{{ $test->name }}</h2>
                                </div>
                                <span role="status" @class([
                                    'inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-lg md:text-label-md shrink-0',
                                    'bg-success-container text-on-success-container' => $test->isOpen(),
                                    'bg-light-error-container text-light-on-error-container' => ! $test->isOpen(),
                                ])>{{ $test->status }}</span>
                            </header>

                            <dl class="flex flex-col gap-gutter-xs md:gap-gutter-sm text-body-md text-light-on-surface-variant">
                                <div class="flex flex-wrap items-baseline justify-between gap-gutter-xs md:hidden">
                                    <dt>Tanggal &amp; Jam</dt>
                                    <dd class="font-title text-title-lg text-light-on-surface tabular-nums text-right">{{ $test->formatted_test_date }} • {{ $test->start_time_label }}</dd>
                                </div>
                                <div class="hidden md:flex items-center gap-gutter-sm">
                                    <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">event</span>
                                    <dd class="tabular-nums">{{ $test->formatted_test_date }}</dd>
                                </div>
                                <div class="hidden md:flex items-center gap-gutter-sm">
                                    <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">schedule</span>
                                    <dd class="tabular-nums">{{ $test->time_range_label }}</dd>
                                </div>
                                <div class="flex flex-wrap items-baseline justify-between gap-gutter-xs md:items-center md:gap-gutter-sm">
                                    <dt class="md:hidden">Lokasi</dt>
                                    <span class="hidden md:inline-flex material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">location_on</span>
                                    <dd class="font-title text-title-lg text-light-on-surface text-right md:font-normal md:text-body-md md:text-light-on-surface-variant md:text-left">{{ $test->location }}</dd>
                                </div>
                                <div class="flex flex-wrap items-baseline justify-between gap-gutter-xs md:items-center md:gap-gutter-sm">
                                    <dt class="md:hidden">Kuota</dt>
                                    <span class="hidden md:inline-flex material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">group</span>
                                    <dd class="font-title text-title-lg text-light-on-surface tabular-nums text-right md:font-normal md:text-body-md md:text-light-on-surface-variant md:text-left">
                                        <span class="md:hidden">{{ $test->quota_summary }}{{ $test->isFull() ? ' (Penuh)' : '' }}</span>
                                        <span class="hidden md:inline">{{ $test->quota_label }}</span>
                                    </dd>
                                </div>
                                <div class="flex flex-wrap items-baseline justify-between gap-gutter-xs md:items-center md:gap-gutter-sm">
                                    <dt class="md:hidden">Batas Daftar</dt>
                                    <span class="hidden md:inline-flex material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">event_busy</span>
                                    <dd class="font-title text-title-lg text-light-on-surface tabular-nums text-right md:font-normal md:text-body-md md:text-light-on-surface-variant md:text-left">
                                        <span class="md:hidden">{{ $test->formatted_registration_deadline }}</span>
                                        <span class="hidden md:inline">Batas daftar: {{ $test->formatted_registration_deadline }}</span>
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        <footer class="pt-gutter-sm md:pt-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-lg md:text-label-md text-light-on-surface-variant">
                                <span class="md:hidden">Tarif</span>
                                <span class="hidden md:inline">Tarif Resmi</span>
                            </span>
                            <span class="font-headline text-headline-md text-light-primary tabular-nums md:font-title md:text-title-md">{{ $test->formatted_fee }}</span>
                        </footer>
                    </article>
                @empty
                    <div class="col-span-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl text-center text-body-lg text-light-on-surface-variant">
                        Tidak ada jadwal tes yang cocok dengan filter yang dipilih.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
