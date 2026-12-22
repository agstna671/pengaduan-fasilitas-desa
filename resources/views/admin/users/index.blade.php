@extends('layouts.admin')

@section('title', 'Akun Pengelola — SI-PANDU Desa Mlekang')

@push('styles')
<style>
    .btn-sp-primary {
        background-color: var(--sp-sidebar-top, #1E563D);
        border: 1px solid var(--sp-sidebar-top, #1E563D);
        color: #FFFFFF;
        font-size: 0.82rem;
        font-weight: 600;
        padding: 0.45rem 0.95rem;
        border-radius: 9px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: background-color 0.15s ease;
    }

    .btn-sp-primary:hover {
        background-color: var(--sp-sidebar-bottom, #143D2B);
        color: #FFFFFF;
    }

    .sp-users-table thead th {
        color: var(--sp-muted);
        font-size: 0.76rem;
        font-weight: 600;
        padding: 0.72rem 0.9rem;
        border-top: 1px solid var(--sp-hairline);
        border-bottom: 1px solid var(--sp-hairline);
        white-space: nowrap;
    }

    .sp-users-table tbody td {
        padding: 0.8rem 0.9rem;
        font-size: 0.84rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--sp-hairline);
    }

    .sp-users-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .btn-sp-outline {
        background-color: rgba(255, 255, 255, 0.78);
        border: 1px solid rgba(24, 61, 43, 0.16);
        color: var(--sp-text);
        font-size: 0.77rem;
        font-weight: 500;
        padding: 0.28rem 0.7rem;
        border-radius: 7px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-sp-outline:hover {
        background-color: #FFFFFF;
        color: var(--sp-text);
    }

    .btn-sp-danger {
        background-color: rgba(255, 255, 255, 0.78);
        border: 1px solid rgba(220, 38, 38, 0.25);
        color: #B91C1C;
        font-size: 0.77rem;
        font-weight: 500;
        padding: 0.28rem 0.7rem;
        border-radius: 7px;
    }

    .btn-sp-danger:hover {
        background-color: #FEF2F2;
        color: #991B1B;
    }
</style>
@endpush

@section('content')
    <div class="sp-panel-header">
        <div>
            <h1 class="sp-panel-title">Akun Pengelola</h1>
            <p class="sp-panel-desc">Kelola akun administrator desa yang memiliki akses masuk ke sistem SI-PANDU.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn-sp-primary">
            + Tambah Pengelola
        </a>
    </div>

    <div class="table-responsive rounded-3 overflow-hidden border" style="border-color: var(--sp-hairline) !important;">
        <table class="table sp-users-table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 64px;">No</th>
                    <th>Nama Pengelola</th>
                    <th>Email</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $index => $user)
                    <tr>
                        <td class="text-muted">{{ $users->firstItem() + $index }}</td>
                        <td class="fw-semibold text-dark">
                            {{ $user->name }}
                            @if (auth()->id() === $user->id)
                                <span class="ms-1 px-2 py-0.5 rounded-pill" style="font-size: 0.69rem; background-color: #E3F3E8; color: #1E6B43;">Akun Anda</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn-sp-outline">Edit</a>
                            @if (auth()->id() !== $user->id)
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Hapus akun pengelola ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sp-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada data akun pengelola.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($users->hasPages())
        <div class="mt-3">
            {{ $users->links() }}
        </div>
    @endif
@endsection