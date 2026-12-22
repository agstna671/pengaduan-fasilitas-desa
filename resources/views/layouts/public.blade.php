<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SI-PANDU - Pengaduan Fasilitas Umum Desa Mlekang')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/desa/logo-demak.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --desa-primary: #214F38;
            --desa-primary-dark: #163626;
            --desa-accent: #2E664A;
            --desa-page-bg: #F3F7F4;
            --desa-soft-bg: #EBF1ED;
            --desa-tint: #DCE8E0;
            --desa-text: #101714;
            --desa-subtext: #2B3B33;
            --desa-border: #CBD8D0;
        }

        html.lenis, html.lenis body {
            height: auto;
        }

        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }

        body {
            background-color: var(--desa-page-bg);
            color: var(--desa-text);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            font-size: 15.5px;
            line-height: 1.65;
            overflow-x: hidden;
        }

        .wrap-proporsional,
        .wrap-pinggir {
            width: 100%;
            max-width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1.25rem;
            padding-right: 1.25rem;
        }

        @media (min-width: 992px) {
            .wrap-proporsional,
            .wrap-pinggir {
                padding-left: 3.5rem;
                padding-right: 3.5rem;
            }
        }

        .bg-sage-surface {
            background-color: var(--desa-page-bg);
        }

        .teks-jelas {
            color: var(--desa-text) !important;
        }

        .teks-sub-jelas {
            color: var(--desa-subtext) !important;
            font-weight: 450;
        }

        /* Navbar */
        .navbar-sipemandu {
            background-color: rgba(248, 251, 249, 0.96);
            border-bottom: 1px solid var(--desa-border);
        }

        .brand-badge {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background-color: #ffffff;
            border: 1px solid var(--desa-border);
            padding: 3px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .brand-badge img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .brand-title {
            font-size: 1.02rem;
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: 0.01em;
            color: var(--desa-primary-dark);
        }

        .brand-sub {
            font-size: 0.76rem;
            font-weight: 600;
            line-height: 1.2;
            color: var(--desa-subtext);
        }

        .nav-link-item {
            color: var(--desa-text);
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
            transition: color 0.18s ease, background-color 0.18s ease;
        }

        .nav-link-item:hover {
            color: var(--desa-primary-dark);
            background-color: var(--desa-soft-bg);
        }

        .btn-nav-aduan {
            background-color: var(--desa-primary);
            border: 1px solid var(--desa-primary-dark);
            color: #ffffff;
            font-size: 0.88rem;
            font-weight: 600;
            padding: 0.44rem 0.95rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            transition: background-color 0.18s ease;
        }

        .btn-nav-aduan:hover {
            background-color: var(--desa-primary-dark);
            color: #ffffff;
        }

        /* Hero foto desa */
        .hero-simpeda-style {
            position: relative;
            background:
                linear-gradient(
                    90deg,
                    rgba(16, 36, 26, 0.70) 0%,
                    rgba(16, 36, 26, 0.46) 52%,
                    rgba(16, 36, 26, 0.58) 100%
                ),
                url("{{ asset('images/desa/hero-mlekang.jpg') }}") center/cover no-repeat;
            color: #ffffff;
            padding: 3.1rem 0 5.4rem;
            overflow: hidden;
        }

        .hero-simpeda-style .container {
            max-width: 100%;
        }

        .hero-curve-wave {
            position: absolute;
            left: -2%;
            right: -2%;
            bottom: -1px;
            width: 104%;
            height: 68px;
            pointer-events: none;
            z-index: 2;
        }

        .hero-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background-color: rgba(22, 54, 38, 0.84);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 600;
            padding: 0.3rem 0.8rem;
            border-radius: 999px;
            margin-bottom: 1rem;
        }

        .hero-judul-utama {
            font-size: clamp(2rem, 3.4vw, 2.85rem);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: #ffffff;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.35);
        }

        .hero-sub-utama {
            font-size: 1rem;
            line-height: 1.65;
            color: #ffffff;
            max-width: 540px;
            text-shadow: 0 1px 8px rgba(0, 0, 0, 0.35);
        }

        .btn-hero-solid {
            background-color: var(--desa-primary);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.54rem 1.1rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.48rem;
            transition: background-color 0.2s ease;
        }

        .btn-hero-solid:hover {
            background-color: var(--desa-primary-dark);
            color: #ffffff;
        }

        .btn-hero-dark {
            background-color: rgba(16, 36, 26, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.38);
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.54rem 1.1rem;
            border-radius: 8px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.48rem;
            transition: background-color 0.2s ease;
        }

        .btn-hero-dark:hover {
            background-color: rgba(16, 36, 26, 0.88);
            color: #ffffff;
        }

        .stat-kaca {
            background-color: rgba(22, 46, 34, 0.64);
            border: 1px solid rgba(255, 255, 255, 0.32);
            border-radius: 14px;
            padding: 1.05rem 1.15rem;
            height: 100%;
            color: #ffffff;
        }

        .stat-angka {
            font-size: 1.45rem;
            font-weight: 700;
            line-height: 1.2;
            color: #ffffff;
            margin-top: 0.45rem;
            margin-bottom: 0.15rem;
        }

        .stat-label {
            font-size: 0.84rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.95);
            line-height: 1.35;
        }

        .sekilas-card {
            background-color: #ffffff;
            border: 1px solid var(--desa-border);
            border-radius: 14px;
            padding: 1.45rem 1.55rem;
            height: 100%;
        }

        .sekilas-icon-box {
            width: 44px;
            height: 44px;
            border-radius: 11px;
            background-color: var(--desa-tint);
            border: 1px solid #B2C7BC;
            color: var(--desa-primary-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Section Cara Pengaduan: BG foto + 4 kartu transparan */
        .cara-bg-section {
            position: relative;
            padding-top: 2.6rem !important;
            padding-bottom: 2.9rem !important;
            background:
                linear-gradient(
                    180deg,
                    rgba(18, 38, 28, 0.46) 0%,
                    rgba(18, 38, 28, 0.34) 50%,
                    rgba(18, 38, 28, 0.50) 100%
                ),
                url("{{ asset('images/desa/mlekang-gajah.jpg') }}") center 35% / cover no-repeat;
            color: #ffffff;
        }

        .cara-judul {
            display: inline-block;
            color: #ffffff !important;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.55);
        }

        .cara-step-box {
            text-align: center;
            padding: 1.15rem 0.9rem;
            border-radius: 14px;
            background-color: rgba(18, 38, 28, 0.58);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            height: 100%;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .cara-step-box:hover {
            background-color: rgba(18, 38, 28, 0.70);
            border-color: rgba(255, 255, 255, 0.4);
        }

        .cara-icon-wrap {
            position: relative;
            width: 54px;
            height: 54px;
            border-radius: 999px;
            background-color: rgba(255, 255, 255, 0.14);
            border: 1.5px solid rgba(255, 255, 255, 0.82);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.75rem;
        }

        .cara-num-badge {
            position: absolute;
            top: -5px;
            left: -5px;
            width: 22px;
            height: 22px;
            border-radius: 999px;
            background-color: var(--desa-primary-dark);
            border: 1px solid rgba(255, 255, 255, 0.7);
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .cara-step-title {
            color: #ffffff;
            font-size: 0.93rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .cara-step-desc {
            color: rgba(255, 255, 255, 0.92);
            font-size: 0.8rem;
            line-height: 1.45;
        }

        .cara-arrow {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.15rem;
            font-weight: 700;
            align-self: center;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6);
        }

        .surface-card {
            background-color: #ffffff;
            border: 1px solid var(--desa-border);
            border-radius: 16px;
        }

        .form-control,
        .form-select {
            color: var(--desa-text);
            border-color: #B2C7BC;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--desa-primary);
            box-shadow: 0 0 0 0.2rem rgba(33, 79, 56, 0.16);
        }

        .form-text {
            color: var(--desa-subtext) !important;
        }

        .btn-desa {
            background-color: var(--desa-primary);
            border: 1px solid var(--desa-primary-dark);
            color: #ffffff;
            font-weight: 600;
            border-radius: 8px;
            transition: background-color 0.2s ease;
        }

        .btn-desa:hover {
            background-color: var(--desa-primary-dark);
            color: #ffffff;
        }

        /* Footer rapi & proporsional */
        .footer-portal {
            background-color: #214F38;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }

        .footer-portal .container {
            max-width: 100%;
        }

        .footer-portal > :not(.footer-edge-art) {
            position: relative;
            z-index: 2;
        }

        .footer-edge-art {
            position: absolute;
            right: 0;
            bottom: 34px;
            width: min(56vw, 640px);
            pointer-events: none;
            z-index: 1;
            opacity: 0.65;
            -webkit-mask-image: linear-gradient(to left, #000 62%, transparent 100%);
            mask-image: linear-gradient(to left, #000 62%, transparent 100%);
        }

        .footer-edge-art svg {
            display: block;
            width: 100%;
            height: auto;
        }

        .footer-logo-box {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.35);
            padding: 3px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .footer-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .footer-link-item {
            color: rgba(255, 255, 255, 0.92);
            text-decoration: none;
            transition: color 0.18s ease;
        }

        .footer-link-item:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .footer-bottom-bar {
            background-color: #163626;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            color: rgba(255, 255, 255, 0.88);
            font-size: 0.78rem;
            position: relative;
            z-index: 2;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-sipemandu sticky-top py-2">
        <div class="container wrap-proporsional">
            <a class="navbar-brand d-flex align-items-center py-0" href="{{ route('home') }}" style="gap: 0.65rem;">
                <span class="brand-badge">
                    <img src="{{ asset('images/desa/logo-demak.png') }}" alt="Logo Kabupaten Demak">
                </span>
                <span class="d-flex flex-column justify-content-center">
                    <span class="brand-title">SI-PANDU</span>
                    <span class="brand-sub">Desa Mlekang</span>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#portalNav" aria-controls="portalNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="portalNav">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center ms-lg-auto gap-2 gap-lg-3">
                    <a href="{{ route('home') }}" class="nav-link-item">Beranda</a>
                    <a href="#cara-pengaduan" class="nav-link-item">Cara Pengaduan</a>
                    <a href="#cek-status-tiket" class="nav-link-item js-open-ticket">Cek Status</a>
                    <a href="#sekilas" class="nav-link-item">Tentang</a>
                    <a href="#form-pengaduan" class="btn-nav-aduan js-open-form">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                        </svg>
                        <span>Pengaduan</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer-portal">
        <div class="py-4 pb-lg-5">
            <div class="container wrap-proporsional">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-4">
                        <div class="d-flex align-items-center mb-2" style="gap: 0.75rem;">
                            <span class="footer-logo-box">
                                <img src="{{ asset('images/desa/logo-demak.png') }}" alt="Logo Kabupaten Demak">
                            </span>
                            <span class="d-flex flex-column justify-content-center">
                                <span class="fw-bold text-white" style="font-size: 1.02rem; line-height: 1.15;">SI-PANDU</span>
                                <span class="small" style="color: rgba(255,255,255,0.88); font-size: 0.78rem; line-height: 1.25;">Sistem Pelaporan &amp; Aduan Warga Desa Mlekang</span>
                            </span>
                        </div>
                        <p class="small mb-0" style="max-width: 360px; line-height: 1.6; color: rgba(255,255,255,0.9);">
                            Bersama membangun desa yang lebih baik melalui layanan pengaduan yang cepat, transparan, dan akuntabel.
                        </p>
                    </div>

                    <div class="col-6 col-lg-2">
                        <div class="fw-bold text-white small mb-2">Menu Cepat</div>
                        <ul class="list-unstyled small d-grid gap-1.5 mb-0">
                            <li><a href="{{ route('home') }}" class="footer-link-item">Beranda</a></li>
                            <li><a href="#cara-pengaduan" class="footer-link-item">Cara Pengaduan</a></li>
                            <li><a href="#cek-status-tiket" class="footer-link-item js-open-ticket">Cek Status</a></li>
                            <li><a href="#sekilas" class="footer-link-item">Tentang</a></li>
                        </ul>
                    </div>

                    <div class="col-6 col-lg-3">
                        <div class="fw-bold text-white small mb-2">Kontak Desa</div>
                        <ul class="list-unstyled small d-grid gap-1.5 mb-0" style="color: rgba(255,255,255,0.92);">
                            <li>Desa Mlekang, Kec. Gajah, Kab. Demak</li>
                            <li>Telepon: (0291) 1234567</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-edge-art d-none d-lg-block" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 175" fill="none" preserveAspectRatio="xMaxYMax meet">
                <g stroke="#E8F0E9" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 151 Q65 137 112 146 T215 141 Q280 132 330 143 T440 137 Q520 126 595 139" opacity=".55"/>
                    <path d="M65 143 V77 M65 110 L45 91 M65 119 L85 95 M65 99 L78 78"/>
                    <path d="M65 77 Q48 70 47 83 Q34 87 43 99 Q30 111 47 116 Q43 129 61 126 Q76 137 84 120 Q99 115 88 102 Q96 87 81 83 Q78 69 65 77Z"/>
                    <path d="M112 145 V104 L145 79 L180 104 V145"/>
                    <path d="M105 105 L145 73 L187 105"/>
                    <path d="M112 105 H180"/>
                    <path d="M124 117 H138 V131 H124 Z"/>
                    <path d="M154 117 H168 V131 H154 Z"/>
                    <path d="M139 145 V123 H153 V145"/>
                    <path d="M205 145 V83 L260 43 L316 83 V145"/>
                    <path d="M195 85 L260 35 L326 85"/>
                    <path d="M205 83 H316"/>
                    <path d="M220 94 H239 V116 H220 Z"/>
                    <path d="M280 94 H299 V116 H280 Z"/>
                    <path d="M244 145 V111 H276 V145"/>
                    <path d="M252 126 H268"/>
                    <path d="M260 111 V145"/>
                    <path d="M245 35 V23 H258 V37"/>
                    <path d="M340 145 V103 L377 77 L414 103 V145"/>
                    <path d="M332 104 L377 70 L422 104"/>
                    <path d="M340 103 H414"/>
                    <path d="M352 115 H365 V130 H352 Z"/>
                    <path d="M389 115 H402 V130 H389 Z"/>
                    <path d="M371 145 V121 H383 V145"/>
                    <path d="M441 145 V115 L468 95 L495 115 V145"/>
                    <path d="M434 116 L468 89 L502 116"/>
                    <path d="M451 124 H461 V135 H451 Z"/>
                    <path d="M475 124 H485 V135 H475 Z"/>
                    <path d="M465 145 V128 H475 V145"/>
                    <path d="M535 145 V73 M535 112 L512 91 M535 121 L556 95 M535 96 L549 77"/>
                    <path d="M535 72 Q519 66 515 80 Q499 87 511 101 Q502 116 521 121 Q527 135 541 123 Q558 130 564 113 Q580 103 566 90 Q570 75 552 76 Q545 63 535 72Z"/>
                    <path d="M15 148 Q25 135 37 146 Q46 132 57 147"/>
                    <path d="M505 147 Q517 132 527 146 Q539 130 549 146"/>
                    <path d="M566 145 Q577 135 589 145"/>
                    <path d="M5 153 Q110 147 205 151 Q310 155 405 149 Q510 143 595 151"/>
                </g>
            </svg>
        </div>

        <div class="footer-bottom-bar py-2">
            <div class="container wrap-proporsional d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <div>&copy; {{ date('Y') }} SI-PANDU Desa Mlekang. Semua hak cipta dilindungi.</div>
                <div>Transparan &bull; Responsif &bull; Terpercaya</div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script type="module">
        import { animate, stagger } from "https://cdn.jsdelivr.net/npm/motion@11.15.0/+esm";

        const prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        let lenis = null;

        if (!prefersReduced && window.Lenis) {
            lenis = new Lenis({ duration: 1.05, smoothWheel: true });
            if (window.gsap && window.ScrollTrigger) {
                gsap.registerPlugin(ScrollTrigger);
                lenis.on("scroll", ScrollTrigger.update);
                gsap.ticker.add((time) => { lenis.raf(time * 1000); });
                gsap.ticker.lagSmoothing(0);
            } else {
                function raf(time) { lenis.raf(time); requestAnimationFrame(raf); }
                requestAnimationFrame(raf);
            }
        }

        if (!prefersReduced) {
            const heroTextEls = document.querySelectorAll(".hero-text-rise");
            if (heroTextEls.length) {
                heroTextEls.forEach((el) => {
                    el.style.transform = "translateY(22px)";
                    el.style.opacity = "0";
                });
                animate(
                    heroTextEls,
                    { opacity: [0, 1], transform: ["translateY(22px)", "translateY(0px)"] },
                    { duration: 0.85, delay: stagger(0.12), ease: [0.22, 1, 0.36, 1] }
                ).finished.then(() => {
                    heroTextEls.forEach((el) => {
                        el.style.opacity = "1";
                        el.style.transform = "";
                    });
                });
            }

            if (window.gsap && window.ScrollTrigger) {
                gsap.utils.toArray(".text-rise").forEach((el) => {
                    gsap.from(el, {
                        y: 22,
                        opacity: 0,
                        duration: 0.85,
                        ease: "power2.out",
                        clearProps: "transform,opacity",
                        scrollTrigger: { trigger: el, start: "top 90%", once: true }
                    });
                });

                gsap.utils.toArray(".text-drop").forEach((el) => {
                    gsap.from(el, {
                        y: -18,
                        opacity: 0,
                        duration: 0.85,
                        ease: "power2.out",
                        clearProps: "transform,opacity",
                        scrollTrigger: { trigger: el, start: "top 90%", once: true }
                    });
                });
            }
        }

        document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
            anchor.addEventListener("click", (e) => {
                const targetId = anchor.getAttribute("href");
                if (targetId && targetId.length > 1) {
                    const targetEl = document.querySelector(targetId);
                    if (targetEl) {
                        e.preventDefault();
                        if (lenis) {
                            lenis.scrollTo(targetEl, { offset: -68 });
                        } else {
                            targetEl.scrollIntoView({ behavior: "smooth" });
                        }
                    }
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>