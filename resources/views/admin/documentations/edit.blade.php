@extends('layouts.admin')

@section('title', 'Edit Dokumentasi Penanganan — SI-PANDU Desa Mlekang')

@section('content')
@php
    $cleanPath = ltrim(preg_replace('#^storage/#', '', (string) $documentation->photo_path), '/');
    $imgUrl = \Illuminate\Support\Str::startsWith($cleanPath, ['http://', 'https://'])
        ? $cleanPath
        : asset('storage/' . $cleanPath);
@endphp

<div class="sp-panel-header">
    <div>
        <h1 class="sp-panel-title">Edit Dokumentasi Penanganan</h1>
        <p class="sp-panel-desc">Perbarui judul, keterangan, foto hasil, atau status tayang di publik.</p>
    </div>
    <a href="{{ route('admin.documentations.index') }}" class="btn-sp-secondary">
        &larr; Kembali
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger rounded-3 mb-3">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="sp-card p-4" style="max-width: 720px;">
    <form action="{{ route('admin.documentations.update', $documentation) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label fw-semibold small">Judul Hasil Penanganan</label>
            <input type="text" id="title" name="title" value="{{ old('title', $documentation->title) }}" class="form-control" required>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="hamlet_id" class="form-label fw-semibold small">Wilayah Dusun (Opsional)</label>
                <select id="hamlet_id" name="hamlet_id" class="form-select">
                    <option value="">Umum / Desa Mlekang</option>
                    @foreach ($hamlets as $hamlet)
                        <option value="{{ $hamlet->id }}" @selected(old('hamlet_id', $documentation->hamlet_id) == $hamlet->id)>
                            {{ $hamlet->name }} ({{ $hamlet->rt_rw }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="completed_at" class="form-label fw-semibold small">Tanggal Selesai (Opsional)</label>
                <input type="date" id="completed_at" name="completed_at" value="{{ old('completed_at', optional($documentation->completed_at)->format('Y-m-d')) }}" class="form-control">
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label fw-semibold small">Keterangan Singkat (Opsional)</label>
            <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $documentation->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold small d-block">Foto Saat Ini</label>
            <img
                src="{{ $imgUrl }}"
                alt="{{ $documentation->title }}"
                style="max-width: 240px; max-height: 160px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(24,61,43,0.16);"
                onerror="this.style.display='none'"
            >
        </div>

        <div class="mb-3">
            <label for="photo" class="form-label fw-semibold small">Ganti Foto Hasil (Opsional)</label>
            <input type="file" id="photo" name="photo" accept="image/jpg,image/jpeg,image/png,image/webp" class="form-control">
            <div class="form-text">Kosongkan jika tidak ingin mengganti foto. Maksimal 4 MB.</div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="is_published" name="is_published" value="1" @checked(old('is_published', $documentation->is_published))>
            <label class="form-check-label small fw-semibold" for="is_published">
                Tampilkan di halaman publik
            </label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-sp-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.documentations.index') }}" class="btn-sp-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection