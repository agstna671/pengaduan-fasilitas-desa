@extends('layouts.admin')

@section('title', 'Wilayah Dusun — SI-PANDU Desa Mlekang')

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

    .dusun-list {
        display: grid;
        gap: 0.75rem;
    }

    .dusun-card {
        background: rgba(255, 255, 255, 0.72);
        border: 1px solid var(--sp-hairline);
        border-radius: 12px;
        overflow: hidden;
    }

    .dusun-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.65rem 1rem;
        background: rgba(30, 86, 61, 0.05);
        border-bottom: 1px solid var(--sp-hairline);
    }

    .dusun-title {
        font-weight: 700;
        font-size: 0.9rem;
        color: var(--sp-text);
        margin: 0;
    }

    .dusun-meta {
        font-size: 0.76rem;
        color: var(--sp-muted);
    }

    .rt-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.58rem 1rem;
        border-bottom: 1px solid var(--sp-hairline);
        font-size: 0.83rem;
    }

    .rt-row:last-child {
        border-bottom: 0;
    }

    .rt-left {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.6rem;
        min-width: 0;
    }

    .rt-pill {
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.18rem 0.55rem;
        border-radius: 999px;
        background: rgba(30, 86, 61, 0.09);
        color: #143D2B;
        border: 1px solid rgba(30, 86, 61, 0.16);
        white-space: nowrap;
    }

    .rt-leader {
        color: var(--sp-muted);
        font-size: 0.82rem;
    }

    .rt-right {
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        margin-left: auto;
    }

    .btn-sp-outline {
        background-color: rgba(255, 255, 255, 0.82);
        border: 1px solid rgba(24, 61, 43, 0.16);
        color: var(--sp-text);
        font-size: 0.75rem;
        font-weight: 500;
        padding: 0.22rem 0.62rem;
        border-radius: 7px;
        text-decoration: none;
    }

    .btn-sp-outline:hover {
        background-color: #FFFFFF;
        color: var(--sp-text);
    }

    .btn-sp-danger {
        background-color: rgba(255, 255, 255, 0.82);
        border: 1px solid rgba(220, 38, 38, 0.24);
        color: #B91C1C;
        font-size: 0.75rem;
        font-weight: 500;
        padding: 0.22rem 0.62rem;
        border-radius: 7px;
    }

    .btn-sp-danger:hover {
        background-color: #FEF2F2;
        color: #991B1B;
    }
</style>
@endpush

@section('content')
    @php
        $hamletCollection = $hamlets instanceof \Illuminate\Pagination\AbstractPaginator
            ? $hamlets->getCollection()
            : collect($hamlets);
        $groupedHamlets = $hamletCollection->groupBy(fn ($item) => $item->name ?: 'Tanpa Dusun');
    @endphp

    <div class="sp-panel-header">
        <div>
            <h1 class="sp-panel-title">Wilayah Dusun</h1>
            <p class="sp-panel-desc">Kelola data dusun, RT/RW, dan nama Ketua RT di Desa Mlekang.</p>
        </div>
        <a href="{{ route('admin.hamlets.create') }}" class="btn-sp-primary">+ Tambah Wilayah</a>
    </div>

    <div class="dusun-list">
        @forelse ($groupedHamlets as $dusunName => $items)
            @php
                $totalReports = $items->sum(fn ($h) => (int) ($h->reports_count ?? 0));
            @endphp

            <section class="dusun-card">
                <div class="dusun-head">
                    <h2 class="dusun-title">{{ $dusunName }}</h2>
                    <div class="dusun-meta">
                        {{ $items->count() }} RT/RW &middot; {{ $totalReports }} laporan
                    </div>
                </div>

                @foreach ($items as $hamlet)
                    <div class="rt-row">
                        <div class="rt-left">
                            <span class="rt-pill">{{ $hamlet->rt_rw ?: '-' }}</span>
                            <span class="rt-leader">
                                Ketua RT: <strong class="text-dark fw-semibold">{{ $hamlet->head_name ?: '-' }}</strong>
                            </span>
                        </div>

                        <div class="rt-right">
                            <span class="text-muted small">{{ (int) ($hamlet->reports_count ?? 0) }} laporan</span>
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.hamlets.edit', $hamlet) }}" class="btn-sp-outline">Edit</a>
                                <form action="{{ route('admin.hamlets.destroy', $hamlet) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data wilayah ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sp-danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </section>
        @empty
            <div class="sp-card p-4 text-center text-muted">Belum ada data wilayah.</div>
        @endforelse
    </div>
@endsection