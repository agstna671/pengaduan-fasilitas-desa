@extends('layouts.admin')

@section('title', 'Detail Pengaduan ' . $report->ticket_code . ' — SI-PANDU')

@push('styles')
<style>
    .detail-label {
        font-size: 0.74rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--sp-muted);
        margin-bottom: 0.2rem;
    }

    .detail-val {
        font-size: 0.88rem;
        color: var(--sp-text);
        font-weight: 500;
    }

    .sp-input {
        font-size: 0.84rem;
        padding: 0.48rem 0.75rem;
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

    .report-photo-box {
        border-radius: 11px;
        overflow: hidden;
        border: 1px solid var(--sp-hairline);
        background-color: rgba(255, 255, 255, 0.45);
        padding: 0.5rem;
    }

    .report-photo-img {
        width: 100%;
        max-height: 290px;
        object-fit: cover;
        border-radius: 8px;
        display: block;
    }

    .followup-photo-img {
        max-width: 240px;
        max-height: 165px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid var(--sp-hairline);
        margin-top: 0.5rem;
        display: block;
    }

    .pill-status {
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.22rem 0.68rem;
        border-radius: 999px;
        display: inline-block;
        text-transform: capitalize;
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
    }

    .followup-box {
        padding: 0.85rem 0;
        border-bottom: 1px dashed var(--sp-hairline);
    }

    .followup-box:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .followup-action-link {
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.24rem 0.6rem;
        border-radius: 8px;
        line-height: 1.2;
        text-decoration: none;
    }
</style>
@endpush

@section('content')
    @php
        $pillClass = match ($report->status) {
            'selesai' => 'pill-selesai',
            'diproses' => 'pill-diproses',
            default => 'pill-menunggu',
        };

        $rawReportPhoto = $report->photo_path
            ?? $report->photo
            ?? $report->evidence_photo
            ?? $report->image
            ?? null;

        $reportPhotoUrl = null;
        if (! empty($rawReportPhoto)) {
            $cleanPath = ltrim($rawReportPhoto, '/');
            if (\Illuminate\Support\Str::startsWith($cleanPath, ['http://', 'https://'])) {
                $reportPhotoUrl = $cleanPath;
            } elseif (\Illuminate\Support\Str::startsWith($cleanPath, 'storage/')) {
                $reportPhotoUrl = asset($cleanPath);
            } else {
                $reportPhotoUrl = asset('storage/' . $cleanPath);
            }
        }
    @endphp

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 sp-seq">
        <div>
            <div class="small text-muted">Kode Tiket: <strong class="text-dark">{{ $report->ticket_code }}</strong></div>
            <h1 class="h4 fw-bold mb-0 mt-0.5" style="color: #17231D;">{{ $report->title }}</h1>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="pill-status {{ $pillClass }}">{{ $report->status }}</span>
            @if (! is_null($report->archived_at))
                <span class="pill-status pill-arsip">Diarsipkan</span>
            @endif
            <a href="{{ route('admin.reports.index') }}" class="btn-sp-secondary">
                &larr; Kembali
            </a>
        </div>
    </div>

    <div class="row g-3">
        {{-- Kolom Kiri: Informasi Laporan, Foto Kerusakan & Riwayat Tindak Lanjut --}}
        <div class="col-lg-7 sp-seq">
            <div class="sp-card p-4 mb-3">
                <h2 class="h6 fw-bold mb-3">Rincian Laporan</h2>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <div class="detail-label">Nama Pelapor</div>
                        <div class="detail-val">{{ $report->reporter_name }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">No. Telepon / WhatsApp</div>
                        <div class="detail-val">{{ $report->reporter_phone ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Kategori Fasilitas</div>
                        <div class="detail-val">{{ $report->category->name ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Wilayah Dusun</div>
                        <div class="detail-val">{{ $report->hamlet->name ?? '-' }} {{ $report->hamlet?->rt_rw ? '(' . $report->hamlet->rt_rw . ')' : '' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Sumber Laporan</div>
                        <div class="detail-val text-capitalize">{{ $report->report_source ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="detail-label">Waktu Masuk</div>
                        <div class="detail-val">{{ $report->reported_at?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="detail-label">Detail Lokasi</div>
                        <div class="detail-val">{{ $report->location_detail ?? '-' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="detail-label">Deskripsi Keluhan</div>
                        <div class="detail-val fw-normal" style="white-space: pre-line;">{{ $report->description }}</div>
                    </div>
                    <div class="col-12">
                        <div class="detail-label">Foto Bukti Kerusakan dari Warga</div>
                        @if ($reportPhotoUrl)
                            <div class="report-photo-box mt-1">
                                <a href="{{ $reportPhotoUrl }}" target="_blank" rel="noopener">
                                    <img src="{{ $reportPhotoUrl }}" alt="Foto kerusakan {{ $report->title }}" class="report-photo-img">
                                </a>
                            </div>
                        @else
                            <div class="small text-muted">Tidak ada foto bukti kerusakan yang dilampirkan.</div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="sp-card p-4">
                <h2 class="h6 fw-bold mb-2">Riwayat Tindak Lanjut</h2>
                <div class="small text-muted mb-3">Catatan penanganan dan bukti foto yang telah dicatat oleh pengelola</div>

                @forelse ($report->followUps as $item)
                    @php
                        $itemClass = match ($item->result_status) {
                            'selesai' => 'pill-selesai',
                            'diproses' => 'pill-diproses',
                            default => 'pill-menunggu',
                        };

                        $rawFollowUpPhoto = $item->proof_photo ?? $item->photo_path ?? $item->photo ?? null;
                        $followUpPhotoUrl = null;
                        if (! empty($rawFollowUpPhoto)) {
                            $cleanFuPath = ltrim($rawFollowUpPhoto, '/');
                            $followUpPhotoUrl = \Illuminate\Support\Str::startsWith($cleanFuPath, ['http://', 'https://'])
                                ? $cleanFuPath
                                : asset('storage/' . ltrim(preg_replace('#^storage/#', '', $cleanFuPath), '/'));
                        }
                    @endphp
                    <div class="followup-box">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                            <div class="small">
                                <strong class="text-dark">{{ $item->user->name ?? 'Administrator Desa' }}</strong>
                                <span class="text-muted"> &bull; {{ \Carbon\Carbon::parse($item->action_date)->locale('id')->translatedFormat('d M Y') }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="pill-status {{ $itemClass }}">{{ $item->result_status }}</span>
                                <a href="{{ route('admin.follow-ups.edit', $item) }}" class="btn-sp-secondary followup-action-link">
                                    Edit
                                </a>
                                <form action="{{ route('admin.follow-ups.destroy', $item) }}" method="POST" class="d-inline mb-0" onsubmit="return confirm('Hapus catatan tindak lanjut ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sp-danger followup-action-link">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="small text-dark" style="white-space: pre-line;">{{ $item->note }}</div>
                        @if ($followUpPhotoUrl)
                            <a href="{{ $followUpPhotoUrl }}" target="_blank" rel="noopener">
                                <img src="{{ $followUpPhotoUrl }}" alt="Foto bukti tindak lanjut" class="followup-photo-img">
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="text-muted small py-2">Belum ada catatan tindak lanjut untuk laporan ini.</div>
                @endforelse
            </div>
        </div>

        {{-- Kolom Kanan: Form Tambah Tindak Lanjut + Unggah Foto Bukti & Arsip --}}
        <div class="col-lg-5 sp-seq">
            <div class="sp-card p-4 mb-3">
                <h2 class="h6 fw-bold mb-1">Catat Tindak Lanjut</h2>
                <div class="small text-muted mb-3">
                    Dicatat oleh: <strong class="text-dark">{{ auth()->user()->name ?? 'Administrator Desa' }}</strong>
                </div>

                <form action="{{ route('admin.reports.follow-ups.store', $report) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="action_date" class="form-label small fw-semibold">Tanggal Penanganan</label>
                        <input type="date" id="action_date" name="action_date" value="{{ old('action_date', now()->toDateString()) }}" class="sp-input w-100 @error('action_date') is-invalid @enderror" required>
                        @error('action_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="result_status" class="form-label small fw-semibold">Status Laporan Baru</label>
                        @php
                            $defaultResultStatus = old('result_status', $report->status === 'selesai' ? 'selesai' : 'diproses');
                        @endphp
                        <select id="result_status" name="result_status" class="sp-input w-100 @error('result_status') is-invalid @enderror" required>
                            <option value="diproses" {{ $defaultResultStatus === 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="selesai" {{ $defaultResultStatus === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('result_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="note" class="form-label small fw-semibold">Catatan / Hasil Pengecekan</label>
                        <textarea id="note" name="note" rows="4" class="sp-input w-100 @error('note') is-invalid @enderror" placeholder="Tuliskan tindakan yang dilakukan, kondisi di lapangan, atau rencana perbaikan..." required>{{ old('note') }}</textarea>
                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="proof_photo" class="form-label small fw-semibold">Foto Bukti Penanganan / Perbaikan <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="file" id="proof_photo" name="proof_photo" accept=".jpg,.jpeg,.png,.webp" class="sp-input w-100 @error('proof_photo') is-invalid @enderror">
                        <div class="form-text" style="font-size: 0.72rem;">Format JPG, PNG, atau WEBP saat proses perbaikan atau selesai ditangani.</div>
                        @error('proof_photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-sp-primary">
                        Simpan Tindak Lanjut
                    </button>
                </form>
            </div>

            <div class="sp-card p-4">
                <h2 class="h6 fw-bold mb-1">Arsip Laporan</h2>
                @if (is_null($report->archived_at))
                    <div class="small text-muted mb-3">
                        Laporan yang diarsipkan akan disembunyikan dari daftar aktif dan rekap transparansi publik tanpa menghapus riwayatnya.
                    </div>
                    <form action="{{ route('admin.reports.archive', $report) }}" method="POST" onsubmit="return confirm('Arsipkan laporan {{ $report->ticket_code }}?')">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label for="archive_reason" class="form-label small fw-semibold">Alasan Arsip <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" id="archive_reason" name="archive_reason" value="{{ old('archive_reason') }}" class="sp-input w-100 @error('archive_reason') is-invalid @enderror" placeholder="Contoh: Laporan duplikat atau data uji coba">
                            @error('archive_reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn-sp-secondary">
                            Arsipkan Laporan
                        </button>
                    </form>
                @else
                    <div class="small text-muted mb-3">
                        Diarsipkan pada <strong class="text-dark">{{ $report->archived_at->locale('id')->translatedFormat('d M Y, H:i') }}</strong>
                        @if ($report->archive_reason)
                            — {{ $report->archive_reason }}
                        @endif
                    </div>
                    <form action="{{ route('admin.reports.restore', $report) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-sp-primary">
                            Pulihkan Laporan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection