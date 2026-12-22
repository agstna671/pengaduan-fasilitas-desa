@extends('layouts.admin')

@section('title', 'Edit Tindak Lanjut — SI-PANDU')

@push('styles')
<style>
    .sp-input {
        font-size: 0.84rem;
        padding: 0.48rem 0.75rem;
        border-radius: 9px;
        border: 1px solid rgba(24, 61, 43, 0.16);
        background-color: rgba(255, 255, 255, 0.78);
        color: var(--sp-text);
    }

    .sp-input:focus {
        outline: none;
        border-color: var(--sp-sidebar-top);
        background-color: rgba(255, 255, 255, 0.96);
        box-shadow: 0 0 0 3px rgba(30, 86, 61, 0.10);
    }

    .current-proof-img {
        max-width: 260px;
        max-height: 180px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid var(--sp-hairline);
        display: block;
    }
</style>
@endpush

@section('content')
    @php
        $currentPhoto = $followUp->proof_photo ?? null;
        $currentPhotoUrl = null;
        if (! empty($currentPhoto)) {
            $cleanPath = ltrim(preg_replace('#^storage/#', '', $currentPhoto), '/');
            $currentPhotoUrl = \Illuminate\Support\Str::startsWith($cleanPath, ['http://', 'https://'])
                ? $cleanPath
                : asset('storage/' . $cleanPath);
        }

        $selectedStatus = old('result_status', $followUp->result_status === 'selesai' ? 'selesai' : 'diproses');
    @endphp

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 sp-seq">
        <div>
            <div class="small text-muted">
                Tiket: <strong class="text-dark">{{ $followUp->report->ticket_code ?? '-' }}</strong>
                &bull; {{ $followUp->report->title ?? '' }}
            </div>
            <h1 class="h4 fw-bold mb-0 mt-0.5" style="color: #17231D;">Edit Catatan Tindak Lanjut</h1>
        </div>

        <a href="{{ route('admin.reports.show', $followUp->report_id) }}" class="btn-sp-secondary">
            &larr; Kembali ke Detail
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7 sp-seq">
            <div class="sp-card p-4">
                <form action="{{ route('admin.follow-ups.update', $followUp) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="action_date" class="form-label small fw-semibold">Tanggal Penanganan</label>
                        <input type="date" id="action_date" name="action_date"
                            value="{{ old('action_date', optional($followUp->action_date)->format('Y-m-d')) }}"
                            class="sp-input w-100 @error('action_date') is-invalid @enderror" required>
                        @error('action_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="result_status" class="form-label small fw-semibold">Status Laporan</label>
                        <select id="result_status" name="result_status"
                            class="sp-input w-100 @error('result_status') is-invalid @enderror" required>
                            <option value="diproses" {{ $selectedStatus === 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="selesai" {{ $selectedStatus === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('result_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="note" class="form-label small fw-semibold">Catatan / Hasil Pengecekan</label>
                        <textarea id="note" name="note" rows="4"
                            class="sp-input w-100 @error('note') is-invalid @enderror" required>{{ old('note', $followUp->note) }}</textarea>
                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold d-block">Foto Bukti Saat Ini</label>
                        @if ($currentPhotoUrl)
                            <a href="{{ $currentPhotoUrl }}" target="_blank" rel="noopener">
                                <img src="{{ $currentPhotoUrl }}" alt="Foto bukti saat ini" class="current-proof-img">
                            </a>
                        @else
                            <div class="small text-muted">Belum ada foto bukti pada catatan ini.</div>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="proof_photo" class="form-label small fw-semibold">Ganti Foto Bukti <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="file" id="proof_photo" name="proof_photo" accept=".jpg,.jpeg,.png,.webp"
                            class="sp-input w-100 @error('proof_photo') is-invalid @enderror">
                        <div class="form-text" style="font-size: 0.72rem;">Kosongkan jika tidak ingin mengganti foto bukti yang sudah ada.</div>
                        @error('proof_photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn-sp-primary flex-grow-1">Simpan Perubahan</button>
                        <a href="{{ route('admin.reports.show', $followUp->report_id) }}" class="btn-sp-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection