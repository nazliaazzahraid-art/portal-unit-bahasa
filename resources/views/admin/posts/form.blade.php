@extends('layouts.admin')

@section('title', ($isEdit ?? false ? 'Ubah Konten' : 'Tambah Konten') . ' - Panel Admin UPT Bahasa')
@section('activeAdmin', 'berita')
@section('header', $isEdit ?? false ? 'Ubah Berita & Pengumuman' : 'Tambah Berita & Pengumuman')

@section('content')
<section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
        <h2 class="font-headline text-title-lg text-light-primary">{{ $isEdit ?? false ? 'Form Ubah Konten' : 'Form Tambah Konten Baru' }}</h2>
        <a href="{{ route('admin.berita.index') }}" class="font-label text-label-md text-light-primary hover:underline">Kembali ke daftar</a>
    </div>

    <form method="POST" action="{{ $isEdit ?? false ? route('admin.berita.update', $post) : route('admin.berita.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        @csrf
        @if ($isEdit ?? false)
            @method('PUT')
        @endif

        <div class="flex flex-col gap-gutter-xs">
            <label for="type" class="font-label text-label-md text-light-on-surface">Jenis</label>
            <select id="type" name="type" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
                @foreach (\App\Models\Post::TYPES as $type)
                    <option value="{{ $type }}" @selected(old('type', $post->type) === $type)>{{ \App\Models\Post::TYPE_LABELS[$type] }}</option>
                @endforeach
            </select>
            @error('type')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="published_at" class="font-label text-label-md text-light-on-surface">Tanggal Terbit</label>
            <input id="published_at" name="published_at" type="date" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d')) }}" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('published_at')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="title" class="font-label text-label-md text-light-on-surface">Judul</label>
            <input id="title" name="title" type="text" value="{{ old('title', $post->title) }}" required maxlength="255" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('title')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="slug" class="font-label text-label-md text-light-on-surface">Slug (opsional, otomatis dari judul)</label>
            <input id="slug" name="slug" type="text" value="{{ old('slug', $post->slug) }}" maxlength="255" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('slug')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-xs">
            <label for="image" class="font-label text-label-md text-light-on-surface">Path Gambar (opsional)</label>
            <input id="image" name="image" type="text" value="{{ old('image', $post->image) }}" maxlength="255" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('image')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="md:col-span-2 flex flex-col gap-gutter-xs">
            <label for="content" class="font-label text-label-md text-light-on-surface">Konten</label>
            <textarea id="content" name="content" rows="8" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs font-body text-body-md">{{ old('content', $post->content) }}</textarea>
            @error('content')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="md:col-span-2 flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ route('admin.berita.index') }}" class="px-gutter-md py-gutter-xs min-h-[40px] inline-flex items-center rounded-ui border border-light-outline-variant text-light-on-surface font-label text-label-lg">Batal</a>
            <button type="submit" class="px-gutter-lg py-gutter-xs min-h-[40px] rounded-ui bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">Simpan Konten</button>
        </div>
    </form>
</section>
@endsection
