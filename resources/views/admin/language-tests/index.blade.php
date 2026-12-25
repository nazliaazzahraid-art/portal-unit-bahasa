@extends('layouts.admin')

@section('title', 'Kelola Jadwal Tes - Panel Admin UPT Bahasa')
@section('activeAdmin', 'jadwal-tes')
@section('header', 'Kelola Jadwal Tes')

@section('headerActions')
<a href="{{ route('admin.jadwal-tes.create') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-[40px] rounded-ui bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
    <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
    <span class="hidden sm:inline">Tambah Jadwal</span>
</a>
@endsection

@section('content')
<div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-light-surface-container border-b border-light-outline-variant">
            <tr>
                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Nama Tes</th>
                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Tanggal &amp; Jam</th>
                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Lokasi</th>
                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Tarif</th>
                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Kuota</th>
                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary">Status</th>
                <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-md text-light-primary text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-light-outline-variant">
            @forelse ($tests as $test)
                <tr class="hover:bg-light-surface-container-low">
                    <td class="px-gutter-md py-gutter-md font-title text-title-md text-light-on-surface">{{ $test->name }}</td>
                    <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $test->formatted_test_date }} &bull; {{ $test->time_range_label }}</td>
                    <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant">{{ $test->location }}</td>
                    <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface tabular-nums">{{ $test->formatted_fee }}</td>
                    <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $test->quota_summary }}</td>
                    <td class="px-gutter-md py-gutter-md">
                        <span @class([
                            'inline-flex px-gutter-sm py-gutter-xs rounded-full font-label text-label-md',
                            'bg-success-container text-on-success-container' => $test->isOpen(),
                            'bg-light-error-container text-light-on-error-container' => ! $test->isOpen(),
                        ])>{{ $test->status }}</span>
                    </td>
                    <td class="px-gutter-md py-gutter-md text-right">
                        <div class="inline-flex items-center gap-gutter-xs">
                            <a href="{{ route('admin.jadwal-tes.edit', $test) }}" class="px-gutter-sm py-gutter-xs rounded-ui border border-light-outline-variant text-light-primary font-label text-label-md hover:bg-light-surface-container">Ubah</a>
                            <button type="button" @click="confirmDelete = { open: true, action: @js(route('admin.jadwal-tes.destroy', $test)), name: @js($test->name) }" class="px-gutter-sm py-gutter-xs rounded-ui border border-light-outline-variant text-light-error font-label text-label-md hover:bg-light-error-container">Hapus</button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-gutter-md py-gutter-lg font-body text-body-md text-light-on-surface-variant">Belum ada jadwal tes.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
