@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori Pengaduan')

@section('content')
<div class="card-desa motion-card p-4 p-md-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="h5 fw-bold mb-0">Edit Kategori</h2>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">Kembali</a>
    </div>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-12">
                <label for="name" class="form-label small fw-medium">Nama Kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
            </div>
            <div class="col-12">
                <label for="description" class="form-label small fw-medium">Keterangan (Opsional)</label>
                <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="col-12 pt-2 d-flex gap-2">
                <button type="submit" class="btn btn-desa px-4 py-2 rounded-3 fw-medium">Simpan Perubahan</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection