@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page_title', 'Tambah Kategori Pengaduan')

@section('content')
<div class="card-desa motion-card p-4 p-md-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h5 fw-bold mb-0">Tambah Kategori Baru</h2>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">Kembali</a>
    </div>

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label for="name" class="form-label small fw-medium">Nama Kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="col-12">
                <label for="description" class="form-label small fw-medium">Keterangan (Opsional)</label>
                <textarea id="description" name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
            </div>
            <div class="col-12 pt-2 d-flex gap-2">
                <button type="submit" class="btn btn-desa px-4 py-2 rounded-3 fw-medium">Simpan</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection