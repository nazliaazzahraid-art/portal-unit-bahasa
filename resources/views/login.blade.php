@extends('layouts.app')

@section('title', 'Login Admin — Portal Unit Bahasa')

@section('content')
    <section class="px-page-margin-mobile md:px-page-margin py-section-sm md:py-section bg-light-surface-container-low flex-1 flex items-center justify-center">
        <div class="w-full max-w-md flex flex-col gap-gutter-lg">
            <div class="flex flex-col items-center gap-gutter-sm text-center">
                <div class="w-12 h-12 rounded-md bg-light-primary flex items-center justify-center text-accent">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">translate</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline text-headline-sm text-light-primary">Portal Admin UPT Bahasa</span>
                    <span class="font-body text-body-md text-light-on-surface-variant">Universitas Nusantara</span>
                </div>
            </div>

            <div class="w-full rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg shadow-sm" x-data="{ showPassword: false }">
                <div class="flex flex-col gap-gutter-xs">
                    <h1 class="font-headline text-headline-md text-light-primary">Masuk ke Dashboard</h1>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Gunakan akun staf pengelola UPT Bahasa untuk mengelola jadwal tes dan pengumuman.
                    </p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="rounded-ui border border-light-error-container bg-light-error-container px-gutter-md py-gutter-sm font-body text-body-md text-light-on-error-container">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-gutter-md">
                    @csrf
                    <div class="flex flex-col gap-gutter-xs">
                        <label for="email" class="font-label text-label-md text-light-on-surface">Email Institusi / NIP</label>
                        <input id="email"
                               name="email"
                               type="email"
                               autocomplete="username"
                               required
                               value="{{ old('email') }}"
                               placeholder="admin.bahasa@nusantara.ac.id"
                               class="w-full rounded-ui border border-light-outline-variant bg-light-surface px-gutter-md py-gutter-sm min-h-[44px] font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
                    </div>

                    <div class="flex flex-col gap-gutter-xs">
                        <label for="password" class="font-label text-label-md text-light-on-surface">Kata Sandi</label>
                        <div class="relative">
                            <input id="password"
                                   name="password"
                                   :type="showPassword ? 'text' : 'password'"
                                   autocomplete="current-password"
                                   required
                                   class="w-full rounded-ui border border-light-outline-variant bg-light-surface pl-gutter-md pr-12 py-gutter-sm min-h-[44px] font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary focus:outline-none">
                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 inline-flex items-center justify-center rounded-ui text-light-on-surface-variant hover:bg-light-surface-container">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true" x-text="showPassword ? 'visibility_off' : 'visibility'"></span>
                            </button>
                        </div>
                    </div>

                    <label class="inline-flex items-center gap-gutter-sm cursor-pointer">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded-sm border-light-outline-variant text-light-primary focus:ring-light-primary">
                        <span class="font-body text-body-md text-light-on-surface-variant">Ingat sesi saya di perangkat ini</span>
                    </label>

                    <button type="submit" class="mt-gutter-xs w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded-ui bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-150">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">login</span>
                        <span>Masuk ke Dashboard</span>
                    </button>
                </form>

                <div class="pt-gutter-md border-t border-light-outline-variant text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-on-surface-variant hover:text-light-primary">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Portal Publik</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
