@extends('layouts.app')

@section('title', 'Portal Unit Bahasa — UPT Bahasa Universitas Nusantara')
@section('activeNav', 'beranda')

@section('content')
    <section class="bg-light-primary-container text-light-on-primary-container px-page-margin-mobile md:px-page-margin py-section-sm md:py-section flex flex-col md:grid md:grid-cols-12 md:gap-gutter-xl md:items-center gap-gutter-lg">
        <div class="flex flex-col gap-gutter-md md:gap-gutter-lg md:col-span-7 items-start">
            <span class="inline-flex items-center px-gutter-sm md:px-gutter-md py-gutter-xs rounded-full bg-light-primary md:bg-light-surface-container text-accent md:text-light-primary font-label text-label-md">
                Pusat Layanan Bahasa Resmi
            </span>
            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
                {{ $profiles['hero_judul'] ?? 'Sertifikasi Kemahiran & Pengembangan Bahasa Akademik' }}
            </h1>
            <p class="font-body text-body-md md:text-body-lg text-light-surface-container-highest max-w-prose text-pretty">
                {{ $profiles['hero_deskripsi'] ?? '' }}
            </p>
            <div class="w-full flex flex-col gap-gutter-sm md:w-auto md:flex-row md:flex-wrap md:items-center md:gap-gutter-md md:pt-gutter-xs">
                <a href="{{ route('jadwal-tes') }}" class="w-full md:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded-ui bg-accent text-on-accent font-label text-label-lg transition-colors duration-150 hover:bg-light-secondary-container">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">calendar_month</span>
                    <span>Lihat Jadwal Tes</span>
                </a>
                <a href="{{ route('program') }}" class="w-full md:w-auto inline-flex items-center justify-center px-gutter-lg py-gutter-sm min-h-[44px] rounded-ui border border-light-outline-variant bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-150 hover:bg-light-primary-container">
                    <span>Jelajahi Program</span>
                </a>
            </div>
        </div>

        <div class="md:col-span-5">
            <div class="rounded-md md:rounded-lg overflow-hidden border border-light-outline bg-light-primary aspect-[4/3] md:aspect-[4/5] flex flex-col items-center justify-center gap-gutter-sm p-gutter-lg text-center">
                <span class="material-symbols-outlined text-accent text-[64px]" aria-hidden="true">translate</span>
                <p class="font-headline text-title-lg text-light-on-primary">UPT Bahasa Universitas Nusantara</p>
                <p class="font-label text-label-md text-light-surface-container-highest">Sertifikasi • Pelatihan • Penerjemahan</p>
            </div>
        </div>
    </section>

    <section class="px-page-margin-mobile md:px-page-margin py-section-sm md:py-section bg-light-surface flex flex-col md:grid md:grid-cols-12 md:gap-gutter-xl md:items-start gap-gutter-md md:gap-0">
        <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-md md:col-span-5">
            <div class="flex items-center gap-gutter-md">
                <div class="w-14 h-14 md:w-16 md:h-16 rounded-full bg-light-surface-container flex items-center justify-center text-light-primary shrink-0">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">person</span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-light-secondary">Sambutan Kepala Unit</span>
                    <h2 class="font-headline text-title-lg md:text-headline-sm text-light-primary">{{ $profiles['sambutan_nama'] ?? '' }}</h2>
                    <p class="hidden md:block font-body text-body-md text-light-on-surface-variant">{{ $profiles['sambutan_jabatan'] ?? '' }}</p>
                </div>
            </div>
            <blockquote class="font-body text-body-md text-light-on-surface text-pretty border-t border-light-outline-variant pt-gutter-sm md:pt-gutter-md">
                “{{ $profiles['sambutan_pesan'] ?? '' }}”
            </blockquote>
        </div>

        <div class="flex flex-col gap-gutter-sm md:gap-gutter-lg md:col-span-7">
            <div class="rounded-md bg-light-surface-container p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-light-primary" aria-hidden="true">flag</span>
                    <h2 class="font-headline text-headline-sm text-light-primary">Visi <span class="md:hidden">&amp; Misi</span></h2>
                </div>
                <p class="font-body text-body-md md:text-body-lg text-light-on-surface text-pretty">
                    {{ $profiles['visi'] ?? '' }}
                </p>
            </div>

            <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-md">
                <h3 class="hidden md:block font-headline text-headline-sm text-light-primary">Misi Utama</h3>
                <ul class="flex flex-col gap-gutter-xs md:gap-gutter-sm">
                    @foreach (preg_split('/\R/', trim($profiles['misi'] ?? '')) ?: [] as $mission)
                        @if (trim($mission) !== '')
                            <li class="flex items-start gap-gutter-xs md:gap-gutter-sm">
                                <span class="material-symbols-outlined text-success text-title-md md:text-inherit shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                <span class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ trim($mission) }}</span>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section id="jadwal-tes" class="px-page-margin-mobile md:px-page-margin py-section-sm bg-light-surface-container-low border-y border-light-outline-variant flex flex-col gap-gutter-md md:gap-gutter-xl">
        <div class="flex items-center md:items-end justify-between gap-gutter-sm md:gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">Jadwal Tes Terdekat</h2>
                <p class="hidden md:block font-body text-body-md text-light-on-surface-variant">
                    Pilih sesi ujian yang tersedia dan perhatikan batas waktu pendaftaran sebelum kuota terpenuhi.
                </p>
            </div>
            <a href="{{ route('jadwal-tes') }}" class="font-label text-label-md md:text-label-lg text-light-primary hover:underline shrink-0 inline-flex items-center gap-gutter-xs">
                <span class="md:hidden">Semua</span>
                <span class="hidden md:inline">Lihat semua jadwal</span>
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md md:gap-gutter-lg items-stretch">
            @forelse ($tests as $test)
                <article class="h-full flex flex-col justify-between rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md md:p-gutter-lg gap-gutter-sm md:gap-gutter-md">
                    <div class="flex flex-col gap-gutter-sm md:gap-gutter-md">
                        <header class="flex items-start justify-between gap-gutter-sm">
                            <div class="flex flex-col gap-gutter-xs">
                                <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $test->session_code }}</span>
                                <h3 class="font-headline text-headline-sm text-light-on-surface text-balance md:font-title md:text-title-lg">{{ $test->short_name }}</h3>
                            </div>
                            <span role="status" @class([
                                'inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-lg md:text-label-md shrink-0',
                                'bg-success-container text-on-success-container' => $test->isOpen(),
                                'bg-light-error-container text-light-on-error-container' => ! $test->isOpen(),
                            ])>{{ $test->status }}</span>
                        </header>

                        <dl class="flex flex-col gap-gutter-xs md:gap-gutter-sm text-body-md text-light-on-surface-variant">
                            <div class="flex flex-wrap items-baseline justify-between gap-gutter-xs md:items-center md:justify-start md:gap-gutter-sm">
                                <dt class="md:hidden">Tanggal &amp; Jam</dt>
                                <span class="hidden md:inline-flex material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">event</span>
                                <dd class="font-title text-title-lg text-light-on-surface tabular-nums text-right md:font-normal md:text-body-md md:text-light-on-surface-variant md:text-left">{{ $test->formatted_test_date }} • {{ $test->time_range_label }}</dd>
                            </div>
                            <div class="flex flex-wrap items-baseline justify-between gap-gutter-xs md:items-center md:justify-start md:gap-gutter-sm">
                                <dt class="md:hidden">Lokasi</dt>
                                <span class="hidden md:inline-flex material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">location_on</span>
                                <dd class="font-title text-title-lg text-light-on-surface text-right md:font-normal md:text-body-md md:text-light-on-surface-variant md:text-left">{{ $test->location }}</dd>
                            </div>
                            <div class="flex flex-wrap items-baseline justify-between gap-gutter-xs md:items-center md:justify-start md:gap-gutter-sm">
                                <dt class="md:hidden">Kuota</dt>
                                <span class="hidden md:inline-flex material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">group</span>
                                <dd class="font-title text-title-lg text-light-on-surface tabular-nums text-right md:font-normal md:text-body-md md:text-light-on-surface-variant md:text-left">
                                    <span class="md:hidden">{{ $test->quota_summary }}{{ $test->isFull() ? ' (Penuh)' : '' }}</span>
                                    <span class="hidden md:inline">{{ $test->quota_label }} • Batas {{ $test->formatted_registration_deadline }}</span>
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <footer class="pt-gutter-sm md:pt-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm md:gap-gutter-md">
                        <span class="font-headline text-headline-md md:font-title md:text-title-md text-light-primary tabular-nums">{{ $test->formatted_fee }}</span>
                        <a href="{{ route('jadwal-tes', ['type' => $test->type]) }}#test-{{ $test->id }}" class="inline-flex items-center justify-center px-gutter-md py-gutter-xs md:py-gutter-sm min-h-[40px] rounded-ui bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150 shrink-0">
                            Lihat Detail
                        </a>
                    </footer>
                </article>
            @empty
                <p class="col-span-full text-body-md text-light-on-surface-variant">Belum ada jadwal tes terdekat.</p>
            @endforelse
        </div>
    </section>

    <section id="berita" class="px-page-margin-mobile md:px-page-margin py-section-sm bg-light-surface flex flex-col md:grid md:grid-cols-12 md:gap-gutter-xl gap-gutter-lg md:gap-0">
        <div class="md:col-span-7 flex flex-col gap-gutter-md md:gap-gutter-lg">
            <div class="flex items-center justify-between">
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-md text-light-primary">Berita Terbaru</h2>
                <a href="{{ route('posts.index', ['type' => 'berita']) }}" class="font-label text-label-lg text-light-primary hover:underline">Semua berita</a>
            </div>

            @if ($berita->isNotEmpty())
                @php($featuredPost = $berita->first())
                <a href="{{ route('posts.show', $featuredPost->slug) }}" class="group flex flex-col rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden transition-colors duration-150 hover:border-light-primary">
                    <div class="h-36 md:h-52 bg-light-primary-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-accent text-[48px]" aria-hidden="true">article</span>
                    </div>
                    <div class="p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-xs md:gap-gutter-sm">
                        <span class="font-label text-label-md text-light-secondary">{{ $featuredPost->formatted_published_date }} • {{ $featuredPost->type_label }}</span>
                        <h3 class="font-title text-title-md md:text-title-lg text-light-on-surface group-hover:text-light-primary">{{ $featuredPost->title }}</h3>
                        <p class="hidden md:block font-body text-body-md text-light-on-surface-variant text-pretty">{{ $featuredPost->excerpt }}</p>
                    </div>
                </a>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-sm md:gap-gutter-md">
                    @foreach ($berita->skip(1) as $item)
                        <a href="{{ route('posts.show', $item->slug) }}" class="group rounded-md border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-xs hover:border-light-primary transition-colors duration-150">
                            <span class="font-label text-label-md text-light-on-surface-variant">{{ $item->formatted_published_date }}</span>
                            <h3 class="font-title text-title-md text-light-on-surface group-hover:text-light-primary">{{ $item->title }}</h3>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="md:col-span-5 flex flex-col gap-gutter-md md:gap-gutter-lg">
            <div class="flex items-center justify-between">
                <h2 class="font-headline text-headline-sm md:text-headline-md text-light-primary">Pengumuman</h2>
                <a href="{{ route('posts.index', ['type' => 'pengumuman']) }}" class="font-label text-label-lg text-light-primary hover:underline">Arsip</a>
            </div>

            <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low divide-y divide-light-outline-variant">
                @forelse ($pengumuman as $announcement)
                    <a href="{{ route('posts.show', $announcement->slug) }}" class="p-gutter-md flex flex-col gap-gutter-xs hover:bg-light-surface-container transition-colors duration-150">
                        <div class="flex items-center justify-between gap-gutter-sm">
                            @if ($loop->first)
                                <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md">Penting</span>
                            @else
                                <span class="font-label text-label-md text-light-primary">Informasi</span>
                            @endif
                            <span class="font-label text-label-md text-light-on-surface-variant tabular-nums">{{ $announcement->formatted_published_date }}</span>
                        </div>
                        <h3 class="font-title text-title-md text-light-on-surface">{{ $announcement->title }}</h3>
                        <p class="hidden md:block font-body text-body-md text-light-on-surface-variant">{{ $announcement->excerpt }}</p>
                    </a>
                @empty
                    <p class="p-gutter-md text-body-md text-light-on-surface-variant">Belum ada pengumuman.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="program" class="px-page-margin-mobile md:px-page-margin py-section-sm md:py-section bg-light-surface-container-low border-t border-light-outline-variant flex flex-col gap-gutter-lg md:gap-section">
        <div class="flex flex-col gap-gutter-md md:gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs max-w-2xl md:flex-row md:items-end md:justify-between md:max-w-none">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">Program Bahasa &amp; Pendampingan</h2>
                    <p class="hidden md:block font-body text-body-md text-light-on-surface-variant">
                        Program terstruktur yang disesuaikan untuk kebutuhan fakultas, persiapan studi lanjut, dan sertifikasi profesi.
                    </p>
                </div>
                <a href="{{ route('program') }}" class="font-label text-label-lg text-light-primary hover:underline shrink-0">Semua program</a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-gutter-sm md:gap-gutter-lg">
                @foreach ($programs as $program)
                    <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-xs md:gap-gutter-sm">
                        <span class="material-symbols-outlined text-light-primary text-headline-md" aria-hidden="true">{{ $program->icon ?: 'school' }}</span>
                        <span class="font-label text-label-sm text-light-secondary">{{ $program->degree }}</span>
                        <h3 class="font-title text-title-md text-light-on-surface">{{ $program->name }}</h3>
                        <p class="hidden md:block font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
                    </article>
                @endforeach
            </div>
        </div>

        <div id="fasilitas" class="flex flex-col md:grid md:grid-cols-12 md:gap-gutter-xl md:items-center gap-gutter-md">
            <div class="md:col-span-6 rounded-md md:rounded-lg overflow-hidden border border-light-outline-variant bg-light-primary aspect-[16/10] flex items-center justify-center">
                <span class="material-symbols-outlined text-accent text-[72px]" aria-hidden="true">computer</span>
            </div>
            <div class="md:col-span-6 flex flex-col gap-gutter-md md:gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary">Fasilitas Laboratorium</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Sarana pengujian dan pembelajaran modern yang mendukung kenyamanan peserta ujian maupun mahasiswa.
                    </p>
                </div>
                <div class="flex flex-col gap-gutter-md">
                    @foreach ($facilities as $facility)
                        <div class="flex items-start gap-gutter-md">
                            <div class="w-10 h-10 rounded-ui bg-light-surface-container flex items-center justify-center text-light-primary shrink-0">
                                <span class="material-symbols-outlined" aria-hidden="true">{{ $facility->icon ?: 'computer' }}</span>
                            </div>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-title text-title-md text-light-on-surface">{{ $facility->name }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('fasilitas') }}" class="font-label text-label-lg text-light-primary hover:underline">Lihat semua fasilitas</a>
            </div>
        </div>
    </section>
@endsection
