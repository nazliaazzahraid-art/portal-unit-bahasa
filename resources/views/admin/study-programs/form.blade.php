@extends('layouts.admin')

@section('title', ($isEdit ?? false ? 'Ubah Program Studi' : 'Tambah Program Studi') . ' - Panel Admin UPT Bahasa')
@section('activeAdmin', 'program-studi')
@section('header', $isEdit ?? false ? 'Ubah Program Studi' : 'Tambah Program Studi')

@section('content')
<section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
        <h2 class="font-headline text-title-lg text-light-primary">{{ $isEdit ?? false ? 'Form Ubah Program Studi' : 'Form Tambah Program Studi' }}</h2>
        <a href="{{ route('admin.program-studi.index') }}" class="font-label text-label-md text-light-primary hover:underline">Kembali ke daftar</a>
    </div>

    <form method="POST" action="{{ $isEdit ?? false ? route('admin.program-studi.update', $program) : route('admin.program-studi.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        @csrf
        @if ($isEdit ?? false)
            @method('PUT')
        @endif

        <div class="flex flex-col gap-gutter-xs">
            <label for="name" class="font-label text-label-md text-light-on-surface">Nama Program</label>
            <input id="name" name="name" type="text" value="{{ old('name', $program->name) }}" required maxlength="255" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('name')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="degree" class="font-label text-label-md text-light-on-surface">Gelar</label>
            <input id="degree" name="degree" type="text" value="{{ old('degree', $program->degree) }}" required maxlength="255" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('degree')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="icon" class="font-label text-label-md text-light-on-surface">Ikon Material Symbol (opsional)</label>
            <input id="icon" name="icon" type="text" value="{{ old('icon', $program->icon) }}" maxlength="100" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('icon')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-xs">
            <label for="description" class="font-label text-label-md text-light-on-surface">Deskripsi</label>
            <textarea id="description" name="description" rows="4" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs font-body text-body-md">{{ old('description', $program->description) }}</textarea>
            @error('description')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="md:col-span-2 flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ route('admin.program-studi.index') }}" class="px-gutter-md py-gutter-xs min-h-[40px] inline-flex items-center rounded-ui border border-light-outline-variant text-light-on-surface font-label text-label-lg">Batal</a>
            <button type="submit" class="px-gutter-lg py-gutter-xs min-h-[40px] rounded-ui bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">Simpan Program</button>
        </div>
    </form>
</section>
@endsection
