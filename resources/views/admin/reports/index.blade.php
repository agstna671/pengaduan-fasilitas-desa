@extends('layouts.admin')

@section('title', 'Data Pengaduan — SI-PANDU Desa Mlekang')

@push('styles')
<style>
    .page-head-card {
        background: linear-gradient(95deg, rgba(255, 255, 255, 0.72) 0%, rgba(255, 255, 255, 0.62) 60%, rgba(215, 234, 222, 0.65) 100%);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.72);
        box-shadow: 0 4px 18px rgba(21, 58, 41, 0.05);
        border-radius: 14px;
        padding: 1.15rem 1.4rem;
        margin-bottom: 1rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .page-head-title {
        font-size: 1.35rem;
        font-weight: 700;
        color: #17231D;
        margin: 0 0 0.15rem;
        letter-spacing: -0.02em;
    }

    .page-head-sub {
        font-size: 0.84rem;
        color: var(--sp-muted);
        margin: 0;
    }

    .archive-tabs {
        display: inline-flex;
        gap: 0.35rem;
        padding: 0.25rem;
        border-radius: 10px;
        background-color: rgba(30, 86, 61, 0.06);
        border: 1px solid var(--sp-hairline);
        margin-bottom: 0.85rem;
    }

    .archive-tab {
        padding: 0.34rem 0.78rem;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--sp-muted);
        text-decoration: none;
    }

    .archive-tab.active {
        background-color: var(--sp-sidebar-top, #1E563D);
        color: #FFFFFF;
    }

    .sp-input {
        font-size: 0.82rem;
        padding: 0.45rem 0.75rem;
        border-radius: 9px;
        border: 1px solid rgba(24, 61, 43, 0.16);
        background-color: rgba(255, 255, 255, 0.75);
        color: var(--sp-text);
    }

    .sp-input:focus {
        outline: none;
        border-color: var(--sp-sidebar-top);
        background-color: rgba(255, 255, 255, 0.96);
        box-shadow: 0 0 0 3px rgba(30, 86, 61, 0.10);
    }

    .pill-status {
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.2rem 0.64rem;
        border-radius: 999px;
        display: inline-block;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .pill-menunggu {
        background-color: #FEF3C7;
        color: #92400E;
    }

    .pill-diproses {
        background-color: #DBEAFE;
        color: #1E40AF;
    }

    .pill-selesai {
        background-color: #DCFCE7;
        color: #166534;
    }

    .pill-arsip {
        background-color: #E5E7EB;
        color: #374151;
        margin-left: 0.25rem;
    }

    .sp-table thead th {
        color: var(--sp-muted);
        font-size: 0.76rem;
        font-weight: 600;
        padding: 0.7rem 0.95rem;
        border-top: 1px solid var(--sp-hairline);
        border-bottom: 1px solid var(--sp-hairline);
        white-space: nowrap;
    }

    .sp-table tbody td {
        padding: 0.72rem 0.95rem;
        font-size: 0.84rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--sp-hairline);
    }

    .sp-table tbody tr:last-child td {
        border-bottom: 0;
    }
</style>
@endpush

@section('content')
    @php
        $currentArchive = $archiveFilter ?? $request->query('archive', 'active');
        $activeTotal = $activeCount ?? \App\Models\Report::whereNull('archived_at')->count();
        $archivedTotal = $archivedCount ?? \App\Models\Report::whereNotNull('archived_at')->count();
        $allTotal = $allCount ?? ($activeTotal + $archivedTotal);
    @endphp

    <div class="page-head-card sp-seq">
        <div>
            <h1 class="page-head-title">Data Pengaduan</h1>
            <p class="page-head-sub">
                {{ $currentArchive === 'archived'
                    ? 'Daftar laporan yang telah diarsipkan (tidak dihitung pada laporan aktif)'
                    : 'Kelola seluruh laporan fasilitas warga dan catat tindak lanjut penanganan' }}
            </p>
        </div>
        <div class="text-muted small">
            Total tampil: <strong class="text-dark">{{ $reports->total() }}</strong> laporan
        </div>
    </div>

    <div class="archive-tabs sp-seq" role="tablist" aria-label="Filter arsip pengaduan">
        <a href="{{ route('admin.reports.index', array_merge(request()->except(['archive', 'page']), ['archive' => 'active'])) }}"
           class="archive-tab {{ $currentArchive === 'active' ? 'active' : '' }}">
            Aktif ({{ $activeTotal }})
        </a>
        <a href="{{ route('admin.reports.index', array_merge(request()->except(['archive', 'page']), ['archive' => 'archived'])) }}"
           class="archive-tab {{ $currentArchive === 'archived' ? 'active' : '' }}">
            Arsip ({{ $archivedTotal }})
        </a>
        <a href="{{ route('admin.reports.index', array_merge(request()->except(['archive', 'page']), ['archive' => 'all'])) }}"
           class="archive-tab {{ $currentArchive === 'all' ? 'active' : '' }}">
            Semua ({{ $allTotal }})
        </a>
    </div>

    <div class="sp-card sp-seq overflow-hidden">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="p-3 border-bottom" style="border-color: var(--sp-hairline) !important;">
            <input type="hidden" name="archive" value="{{ $currentArchive }}">
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" name="q" value="{{ request('q') }}" class="sp-input w-100" placeholder="Cari kode tiket, judul, atau pelapor...">
                </div>
                <div class="col-6 col-md-2">
                    <select name="status" class="sp-input w-100">
                        <option value="">Semua Status</option>
                        <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <select name="category_id" class="sp-input w-100">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="hamlet_id" class="sp-input w-100">
                        <option value="">Semua Dusun</option>
                        @foreach ($hamlets as $hamlet)
                            <option value="{{ $hamlet->id }}" {{ (string) request('hamlet_id') === (string) $hamlet->id ? 'selected' : '' }}>
                                {{ $hamlet->name }} ({{ $hamlet->rt_rw }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-1">
                    <button type="submit" class="btn-sp-primary w-100 py-2 px-2">Filter</button>
                </div>
            </div>
            @if (request()->hasAny(['q', 'status', 'category_id', 'hamlet_id']))
                <div class="mt-2">
                    <a href="{{ route('admin.reports.index', ['archive' => $currentArchive]) }}" class="small text-decoration-none text-muted">
                        Reset filter
                    </a>
                </div>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table sp-table mb-0">
                <thead>
                    <tr>
                        <th>No. Tiket</th>
                        <th>Judul &amp; Pelapor</th>
                        <th>Kategori</th>
                        <th>Wilayah</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        @php
                            $pillClass = match ($report->status) {
                                'selesai' => 'pill-selesai',
                                'diproses' => 'pill-diproses',
                                default => 'pill-menunggu',
                            };
                        @endphp
                        <tr>
                            <td class="fw-medium text-muted" style="font-size: 0.78rem; white-space: nowrap;">
                                {{ $report->ticket_code }}
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $report->title }}</div>
                                <div class="text-muted" style="font-size: 0.76rem;">{{ $report->reporter_name }}</div>
                            </td>
                            <td class="text-muted">{{ $report->category->name ?? '-' }}</td>
                            <td class="text-muted">
                                {{ $report->hamlet->name ?? '-' }}
                                @if (!empty($report->hamlet?->rt_rw))
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $report->hamlet->rt_rw }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="pill-status {{ $pillClass }}">{{ $report->status }}</span>
                                @if (!empty($report->archived_at))
                                    <span class="pill-status pill-arsip">Arsip</span>
                                @endif
                            </td>
                            <td class="text-muted" style="white-space: nowrap;">
                                {{ $report->reported_at?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td class="text-end" style="white-space: nowrap;">
                                <a href="{{ route('admin.reports.show', $report) }}" class="btn-sp-secondary py-1 px-3" style="font-size: 0.76rem;">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                {{ $currentArchive === 'archived'
                                    ? 'Belum ada laporan yang diarsipkan.'
                                    : 'Tidak ada data pengaduan yang sesuai dengan filter.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($reports->hasPages())
            <div class="p-3 border-top" style="border-color: var(--sp-hairline) !important;">
                {{ $reports->links() }}
            </div>
        @endif
    </div>
@endsection