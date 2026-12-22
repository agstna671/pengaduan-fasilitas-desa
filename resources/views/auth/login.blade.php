<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f3f2e9">
    <title>Login Pengelola — SI-PANDU Desa Mlekang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --green: #24543d;
            --green-dark: #153b2a;
            --green-soft: #e2ebe1;
            --header-ink: #1f2924;
            --header-muted: #55615a;
            --header-line: rgba(31, 41, 36, 0.22);
            --cream: #f5f3e9;
            --ink: #202d25;
            --muted: #778178;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--ink);
            background: var(--cream);
            overflow-x: hidden;
        }

        /* BACKGROUND */

        .page-background {
            position: fixed;
            inset: 0;
            z-index: -2;
            background:
                linear-gradient(
                    115deg,
                    rgba(245, 243, 233, .88),
                    rgba(231, 237, 224, .76)
                ),
                url('{{ asset('images/desa/desa-mlekang-bg.jpg') }}')
                center / cover no-repeat;
            transform: scale(1.04);
        }

        .page-background::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(
                circle at 50% 45%,
                transparent 5%,
                rgba(245, 243, 233, .22) 100%
            );
        }

        /* PAGE */

        .page-wrapper {
            width: min(1180px, calc(100% - 72px));
            min-height: 100vh;
            margin: auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 35px 0;
        }

        /* HEADER */

        .top-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
            animation: slideDown .8s ease both;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand-symbol {
            width: 49px;
            height: 49px;
            display: grid;
            place-items: center;
            color: #ffffff;
            background: var(--header-ink);
            border: 1px solid var(--header-ink);
            border-radius: 14px;
        }

        .brand-symbol svg {
            width: 26px;
            height: 26px;
        }

        .brand-divider {
            width: 1px;
            height: 38px;
            background: var(--header-line);
        }

        .brand-name {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.5px;
            color: var(--header-ink);
            margin-bottom: 2px;
        }

        .brand-caption {
            font-size: 11.5px;
            font-weight: 500;
            color: var(--header-muted);
        }

        .header-note {
            max-width: 230px;
            text-align: right;
            color: var(--header-ink);
            font-size: 13px;
            line-height: 1.65;
            font-style: normal;
            font-weight: 600;
        }

        .header-note span {
            display: block;
            width: 64px;
            height: 1.5px;
            background: var(--header-line);
            margin: 8px 0 0 auto;
        }

        /* MAIN LOGIN */

        .login-layout {
            display: grid;
            grid-template-columns: .92fr 1.08fr;
            min-height: 520px;
            background: rgba(255,255,255,.94);
            border: 1px solid rgba(255,255,255,.9);
            border-radius: 25px;
            overflow: hidden;
            box-shadow:
                0 30px 75px rgba(35,62,43,.15),
                0 5px 15px rgba(35,62,43,.06);
            animation: reveal .9s cubic-bezier(.2,.7,.2,1) both;
        }

        /* LEFT PANEL */

        .login-visual {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 47px 43px 32px;
            overflow: hidden;
            color: white;
            background:
                radial-gradient(
                    circle at 100% 5%,
                    rgba(142,178,135,.24),
                    transparent 34%
                ),
                linear-gradient(145deg, #315e46, #173b2b 85%);
        }

        .login-visual::before {
            content: "";
            position: absolute;
            width: 310px;
            height: 310px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 50%;
            top: -165px;
            right: -125px;
        }

        .login-visual::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 50%;
            bottom: -135px;
            left: -120px;
        }

        .visual-content,
        .visual-footer,
        .visual-art {
            position: relative;
            z-index: 1;
        }

        .visual-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 15px;
            border-radius: 30px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.13);
            font-size: 10px;
            letter-spacing: 1.1px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 27px;
        }

        .visual-label svg {
            width: 16px;
            height: 16px;
        }

        .visual-content h1 {
            max-width: 390px;
            font-size: clamp(28px, 3vw, 35px);
            line-height: 1.22;
            font-weight: 800;
            letter-spacing: -1.1px;
            margin-bottom: 18px;
        }

        .visual-content p {
            max-width: 365px;
            color: rgba(255,255,255,.78);
            font-size: 12.5px;
            line-height: 1.85;
            margin: 0;
        }

        /* ILLUSTRATION */

        .visual-art {
            height: 135px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 15px;
        }

        .art-circle {
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(184,205,153,.10);
        }

        .art-board {
            position: relative;
            width: 220px;
            padding: 17px 19px;
            background: rgba(240,245,232,.96);
            border: 1px solid rgba(255,255,255,.65);
            border-radius: 13px;
            box-shadow: 0 18px 35px rgba(0,0,0,.19);
            transform: rotate(-5deg);
        }

        .art-board-top {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 14px;
        }

        .art-board-icon {
            width: 27px;
            height: 27px;
            display: grid;
            place-items: center;
            color: white;
            background: var(--green);
            border-radius: 8px;
            font-size: 13px;
            font-weight: 800;
        }

        .art-board-title {
            color: var(--green);
            font-size: 10px;
            font-weight: 800;
        }

        .art-line {
            height: 6px;
            width: 100%;
            background: #dce5d9;
            border-radius: 20px;
            margin: 8px 0;
        }

        .art-line.short {
            width: 65%;
        }

        .art-check {
            position: absolute;
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            right: -16px;
            bottom: 15px;
            background: #86a96e;
            border: 4px solid #f3f5eb;
            border-radius: 50%;
            color: white;
            font-size: 21px;
            font-weight: 800;
            transform: rotate(5deg);
            box-shadow: 0 5px 15px rgba(0,0,0,.15);
        }

        .visual-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 19px;
            border-top: 1px solid rgba(255,255,255,.16);
            color: rgba(255,255,255,.7);
            font-size: 10px;
        }

        .visual-footer span:last-child {
            color: #c6d7b9;
            letter-spacing: 1px;
            font-size: 9px;
        }

        /* RIGHT PANEL */

        .login-form-panel {
            padding: 48px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background:
                radial-gradient(
                    circle at 100% 0%,
                    rgba(226,235,225,.35),
                    transparent 32%
                ),
                #fff;
        }

        .form-heading {
            display: flex;
            align-items: center;
            gap: 17px;
            margin-bottom: 35px;
        }

        .heading-icon {
            flex-shrink: 0;
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            background: var(--green-soft);
            color: var(--green);
            border-radius: 19px;
        }

        .heading-icon svg {
            width: 27px;
            height: 27px;
        }

        .form-heading h2 {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.8px;
            margin-bottom: 5px;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
            margin: 0;
        }

        .field-group {
            margin-bottom: 23px;
        }

        .field-group label {
            display: block;
            color: #37453c;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .field-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: #7a9581;
            pointer-events: none;
        }

        .input-wrap input {
            width: 100%;
            height: 49px;
            padding: 0 46px;
            border: 1px solid #e0e6df;
            border-radius: 11px;
            background: #f7f9f6;
            outline: none;
            color: #26382d;
            font-family: inherit;
            font-size: 12px;
            transition: .25s ease;
        }

        .input-wrap input:hover {
            border-color: #b8cbb9;
            background: #fff;
        }

        .input-wrap input:focus {
            border-color: #5b886a;
            background: white;
            box-shadow: 0 0 0 4px rgba(36,84,61,.09);
        }

        .password-toggle {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: none;
            color: #849187;
            padding: 5px;
            cursor: pointer;
        }

        .password-toggle svg {
            width: 17px;
            height: 17px;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 2px 0 27px;
        }

        .remember-row input {
            width: 16px;
            height: 16px;
            accent-color: var(--green);
            cursor: pointer;
        }

        .remember-row label {
            color: #7a857c;
            font-size: 11px;
            cursor: pointer;
        }

        /* BUTTON */

        .btn-login {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            height: 49px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(110deg, #285b40, #1d4932);
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 7px 16px rgba(36,84,61,.15);
            transition: .25s ease;
        }

        .btn-login svg {
            width: 18px;
            height: 18px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            background: linear-gradient(110deg, #1e4932, #153b29);
            box-shadow: 0 10px 22px rgba(36,84,61,.23);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .back-link {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 23px;
            color: #63786a;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s ease;
        }

        .back-link:hover {
            color: var(--green);
            gap: 12px;
        }

        .back-link svg {
            width: 15px;
            height: 15px;
        }

        .form-error {
            padding: 12px 15px;
            border: 1px solid #f0cccc;
            border-radius: 10px;
            background: #fff4f2;
            color: #a33e3e;
            font-size: 11px;
            margin-bottom: 20px;
        }

        .form-error ul {
            padding-left: 18px;
            margin: 0;
        }

        /* ANIMATION */

        @keyframes reveal {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */

        @media (max-width: 767px) {
            .page-wrapper {
                width: calc(100% - 30px);
                padding: 25px 0;
            }

            .top-header {
                margin-bottom: 24px;
            }

            .header-note {
                display: none;
            }

            .brand-name {
                font-size: 18px;
            }

            .brand-caption {
                font-size: 10px;
            }

            .login-layout {
                grid-template-columns: 1fr;
                border-radius: 19px;
            }

            .login-visual {
                padding: 28px 27px 22px;
            }

            .visual-content h1 {
                font-size: 25px;
                max-width: 360px;
            }

            .visual-content p {
                font-size: 11px;
            }

            .visual-label {
                margin-bottom: 18px;
            }

            .visual-art {
                height: 115px;
                margin-top: 10px;
            }

            .art-board {
                transform: scale(.86) rotate(-5deg);
            }

            .visual-footer {
                padding-top: 14px;
            }

            .login-form-panel {
                padding: 35px 27px;
            }

            .form-heading {
                margin-bottom: 28px;
            }

            .form-heading h2 {
                font-size: 22px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

    <div class="page-background" aria-hidden="true"></div>

    <main class="page-wrapper">

        <!-- HEADER -->
        <header class="top-header">

            <div class="brand">

                <div class="brand-symbol" aria-hidden="true">
                    <svg viewBox="0 0 28 28" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4.5 13.5 14 5.5l9.5 8"/>
                        <path d="M7.5 12v8.5c0 .8.7 1.5 1.5 1.5h10c.8 0 1.5-.7 1.5-1.5V12"/>
                        <circle cx="14" cy="15.8" r="3.6"/>
                        <path d="m12.4 15.9 1.1 1.1 2.2-2.3"/>
                    </svg>
                </div>

                <div class="brand-divider"></div>

                <div>
                    <div class="brand-name">SI-PANDU</div>
                    <div class="brand-caption">
                        Sistem Informasi Pengaduan Desa Mlekang
                    </div>
                </div>

            </div>

            <div class="header-note">
                Bersama Membangun Desa<br>
                yang Lebih Baik
                <span></span>
            </div>

        </header>

        <!-- LOGIN CONTENT -->
        <section class="login-layout">

            <!-- LEFT -->
            <div class="login-visual">

                <div class="visual-content">

                    <div class="visual-label">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 10v4h4l7 4V6l-7 4H4z"/>
                            <path d="M8 14l2 5"/>
                        </svg>
                        PANEL PENGELOLA
                    </div>

                    <h1>
                        Pengaduan &amp; Tindak Lanjut Fasilitas Desa
                    </h1>

                    <p>
                        Akses khusus pengelola Desa Mlekang untuk meninjau
                        laporan warga, mencatat tindak lanjut, dan mengelola
                        kategori, wilayah, serta akun pengelola.
                    </p>

                </div>

                <!-- CUSTOM ILLUSTRATION -->
                <div class="visual-art">

                    <div class="art-circle"></div>

                    <div class="art-board">

                        <div class="art-board-top">
                            <div class="art-board-icon">S</div>
                            <div class="art-board-title">
                                DATA PENGADUAN
                            </div>
                        </div>

                        <div class="art-line"></div>
                        <div class="art-line short"></div>
                        <div class="art-line"></div>
                        <div class="art-line short"></div>

                        <div class="art-check">✓</div>

                    </div>

                </div>

                <div class="visual-footer">
                    <span>Fasilitas Umum Desa Mlekang</span>
                    <span>SI-PANDU • 01</span>
                </div>

            </div>

            <!-- RIGHT -->
            <div class="login-form-panel">

                <div class="form-heading">

                    <div class="heading-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.7"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="8" r="4"/>
                            <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                            <path d="M16 4.5a4 4 0 0 1 0 7.5"/>
                            <path d="M19 14a6 6 0 0 1 3 5v2"/>
                        </svg>
                    </div>

                    <div>
                        <h2>Masuk ke Akun</h2>
                        <p>
                            Gunakan email dan kata sandi pengelola
                            yang terdaftar.
                        </p>
                    </div>

                </div>

                @if ($errors->any())
                    <div class="form-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.attempt') }}" method="POST">
                    @csrf

                    <!-- EMAIL -->
                    <div class="field-group">

                        <label for="email">Email Pengelola</label>

                        <div class="input-wrap">

                            <svg class="field-icon"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="m3 7 9 6 9-6"/>
                            </svg>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                autocomplete="username"
                                required
                                autofocus
                            >

                        </div>
                    </div>

                    <!-- PASSWORD -->
                    <div class="field-group">

                        <label for="password">Kata Sandi</label>

                        <div class="input-wrap">

                            <svg class="field-icon"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 1 1 8 0v3"/>
                                <path d="M12 14v3"/>
                            </svg>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                id="togglePassword"
                                aria-label="Tampilkan kata sandi"
                            >
                                <svg id="eyeIcon" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>

                        </div>
                    </div>

                    <!-- REMEMBER -->
                    <div class="remember-row">
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                        >
                        <label for="remember">
                            Ingat sesi saya
                        </label>
                    </div>

                    <!-- BUTTON -->
                    <button type="submit" class="btn-login">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 17l5-5-5-5"/>
                            <path d="M15 12H3"/>
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                        </svg>

                        Masuk ke Panel Pengelola

                    </button>

                    <a href="{{ route('home') }}" class="back-link">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6"/>
                            <path d="M9 12h12"/>
                        </svg>

                        Kembali ke Halaman Publik

                    </a>

                </form>

            </div>

        </section>

    </main>

    <script>
        const password = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function () {

            const isPassword = password.type === 'password';

            password.type = isPassword ? 'text' : 'password';

            this.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
            );

            document.getElementById('eyeIcon').innerHTML = isPassword
                ? '<path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10 10 0 0 1 12 5c6.5 0 10 7 10 7a16 16 0 0 1-3.1 3.9"/><path d="M6.2 6.2C3.5 8.1 2 12 2 12s3.5 7 10 7a10 10 0 0 0 4-.8"/>'
                : '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>';
        });
    </script>

</body>
</html>