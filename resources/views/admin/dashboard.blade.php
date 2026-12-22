@extends('layouts.admin')

@section('title', 'Dashboard — SI-PANDU Desa Mlekang')

@push('styles')
<style>
    .dash-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding-bottom: 1.15rem;
        margin-bottom: 1.25rem;
        border-bottom: 1px solid var(--sp-hairline);
    }

    .dash-title {
        margin: 0;
        font-size: 1.45rem;
        font-weight: 700;
        color: #17231D;
        letter-spacing: -0.02em;
    }

    .dash-sub {
        margin: 0.2rem 0 0;
        font-size: 0.85rem;
        color: var(--sp-muted);
    }

    /* KPI terbuka: satu baris dengan pemisah tipis */
    .kpi-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        padding: 0.35rem 0 1.35rem;
        margin-bottom: 1.4rem;
        border-bottom: 1px solid var(--sp-hairline);
    }

    @media (max-width: 1199.98px) {
        .kpi-strip {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            row-gap: 1rem;
        }
    }

    @media (max-width: 575.98px) {
        .kpi-strip {
            grid-template-columns: 1fr;
        }
    }

    .kpi-item {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding: 0.45rem 1.1rem;
        border-right: 1px solid var(--sp-hairline);
    }

    .kpi-item:first-child {
        padding-left: 0.25rem;
    }

    .kpi-item:last-child {
        border-right: 0;
    }

    .kpi-item--alert {
        background: linear-gradient(90deg, rgba(254, 243, 199, 0.38) 0%, transparent 100%);
        border-radius: 10px;
    }

    @media (max-width: 1199.98px) {
        .kpi-item {
            border-right: 0;
            padding: 0.35rem 0.5rem;
        }
    }

    .kpi-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .kpi-icon--total { background-color: #E3F3E8; color: #1E6B43; }
    .kpi-icon--waiting { background-color: #FEF3C7; color: #B45309; }
    .kpi-icon--process { background-color: #DBEAFE; color: #1D4ED8; }
    .kpi-icon--done { background-color: #DCFCE7; color: #15803D; }

    .kpi-val {
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1.05;
        color: #18221D;
        font-variant-numeric: tabular-nums;
    }

    .kpi-lbl {
        font-size: 0.8rem;
        font-weight: 600;
        color: #26332C;
        margin-top: 0.14rem;
    }

    .kpi-hint {
        font-size: 0.72rem;
        color: var(--sp-muted);
    }

    .dash-grid-mid {
        padding-bottom: 1.45rem;
        margin-bottom: 1.35rem;
        border-bottom: 1px solid var(--sp-hairline);
    }

    /* Grafik tunggal lebih lega */
    .chart-surface {
        padding: 1.05rem 1.2rem;
        height: 100%;
        min-height: 248px;
        background: rgba(255, 255, 255, 0.76);
        border: 1px solid var(--sp-hairline);
        border-radius: 12px;
        display: flex;
        flex-direction: column;
    }

    .chart-range-pill {
        font-size: 0.72rem;
        font-weight: 600;
        color: #1E6B43;
        background-color: #E3F3E8;
        padding: 0.22rem 0.65rem;
        border-radius: 999px;
        white-space: nowrap;
    }

    /* Aktivitas lebih terbuka (list bersih, tanpa kotak ganda) */
    .activity-stream {
        padding: 0.25rem 0.25rem 0.25rem 1rem;
        height: 100%;
        border-left: 1px solid var(--sp-hairline);
    }

    @media (max-width: 991.98px) {
        .activity-stream {
            border-left: 0;
            border-top: 1px solid var(--sp-hairline);
            padding: 1rem 0 0;
        }
    }

    .clean-block-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: #18221D;
        margin: 0;
    }

    .clean-block-sub {
        font-size: 0.75rem;
        color: var(--sp-muted);
        margin-top: 0.1rem;
    }

    .activity-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.65rem;
        padding: 0.65rem 0;
        border-bottom: 1px dashed rgba(24, 61, 43, 0.14);
        font-size: 0.8rem;
        min-width: 0;
    }

    .activity-item > div {
        min-width: 0;
    }

    .activity-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .activity-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-top: 0.35rem;
        flex-shrink: 0;
    }

    .pill-status {
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.18rem 0.62rem;
        border-radius: 999px;
        display: inline-block;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .pill-menunggu { background-color: #FEF3C7; color: #92400E; }
    .pill-diproses { background-color: #DBEAFE; color: #1E40AF; }
    .pill-selesai { background-color: #DCFCE7; color: #166534; }
    .pill-baru { background-color: #E2E8F0; color: #334155; }

    .btn-reveal-reports {
        background-color: rgba(255, 255, 255, 0.82);
        border: 1px solid rgba(24, 61, 43, 0.16);
        color: #18221D;
        font-size: 0.79rem;
        font-weight: 600;
        padding: 0.42rem 0.9rem;
        border-radius: 9px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .btn-reveal-reports:hover {
        background-color: #FFFFFF;
        border-color: var(--sp-sidebar-top);
    }

    .btn-reveal-reports .rep-chev {
        display: inline-block;
        transition: transform 0.2s ease;
    }

    .btn-reveal-reports[aria-expanded="true"] .rep-chev {
        transform: rotate(180deg);
    }

    .sp-table thead th {
        color: var(--sp-muted);
        font-size: 0.76rem;
        font-weight: 600;
        padding: 0.7rem 0.9rem;
        border-top: 1px solid var(--sp-hairline);
        border-bottom: 1px solid var(--sp-hairline);
        white-space: nowrap;
    }

    .sp-table tbody td {
        padding: 0.75rem 0.9rem;
        font-size: 0.83rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--sp-hairline);
    }

    .sp-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .btn-kelola {
        background-color: rgba(255, 255, 255, 0.88);
        border: 1px solid rgba(24, 61, 43, 0.16);
        color: #233029;
        font-size: 0.76rem;
        font-weight: 500;
        padding: 0.25rem 0.65rem;
        border-radius: 7px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.28rem;
    }

    .btn-kelola:hover {
        background-color: #FFFFFF;
        color: #18221D;
    }

    .filter-input {
        font-size: 0.79rem;
        padding: 0.36rem 0.7rem;
        border-radius: 8px;
        border: 1px solid rgba(24, 61, 43, 0.15);
        background-color: rgba(255, 255, 255, 0.82);
        color: var(--sp-text);
    }

    .filter-input:focus {
        outline: none;
        border-color: var(--sp-sidebar-top);
        background-color: #FFFFFF;
    }

    @media (max-width: 991.98px) {
        .chart-surface { min-height: 0; }
        .dash-grid-mid .row { row-gap: 1rem !important; }
    }

    @media (max-width: 575.98px) {
        .dash-head { align-items: flex-start; }
        .dash-title { font-size: 1.3rem; }
        .chart-surface { padding: 0.9rem; }
        .sp-table { min-width: 760px; }
    }
</style>
@endpush

@section('content')
    @php
        $trendList = collect($trendLabels ?? []);
        $rangeLabel = $trendList->count() >= 2
            ? $trendList->first() . ' - ' . $trendList->last()
            : '6 Bulan Terakhir';
    @endphp

    <div class="dash-head">
        <div>
            <h1 class="dash-title">Dashboard</h1>
            <p class="dash-sub">Pantau dan kelola laporan pengaduan warga Desa Mlekang</p>
        </div>
        <span class="filter-input" style="font-size: 0.76rem;">Periode 6 Bulan Terakhir</span>
    </div>

    <div class="kpi-strip">
        <div class="kpi-item">
            <span class="kpi-icon kpi-icon--total">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                </svg>
            </span>
            <div>
                <div class="kpi-val">{{ $totalReports }}</div>
                <div class="kpi-lbl">Total Pengaduan</div>
                <div class="kpi-hint">Seluruh laporan masuk</div>
            </div>
        </div>

        <div class="kpi-item {{ (int) $waitingReports > 0 ? 'kpi-item--alert' : '' }}">
            <span class="kpi-icon kpi-icon--waiting">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"></circle>
                    <polyline points="12 7 12 12 15 15"></polyline>
                </svg>
            </span>
            <div>
                <div class="kpi-val">{{ $waitingReports }}</div>
                <div class="kpi-lbl">Menunggu</div>
                <div class="kpi-hint">Perlu tindak lanjut</div>
            </div>
        </div>

        <div class="kpi-item">
            <span class="kpi-icon kpi-icon--process">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 12a9 9 0 1 1-2.64-6.36"></path>
                    <polyline points="21 3 21 9 15 9"></polyline>
                </svg>
            </span>
            <div>
                <div class="kpi-val">{{ $processingReports }}</div>
                <div class="kpi-lbl">Diproses</div>
                <div class="kpi-hint">Sedang ditangani</div>
            </div>
        </div>

        <div class="kpi-item">
            <span class="kpi-icon kpi-icon--done">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="9"></circle>
                    <polyline points="8.5 12.5 11 15 16 9.5"></polyline>
                </svg>
            </span>
            <div>
                <div class="kpi-val">{{ $completedReports }}</div>
                <div class="kpi-lbl">Selesai</div>
                <div class="kpi-hint">Penanganan tuntas</div>
            </div>
        </div>
    </div>

    <div class="dash-grid-mid">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-8">
                <div class="chart-surface">
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-3">
                        <div>
                            <h2 class="clean-block-title">Tren Pengaduan</h2>
                            <div class="clean-block-sub">Jumlah laporan dalam 6 bulan terakhir</div>
                        </div>
                        <span class="chart-range-pill">{{ $rangeLabel }}</span>
                    </div>
                    <div style="flex: 1 1 auto; min-height: 185px; position: relative;">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="activity-stream">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <h2 class="clean-block-title">Aktivitas Terbaru</h2>
                        <a href="{{ route('admin.reports.index') }}" class="text-decoration-none fw-medium" style="font-size: 0.74rem; color: var(--sp-sidebar-top);">
                            Semua &rarr;
                        </a>
                    </div>
                    <div>
                        @if ($latestSingleReport)
                            <div class="activity-item">
                                <div class="d-flex align-items-start gap-2">
                                    <span class="activity-dot" style="background-color: #16A34A;"></span>
                                    <div>
                                        <div class="text-dark">
                                            Laporan <strong>"{{ \Illuminate\Support\Str::limit($latestSingleReport->title, 22) }}"</strong> masuk
                                        </div>
                                        <div class="text-muted" style="font-size: 0.7rem;">
                                            {{ $latestSingleReport->reported_at?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                                <span class="pill-status pill-baru">Baru</span>
                            </div>
                        @endif

                        @forelse ($recentFollowUps as $fu)
                            @php
                                $fuClass = match ($fu->result_status) {
                                    'selesai' => 'pill-selesai',
                                    'diproses' => 'pill-diproses',
                                    default => 'pill-menunggu',
                                };
                            @endphp
                            <div class="activity-item">
                                <div class="d-flex align-items-start gap-2">
                                    <span class="activity-dot" style="background-color: {{ $fu->result_status === 'selesai' ? '#16A34A' : '#3B82F6' }};"></span>
                                    <div>
                                        <div class="text-dark">
                                            Status <strong>"{{ \Illuminate\Support\Str::limit($fu->report->title ?? 'Laporan', 18) }}"</strong> diubah
                                        </div>
                                        <div class="text-muted" style="font-size: 0.7rem;">
                                            {{ $fu->created_at?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                                <span class="pill-status {{ $fuClass }}">{{ $fu->result_status }}</span>
                            </div>
                        @empty
                            <div class="text-muted small py-2">Belum ada catatan tindak lanjut.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="dash-bottom-bar">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="clean-block-title">Pengaduan Terbaru</h2>
                <div class="clean-block-sub">Klik tombol di samping untuk menampilkan atau menyembunyikan daftar laporan masuk</div>
            </div>
            <button type="button" class="btn-reveal-reports" id="btnToggleRecentReports" data-bs-toggle="collapse" data-bs-target="#recentReportsCollapse" aria-expanded="false" aria-controls="recentReportsCollapse">
                <span id="recentReportsToggleText">Tampilkan Pengaduan Terbaru</span>
                <span class="rep-chev">&#9662;</span>
            </button>
        </div>

        <div class="collapse mt-3 sp-anim-scope" id="recentReportsCollapse">
            <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 mb-3">
                <input type="search" id="dashboardSearch" class="filter-input" placeholder="Cari laporan..." aria-label="Cari laporan">
                <select id="dashboardStatusFilter" class="filter-input" aria-label="Filter status">
                    <option value="">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="diproses">Diproses</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>

            <div class="table-responsive rounded-3 overflow-hidden border" style="border-color: var(--sp-hairline) !important;">
                <table class="table sp-table mb-0" id="dashboardReportsTable">
                    <thead>
                        <tr>
                            <th>No. Tiket</th>
                            <th>Judul Laporan</th>
                            <th>Kategori</th>
                            <th>Wilayah</th>
                            <th>Status</th>
                            <th>Tanggal Masuk</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentReports as $report)
                            @php
                                $pillClass = match ($report->status) {
                                    'selesai' => 'pill-selesai',
                                    'diproses' => 'pill-diproses',
                                    default => 'pill-menunggu',
                                };
                            @endphp
                            <tr data-status="{{ strtolower($report->status) }}" data-search="{{ strtolower($report->ticket_code . ' ' . $report->title . ' ' . ($report->category->name ?? '') . ' ' . ($report->hamlet->name ?? '')) }}">
                                <td class="fw-medium text-muted" style="font-size: 0.78rem; white-space: nowrap;">{{ $report->ticket_code }}</td>
                                <td class="fw-medium text-dark">{{ $report->title }}</td>
                                <td class="text-muted">{{ $report->category->name ?? '-' }}</td>
                                <td class="text-muted">{{ $report->hamlet->name ?? '-' }}</td>
                                <td>
                                    <span class="pill-status {{ $pillClass }}">{{ $report->status }}</span>
                                </td>
                                <td class="text-muted" style="white-space: nowrap;">
                                    {{ $report->reported_at?->format('d/m/Y') ?? '-' }}
                                </td>
                                <td class="text-end" style="white-space: nowrap;">
                                    <a href="{{ route('admin.reports.show', $report) }}" class="btn-kelola">
                                        Kelola
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada laporan pengaduan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const collapseEl = document.getElementById('recentReportsCollapse');
        const toggleBtn = document.getElementById('btnToggleRecentReports');
        const toggleText = document.getElementById('recentReportsToggleText');

        if (collapseEl && toggleBtn && toggleText) {
            collapseEl.addEventListener('show.bs.collapse', () => {
                toggleBtn.setAttribute('aria-expanded', 'true');
                toggleText.textContent = 'Sembunyikan Pengaduan Terbaru';
            });
            collapseEl.addEventListener('shown.bs.collapse', () => {
                if (typeof window.spRevealStagger === 'function') {
                    window.spRevealStagger(collapseEl, 'tbody tr[data-status]', 45, 320);
                }
            });
            collapseEl.addEventListener('hide.bs.collapse', () => {
                toggleBtn.setAttribute('aria-expanded', 'false');
                toggleText.textContent = 'Tampilkan Pengaduan Terbaru';
            });
        }

        const trendCtx = document.getElementById('trendChart');
        if (trendCtx) {
            const ctx = trendCtx.getContext('2d');
            const grad = ctx.createLinearGradient(0, 0, 0, 195);
            grad.addColorStop(0, 'rgba(30, 107, 67, 0.22)');
            grad.addColorStop(1, 'rgba(30, 107, 67, 0.01)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($trendLabels),
                    datasets: [{
                        label: 'Laporan',
                        data: @json($trendValues),
                        borderColor: '#1E6B43',
                        backgroundColor: grad,
                        borderWidth: 2.2,
                        tension: 0.35,
                        fill: true,
                        pointRadius: 3.5,
                        pointBackgroundColor: '#1E6B43',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 1.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 750 },
                    plugins: { legend: { display: false } },
                    scales: {
                        x: {
                            grid: { display: false },
                            border: { display: false },
                            ticks: { color: '#68756E', font: { size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, precision: 0, color: '#68756E', font: { size: 11 } },
                            grid: { color: 'rgba(24, 61, 43, 0.07)' },
                            border: { display: false }
                        }
                    }
                }
            });
        }

        const searchInput = document.getElementById('dashboardSearch');
        const statusFilter = document.getElementById('dashboardStatusFilter');
        const rows = document.querySelectorAll('#dashboardReportsTable tbody tr[data-status]');

        function applyFilters() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            const st = (statusFilter?.value || '').trim().toLowerCase();

            rows.forEach((row) => {
                const rowStatus = row.getAttribute('data-status') || '';
                const rowText = row.getAttribute('data-search') || '';
                row.style.display = ((!st || rowStatus === st) && (!q || rowText.includes(q))) ? '' : 'none';
            });
        }

        searchInput?.addEventListener('input', applyFilters);
        statusFilter?.addEventListener('change', applyFilters);
    })();
</script>
@endpush