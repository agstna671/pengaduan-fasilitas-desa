@extends('layouts.admin')

@section('title', 'Edit Akun Pengelola — SI-PANDU Desa Mlekang')

@push('styles')
<style>
    .btn-sp-primary {
        background-color: var(--sp-sidebar-top, #1E563D);
        border: 1px solid var(--sp-sidebar-top, #1E563D);
        color: #FFFFFF;
        font-size: 0.84rem;
        font-weight: 600;
        padding: 0.5rem 1.15rem;
        border-radius: 9px;
        transition: background-color 0.15s ease;
    }

    .btn-sp-primary:hover {
        background-color: var(--sp-sidebar-bottom, #143D2B);
        color: #FFFFFF;
    }

    .btn-sp-secondary {
        background-color: rgba(255, 255, 255, 0.78);
        border: 1px solid rgba(24, 61, 43, 0.16);
        color: var(--sp-text);
        font-size: 0.84rem;
        font-weight: 500;
        padding: 0.5rem 1.1rem;
        border-radius: 9px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-sp-secondary:hover {
        background-color: #FFFFFF;
        color: var(--sp-text);
    }

    .sp-panel .form-control {
        border-radius: 9px;
        border-color: rgba(24, 61, 43, 0.15);
        font-size: 0.86rem;
        padding: 0.5rem 0.75rem;
    }

    .sp-panel .form-control:focus {
        border-color: var(--sp-sidebar-top, #1E563D);
        box-shadow: 0 0 0 3px rgba(30, 86, 61, 0.12);
        background-color: rgba(255, 255, 255, 0.92);
    }
</style>
@endpush

@section('content')
    <div class="sp-panel-header">
        <div>
            <h1 class="sp-panel-title">Edit Akun Pengelola</h1>
            <p class="sp-panel-desc">Perbarui informasi akun administrator desa untuk akses SI-PANDU.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn-sp-secondary">Kembali</a>
    </div>

    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label small fw-semibold">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="password" class="form-label small fw-semibold">Kata Sandi Baru <span class="text-muted fw-normal">(Kosongkan jika tidak diubah)</span></label>
                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
            </div>

            <div class="col-12 pt-2 d-flex flex-wrap gap-2">
                <button type="submit" class="btn-sp-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.users.index') }}" class="btn-sp-secondary">Batal</a>
            </div>
        </div>
    </form>
@endsection