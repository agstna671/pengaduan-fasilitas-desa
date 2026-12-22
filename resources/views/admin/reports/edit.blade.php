@extends('layouts.admin')

@section('title', 'Edit Laporan')
@section('page_title', 'Edit Substansi Laporan')

@section('content')
<div class="card-desa motion-card p-4 p-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="h5 fw-bold mb-1">Edit Data Laporan ({{ $report->ticket_code }})</h2>
            <div class="small text-secondary">
                Nomor tiket, identitas pelapor, sumber laporan, dan tanggal pelaporan terkunci agar jejak audit tetap terjaga.
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-outline-secondary btn-sm rounded-3">Ke Detail</a>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">Kembali</a>
        </div>
    </div>

    <div class="row g-3 p-3 rounded-4 bg-light border mb-4 small">
        <div class="col-md-3">
            <div class="text-secondary">Nomor Tiket</div>
            <div class="fw-bold font-monospace">{{ $report->ticket_code }}</div>
        </div>
        <div class="col-md-3">
            <div class="text-secondary">Nama Pelapor</div>
            <div class="fw-semibold">{{ $report->reporter_name }}</div>
        </div>
        <div class="col-md-3">
            <div class="text-secondary">Nomor HP Pelapor</div>
            <div class="fw-semibold">{{ $report->reporter_phone }}</div>
        </div>
        <div class="col-md-3">
            <div class="text-secondary">Tanggal &amp; Sumber</div>
            <div class="fw-semibold text-capitalize">
                {{ $report->reported_at?->format('d/m/Y') }} ({{ $report->report_source }})
            </div>
        </div>
    </div>

    <form action="{{ route('admin.reports.update', $report) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label for="hamlet_id" class="form-label small fw-medium">Wilayah (Dusun / RT-RW)</label>
                <select id="hamlet_id" name="hamlet_id" class="form-select" required>
                    @foreach ($hamlets as $hamlet)
                        <option value="{{ $hamlet->id }}" @selected(old('hamlet_id', $report->hamlet_id) == $hamlet->id)>
                            {{ $hamlet->name }} ({{ $hamlet->rt_rw }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="report_category_id" class="form-label small fw-medium">Kategori Fasilitas</label>
                <select id="report_category_id" name="report_category_id" class="form-select" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('report_category_id', $report->report_category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label for="title" class="form-label small fw-medium">Judul Laporan</label>
                <input type="text" id="title" name="title" value="{{ old('title', $report->title) }}" class="form-control" required>
            </div>
            <div class="col-12">
                <label for="location_detail" class="form-label small fw-medium">Detail Lokasi</label>
                <input type="text" id="location_detail" name="location_detail" value="{{ old('location_detail', $report->location_detail) }}" class="form-control" required>
            </div>
            <div class="col-12">
                <label for="description" class="form-label small fw-medium">Uraian Kerusakan</label>
                <textarea id="description" name="description" rows="4" class="form-control" required>{{ old('description', $report->description) }}</textarea>
            </div>
            <div class="col-12 pt-2 d-flex gap-2">
                <button type="submit" class="btn btn-desa px-4 py-2 rounded-3 fw-medium">Simpan Perubahan</button>
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection