@extends('layouts.admin')

@section('title', 'Fasilitas - Panel Admin UPT Bahasa')
@section('activeAdmin', 'fasilitas')
@section('header', 'Fasilitas')

@section('headerActions')
<a href="{{ route('admin.fasilitas.create') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-[40px] rounded-ui bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
    <span class="hidden sm:inline">Tambah Fasilitas</span>
</a>
@endsection

@section('content')
<div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-light-surface-container border-b border-light-outline-variant">
            <tr>
                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Nama Fasilitas</th>
                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Deskripsi</th>
                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant">
            @forelse ($facilities as $facility)
                <tr class="hover:bg-light-surface-container-low">
                    <td class="px-gutter-md py-gutter-md font-title text-title-md text-light-on-surface">{{ $facility->name }}</td>
                    <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($facility->description, 110) }}</td>
                    <td class="px-gutter-md py-gutter-md text-right">
                        <div class="inline-flex items-center gap-gutter-xs">
                            <a href="{{ route('admin.fasilitas.edit', $facility) }}" class="px-gutter-sm py-gutter-xs rounded-ui border border-light-outline-variant text-light-primary font-label text-label-md hover:bg-light-surface-container">Ubah</a>
                            <button type="button" @click="confirmDelete = { open: true, action: @js(route('admin.fasilitas.destroy', $facility)), name: @js($facility->name) }" class="px-gutter-sm py-gutter-xs rounded-ui border border-light-outline-variant text-light-error font-label text-label-md hover:bg-light-error-container">Hapus</button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-gutter-md py-gutter-lg font-body text-body-md text-light-on-surface-variant">Belum ada fasilitas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
