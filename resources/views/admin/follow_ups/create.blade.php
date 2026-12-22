@extends('layouts.admin')

@section('title', 'Tambah Tindak Lanjut')
@section('page_title', 'Tambah Catatan Tindak Lanjut')

@section('content')
<div class="card-desa motion-card p-4 p-md-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="h5 fw-bold mb-1">Tambah Tindak Lanjut Pengaduan</h2>
            <div class="small text-secondary">Pilih laporan berdasarkan nomor tiket dan judul laporan, lalu isi progres penanganan.</div>
        </div>
        <a href="{{ route('admin.follow-ups.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">Kembali</a>
    </div>

    <form action="{{ route('admin.follow-ups.store') }}" method="POST">
        @csrf
        <input type="hidden" name="redirect_to" value="follow_ups">

        <div class="row g-3">
            <div class="col-12">
                <label for="report_id" class="form-label small fw-medium">Pilih Laporan (Nomor Tiket — Judul Laporan)</label>
                <select id="report_id" name="report_id" class="form-select" required>
                    <option value="">Pilih Pengaduan</option>
                    @foreach ($reports as $report)
                        <option value="{{ $report->id }}" @selected(old('report_id', $selectedReportId) == $report->id)>
                            {{ $report->ticket_code }} — {{ $report->title }} ({{ ucfirst($report->status) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label for="action_date" class="form-label small fw-medium">Tanggal Tindak Lanjut</label>
                <input type="date" id="action_date" name="action_date" value="{{ old('action_date', now()->toDateString()) }}" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label for="result_status" class="form-label small fw-medium">Status Hasil</label>
                <select id="result_status" name="result_status" class="form-select" required>
                    <option value="diproses" @selected(old('result_status') === 'diproses')>Diproses</option>
                    <option value="selesai" @selected(old('result_status') === 'selesai')>Selesai</option>
                </select>
            </div>

            <div class="col-12">
                <label for="note" class="form-label small fw-medium">Catatan Tindak Lanjut</label>
                <textarea id="note" name="note" rows="4" class="form-control" required>{{ old('note') }}</textarea>
            </div>

            <div class="col-12 pt-2 d-flex gap-2">
                <button type="submit" class="btn btn-desa px-4 py-2 rounded-3 fw-medium">Simpan Tindak Lanjut</button>
                <a href="{{ route('admin.follow-ups.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection