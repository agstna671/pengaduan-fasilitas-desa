@extends('layouts.admin')

@section('title', 'Tindak Lanjut')
@section('page_title', 'Riwayat Tindak Lanjut')

@section('content')
<div class="card-desa motion-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h5 fw-bold mb-1">Daftar Seluruh Tindak Lanjut</h2>
            <div class="small text-secondary">Catatan penanganan lapangan terbaru ditampilkan paling atas.</div>
        </div>
        <a href="{{ route('admin.follow-ups.create') }}" class="btn btn-desa rounded-3 fw-medium">
            + Tambah Tindak Lanjut
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Tiket &amp; Laporan</th>
                    <th>Petugas / Admin</th>
                    <th>Catatan</th>
                    <th>Status Hasil</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($followUps as $item)
                    <tr>
                        <td class="text-nowrap">{{ $item->action_date->format('d/m/Y') }}</td>
                        <td>
                            <div class="font-monospace fw-semibold">{{ $item->report->ticket_code }}</div>
                            <div class="fw-medium">{{ $item->report->title }}</div>
                        </td>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->note }}</td>
                        <td>
                            <span class="badge rounded-pill text-capitalize {{ $item->result_status === 'selesai' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                                {{ $item->result_status }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.reports.show', $item->report) }}" class="btn btn-sm btn-outline-secondary rounded-3">Laporan</a>
                            <a href="{{ route('admin.follow-ups.edit', $item) }}" class="btn btn-sm btn-outline-desa rounded-3">Edit</a>
                            <form action="{{ route('admin.follow-ups.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan tindak lanjut ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">Belum ada data tindak lanjut.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $followUps->links() }}
    </div>
</div>
@endsection