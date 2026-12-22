<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — SI-PANDU Desa Mlekang')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/desa/logo-demak.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --sp-sidebar-w: 234px;
            --sp-sidebar-mini-w: 74px;
            --sp-sidebar-top: #1E563D;
            --sp-sidebar-bottom: #143D2B;
            --sp-sidebar-active: rgba(255, 255, 255, 0.16);
            --sp-panel-bg: rgba(255, 255, 255, 0.94);
            --sp-panel-border: rgba(255, 255, 255, 0.92);
            --sp-hairline: rgba(24, 61, 43, 0.11);
            --sp-text: #16211B;
            --sp-muted: #52635A;
            --sp-accent: #1E563D;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html.lenis, html.lenis body {
            height: auto;
        }

        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--sp-text);
            font-size: 0.9rem;
            background-color: #DCE8E0;
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(
                    135deg,
                    rgba(220, 234, 225, 0.58) 0%,
                    rgba(234, 242, 236, 0.50) 50%,
                    rgba(218, 232, 223, 0.60) 100%
                ),
                url('/images/desa/desa-mlekang-bg.jpg');
            background-size: cover, cover;
            background-position: center center, center center;
            background-repeat: no-repeat, no-repeat;
            pointer-events: none;
            z-index: 0;
        }

        body::after {
            content: "SI-PANDU · DESA MLEKANG";
            position: fixed;
            left: calc(50% + (var(--sp-current-sidebar-w, 234px) / 2));
            top: 56%;
            transform: translate(-50%, -50%);
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.26em;
            color: rgba(24, 61, 43, 0.15);
            pointer-events: none;
            z-index: 0;
            white-space: nowrap;
            transition: left 0.25s ease;
        }

        .modal-backdrop {
            z-index: 1050 !important;
        }

        .modal {
            z-index: 1060 !important;
        }

        nav[aria-label="Pagination Navigation"] svg,
        .pagination svg {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            flex-shrink: 0;
        }

        .sp-shell {
            display: flex;
            min-height: 100vh;
            position: relative;
            z-index: 1;
            --sp-current-sidebar-w: var(--sp-sidebar-w);
        }

        .sp-shell.sidebar-collapsed {
            --sp-current-sidebar-w: var(--sp-sidebar-mini-w);
        }

        .sp-sidebar {
            width: var(--sp-current-sidebar-w);
            flex-shrink: 0;
            background: linear-gradient(180deg, var(--sp-sidebar-top) 0%, var(--sp-sidebar-bottom) 100%);
            color: #E7F0EB;
            display: flex;
            flex-direction: column;
            padding: 1.2rem 0.9rem 1rem;
            position: relative;
            overflow: hidden;
            box-shadow: 2px 0 18px rgba(15, 42, 29, 0.08);
            transition: width 0.25s ease, padding 0.25s ease, background 0.25s ease;
        }

        .sp-sidebar[data-sidebar-theme="emerald"] {
            --sp-sidebar-top: #1E563D;
            --sp-sidebar-bottom: #143D2B;
            --sp-sidebar-active: rgba(255, 255, 255, 0.16);
        }

        .sp-sidebar[data-sidebar-theme="navy"] {
            --sp-sidebar-top: #1E3A5F;
            --sp-sidebar-bottom: #12243B;
            --sp-sidebar-active: rgba(255, 255, 255, 0.16);
        }

        .sp-sidebar[data-sidebar-theme="slate"] {
            --sp-sidebar-top: #334155;
            --sp-sidebar-bottom: #1E293B;
            --sp-sidebar-active: rgba(255, 255, 255, 0.16);
        }

        .sp-sidebar[data-sidebar-theme="teal"] {
            --sp-sidebar-top: #1A535C;
            --sp-sidebar-bottom: #10353B;
            --sp-sidebar-active: rgba(255, 255, 255, 0.16);
        }

        .sp-sidebar-scenery {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 48px;
            width: 100%;
            height: 115px;
            pointer-events: none;
            opacity: 0.24;
            z-index: 0;
        }

        .sp-sidebar > *:not(.sp-sidebar-scenery) {
            position: relative;
            z-index: 1;
        }

        .sp-brand {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.2rem 0.45rem 1.1rem;
            margin-bottom: 0.65rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            white-space: nowrap;
            overflow: hidden;
        }

        .sp-brand-emblem {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid rgba(255, 255, 255, 0.35);
            padding: 3px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .sp-brand-emblem img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .sp-brand-text {
            transition: opacity 0.2s ease, width 0.2s ease;
        }

        .sp-brand-title {
            font-weight: 700;
            font-size: 0.96rem;
            color: #FFFFFF;
            line-height: 1.15;
        }

        .sp-brand-sub {
            font-size: 0.74rem;
            color: rgba(255, 255, 255, 0.78);
            margin-top: 0.1rem;
        }

        .sp-nav {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            flex: 1;
        }

        .sp-nav-item {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.62rem 0.8rem;
            border-radius: 10px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            font-size: 0.86rem;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            transition: background-color 0.15s ease, color 0.15s ease, padding 0.25s ease;
        }

        .sp-nav-item svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            opacity: 0.88;
        }

        .sp-nav-item span {
            transition: opacity 0.18s ease;
        }

        .sp-nav-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
        }

        .sp-nav-item.active {
            background-color: var(--sp-sidebar-active);
            color: #FFFFFF;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .sp-theme-picker {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.45rem;
            padding: 0.45rem 0.65rem;
            margin-top: 0.5rem;
            border-radius: 10px;
            background-color: rgba(0, 0, 0, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .sp-theme-label {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.82);
            white-space: nowrap;
        }

        .sp-theme-swatches {
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .sp-theme-dot {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 1.5px solid rgba(255, 255, 255, 0.55);
            padding: 0;
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .sp-theme-dot:hover {
            transform: scale(1.12);
        }

        .sp-theme-dot.is-active {
            border-color: #FFFFFF;
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.35);
            transform: scale(1.08);
        }

        .sp-shell.sidebar-collapsed .sp-sidebar {
            padding-left: 0.65rem;
            padding-right: 0.65rem;
        }

        .sp-shell.sidebar-collapsed .sp-brand {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
            gap: 0;
        }

        .sp-shell.sidebar-collapsed .sp-brand-text {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        .sp-shell.sidebar-collapsed .sp-nav-item {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
            gap: 0;
        }

        .sp-shell.sidebar-collapsed .sp-nav-item span {
            opacity: 0;
            width: 0;
            overflow: hidden;
        }

        .sp-shell.sidebar-collapsed .sp-theme-picker {
            display: none;
        }

        .sp-sidebar-footer {
            padding-top: 0.75rem;
            margin-top: 0.75rem;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
        }

        .sp-logout-btn {
            width: 100%;
            background: transparent;
            border: 0;
            text-align: left;
            cursor: pointer;
        }

        .sp-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .sp-topbar {
            height: 54px;
            background-color: rgba(255, 255, 255, 0.62);
            border-bottom: 1px solid var(--sp-hairline);
            padding: 0 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .sp-topbar-right {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .sp-icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            border: 1px solid rgba(24, 61, 43, 0.14);
            background-color: rgba(255, 255, 255, 0.78);
            color: var(--sp-text);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            position: relative;
            cursor: pointer;
        }

        .sp-icon-btn:hover {
            background-color: rgba(255, 255, 255, 0.96);
            color: var(--sp-text);
        }

        .sp-notif-dot {
            position: absolute;
            top: 6px;
            right: 7px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: #DC2626;
        }

        .sp-notif-menu {
            width: 310px;
            padding: 0;
            border-radius: 12px;
            border: 1px solid rgba(24, 61, 43, 0.12);
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            box-shadow: 0 12px 30px rgba(15, 42, 29, 0.12);
            overflow: hidden;
        }

        .sp-notif-head {
            padding: 0.65rem 0.9rem;
            border-bottom: 1px solid var(--sp-hairline);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .sp-notif-item {
            display: block;
            padding: 0.65rem 0.9rem;
            border-bottom: 1px solid rgba(24, 61, 43, 0.06);
            text-decoration: none;
            color: var(--sp-text);
            font-size: 0.78rem;
        }

        .sp-notif-item:hover {
            background-color: #F3F8F5;
            color: var(--sp-text);
        }

        .sp-notif-foot {
            display: block;
            text-align: center;
            padding: 0.55rem;
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--sp-sidebar-top);
            text-decoration: none;
            background-color: #F8FBF9;
        }

        .sp-user-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.22rem 0.55rem 0.22rem 0.24rem;
            border-radius: 999px;
            background-color: rgba(255, 255, 255, 0.78);
            border: 1px solid rgba(24, 61, 43, 0.14);
        }

        .sp-user-avatar {
            width: 27px;
            height: 27px;
            border-radius: 50%;
            background-color: #1E563D;
            color: #FFFFFF;
            font-size: 0.7rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .sp-user-name {
            font-size: 0.81rem;
            font-weight: 600;
            color: var(--sp-text);
        }

        .sp-content {
            padding: 1.5rem 1.75rem 2.25rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .sp-panel {
            background-color: var(--sp-panel-bg);
            border: 1px solid var(--sp-panel-border);
            box-shadow: 0 8px 28px rgba(15, 42, 29, 0.06);
            border-radius: 14px;
            padding: 1.75rem 2rem;
            flex: 1;
        }

        .sp-anim-scope.is-animating .sp-stagger {
            opacity: 0;
            transform: translateY(10px);
        }

        .sp-anim-scope.is-ready .sp-stagger {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 0.36s ease, transform 0.36s cubic-bezier(0.22, 1, 0.36, 1);
            transition-delay: var(--sp-delay, 0ms);
        }

        .sp-panel .table,
        .sp-panel .table th,
        .sp-panel .table td {
            background-color: transparent !important;
        }

        .sp-panel .table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.35) !important;
        }

        .sp-panel .form-control,
        .sp-panel .form-select {
            background-color: rgba(255, 255, 255, 0.72);
        }

        .sp-panel-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            padding-bottom: 1.25rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--sp-hairline);
        }

        .sp-panel-title {
            margin: 0;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--sp-text);
            letter-spacing: -0.02em;
        }

        .sp-panel-desc {
            margin: 0.25rem 0 0;
            font-size: 0.85rem;
            color: var(--sp-muted);
        }

        .sp-card {
            background-color: rgba(255, 255, 255, 0.52);
            border: 1px solid var(--sp-hairline);
            border-radius: 12px;
        }

        .btn-sp-primary,
        .btn-desa,
        .sp-panel form button[type="submit"]:not(.btn-action-icon):not(.btn-sp-danger):not(.sp-logout-btn) {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            font-size: 0.82rem;
            font-weight: 600;
            color: #1E563D !important;
            background-color: rgba(30, 86, 61, 0.06) !important;
            border: 1px solid rgba(30, 86, 61, 0.22) !important;
            padding: 0.52rem 1.15rem;
            border-radius: 9px;
            width: auto !important;
            min-width: 135px;
            box-shadow: none !important;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .btn-sp-primary:hover,
        .btn-desa:hover,
        .sp-panel form button[type="submit"]:not(.btn-action-icon):not(.btn-sp-danger):not(.sp-logout-btn):hover {
            background-color: #1E563D !important;
            border-color: #1E563D !important;
            color: #FFFFFF !important;
            box-shadow: 0 4px 12px rgba(30, 86, 61, 0.14) !important;
            transform: translateY(-1px);
        }

        .btn-sp-primary:active,
        .btn-desa:active,
        .sp-panel form button[type="submit"]:not(.btn-action-icon):not(.btn-sp-danger):not(.sp-logout-btn):active {
            transform: translateY(0) scale(0.975);
            box-shadow: 0 2px 4px rgba(30, 86, 61, 0.08) !important;
        }

        .btn-sp-secondary,
        .btn-sp-outline,
        .btn-outline-desa,
        .btn-kelola {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: #18251E !important;
            background-color: rgba(255, 255, 255, 0.74) !important;
            border: 1px solid rgba(24, 61, 43, 0.16) !important;
            padding: 0.44rem 0.92rem;
            border-radius: 9px;
            box-shadow: none;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .btn-sp-secondary:hover,
        .btn-sp-outline:hover,
        .btn-outline-desa:hover,
        .btn-kelola:hover {
            background-color: rgba(30, 86, 61, 0.08) !important;
            border-color: rgba(30, 86, 61, 0.28) !important;
            color: #143D2B !important;
            transform: translateY(-1px);
        }

        .btn-action-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 31px;
            height: 31px;
            border-radius: 50%;
            border: 1px solid transparent;
            background: transparent;
            text-decoration: none;
            cursor: pointer;
            padding: 0;
            transition: all 0.18s ease;
        }

        .btn-action-edit,
        .btn-action-view {
            color: #1E563D;
            background-color: rgba(30, 86, 61, 0.06);
            border-color: rgba(30, 86, 61, 0.12);
        }

        .btn-action-edit:hover,
        .btn-action-view:hover {
            background-color: #1E563D;
            color: #FFFFFF;
            border-color: #1E563D;
            box-shadow: 0 3px 8px rgba(30, 86, 61, 0.14);
        }

        .btn-action-delete,
        .btn-sp-danger {
            color: #DC2626 !important;
            background-color: rgba(220, 38, 38, 0.05) !important;
            border: 1px solid rgba(220, 38, 38, 0.14) !important;
            border-radius: 9px;
            transition: all 0.18s ease;
        }

        .btn-action-delete {
            width: 31px;
            height: 31px;
            border-radius: 50%;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-sp-danger {
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.36rem 0.78rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
        }

        .btn-action-delete:hover,
        .btn-sp-danger:hover {
            background-color: #DC2626 !important;
            border-color: #DC2626 !important;
            color: #FFFFFF !important;
            box-shadow: 0 3px 8px rgba(220, 38, 38, 0.14);
        }

        @media (prefers-reduced-motion: reduce) {
            .sp-anim-scope.is-animating .sp-stagger,
            .sp-anim-scope.is-ready .sp-stagger {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
        }

        @media (max-width: 991.98px) {
            body::after {
                left: 50%;
                top: 56%;
                font-size: 0.66rem;
                letter-spacing: 0.18em;
            }
            .sp-shell {
                flex-direction: column;
            }
            .sp-sidebar {
                width: 100%;
                padding: 0.9rem 1rem;
            }
            .sp-sidebar-scenery,
            .sp-sidebar-footer,
            .sp-theme-picker {
                display: none;
            }
            .sp-nav {
                flex-direction: row;
                flex-wrap: wrap;
                gap: 0.35rem;
            }
            .sp-topbar,
            .sp-content {
                padding-left: 1rem;
                padding-right: 1rem;
            }
            .sp-panel {
                padding: 1.25rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $pendingNotifReports = \App\Models\Report::whereNull('archived_at')
            ->where('status', 'menunggu')
            ->latest('reported_at')
            ->take(5)
            ->get(['id', 'ticket_code', 'title', 'reported_at']);
        $pendingNotifCount = \App\Models\Report::whereNull('archived_at')
            ->where('status', 'menunggu')
            ->count();
    @endphp

    <div class="sp-shell" id="spShell">
        <aside class="sp-sidebar" id="spSidebar" data-sidebar-theme="emerald">
            <div class="sp-brand">
                <span class="sp-brand-emblem">
                    <img src="{{ asset('images/desa/logo-demak.png') }}" alt="Logo Kabupaten Demak">
                </span>
                <div class="sp-brand-text">
                    <div class="sp-brand-title">SI-PANDU</div>
                    <div class="sp-brand-sub">Desa Mlekang</div>
                </div>
            </div>

            <nav class="sp-nav" aria-label="Navigasi Admin">
                <a href="{{ route('admin.dashboard') }}" class="sp-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Dashboard">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.reports.index') }}" class="sp-nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" title="Data Pengaduan">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="8" y1="13" x2="16" y2="13"></line>
                        <line x1="8" y1="17" x2="13" y2="17"></line>
                    </svg>
                    <span>Data Pengaduan</span>
                </a>

                <a href="{{ route('admin.documentations.index') }}" class="sp-nav-item {{ request()->routeIs('admin.documentations.*') ? 'active' : '' }}" title="Dokumentasi Penanganan">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <span>Dokumentasi Penanganan</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="sp-nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" title="Kategori Fasilitas">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="8" y1="6" x2="21" y2="6"></line>
                        <line x1="8" y1="12" x2="21" y2="12"></line>
                        <line x1="8" y1="18" x2="21" y2="18"></line>
                        <circle cx="4" cy="6" r="1.2"></circle>
                        <circle cx="4" cy="12" r="1.2"></circle>
                        <circle cx="4" cy="18" r="1.2"></circle>
                    </svg>
                    <span>Kategori Fasilitas</span>
                </a>

                <a href="{{ route('admin.hamlets.index') }}" class="sp-nav-item {{ request()->routeIs('admin.hamlets.*') ? 'active' : '' }}" title="Wilayah Dusun">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <span>Wilayah Dusun</span>
                </a>

                <a href="{{ route('admin.users.index') }}" class="sp-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" title="Akun Pengelola">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <span>Akun Pengelola</span>
                </a>
            </nav>

            <svg class="sp-sidebar-scenery" viewBox="0 0 240 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M0 82C55 68 115 74 240 60V120H0V82Z" fill="#9EC9B1"/>
                <path d="M35 76L62 56L89 76H35Z" fill="#B6DAC6"/>
                <rect x="42" y="76" width="40" height="22" fill="#9EC9B1"/>
                <circle cx="135" cy="68" r="14" fill="#A9D1BA"/>
                <rect x="133.5" y="80" width="3" height="14" fill="#82B398"/>
                <circle cx="182" cy="62" r="18" fill="#9EC9B1"/>
                <rect x="180" y="78" width="3.5" height="18" fill="#76A88C"/>
            </svg>

            <div class="sp-theme-picker" role="group" aria-label="Warna sidebar">
                <span class="sp-theme-label">Tema</span>
                <div class="sp-theme-swatches">
                    <button type="button" class="sp-theme-dot is-active" data-sidebar-theme="emerald" title="Hijau Desa" aria-label="Tema Hijau Desa" style="background-color: #1E563D;"></button>
                    <button type="button" class="sp-theme-dot" data-sidebar-theme="navy" title="Biru Navy" aria-label="Tema Biru Navy" style="background-color: #1E3A5F;"></button>
                    <button type="button" class="sp-theme-dot" data-sidebar-theme="slate" title="Slate Gelap" aria-label="Tema Slate Gelap" style="background-color: #334155;"></button>
                    <button type="button" class="sp-theme-dot" data-sidebar-theme="teal" title="Tosca Gelap" aria-label="Tema Tosca Gelap" style="background-color: #1A535C;"></button>
                </div>
            </div>

            <div class="sp-sidebar-footer">
                <form action="{{ route('logout') }}" method="POST" class="mb-0">
                    @csrf
                    <button type="submit" class="sp-nav-item sp-logout-btn" title="Keluar">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="sp-main">
            <header class="sp-topbar">
                <button type="button" class="sp-icon-btn" id="btnToggleSidebar" title="Buka / Tutup Sidebar" aria-label="Buka atau tutup sidebar">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                        <line x1="9" y1="3" x2="9" y2="21"></line>
                    </svg>
                </button>

                <div class="sp-topbar-right">
                    <div class="dropdown">
                        <button type="button" class="sp-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" title="Notifikasi Laporan Menunggu">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                            @if ($pendingNotifCount > 0)
                                <span class="sp-notif-dot"></span>
                            @endif
                        </button>

                        <div class="dropdown-menu dropdown-menu-end sp-notif-menu mt-2">
                            <div class="sp-notif-head">
                                <span>Laporan Menunggu</span>
                                <span class="badge rounded-pill" style="background-color: #FEF3C7; color: #92400E;">{{ $pendingNotifCount }}</span>
                            </div>

                            @forelse ($pendingNotifReports as $notifReport)
                                <a href="{{ route('admin.reports.show', $notifReport) }}" class="sp-notif-item">
                                    <div class="fw-semibold text-dark text-truncate">{{ $notifReport->title }}</div>
                                    <div class="text-muted" style="font-size: 0.71rem;">
                                        {{ $notifReport->ticket_code }} · {{ $notifReport->reported_at?->locale('id')->diffForHumans() ?? 'Baru masuk' }}
                                    </div>
                                </a>
                            @empty
                                <div class="px-3 py-3 text-center text-muted" style="font-size: 0.78rem;">
                                    Tidak ada laporan yang menunggu tindak lanjut.
                                </div>
                            @endforelse

                            <a href="{{ route('admin.reports.index', ['status' => 'menunggu']) }}" class="sp-notif-foot">
                                Lihat Semua Pengaduan &rarr;
                            </a>
                        </div>
                    </div>

                    <div class="sp-user-chip">
                        <span class="sp-user-avatar">
                            {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                        </span>
                        <span class="sp-user-name">{{ auth()->user()->name ?? 'Administrator Desa' }}</span>
                    </div>
                </div>
            </header>

            <main class="sp-content">
                @if (session('success'))
                    <div class="alert alert-success border-0 py-2.5 px-3 mb-3 sp-card" style="color: #16492F;">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger border-0 py-2.5 px-3 mb-3 sp-card" style="color: #8F1D1D;">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="sp-panel sp-seq sp-anim-scope">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @stack('modals')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const shell = document.getElementById('spShell');
            const sidebar = document.getElementById('spSidebar');
            const toggleBtn = document.getElementById('btnToggleSidebar');

            if (shell && toggleBtn) {
                const STORAGE_KEY = 'sp_sidebar_collapsed';
                if (localStorage.getItem(STORAGE_KEY) === '1') {
                    shell.classList.add('sidebar-collapsed');
                }
                toggleBtn.addEventListener('click', function () {
                    const isCollapsed = shell.classList.toggle('sidebar-collapsed');
                    localStorage.setItem(STORAGE_KEY, isCollapsed ? '1' : '0');
                });
            }

            if (sidebar) {
                const THEME_KEY = 'sp_sidebar_theme';
                const allowedThemes = ['emerald', 'navy', 'slate', 'teal'];
                const dots = sidebar.querySelectorAll('.sp-theme-dot');

                function applySidebarTheme(theme) {
                    const safeTheme = allowedThemes.includes(theme) ? theme : 'emerald';
                    sidebar.setAttribute('data-sidebar-theme', safeTheme);
                    dots.forEach(function (dot) {
                        dot.classList.toggle('is-active', dot.dataset.sidebarTheme === safeTheme);
                    });
                }

                applySidebarTheme(localStorage.getItem(THEME_KEY) || 'emerald');

                dots.forEach(function (dot) {
                    dot.addEventListener('click', function () {
                        const selected = dot.dataset.sidebarTheme || 'emerald';
                        localStorage.setItem(THEME_KEY, selected);
                        applySidebarTheme(selected);
                    });
                });
            }

            const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            window.spRevealStagger = function (scope, selector, stepMs, maxDelayMs) {
                if (!scope || prefersReduced) return;
                const targets = Array.from(scope.querySelectorAll(selector));
                if (!targets.length) return;

                scope.classList.remove('is-ready');
                scope.classList.add('is-animating');

                targets.forEach(function (el, idx) {
                    el.classList.add('sp-stagger');
                    const delay = Math.min(idx * (stepMs || 55), maxDelayMs || 420);
                    el.style.setProperty('--sp-delay', delay + 'ms');
                });

                requestAnimationFrame(function () {
                    requestAnimationFrame(function () {
                        scope.classList.add('is-ready');
                    });
                });
            };

            const panel = document.querySelector('.sp-panel.sp-anim-scope');
            if (panel && !prefersReduced) {
                const isDashboard = !!panel.querySelector('.kpi-strip');
                const selector = isDashboard
                    ? '.dash-head, .kpi-item, .clean-block, .dash-bottom-bar'
                    : '.sp-panel-header, .sp-card, .dusun-card, table tbody tr, form > .mb-3, form > .field-group';
                window.spRevealStagger(panel, selector, isDashboard ? 70 : 45, isDashboard ? 560 : 360);
            }

            document.addEventListener('hidden.bs.modal', function () {
                if (!document.querySelector('.modal.show')) {
                    document.querySelectorAll('.modal-backdrop').forEach(function (el) {
                        el.remove();
                    });
                    document.body.classList.remove('modal-open');
                    document.body.style.removeProperty('overflow');
                    document.body.style.removeProperty('padding-right');
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>