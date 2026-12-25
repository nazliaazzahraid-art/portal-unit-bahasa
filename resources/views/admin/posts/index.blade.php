@extends('layouts.admin')

@section('title', 'Berita & Pengumuman - Panel Admin UPT Bahasa')
@section('activeAdmin', 'berita')
@section('header', 'Berita & Pengumuman')

@section('headerActions')
<a href="{{ route('admin.berita.create') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-[40px] rounded-ui bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
    <span class="hidden sm:inline">Tambah Konten</span>
</a>
@endsection

@section('content')
<div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-light-surface-container border-b border-light-outline-variant">
            <tr>
                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Judul</th>
                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Jenis</th>
                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Tanggal Terbit</th>
                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant">
            @forelse ($posts as $post)
                <tr class="hover:bg-light-surface-container-low">
                    <td class="px-gutter-md py-gutter-md font-title text-title-md text-light-on-surface">{{ $post->title }}</td>
                    <td class="px-gutter-md py-gutter-md">
                        <span @class([
                            'inline-flex px-gutter-sm py-gutter-xs rounded-full font-label text-label-md',
                            'bg-success-container text-on-success-container' => $post->type === \App\Models\Post::TYPE_PENGUMUMAN,
                            'bg-light-surface-container text-light-primary' => $post->type !== \App\Models\Post::TYPE_PENGUMUMAN,
                        ])>{{ $post->type_label }}</span>
                    </td>
                    <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $post->formatted_published_date }}</td>
                    <td class="px-gutter-md py-gutter-md text-right">
                        <div class="inline-flex items-center gap-gutter-xs">
                            <a href="{{ route('posts.show', $post->slug) }}" class="px-gutter-sm py-gutter-xs rounded-ui border border-light-outline-variant text-light-primary font-label text-label-md hover:bg-light-surface-container">Lihat</a>
                            <a href="{{ route('admin.berita.edit', $post) }}" class="px-gutter-sm py-gutter-xs rounded-ui border border-light-outline-variant text-light-primary font-label text-label-md hover:bg-light-surface-container">Ubah</a>
                            <button type="button" @click="confirmDelete = { open: true, action: @js(route('admin.berita.destroy', $post)), name: @js($post->title) }" class="px-gutter-sm py-gutter-xs rounded-ui border border-light-outline-variant text-light-error font-label text-label-md hover:bg-light-error-container">Hapus</button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-gutter-md py-gutter-lg font-body text-body-md text-light-on-surface-variant">Belum ada berita atau pengumuman.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
