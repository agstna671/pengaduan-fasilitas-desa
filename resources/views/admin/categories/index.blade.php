@extends('layouts.admin')

@section('title', 'Kategori Fasilitas — SI-PANDU Desa Mlekang')

@push('styles')
<style>
    .master-hero {
        background: linear-gradient(95deg, rgba(255, 255, 255, 0.72) 0%, rgba(255, 255, 255, 0.62) 60%, rgba(215, 234, 222, 0.65) 100%);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.72);
        box-shadow: 0 4px 18px rgba(21, 58, 41, 0.05);
        border-radius: 14px;
        padding: 1.1rem 1.4rem;
        margin-bottom: 1.15rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .master-title {
        font-size: 1.35rem;
        font-weight: 700;
        color: #17231D;
        margin: 0 0 0.15rem;
        letter-spacing: -0.02em;
    }

    .master-sub {
        font-size: 0.84rem;
        color: var(--sp-muted);
        margin: 0;
    }

    .sp-input {
        font-size: 0.84rem;
        padding: 0.48rem 0.75rem;
        border-radius: 9px;
        border: 1px solid rgba(24, 61, 43, 0.16);
        background-color: rgba(255, 255, 255, 0.72);
        color: var(--sp-text);
    }

    .sp-input:focus {
        outline: none;
        border-color: var(--sp-sidebar-top);
        background-color: rgba(255, 255, 255, 0.94);
        box-shadow: 0 0 0 3px rgba(30, 86, 61, 0.10);
    }

    .sp-table thead th {
        color: var(--sp-muted);
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.7rem 0.95rem;
        border-top: 1px solid var(--sp-hairline);
        border-bottom: 1px solid var(--sp-hairline);
        white-space: nowrap;
    }

    .sp-table tbody td {
        padding: 0.75rem 0.95rem;
        font-size: 0.84rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--sp-hairline);
    }

    .sp-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .badge-lainnya {
        background-color: rgba(30, 86, 61, 0.11);
        color: #1E563D;
        font-size: 0.69rem;
        font-weight: 600;
        padding: 0.14rem 0.5rem;
        border-radius: 999px;
        margin-left: 0.35rem;
    }
</style>
@endpush

@section('content')
    <div class="master-hero sp-seq">
        <div>
            <h1 class="master-title">Kategori Fasilitas</h1>
            <p class="master-sub">Kelola jenis fasilitas publik desa yang dapat dilaporkan warga, termasuk kategori <strong>Lainnya</strong></p>
        </div>
        <div class="small text-muted">
            Total kategori: <strong class="text-dark">{{ $categories->total() }}</strong>
        </div>
    </div>

    <div class="row g-3">
        {{-- Form Tambah Kategori --}}
        <div class="col-lg-4 sp-seq">
            <div class="sp-card p-4">
                <h2 class="h6 fw-bold mb-1">Tambah Kategori</h2>
                <div class="small text-muted mb-3">Misalnya: Jalan Desa, Lampu Penerangan Jalan, Drainase, atau Lainnya</div>

                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Nama Kategori</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="sp-input w-100 @error('name') is-invalid @enderror" placeholder="Contoh: Jalan Desa atau Lainnya" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label small fw-semibold">Keterangan (Opsional)</label>
                        <textarea id="description" name="description" rows="3" class="sp-input w-100 @error('description') is-invalid @enderror" placeholder="Catatan singkat cakupan fasilitas...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-sp-primary w-100">
                        Simpan Kategori
                    </button>
                </form>
            </div>
        </div>

        {{-- Tabel Daftar Kategori --}}
        <div class="col-lg-8 sp-seq">
            <div class="sp-card overflow-hidden">
                <div class="p-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <h2 class="h6 fw-bold mb-0">Daftar Kategori Fasilitas</h2>
                    <span class="small text-muted">Opsi <strong>Lainnya</strong> tersedia untuk laporan di luar daftar utama</span>
                </div>

                <div class="table-responsive">
                    <table class="table sp-table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 52px;">No</th>
                                <th>Nama Kategori</th>
                                <th>Keterangan</th>
                                <th class="text-center">Laporan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $index => $category)
                                <tr>
                                    <td class="text-muted">{{ $categories->firstItem() + $index }}</td>
                                    <td class="fw-semibold text-dark">
                                        {{ $category->name }}
                                        @if (strtolower($category->name) === 'lainnya')
                                            <span class="badge-lainnya">Umum</span>
                                        @endif
                                    </td>
                                    <td class="text-muted">{{ $category->description ?: '-' }}</td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill text-bg-light border">{{ $category->reports_count ?? $category->reports()->count() }}</span>
                                    </td>
                                    <td class="text-end" style="white-space: nowrap;">
                                        <button type="button"
                                            class="btn-sp-outline"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editCategoryModal"
                                            data-id="{{ $category->id }}"
                                            data-name="{{ $category->name }}"
                                            data-description="{{ $category->description }}"
                                            data-action="{{ route('admin.categories.update', $category) }}">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Hapus kategori {{ $category->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-sp-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada kategori fasilitas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($categories->hasPages())
                <div class="mt-3">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@push('modals')
    <div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 14px; border: 1px solid var(--sp-hairline); background-color: #FFFFFF;">
                <form id="editCategoryForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold fs-6">Edit Kategori Fasilitas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_category_name" class="form-label small fw-semibold">Nama Kategori</label>
                            <input type="text" id="edit_category_name" name="name" class="sp-input w-100" required>
                        </div>
                        <div class="mb-0">
                            <label for="edit_category_description" class="form-label small fw-semibold">Keterangan</label>
                            <textarea id="edit_category_description" name="description" rows="3" class="sp-input w-100"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-sp-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-sp-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
<script>
    (function () {
        const modalEl = document.getElementById('editCategoryModal');
        if (!modalEl) return;

        modalEl.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;

            document.getElementById('editCategoryForm').action = btn.getAttribute('data-action');
            document.getElementById('edit_category_name').value = btn.getAttribute('data-name') || '';
            document.getElementById('edit_category_description').value = btn.getAttribute('data-description') || '';
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            document.querySelectorAll('.modal-backdrop').forEach((el) => el.remove());
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('overflow');
            document.body.style.removeProperty('padding-right');
        });
    })();
</script>
@endpush