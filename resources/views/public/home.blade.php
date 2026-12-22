@extends('layouts.public')

@section('title', 'SI-PANDU - Pengaduan Fasilitas Umum Desa Mlekang')

@push('styles')
<style>
    .portal-form-shell {
        max-width: 820px;
        margin-left: auto;
        margin-right: auto;
    }

    .btn-admin-primary {
        background-color: var(--desa-primary);
        border: 1px solid var(--desa-primary-dark);
        color: #ffffff;
        font-weight: 600;
        border-radius: 10px;
        padding: 0.55rem 1.15rem;
        transition: background-color 0.16s ease, border-color 0.16s ease;
    }

    .btn-admin-primary:hover,
    .btn-admin-primary:focus {
        background-color: var(--desa-primary-dark);
        border-color: var(--desa-primary-dark);
        color: #ffffff;
    }

    .btn-admin-outline {
        background-color: #ffffff;
        border: 1px solid #b8cac0;
        color: var(--desa-primary-dark);
        font-weight: 600;
        border-radius: 10px;
        padding: 0.42rem 0.9rem;
        transition: background-color 0.16s ease, border-color 0.16s ease;
    }

    .btn-admin-outline:hover,
    .btn-admin-outline:focus {
        background-color: var(--desa-soft-bg);
        border-color: var(--desa-primary);
        color: var(--desa-primary-dark);
    }

    .mode-switch-bar {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        background-color: var(--desa-soft-bg);
        border: 1px solid var(--desa-border);
        border-radius: 12px;
        padding: 0.3rem;
        gap: 0.3rem;
        margin-bottom: 1.5rem;
    }

    .mode-switch-btn {
        border: 1px solid transparent;
        background-color: transparent;
        color: var(--desa-subtext);
        font-size: 0.92rem;
        font-weight: 600;
        padding: 0.62rem 1rem;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        cursor: pointer;
        transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease;
    }

    .mode-switch-btn:hover {
        color: var(--desa-primary-dark);
        background-color: rgba(255, 255, 255, 0.72);
    }

    .mode-switch-btn.is-active {
        background-color: var(--desa-primary);
        border-color: var(--desa-primary-dark);
        color: #ffffff;
    }

    .lookup-mode-pills {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        margin-bottom: 1rem;
    }

    .lookup-pill-btn {
        border: 1px solid #b8cac0;
        background-color: #ffffff;
        color: var(--desa-subtext);
        font-size: 0.84rem;
        font-weight: 600;
        padding: 0.45rem 0.95rem;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.16s ease;
    }

    .lookup-pill-btn:hover {
        border-color: var(--desa-primary);
        color: var(--desa-primary-dark);
        background-color: var(--desa-soft-bg);
    }

    .lookup-pill-btn.is-active {
        background-color: var(--desa-primary);
        border-color: var(--desa-primary-dark);
        color: #ffffff;
    }

    .form-header-banner {
        display: flex;
        align-items: center;
        gap: 0.95rem;
        padding: 0.95rem 1.1rem;
        background-color: var(--desa-soft-bg);
        border: 1px solid var(--desa-border);
        border-radius: 14px;
        margin-bottom: 1.5rem;
    }

    .form-header-svg-box {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        background-color: var(--desa-tint);
        border: 1px solid #B2C7BC;
        color: var(--desa-primary-dark);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .category-grid-cards {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.65rem;
    }

    @media (min-width: 768px) {
        .category-grid-cards {
            grid-template-columns: repeat(4, 1fr);
        }
    }

    .category-tile-btn {
        width: 100%;
        text-align: left;
        background-color: #ffffff;
        border: 1px solid #B8CAC0;
        border-radius: 11px;
        padding: 0.72rem 0.8rem;
        color: var(--desa-text);
        font-size: 0.85rem;
        font-weight: 600;
        line-height: 1.3;
        display: flex;
        align-items: center;
        gap: 0.55rem;
        cursor: pointer;
        transition: border-color 0.18s ease, background-color 0.18s ease, color 0.18s ease;
    }

    .category-tile-btn:hover {
        border-color: var(--desa-primary);
        background-color: var(--desa-soft-bg);
    }

    .category-tile-btn.is-selected {
        border-color: var(--desa-primary-dark);
        background-color: var(--desa-tint);
        color: var(--desa-primary-dark);
    }

    .category-tile-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background-color: var(--desa-soft-bg);
        border: 1px solid var(--desa-border);
        color: var(--desa-primary-dark);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .category-tile-btn.is-selected .category-tile-icon {
        background-color: var(--desa-primary);
        border-color: var(--desa-primary-dark);
        color: #ffffff;
    }

    .photo-dropzone-box {
        border: 1.5px dashed #A3B8AC;
        border-radius: 12px;
        background-color: var(--desa-soft-bg);
        padding: 1.25rem 1rem;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.18s ease, background-color 0.18s ease;
    }

    .photo-dropzone-box:hover,
    .photo-dropzone-box.is-dragover {
        border-color: var(--desa-primary-dark);
        background-color: var(--desa-tint);
    }

    .photo-dropzone-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background-color: #ffffff;
        border: 1px solid var(--desa-border);
        color: var(--desa-primary-dark);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.55rem;
    }

    .ticket-photo-img {
        max-width: 280px;
        max-height: 190px;
        object-fit: cover;
        border-radius: 9px;
        border: 1px solid var(--desa-border);
        display: block;
        margin-top: 0.45rem;
    }

    .sp-progress-card {
        background-color: #ffffff;
        border: 1px solid var(--desa-border);
        border-radius: 12px;
        padding: 1rem 1.15rem;
        margin-bottom: 1rem;
    }

    .sp-progress-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--desa-text);
        margin-bottom: 0.85rem;
    }

    .sp-stepper {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }

    .sp-step {
        display: flex;
        align-items: flex-start;
        gap: 0.8rem;
        position: relative;
    }

    .sp-step:not(:last-child)::after {
        content: "";
        position: absolute;
        left: 15px;
        top: 33px;
        width: 2px;
        height: calc(100% - 10px);
        background-color: rgba(33, 79, 56, 0.34);
    }

    .sp-step-dot {
        width: 32px;
        height: 32px;
        border-radius: 999px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: var(--desa-primary);
        border: 1px solid var(--desa-primary-dark);
        color: #ffffff;
    }

    .sp-step.is-current .sp-step-dot {
        box-shadow: 0 0 0 4px rgba(33, 79, 56, 0.14);
    }

    .sp-step-label {
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--desa-text);
    }

    .sp-step-date {
        font-size: 0.78rem;
        color: var(--desa-subtext);
        margin-top: 0.08rem;
    }

    .cara-bg-section {
        position: relative;
    }

    .cara-bg-section::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(13, 38, 27, 0.36) 0%, rgba(13, 38, 27, 0.48) 100%);
        pointer-events: none;
        z-index: 0;
    }

    /* Galeri dokumentasi penanganan fasilitas */
    #progres-desa {
        padding-top: 3.1rem !important;
        padding-bottom: 3.1rem !important;
    }

    .dok-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        padding-bottom: 1.15rem;
        margin-bottom: 1.5rem;
        border-bottom: 1px solid rgba(39, 77, 54, 0.17);
    }

    .dok-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1.25rem;
    }

    @media (min-width: 640px) {
        .dok-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 992px) {
        .dok-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    .dok-card {
        background-color: #ffffff;
        border: 1px solid rgba(39, 77, 54, 0.16);
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .dok-photo-wrap {
        aspect-ratio: 16 / 10;
        background-color: #e6efe9;
        overflow: hidden;
    }

    .dok-photo-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .dok-body {
        padding: 1rem 1.1rem 1.15rem;
    }

    .dok-title {
        font-size: 0.98rem;
        font-weight: 700;
        color: #1f3a2a;
        margin: 0 0 0.3rem;
    }

    .dok-meta {
        font-size: 0.76rem;
        color: #6b7d72;
        margin-bottom: 0.45rem;
    }

    .dok-desc {
        font-size: 0.85rem;
        color: #4f6156;
        line-height: 1.55;
        margin: 0;
    }

    .dok-empty {
        background-color: #ffffff;
        border: 1px dashed rgba(39, 77, 54, 0.25);
        border-radius: 14px;
        padding: 2rem 1.25rem;
        text-align: center;
        color: #5b6d62;
        font-size: 0.9rem;
    }

    /* Efek muncul satu per satu untuk kartu dokumentasi */
    .dok-reveal-card {
        opacity: 0;
        transform: translateY(18px);
        transition: opacity 0.55s ease, transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        transition-delay: var(--dok-delay, 0ms);
    }

    .dok-reveal-card.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (prefers-reduced-motion: reduce) {
        .dok-reveal-card {
            opacity: 1;
            transform: none;
            transition: none;
        }
    }
</style>
@endpush

@section('content')
@php
    $lookupType = request('lookup_type', $lookupType ?? 'ticket');
    $lookupPhone = request('lookup_phone', $lookupPhone ?? '');
    $lookupName = request('lookup_name', $lookupName ?? '');
    $matchedReports = $matchedReports ?? collect();
    $documentations = $documentations ?? collect();

    $orderedCategories = $categories->sortBy(function ($cat) {
        return str_contains(strtolower($cat->name), 'lain') ? 1 : 0;
    })->values();

    $hasLookupInput = filled($ticketQuery) || (filled($lookupPhone) && filled($lookupName));
    $showComplaintForm = $errors->any() || session()->has('submitted_ticket');
    $showTicketBox = $checkedTicket || $hasLookupInput;
    $showServiceShell = $showComplaintForm || $showTicketBox;
    $activeMode = $showTicketBox && !$showComplaintForm ? 'ticket' : 'form';
    $activeLookup = ($lookupType === 'contact' || (blank($ticketQuery) && filled($lookupPhone) && filled($lookupName))) ? 'contact' : 'ticket';
    $hasLainnyaInDb = $orderedCategories->contains(fn ($cat) => str_contains(strtolower($cat->name), 'lain'));

    $reportsToRender = collect();
    if ($ticketReport) {
        $reportsToRender = collect([$ticketReport]);
    } elseif ($matchedReports->isNotEmpty()) {
        $reportsToRender = $matchedReports;
    }

    $maskName = function (?string $name): string {
        $name = trim((string) $name);
        if ($name === '') return '-';
        $parts = preg_split('/\s+/', $name);
        return collect($parts)->map(function ($part) {
            $len = mb_strlen($part);
            if ($len <= 1) return $part;
            return mb_substr($part, 0, 2) . str_repeat('*', max(1, $len - 2));
        })->implode(' ');
    };
@endphp

<section class="hero-simpeda-style">
    <div class="container wrap-proporsional py-2">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="hero-status-pill hero-text-rise">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <span>Layanan aktif 24 jam</span>
                </div>

                <h1 class="hero-judul-utama mb-3 hero-text-rise">
                    Pengaduan Fasilitas Umum Desa Mlekang.
                </h1>

                <p class="hero-sub-utama mb-4 hero-text-rise">
                    Platform pengaduan warga yang terstruktur, dan dapat diakses kapan saja. Laporkan kerusakan fasilitas umum di lingkungan desa dengan mudah dan pantau tindak lanjutnya.
                </p>

                <div class="d-flex flex-wrap gap-2.5 hero-text-rise">
                    <a href="#form-pengaduan" id="btn-lapor-hero" class="btn-hero-solid js-open-form">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                        </svg>
                        <span>Buat Pengaduan</span>
                    </a>
                    <a href="#cek-status-tiket" id="btn-lacak-hero" class="btn-hero-dark js-open-ticket">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                        <span>Lacak Tiket</span>
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6 hero-text-rise">
                        <div class="stat-kaca">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path>
                                <path d="M13 5v2"></path>
                                <path d="M13 17v2"></path>
                                <path d="M13 11v2"></path>
                            </svg>
                            <div class="stat-angka">Tiket</div>
                            <div class="stat-label">Kode lacak otomatis</div>
                        </div>
                    </div>

                    <div class="col-6 hero-text-rise">
                        <div class="stat-kaca">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                                <path d="m9 14 2 2 4-4"></path>
                            </svg>
                            <div class="stat-angka">Terbuka</div>
                            <div class="stat-label">Riwayat tindak lanjut</div>
                        </div>
                    </div>

                    <div class="col-6 hero-text-rise">
                        <div class="stat-kaca">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <div class="stat-angka">24 Jam</div>
                            <div class="stat-label">Akses pengajuan daring</div>
                        </div>
                    </div>

                    <div class="col-6 hero-text-rise">
                        <div class="stat-kaca">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <div class="stat-angka">{{ $hamlets->count() }}</div>
                            <div class="stat-label">Wilayah dusun / RT-RW</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <svg class="hero-curve-wave" viewBox="0 0 1440 80" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M0,42 C360,86 1080,0 1440,48 L1440,80 L0,80 Z" fill="#F3F7F4"></path>
    </svg>
</section>

<section id="sekilas" class="py-4 bg-sage-surface">
    <div class="container wrap-proporsional py-2">
        <h2 class="h4 fw-bold text-center mb-4 seq-drop teks-jelas">
            Sekilas Layanan Pengaduan Desa Mlekang
        </h2>

        <div class="row g-4 align-items-stretch">
            <div class="col-md-6">
                <div class="sekilas-card d-flex align-items-start gap-3">
                    <span class="sekilas-icon-box seq-drop" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 11 18-5v12L3 14v-3z"></path>
                            <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"></path>
                        </svg>
                    </span>
                    <div>
                        <h3 class="h6 fw-bold mb-1.5 seq-drop teks-jelas">Tentang Layanan</h3>
                        <p class="teks-sub-jelas mb-0 seq-rise" style="font-size: 0.96rem; line-height: 1.68;">
                            Layanan ini menjadi media pengaduan warga Desa Mlekang terkait kerusakan fasilitas umum seperti jalan desa, lampu penerangan jalan, saluran drainase, maupun fasilitas lingkungan lainnya agar mudah dicatat dan ditindaklanjuti.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="sekilas-card d-flex align-items-start gap-3">
                    <span class="sekilas-icon-box seq-drop" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </span>
                    <div>
                        <h3 class="h6 fw-bold mb-1.5 seq-drop teks-jelas">Manfaat Bagi Warga</h3>
                        <p class="teks-sub-jelas mb-0 seq-rise" style="font-size: 0.96rem; line-height: 1.68;">
                            Dengan adanya layanan ini, warga dapat menyampaikan aduan lebih cepat dan memantau progres penanganan tanpa harus mengecek status laporan secara manual ke balai desa.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="cara-pengaduan" class="cara-bg-section">
    <div class="container wrap-proporsional position-relative">
        <div class="text-center mb-4">
            <h2 class="h5 fw-bold mb-0 cara-judul seq-drop">
                Cara Pengaduan
            </h2>
        </div>

        <div class="row g-3 align-items-stretch justify-content-center">
            <div class="col-6 col-md seq-rise">
                <div class="cara-step-box">
                    <div class="cara-icon-wrap">
                        <span class="cara-num-badge">1</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                        </svg>
                    </div>
                    <div class="cara-step-title seq-drop">Buat Pengaduan</div>
                    <div class="cara-step-desc seq-rise">Isi formulir laporan secara online</div>
                </div>
            </div>

            <div class="col-auto d-none d-md-flex cara-arrow seq-drop" aria-hidden="true">&#8594;</div>

            <div class="col-6 col-md seq-rise">
                <div class="cara-step-box">
                    <div class="cara-icon-wrap">
                        <span class="cara-num-badge">2</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path>
                            <path d="M13 5v2"></path>
                            <path d="M13 17v2"></path>
                            <path d="M13 11v2"></path>
                        </svg>
                    </div>
                    <div class="cara-step-title seq-drop">Pantau Status</div>
                    <div class="cara-step-desc seq-rise">Cek perkembangan melalui nomor tiket</div>
                </div>
            </div>

            <div class="col-auto d-none d-md-flex cara-arrow seq-drop" aria-hidden="true">&#8594;</div>

            <div class="col-6 col-md seq-rise">
                <div class="cara-step-box">
                    <div class="cara-icon-wrap">
                        <span class="cara-num-badge">3</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                            <path d="M12 11h4"></path>
                            <path d="M12 16h4"></path>
                            <path d="M8 11h.01"></path>
                            <path d="M8 16h.01"></path>
                        </svg>
                    </div>
                    <div class="cara-step-title seq-drop">Tindak Lanjut</div>
                    <div class="cara-step-desc seq-rise">Petugas akan memproses laporan Anda</div>
                </div>
            </div>

            <div class="col-auto d-none d-md-flex cara-arrow seq-drop" aria-hidden="true">&#8594;</div>

            <div class="col-6 col-md seq-rise">
                <div class="cara-step-box">
                    <div class="cara-icon-wrap">
                        <span class="cara-num-badge">4</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                    <div class="cara-step-title seq-drop">Selesai</div>
                    <div class="cara-step-desc seq-rise">Pengaduan ditangani dan Anda akan diberi informasi</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="progres-desa" class="py-5 bg-sage-surface">
    <div class="container wrap-proporsional">
        <div class="dok-header seq-rise">
            <div>
                <div class="small fw-bold text-uppercase mb-1" style="letter-spacing: 1.5px; color: #718575;">
                    DOKUMENTASI LAPANGAN
                </div>
                <h2 class="h4 fw-bold mb-1 teks-jelas">Dokumentasi Penanganan Fasilitas</h2>
                <p class="teks-sub-jelas small mb-0">Catatan proses dan pelaksanaan perbaikan fasilitas umum Desa Mlekang.</p>
            </div>
        </div>

        @if ($documentations->isEmpty())
            <div class="dok-empty seq-rise">
                Belum ada dokumentasi penanganan fasilitas yang ditampilkan.
            </div>
        @else
            <div class="dok-grid" id="dok-gallery-grid">
                @foreach ($documentations as $index => $doc)
                    @php
                        $cleanPath = ltrim(preg_replace('#^storage/#', '', (string) $doc->photo_path), '/');
                        $docImgUrl = \Illuminate\Support\Str::startsWith($cleanPath, ['http://', 'https://'])
                            ? $cleanPath
                            : asset('storage/' . $cleanPath);
                    @endphp
                    <article
                        class="dok-card dok-reveal-card"
                        style="--dok-delay: {{ min($index * 130, 650) }}ms;"
                    >
                        <div class="dok-photo-wrap">
                            <img
                                src="{{ $docImgUrl }}"
                                alt="{{ $doc->title }}"
                                loading="lazy"
                                onerror="this.closest('.dok-photo-wrap').style.display='none'"
                            >
                        </div>
                        <div class="dok-body">
                            <h3 class="dok-title">{{ $doc->title }}</h3>
                            <div class="dok-meta">
                                @if ($doc->hamlet)
                                    {{ $doc->hamlet->name }} ({{ $doc->hamlet->rt_rw }})
                                @else
                                    Desa Mlekang
                                @endif
                                @if ($doc->completed_at)
                                    &bull; {{ $doc->completed_at->locale('id')->translatedFormat('d M Y') }}
                                @endif
                            </div>
                            @if (filled($doc->description))
                                <p class="dok-desc">{{ $doc->description }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section id="form-layanan" class="{{ $showServiceShell || session('submitted_ticket') ? 'py-4' : 'py-2' }} bg-sage-surface">
    <div class="container wrap-proporsional">
        <div class="portal-form-shell">
            @if (session('submitted_ticket'))
                <div class="alert alert-success border rounded-4 p-4 mb-4 seq-rise teks-jelas">
                    <div class="fw-bold mb-1">Pengaduan berhasil dikirim.</div>
                    <div class="mb-2">Simpan nomor tiket berikut untuk memantau status dan tindak lanjut:</div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <div id="submitted-ticket-code" class="fs-5 fw-bold font-monospace bg-white d-inline-block px-3 py-2 rounded-3 border teks-jelas">
                            {{ session('submitted_ticket') }}
                        </div>
                        <button type="button" id="btn-copy-ticket" class="btn-admin-outline">
                            Salin Nomor Tiket
                        </button>
                    </div>
                </div>
            @endif

            <div id="portal-service-panel" style="{{ $showServiceShell ? '' : 'display: none;' }}">
                <div class="surface-card p-4 p-md-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="small fw-semibold teks-sub-jelas">Layanan Mandiri Warga Desa Mlekang</div>
                        <button type="button" id="btn-tutup-layanan" class="btn-admin-outline">
                            Tutup Panel
                        </button>
                    </div>

                    <div class="mode-switch-bar" role="tablist" aria-label="Pilih mode layanan">
                        <button type="button" id="tab-mode-form" class="mode-switch-btn js-open-form {{ $activeMode === 'form' ? 'is-active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 20h9"></path>
                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                            </svg>
                            <span>Buat Pengaduan</span>
                        </button>
                        <button type="button" id="tab-mode-ticket" class="mode-switch-btn js-open-ticket {{ $activeMode === 'ticket' ? 'is-active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg>
                            <span>Lacak Pengaduan</span>
                        </button>
                    </div>

                    <div id="form-pengaduan" style="{{ $activeMode === 'form' ? '' : 'display: none;' }}">
                        <div class="form-header-banner">
                            <div class="form-header-svg-box" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <path d="m9 15 2 2 4-4"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="h5 fw-bold mb-1 teks-jelas">Formulir Pengaduan</h2>
                                <p class="teks-sub-jelas small mb-0">Lengkapi data dengan jelas dan benar. Pengajuan dan pelacakan tiket aktif 24 jam; verifikasi serta tindak lanjut petugas diproses pada hari kerja.</p>
                            </div>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3 teks-jelas">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('complaints.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-semibold small teks-jelas">Kategori Fasilitas</label>
                                <div class="category-grid-cards mb-2" id="category-card-list">
                                    @foreach ($orderedCategories as $category)
                                        @php
                                            $catLower = strtolower($category->name);
                                        @endphp
                                        <button
                                            type="button"
                                            class="category-tile-btn {{ old('report_category_id') == $category->id ? 'is-selected' : '' }}"
                                            data-category-id="{{ $category->id }}"
                                        >
                                            <span class="category-tile-icon" aria-hidden="true">
                                                @if (str_contains($catLower, 'jalan') && !str_contains($catLower, 'lampu'))
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M4 19 8 5"></path>
                                                        <path d="M16 5l4 14"></path>
                                                        <path d="M12 6v2"></path>
                                                        <path d="M12 11v2"></path>
                                                        <path d="M12 16v2"></path>
                                                    </svg>
                                                @elseif (str_contains($catLower, 'lampu') || str_contains($catLower, 'penerangan'))
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"></path>
                                                        <path d="M9 18h6"></path>
                                                        <path d="M10 22h4"></path>
                                                    </svg>
                                                @elseif (str_contains($catLower, 'drainase') || str_contains($catLower, 'saluran') || str_contains($catLower, 'air'))
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M2 6c.6.5 1.2 1 2.5 1C7 7 7 5 9.5 5c2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"></path>
                                                        <path d="M2 12c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"></path>
                                                        <path d="M2 18c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"></path>
                                                    </svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                                        <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                                        <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                                                        <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                                                    </svg>
                                                @endif
                                            </span>
                                            <span>{{ $category->name }}</span>
                                        </button>
                                    @endforeach

                                    @if (!$hasLainnyaInDb)
                                        <button type="button" id="btn-category-lainnya" class="category-tile-btn" data-category-other="1">
                                            <span class="category-tile-icon" aria-hidden="true">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="1"></circle>
                                                    <circle cx="19" cy="12" r="1"></circle>
                                                    <circle cx="5" cy="12" r="1"></circle>
                                                </svg>
                                            </span>
                                            <span>Lainnya</span>
                                        </button>
                                    @endif
                                </div>

                                <select id="report_category_id" name="report_category_id" class="form-select" required>
                                    <option value="">Pilih Kategori Fasilitas</option>
                                    @foreach ($orderedCategories as $category)
                                        <option value="{{ $category->id }}" @selected(old('report_category_id') == $category->id)>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div id="category-other-hint" class="form-text" style="display: none;">
                                    Silakan pilih kategori yang paling mendekati pada daftar di atas, lalu jelaskan detail fasilitasnya di kolom Uraian Kerusakan.
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="reporter_name" class="form-label fw-semibold small teks-jelas">Nama Pelapor</label>
                                    <input type="text" id="reporter_name" name="reporter_name" value="{{ old('reporter_name') }}" placeholder="Contoh: Siti Aminah" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="reporter_phone" class="form-label fw-semibold small teks-jelas">Nomor HP / WhatsApp</label>
                                    <input type="text" id="reporter_phone" name="reporter_phone" value="{{ old('reporter_phone') }}" placeholder="Contoh: 081234567890" class="form-control" required>
                                    <div class="form-text">Hanya digunakan untuk konfirmasi tindak lanjut laporan.</div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="hamlet_id" class="form-label fw-semibold small teks-jelas">Wilayah (Dusun / RT-RW)</label>
                                    <select id="hamlet_id" name="hamlet_id" class="form-select" required>
                                        <option value="">Pilih Wilayah</option>
                                        @foreach ($hamlets as $hamlet)
                                            <option value="{{ $hamlet->id }}" @selected(old('hamlet_id') == $hamlet->id)>
                                                {{ $hamlet->name }} ({{ $hamlet->rt_rw }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="location_detail" class="form-label fw-semibold small teks-jelas">Detail Lokasi</label>
                                    <input type="text" id="location_detail" name="location_detail" value="{{ old('location_detail') }}" placeholder="Contoh: Depan gang masjid RT 02 RW 01" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="title" class="form-label fw-semibold small teks-jelas">Judul Laporan</label>
                                <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Ringkasan singkat kerusakan, contoh: Lampu penerangan jalan padam" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold small teks-jelas">Uraian Kerusakan</label>
                                <textarea id="description" name="description" rows="4" placeholder="Jelaskan kondisi kerusakan, sejak kapan terjadi, dan dampaknya bagi warga..." class="form-control" required>{{ old('description') }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label for="photo" class="form-label fw-semibold small teks-jelas">Foto Kerusakan <span class="teks-sub-jelas fw-normal">(Opsional)</span></label>
                                <div id="photo-dropzone" class="photo-dropzone-box" role="button" tabindex="0" aria-label="Unggah foto kerusakan">
                                    <div class="photo-dropzone-icon" aria-hidden="true">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                            <polyline points="17 8 12 3 7 8"></polyline>
                                            <line x1="12" y1="3" x2="12" y2="15"></line>
                                        </svg>
                                    </div>
                                    <div id="photo-dropzone-label" class="fw-semibold small teks-jelas">Klik atau seret foto ke sini</div>
                                    <div class="teks-sub-jelas small mt-0.5">JPG, PNG, atau WEBP (maks. 4 MB) untuk membantu verifikasi petugas</div>
                                    <div id="photo-file-meta" class="small fw-semibold mt-2" style="display: none;"></div>
                                    <img id="photo-preview-img" src="" alt="Pratinjau foto kerusakan" class="ticket-photo-img mx-auto" style="display: none;">
                                </div>
                                <input type="file" id="photo" name="photo" accept="image/*" class="d-none">
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn-admin-primary py-2.5">
                                    Kirim Pengaduan
                                </button>
                            </div>
                        </form>
                    </div>

                    <div id="cek-status-tiket" style="{{ $activeMode === 'ticket' ? '' : 'display: none;' }}">
                        <div class="form-header-banner">
                            <div class="form-header-svg-box" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.3-4.3"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="h5 fw-bold mb-1 teks-jelas">Lacak Status Pengaduan</h2>
                                <p class="teks-sub-jelas small mb-0">Masukkan nomor tiket, atau cari kembali memakai nomor HP/WhatsApp dan nama pelapor jika lupa nomor tiket.</p>
                            </div>
                        </div>

                        <div class="lookup-mode-pills" role="tablist" aria-label="Metode pelacakan">
                            <button type="button" class="lookup-pill-btn js-lookup-tab {{ $activeLookup === 'ticket' ? 'is-active' : '' }}" data-lookup="ticket">
                                Pakai Nomor Tiket
                            </button>
                            <button type="button" class="lookup-pill-btn js-lookup-tab {{ $activeLookup === 'contact' ? 'is-active' : '' }}" data-lookup="contact">
                                Lupa Tiket (No. HP &amp; Nama)
                            </button>
                        </div>

                        <form action="{{ route('home') }}#cek-status-tiket" method="GET" id="lookup-ticket-form" class="mb-2" style="{{ $activeLookup === 'ticket' ? '' : 'display: none;' }}">
                            <input type="hidden" name="lookup_type" value="ticket">
                            <label for="ticket" class="form-label fw-semibold small teks-jelas">Nomor Tiket</label>
                            <div class="input-group gap-2">
                                <input type="text" id="ticket" name="ticket" value="{{ $ticketQuery }}" placeholder="CONTOH: ADU-2026-8X4K9M2P" class="form-control text-uppercase rounded-3" required>
                                <button type="submit" class="btn-admin-primary px-4">Cek Status</button>
                            </div>
                        </form>

                        <form action="{{ route('home') }}#cek-status-tiket" method="GET" id="lookup-contact-form" class="mb-2" style="{{ $activeLookup === 'contact' ? '' : 'display: none;' }}">
                            <input type="hidden" name="lookup_type" value="contact">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label for="lookup_phone" class="form-label fw-semibold small teks-jelas">Nomor HP / WhatsApp</label>
                                    <input type="text" id="lookup_phone" name="lookup_phone" value="{{ $lookupPhone }}" placeholder="Contoh: 081234567890" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="lookup_name" class="form-label fw-semibold small teks-jelas">Nama Pelapor</label>
                                    <input type="text" id="lookup_name" name="lookup_name" value="{{ $lookupName }}" placeholder="Contoh: Siti Aminah" class="form-control" required>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                                <span class="form-text m-0">Identitas pelapor akan disamarkan pada hasil publik.</span>
                                <button type="submit" class="btn-admin-primary px-4">Cari Laporan Saya</button>
                            </div>
                        </form>

                        @if ($checkedTicket)
                            @if ($reportsToRender->isNotEmpty())
                                @foreach ($reportsToRender as $reportItem)
                                    @php
                                        $reportImgUrl = null;
                                        if (! empty($reportItem->photo_path)) {
                                            $cleanRPath = ltrim(preg_replace('#^storage/#', '', $reportItem->photo_path), '/');
                                            $reportImgUrl = \Illuminate\Support\Str::startsWith($cleanRPath, ['http://', 'https://'])
                                                ? $cleanRPath
                                                : asset('storage/' . $cleanRPath);
                                        }

                                        $stepStatus = $reportItem->status ?? 'menunggu';
                                        $followUps = $reportItem->followUps ?? collect();

                                        $processedFollowUp = $followUps
                                            ->where('result_status', 'diproses')
                                            ->sortByDesc('action_date')
                                            ->sortByDesc('id')
                                            ->first();
                                        $doneFollowUp = $followUps
                                            ->where('result_status', 'selesai')
                                            ->sortByDesc('action_date')
                                            ->sortByDesc('id')
                                            ->first();
                                        $latestFollowUp = $followUps
                                            ->sortByDesc('action_date')
                                            ->sortByDesc('id')
                                            ->first();

                                        $receivedDate = $reportItem->reported_at
                                            ? \Illuminate\Support\Carbon::parse($reportItem->reported_at)->locale('id')->translatedFormat('d M Y')
                                            : '-';
                                        $processedDate = \Illuminate\Support\Carbon::parse(
                                            $processedFollowUp?->action_date ?? $latestFollowUp?->action_date ?? now()
                                        )->locale('id')->translatedFormat('d M Y');
                                        $doneDate = \Illuminate\Support\Carbon::parse(
                                            $doneFollowUp?->action_date ?? $latestFollowUp?->action_date ?? now()
                                        )->locale('id')->translatedFormat('d M Y');

                                        $steps = [
                                            [
                                                'key' => 'menunggu',
                                                'label' => 'Diterima',
                                                'date' => $receivedDate,
                                                'icon' => 'clipboard',
                                            ],
                                        ];

                                        if (in_array($stepStatus, ['diproses', 'selesai'], true)) {
                                            $steps[] = [
                                                'key' => 'diproses',
                                                'label' => 'Diproses',
                                                'date' => $processedDate,
                                                'icon' => 'gear',
                                            ];
                                        }

                                        if ($stepStatus === 'selesai') {
                                            $steps[] = [
                                                'key' => 'selesai',
                                                'label' => 'Selesai',
                                                'date' => $doneDate,
                                                'icon' => 'check',
                                            ];
                                        }
                                    @endphp
                                    <div class="border rounded-3 p-4 mt-4 teks-jelas" style="background-color: var(--desa-soft-bg);">
                                        <div class="mb-3">
                                            <div class="small teks-sub-jelas">Nomor Tiket</div>
                                            <div class="fs-5 fw-bold font-monospace teks-jelas">{{ $reportItem->ticket_code }}</div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="fw-semibold fs-6 teks-jelas mb-1">{{ $reportItem->title }}</div>
                                            <div class="teks-sub-jelas small">
                                                Pelapor: {{ $maskName($reportItem->reporter_name) }} &bull; {{ $reportItem->category->name ?? '-' }} &bull; {{ $reportItem->hamlet->name ?? '-' }} {{ $reportItem->hamlet?->rt_rw ? '(' . $reportItem->hamlet->rt_rw . ')' : '' }}
                                            </div>
                                            <div class="teks-sub-jelas small">
                                                Dilaporkan: {{ $reportItem->reported_at?->format('d/m/Y') ?? '-' }} &bull; Jalur: {{ ucfirst($reportItem->report_source ?? 'online') }}
                                            </div>
                                            @if ($reportImgUrl)
                                                <div class="mt-2">
                                                    <div class="small fw-semibold teks-sub-jelas">Foto Kerusakan dari Pelapor</div>
                                                    <a href="{{ $reportImgUrl }}" target="_blank" rel="noopener">
                                                        <img
                                                            src="{{ $reportImgUrl }}"
                                                            alt="Foto kerusakan {{ $reportItem->title }}"
                                                            class="ticket-photo-img"
                                                            onerror="this.replaceWith(Object.assign(document.createElement('div'), {className:'small teks-sub-jelas fst-italic mt-1', textContent:'Foto kerusakan tidak tersedia atau gagal dimuat.'}))"
                                                        >
                                                    </a>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="sp-progress-card">
                                            <div class="sp-progress-title">Progress Penanganan</div>
                                            <div class="sp-stepper">
                                                @foreach ($steps as $step)
                                                    @php
                                                        $isCurrent = $step['key'] === $stepStatus;
                                                    @endphp
                                                    <div class="sp-step {{ $isCurrent ? 'is-current' : '' }}">
                                                        <div class="sp-step-dot" aria-hidden="true">
                                                            @if ($step['icon'] === 'clipboard')
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                                                    <rect x="8" y="2" width="8" height="4" rx="1"></rect>
                                                                    <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                                                                </svg>
                                                            @elseif ($step['icon'] === 'gear')
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                                                    <circle cx="12" cy="12" r="3"></circle>
                                                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                                                                </svg>
                                                            @else
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                                                    <polyline points="20 6 9 17 4 12"></polyline>
                                                                </svg>
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <div class="sp-step-label">{{ $step['label'] }}</div>
                                                            <div class="sp-step-date">{{ $step['date'] }}</div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        <hr class="my-3">

                                        <div class="fw-semibold small mb-2 teks-jelas">Riwayat Tindak Lanjut (Terbaru di Atas)</div>
                                        @if ($reportItem->followUps->isEmpty())
                                            <div class="teks-sub-jelas small">Belum ada catatan tindak lanjut.</div>
                                        @else
                                            <div class="d-grid gap-2">
                                                @foreach ($reportItem->followUps as $item)
                                                    @php
                                                        $fuImgUrl = null;
                                                        if (! empty($item->proof_photo)) {
                                                            $cleanFPath = ltrim(preg_replace('#^storage/#', '', $item->proof_photo), '/');
                                                            $fuImgUrl = \Illuminate\Support\Str::startsWith($cleanFPath, ['http://', 'https://'])
                                                                ? $cleanFPath
                                                                : asset('storage/' . $cleanFPath);
                                                        }
                                                        $logLabel = $item->result_status === 'selesai' ? 'Penyelesaian' : 'Update Lapangan';
                                                    @endphp
                                                    <div class="bg-white border rounded-3 p-3">
                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                            <span class="fw-semibold small teks-jelas">{{ optional($item->action_date)->format('d/m/Y') ?? '-' }}</span>
                                                            <span class="small teks-sub-jelas">{{ $logLabel }}</span>
                                                        </div>
                                                        <div class="teks-sub-jelas small">{{ $item->note }}</div>
                                                        @if ($fuImgUrl)
                                                            <a href="{{ $fuImgUrl }}" target="_blank" rel="noopener">
                                                                <img
                                                                    src="{{ $fuImgUrl }}"
                                                                    alt="Foto bukti tindak lanjut"
                                                                    class="ticket-photo-img"
                                                                    onerror="this.replaceWith(Object.assign(document.createElement('div'), {className:'small teks-sub-jelas fst-italic mt-1', textContent:'Foto bukti tidak tersedia atau gagal dimuat.'}))"
                                                                >
                                                            </a>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            @else
                                <div class="alert alert-warning rounded-3 mt-3 mb-0 teks-jelas">
                                    Data pengaduan tidak ditemukan. Periksa kembali nomor tiket atau kombinasi nomor HP dan nama pelapor.
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (function () {
        const prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

        if (!prefersReduced && window.gsap && window.ScrollTrigger) {
            gsap.registerPlugin(ScrollTrigger);

            ["#sekilas", "#cara-pengaduan", "#progres-desa"].forEach((secSelector) => {
                const sectionEl = document.querySelector(secSelector);
                if (!sectionEl) return;

                const rises = sectionEl.querySelectorAll(".seq-rise");
                if (rises.length) {
                    gsap.from(rises, {
                        y: 24,
                        opacity: 0,
                        duration: 0.8,
                        stagger: 0.16,
                        ease: "power2.out",
                        clearProps: "transform,opacity",
                        scrollTrigger: {
                            trigger: sectionEl,
                            start: "top 86%",
                            once: true
                        }
                    });
                }

                const drops = sectionEl.querySelectorAll(".seq-drop");
                if (drops.length) {
                    gsap.from(drops, {
                        y: -20,
                        opacity: 0,
                        duration: 0.8,
                        stagger: 0.14,
                        ease: "power2.out",
                        clearProps: "transform,opacity",
                        scrollTrigger: {
                            trigger: sectionEl,
                            start: "top 86%",
                            once: true
                        }
                    });
                }
            });
        }
        const dokCards = Array.from(document.querySelectorAll("#dok-gallery-grid .dok-reveal-card"));
        if (dokCards.length) {
            if (prefersReduced || !("IntersectionObserver" in window)) {
                dokCards.forEach((card) => card.classList.add("is-visible"));
            } else {
                const dokObserver = new IntersectionObserver(
                    (entries, observer) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add("is-visible");
                                observer.unobserve(entry.target);
                            }
                        });
                    },
                    { threshold: 0.14, rootMargin: "0px 0px -24px 0px" }
                );
                dokCards.forEach((card) => dokObserver.observe(card));
            }
        }

        const copyBtn = document.getElementById("btn-copy-ticket");
        const ticketEl = document.getElementById("submitted-ticket-code");
        if (copyBtn && ticketEl) {
            copyBtn.addEventListener("click", async () => {
                const code = (ticketEl.textContent || "").trim();
                if (!code) return;
                const oldLabel = copyBtn.textContent;
                try {
                    await navigator.clipboard.writeText(code);
                    copyBtn.textContent = "Tersalin";
                } catch (_) {
                    const tmp = document.createElement("textarea");
                    tmp.value = code;
                    document.body.appendChild(tmp);
                    tmp.select();
                    document.execCommand("copy");
                    tmp.remove();
                    copyBtn.textContent = "Tersalin";
                }
                setTimeout(() => {
                    copyBtn.textContent = oldLabel;
                }, 1800);
            });
        }

        const serviceSection = document.getElementById("form-layanan");
        const servicePanel = document.getElementById("portal-service-panel");
        const formWrap = document.getElementById("form-pengaduan");
        const ticketWrap = document.getElementById("cek-status-tiket");
        const tabForm = document.getElementById("tab-mode-form");
        const tabTicket = document.getElementById("tab-mode-ticket");
        const openFormTriggers = document.querySelectorAll(".js-open-form");
        const openTicketTriggers = document.querySelectorAll(".js-open-ticket");
        const closePanelBtn = document.getElementById("btn-tutup-layanan");

        const lookupTabs = document.querySelectorAll(".js-lookup-tab");
        const lookupTicketForm = document.getElementById("lookup-ticket-form");
        const lookupContactForm = document.getElementById("lookup-contact-form");

        function switchLookupMode(mode) {
            const isContact = mode === "contact";
            lookupTabs.forEach((btn) => {
                btn.classList.toggle("is-active", btn.dataset.lookup === mode);
            });
            if (lookupTicketForm) lookupTicketForm.style.display = isContact ? "none" : "";
            if (lookupContactForm) lookupContactForm.style.display = isContact ? "" : "none";
        }

        lookupTabs.forEach((btn) => {
            btn.addEventListener("click", () => {
                switchLookupMode(btn.dataset.lookup || "ticket");
            });
        });

        function switchServiceMode(mode, focusId) {
            if (!servicePanel || !formWrap || !ticketWrap) return;
            servicePanel.style.display = "";
            if (serviceSection) {
                serviceSection.classList.remove("py-2");
                serviceSection.classList.add("py-4");
            }

            const isForm = mode === "form";
            formWrap.style.display = isForm ? "" : "none";
            ticketWrap.style.display = isForm ? "none" : "";

            if (tabForm) tabForm.classList.toggle("is-active", isForm);
            if (tabTicket) tabTicket.classList.toggle("is-active", !isForm);

            if (window.gsap) {
                const activeEl = isForm ? formWrap : ticketWrap;
                gsap.fromTo(
                    activeEl,
                    { opacity: 0, y: 14 },
                    { opacity: 1, y: 0, duration: 0.45, ease: "power2.out", clearProps: "transform,opacity" }
                );
            }

            if (focusId) {
                const inputEl = document.getElementById(focusId);
                if (inputEl) {
                    setTimeout(() => inputEl.focus({ preventScroll: true }), 220);
                }
            }
        }

        openFormTriggers.forEach((btn) => {
            btn.addEventListener("click", () => {
                switchServiceMode("form", "reporter_name");
            });
        });

        openTicketTriggers.forEach((btn) => {
            btn.addEventListener("click", () => {
                switchServiceMode("ticket", "ticket");
            });
        });

        if (closePanelBtn && servicePanel) {
            closePanelBtn.addEventListener("click", () => {
                servicePanel.style.display = "none";
                if (serviceSection) {
                    serviceSection.classList.remove("py-4");
                    serviceSection.classList.add("py-2");
                }
            });
        }

        const categorySelect = document.getElementById("report_category_id");
        const categoryTiles = document.querySelectorAll(".category-tile-btn[data-category-id]");
        const otherCategoryBtn = document.getElementById("btn-category-lainnya");
        const otherCategoryHint = document.getElementById("category-other-hint");

        function syncCategoryTiles() {
            if (!categorySelect) return;
            const currentVal = categorySelect.value;
            categoryTiles.forEach((tile) => {
                tile.classList.toggle("is-selected", tile.dataset.categoryId === currentVal);
            });
            if (otherCategoryBtn && currentVal) {
                otherCategoryBtn.classList.remove("is-selected");
                if (otherCategoryHint) otherCategoryHint.style.display = "none";
            }
        }

        categoryTiles.forEach((tile) => {
            tile.addEventListener("click", () => {
                if (!categorySelect) return;
                categorySelect.value = tile.dataset.categoryId || "";
                categorySelect.dispatchEvent(new Event("change", { bubbles: true }));
                syncCategoryTiles();
            });
        });

        if (otherCategoryBtn && categorySelect) {
            otherCategoryBtn.addEventListener("click", () => {
                categoryTiles.forEach((t) => t.classList.remove("is-selected"));
                otherCategoryBtn.classList.add("is-selected");
                if (otherCategoryHint) otherCategoryHint.style.display = "";
                categorySelect.focus();
            });
        }

        if (categorySelect) {
            categorySelect.addEventListener("change", syncCategoryTiles);
        }

        const dropzone = document.getElementById("photo-dropzone");
        const photoInput = document.getElementById("photo");
        const dropzoneLabel = document.getElementById("photo-dropzone-label");
        const photoMeta = document.getElementById("photo-file-meta");
        const photoPreview = document.getElementById("photo-preview-img");
        const maxPhotoBytes = 4 * 1024 * 1024;
        let previewObjectUrl = null;

        function updatePhotoLabel() {
            if (!photoInput || !dropzoneLabel) return;
            const file = photoInput.files && photoInput.files[0];
            if (!file) {
                dropzoneLabel.textContent = "Klik atau seret foto ke sini";
                if (photoMeta) photoMeta.style.display = "none";
                if (photoPreview) photoPreview.style.display = "none";
                return;
            }

            const sizeMb = file.size / (1024 * 1024);
            const sizeLabel = sizeMb >= 1 ? `${sizeMb.toFixed(2)} MB` : `${(file.size / 1024).toFixed(1)} KB`;
            dropzoneLabel.textContent = "Foto dipilih: " + file.name;

            if (photoMeta) {
                photoMeta.style.display = "";
                if (file.size > maxPhotoBytes) {
                    photoMeta.className = "small fw-semibold text-danger mt-2";
                    photoMeta.textContent = `Ukuran ${sizeLabel} — melebihi batas 4 MB.`;
                } else {
                    photoMeta.className = "small fw-semibold text-success mt-2";
                    photoMeta.textContent = `Ukuran ${sizeLabel} (valid).`;
                }
            }

            if (photoPreview) {
                if (previewObjectUrl) URL.revokeObjectURL(previewObjectUrl);
                previewObjectUrl = URL.createObjectURL(file);
                photoPreview.src = previewObjectUrl;
                photoPreview.style.display = "block";
                photoPreview.onerror = () => {
                    photoPreview.style.display = "none";
                };
            }
        }

        if (dropzone && photoInput) {
            dropzone.addEventListener("click", () => photoInput.click());
            dropzone.addEventListener("keydown", (e) => {
                if (e.key === "Enter" || e.key === " ") {
                    e.preventDefault();
                    photoInput.click();
                }
            });

            photoInput.addEventListener("change", updatePhotoLabel);

            ["dragenter", "dragover"].forEach((eventName) => {
                dropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    dropzone.classList.add("is-dragover");
                });
            });

            ["dragleave", "drop"].forEach((eventName) => {
                dropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    dropzone.classList.remove("is-dragover");
                });
            });

            dropzone.addEventListener("drop", (e) => {
                const files = e.dataTransfer && e.dataTransfer.files;
                if (files && files.length > 0) {
                    photoInput.files = files;
                    photoInput.dispatchEvent(new Event("change", { bubbles: true }));
                }
            });
        }
    })();
</script>
@endpush