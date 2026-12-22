@extends('layouts.admin')

@section('title', 'Dokumentasi Penanganan — SI-PANDU Desa Mlekang')

@section('content')
<div class="sp-panel-header">
    <div>
        <h1 class="sp-panel-title">Dokumentasi Penanganan</h1>
        <p class="sp-panel-desc">Kelola foto hasil perbaikan dan keterangan singkat yang tampil di halaman publik.</p>
    </div>
    <a href="{{ route('admin.documentations.create') }}" class="btn-sp-primary">
        + Tambah Dokumentasi
    </a>
</div>

<div class="sp-card p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr class="text-muted small">
                    <th style="width: 96px;">Foto</th>
                    <th>Judul &amp; Keterangan</th>
                    <th>Wilayah</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    @php
                        $cleanPath = ltrim(preg_replace('#^storage/#', '', (string) $item->photo_path), '/');
                        $imgUrl = \Illuminate\Support\Str::startsWith($cleanPath, ['http://', 'https://'])
                            ? $cleanPath
                            : asset('storage/' . $cleanPath);
                    @endphp
                    <tr>
                        <td>
                            <img
                                src="{{ $imgUrl }}"
                                alt="{{ $item->title }}"
                                style="width: 76px; height: 52px; object-fit: cover; border-radius: 8px; border: 1px solid rgba(24,61,43,0.14);"
                                onerror="this.style.display='none'"
                            >
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $item->title }}</div>
                            @if (filled($item->description))
                                <div class="text-muted small text-truncate" style="max-width: 340px;">
                                    {{ $item->description }}
                                </div>
                            @endif
                        </td>
                        <td class="small">
                            @if ($item->hamlet)
                                {{ $item->hamlet->name }} ({{ $item->hamlet->rt_rw }})
                            @else
                                <span class="text-muted">Desa Mlekang</span>
                            @endif
                        </td>
                        <td class="small">
                            {{ $item->completed_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                        </td>
                        <td>
                            @if ($item->is_published)
                                <span class="badge rounded-pill" style="background-color: #DCFCE7; color: #166534;">Ditampilkan</span>
                            @else
                                <span class="badge rounded-pill" style="background-color: #E2E8F0; color: #475569;">Disembunyikan</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.documentations.edit', $item) }}" class="btn-action-icon btn-action-edit" title="Edit" aria-label="Edit {{ $item->title }}">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9"></path>
                                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                                    </svg>
                                </a>
                                <form action="{{ route('admin.documentations.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus dokumentasi ini beserta fotonya?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-action-icon btn-action-delete" title="Hapus" aria-label="Hapus {{ $item->title }}">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                            <path d="M10 11v6"></path>
                                            <path d="M14 11v6"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada dokumentasi penanganan. Klik <strong>+ Tambah Dokumentasi</strong> untuk menambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($items->hasPages())
        <div class="mt-3">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection