@extends('layouts.admin')

@section('title', ($isEdit ?? false ? 'Ubah Fasilitas' : 'Tambah Fasilitas') . ' - Panel Admin UPT Bahasa')
@section('activeAdmin', 'fasilitas')
@section('header', $isEdit ?? false ? 'Ubah Fasilitas' : 'Tambah Fasilitas')

@section('content')
<section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
        <h2 class="font-headline text-title-lg text-light-primary">{{ $isEdit ?? false ? 'Form Ubah Fasilitas' : 'Form Tambah Fasilitas' }}</h2>
        <a href="{{ route('admin.fasilitas.index') }}" class="font-label text-label-md text-light-primary hover:underline">Kembali ke daftar</a>
    </div>

    <form method="POST" action="{{ $isEdit ?? false ? route('admin.fasilitas.update', $facility) : route('admin.fasilitas.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        @csrf
        @if ($isEdit ?? false)
            @method('PUT')
        @endif

        <div class="flex flex-col gap-gutter-xs">
            <label for="name" class="font-label text-label-md text-light-on-surface">Nama Fasilitas</label>
            <input id="name" name="name" type="text" value="{{ old('name', $facility->name) }}" required maxlength="255" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('name')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="icon" class="font-label text-label-md text-light-on-surface">Ikon Material Symbol (opsional)</label>
            <input id="icon" name="icon" type="text" value="{{ old('icon', $facility->icon) }}" maxlength="100" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('icon')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-xs">
            <label for="image" class="font-label text-label-md text-light-on-surface">Path Gambar (opsional)</label>
            <input id="image" name="image" type="text" value="{{ old('image', $facility->image) }}" maxlength="255" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('image')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-xs">
            <label for="description" class="font-label text-label-md text-light-on-surface">Deskripsi</label>
            <textarea id="description" name="description" rows="4" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs font-body text-body-md">{{ old('description', $facility->description) }}</textarea>
            @error('description')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="md:col-span-2 flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ route('admin.fasilitas.index') }}" class="px-gutter-md py-gutter-xs min-h-[40px] inline-flex items-center rounded-ui border border-light-outline-variant text-light-on-surface font-label text-label-lg">Batal</a>
            <button type="submit" class="px-gutter-lg py-gutter-xs min-h-[40px] rounded-ui bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">Simpan Fasilitas</button>
        </div>
    </form>
</section>
@endsection
