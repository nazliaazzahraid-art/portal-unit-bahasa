@extends('layouts.admin')

@section('title', 'Profil - Panel Admin UPT Bahasa')
@section('activeAdmin', 'profil')
@section('header', 'Profil & Konten Beranda')

@section('content')
<section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
        <h2 class="font-headline text-title-lg text-light-primary">Konten Teks Halaman Publik</h2>
        <a href="{{ route('home') }}" class="font-label text-label-md text-light-primary hover:underline">Lihat beranda</a>
    </div>

    <form method="POST" action="{{ route('admin.profil.update') }}" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        @csrf
        @method('PUT')

        <div class="md:col-span-2 flex flex-col gap-gutter-xs">
            <label for="hero_judul" class="font-label text-label-md text-light-on-surface">Judul Hero</label>
            <input id="hero_judul" name="hero_judul" type="text" value="{{ old('hero_judul', $profiles['hero_judul'] ?? '') }}" required maxlength="255" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('hero_judul')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-xs">
            <label for="hero_deskripsi" class="font-label text-label-md text-light-on-surface">Deskripsi Hero</label>
            <textarea id="hero_deskripsi" name="hero_deskripsi" rows="3" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs font-body text-body-md">{{ old('hero_deskripsi', $profiles['hero_deskripsi'] ?? '') }}</textarea>
            @error('hero_deskripsi')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="sambutan_nama" class="font-label text-label-md text-light-on-surface">Nama Penyambut</label>
            <input id="sambutan_nama" name="sambutan_nama" type="text" value="{{ old('sambutan_nama', $profiles['sambutan_nama'] ?? '') }}" required maxlength="255" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('sambutan_nama')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="sambutan_jabatan" class="font-label text-label-md text-light-on-surface">Jabatan Penyambut</label>
            <input id="sambutan_jabatan" name="sambutan_jabatan" type="text" value="{{ old('sambutan_jabatan', $profiles['sambutan_jabatan'] ?? '') }}" required maxlength="255" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('sambutan_jabatan')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-xs">
            <label for="sambutan_pesan" class="font-label text-label-md text-light-on-surface">Pesan Sambutan</label>
            <textarea id="sambutan_pesan" name="sambutan_pesan" rows="4" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs font-body text-body-md">{{ old('sambutan_pesan', $profiles['sambutan_pesan'] ?? '') }}</textarea>
            @error('sambutan_pesan')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="visi" class="font-label text-label-md text-light-on-surface">Visi</label>
            <textarea id="visi" name="visi" rows="4" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs font-body text-body-md">{{ old('visi', $profiles['visi'] ?? '') }}</textarea>
            @error('visi')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="misi" class="font-label text-label-md text-light-on-surface">Misi</label>
            <textarea id="misi" name="misi" rows="4" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs font-body text-body-md">{{ old('misi', $profiles['misi'] ?? '') }}</textarea>
            @error('misi')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="md:col-span-2 flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
            <button type="submit" class="px-gutter-lg py-gutter-xs min-h-[40px] rounded-ui bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">Simpan Profil</button>
        </div>
    </form>
</section>
@endsection
