@extends('layouts.admin')

@section('title', ($isEdit ?? false ? 'Ubah Jadwal Tes' : 'Tambah Jadwal Tes') . ' - Panel Admin UPT Bahasa')
@section('activeAdmin', 'jadwal-tes')
@section('header', $isEdit ?? false ? 'Ubah Jadwal Tes' : 'Tambah Jadwal Tes')

@section('content')
<section class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
        <h2 class="font-headline text-title-lg text-light-primary">{{ $isEdit ?? false ? 'Form Ubah Jadwal Tes' : 'Form Tambah Jadwal Tes Baru' }}</h2>
        <a href="{{ route('admin.jadwal-tes.index') }}" class="font-label text-label-md text-light-primary hover:underline">Kembali ke daftar</a>
    </div>

    <form method="POST" action="{{ $isEdit ?? false ? route('admin.jadwal-tes.update', $test) : route('admin.jadwal-tes.store') }}" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter-md">
        @csrf
        @if ($isEdit ?? false)
            @method('PUT')
        @endif

        <div class="flex flex-col gap-gutter-xs">
            <label for="name" class="font-label text-label-md text-light-on-surface">Nama Tes</label>
            <input id="name" name="name" type="text" value="{{ old('name', $test->name) }}" required maxlength="255" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('name')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="type" class="font-label text-label-md text-light-on-surface">Jenis Tes</label>
            <select id="type" name="type" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
                @foreach (\App\Models\LanguageTest::TYPES as $type)
                    <option value="{{ $type }}" @selected(old('type', $test->type) === $type)>{{ \App\Models\LanguageTest::TYPE_LABELS[$type] }}</option>
                @endforeach
            </select>
            @error('type')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="location" class="font-label text-label-md text-light-on-surface">Lokasi</label>
            <input id="location" name="location" type="text" value="{{ old('location', $test->location) }}" required maxlength="255" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('location')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="test_date" class="font-label text-label-md text-light-on-surface">Tanggal Tes</label>
            <input id="test_date" name="test_date" type="date" value="{{ old('test_date', optional($test->test_date)->format('Y-m-d')) }}" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('test_date')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="start_time" class="font-label text-label-md text-light-on-surface">Jam Mulai (WIB)</label>
            <input id="start_time" name="start_time" type="time" value="{{ old('start_time', str_replace('.', ':', (string) $test->start_time)) }}" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('start_time')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="end_time" class="font-label text-label-md text-light-on-surface">Jam Selesai (WIB)</label>
            <input id="end_time" name="end_time" type="time" value="{{ old('end_time', str_replace('.', ':', (string) $test->end_time)) }}" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('end_time')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="registration_deadline" class="font-label text-label-md text-light-on-surface">Batas Pendaftaran</label>
            <input id="registration_deadline" name="registration_deadline" type="date" value="{{ old('registration_deadline', optional($test->registration_deadline)->format('Y-m-d')) }}" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
            @error('registration_deadline')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="fee" class="font-label text-label-md text-light-on-surface">Tarif (Rp)</label>
            <input id="fee" name="fee" type="number" min="0" value="{{ old('fee', $test->fee) }}" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md tabular-nums">
            @error('fee')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="quota" class="font-label text-label-md text-light-on-surface">Kuota</label>
            <input id="quota" name="quota" type="number" min="0" value="{{ old('quota', $test->quota) }}" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md tabular-nums">
            @error('quota')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="registered_count" class="font-label text-label-md text-light-on-surface">Peserta Terdaftar</label>
            <input id="registered_count" name="registered_count" type="number" min="0" value="{{ old('registered_count', $test->registered_count) }}" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md tabular-nums">
            @error('registered_count')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="status" class="font-label text-label-md text-light-on-surface">Status</label>
            <select id="status" name="status" required class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs min-h-[40px] font-body text-body-md">
                @foreach (\App\Models\LanguageTest::STATUSES as $status)
                    <option value="{{ $status }}" @selected(old('status', $test->status) === $status)>{{ $status }}</option>
                @endforeach
            </select>
            @error('status')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="md:col-span-2 xl:col-span-3 flex flex-col gap-gutter-xs">
            <label for="description" class="font-label text-label-md text-light-on-surface">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="rounded-ui border border-light-outline-variant bg-light-surface px-gutter-sm py-gutter-xs font-body text-body-md">{{ old('description', $test->description) }}</textarea>
            @error('description')<span class="font-label text-label-sm text-light-error">{{ $message }}</span>@enderror
        </div>

        <div class="md:col-span-2 xl:col-span-3 flex items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ route('admin.jadwal-tes.index') }}" class="px-gutter-md py-gutter-xs min-h-[40px] inline-flex items-center rounded-ui border border-light-outline-variant text-light-on-surface font-label text-label-lg">Batal</a>
            <button type="submit" class="px-gutter-lg py-gutter-xs min-h-[40px] rounded-ui bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">Simpan Jadwal</button>
        </div>
    </form>
</section>
@endsection
