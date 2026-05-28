<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon - Logo LEN di samping title tab browser -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo_pt_len.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_pt_len.png') }}">

    <title>LEN-EXIT - Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700;800&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { 
            box-sizing: border-box; 
            margin: 0; 
            padding: 0; 
        }

        :root {
            --len-red: #E31E24;
            --len-red-dark: #B71C20;
            --len-red-light: #FF4A50;
            --len-navy: #1A2B6D;
            --len-navy-dark: #0F1A42;
            --len-navy-light: #263A8C;
            --len-white: #FFFFFF;
            --len-gray-50: #F8F9FA;
            --len-gray-100: #F1F3F5;
            --len-gray-200: #E9ECEF;
            --len-gray-400: #ADB5BD;
            --len-gray-600: #6C757D;
            --len-gray-800: #343A40;
        }

        html, body {
            height: 100%;
            font-family: 'Barlow', sans-serif;
            background: var(--len-white);
            overflow-x: hidden;
            overflow-y: auto;
        }

        /* Main container - selalu full viewport */
        .auth-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* LEFT PANEL - BRANDING (Desktop) */
        .brand-panel {
            flex: 1;
            background: var(--len-navy-dark);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }

        .brand-panel::before {
            content: '';
            position: absolute;
            top: -80px;
            left: -80px;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            background: var(--len-red);
            opacity: 0.08;
        }

        .brand-panel::after {
            content: '';
            position: absolute;
            bottom: -100px;
            right: -60px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: var(--len-navy-light);
            opacity: 0.4;
        }

        .brand-panel .deco-strip {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--len-red);
        }

        .brand-panel .deco-bar {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(to bottom, var(--len-red), var(--len-red-dark));
        }

        .brand-content {
            position: relative;
            z-index: 1;
            text-align: center;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            animation: fadeUp 0.7s ease both;
        }

        .brand-logo {
            width: min(70%, 180px);
            max-width: 180px;
            margin-bottom: 2rem;
            filter: brightness(0) invert(1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            border-radius: 12px;
            display: block;
            object-fit: contain;
        }

        .brand-name {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(1.4rem, 5vw, 2rem);
            font-weight: 800;
            color: var(--len-white);
            letter-spacing: 0.04em;
            text-transform: uppercase;
            line-height: 1.2;
            margin-bottom: 0.5rem;
        }

        .brand-name span {
            color: var(--len-red);
        }

        .brand-tagline {
            font-size: clamp(0.65rem, 3vw, 0.8rem);
            font-weight: 600;
            color: var(--len-red);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 0.75rem;
        }

        .brand-divider {
            width: 48px;
            height: 3px;
            background: var(--len-red);
            border-radius: 2px;
            margin: 0 auto 1.5rem;
        }

        .brand-desc {
            font-size: clamp(0.75rem, 3vw, 0.85rem);
            color: rgba(255, 255, 255, 0.55);
            line-height: 1.6;
            max-width: 280px;
            margin: 0 auto;
            padding: 0 0.5rem;
        }

        /* RIGHT PANEL - FORM */
        .form-panel {
            flex: 1;
            background: var(--len-white);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            min-height: 100vh;
        }

        .form-panel .top-bar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--len-gray-100);
        }

        .form-panel .top-bar::after {
            content: '';
            display: block;
            height: 100%;
            width: 40%;
            background: var(--len-red);
        }

        .form-box {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            animation: fadeUp 0.7s 0.15s ease both;
        }

        .alert-status {
            background: #EAF5EA;
            color: #2E7D32;
            border: 1px solid #A5D6A7;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
        }

        .form-heading {
            margin-bottom: 1.75rem;
            text-align: center;
        }

        .form-heading h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(1.3rem, 5vw, 1.75rem);
            font-weight: 800;
            color: var(--len-navy-dark);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            line-height: 1.2;
            margin-bottom: 0.35rem;
        }

        .form-heading h1 span {
            color: var(--len-red);
        }

        .form-heading p {
            font-size: clamp(0.75rem, 3.5vw, 0.875rem);
            color: var(--len-gray-600);
        }

        .field-group {
            margin-bottom: 1.25rem;
        }

        .field-label {
            display: block;
            font-size: clamp(0.7rem, 3vw, 0.8rem);
            font-weight: 600;
            color: var(--len-navy-dark);
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 0.45rem;
        }

        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            color: var(--len-gray-400);
            pointer-events: none;
            flex-shrink: 0;
            width: 18px;
            height: 18px;
        }

        .field-input {
            width: 100%;
            height: clamp(44px, 6vh, 48px);
            padding: 0 40px 0 44px;
            font-family: 'Barlow', sans-serif;
            font-size: clamp(0.85rem, 3.5vw, 0.95rem);
            color: var(--len-gray-800);
            background: var(--len-gray-50);
            border: 1.5px solid var(--len-gray-200);
            border-radius: 8px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
            -webkit-appearance: none;
            appearance: none;
        }

        .field-input:focus {
            border-color: var(--len-red);
            background: var(--len-white);
            box-shadow: 0 0 0 3px rgba(227, 30, 36, 0.10);
        }

        .field-input.is-error {
            border-color: var(--len-red);
            background: #FFF5F5;
        }

        .eye-btn {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            color: var(--len-gray-400);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            transition: color 0.18s;
        }

        .eye-btn:hover { color: var(--len-navy); }
        .eye-btn:focus-visible { outline: 2px solid var(--len-red); outline-offset: 2px; }

        .field-error {
            margin-top: 0.4rem;
            font-size: clamp(0.7rem, 3vw, 0.8rem);
            color: var(--len-red-dark);
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
        }

        .row-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.75rem;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: clamp(0.75rem, 3vw, 0.875rem);
            color: var(--len-gray-600);
            user-select: none;
        }

        .remember-check {
            width: 18px;
            height: 18px;
            border: 1.5px solid var(--len-gray-200);
            border-radius: 4px;
            background: var(--len-gray-50);
            cursor: pointer;
            flex-shrink: 0;
            accent-color: var(--len-red);
            transition: border-color 0.18s;
        }

        .remember-check:focus-visible { outline: 2px solid var(--len-red); outline-offset: 2px; }

        .forgot-link {
            font-size: clamp(0.75rem, 3vw, 0.875rem);
            font-weight: 600;
            color: var(--len-red);
            text-decoration: none;
            transition: color 0.18s;
        }

        .forgot-link:hover { color: var(--len-red-dark); text-decoration: underline; }

        .btn-login {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: clamp(46px, 6.5vh, 50px);
            background: var(--len-red);
            color: var(--len-white);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(0.9rem, 4vw, 1rem);
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s, transform 0.12s, box-shadow 0.2s;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.12);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s;
        }

        .btn-login:hover { background: var(--len-red-dark); box-shadow: 0 4px 16px rgba(227, 30, 36, 0.35); }
        .btn-login:hover::before { transform: scaleX(1); }
        .btn-login:active { transform: scale(0.98); }
        .btn-login:focus-visible { outline: 2px solid var(--len-red); outline-offset: 3px; }

        .form-footer {
            margin-top: 1.75rem;
            text-align: center;
            font-size: clamp(0.65rem, 2.5vw, 0.78rem);
            color: var(--len-gray-400);
            letter-spacing: 0.02em;
            line-height: 1.5;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* RESPONSIVE: Mobile (< 768px) - menjadi stacked & center sempurna */
        @media (max-width: 768px) {
            .auth-wrapper {
                flex-direction: column;
            }
            
            .brand-panel {
                min-height: auto;
                padding: 2rem 1.5rem;
            }
            
            .brand-content {
                max-width: 100%;
            }
            
            .brand-logo {
                width: min(40%, 100px);
                margin-bottom: 1rem;
            }
            
            .brand-name {
                font-size: 1.3rem;
            }
            
            .brand-tagline {
                font-size: 0.65rem;
            }
            
            .brand-desc {
                font-size: 0.7rem;
                max-width: 260px;
            }
            
            .brand-divider {
                margin: 1rem auto;
            }
            
            .form-panel {
                min-height: auto;
                padding: 2rem 1.25rem;
            }
            
            .form-box {
                max-width: 100%;
            }
        }

        /* Tablet (769px - 1024px) - tetap split dengan proporsi lebih baik */
        @media (min-width: 769px) and (max-width: 1024px) {
            .brand-panel {
                padding: 2rem 1.5rem;
            }
            
            .brand-logo {
                width: min(50%, 140px);
            }
            
            .brand-name {
                font-size: 1.5rem;
            }
            
            .form-panel {
                padding: 2rem 1.5rem;
            }
        }

        /* Layar kecil ekstrem (280px - 380px) */
        @media (max-width: 480px) {
            .brand-panel {
                padding: 1.5rem 1rem;
            }
            
            .brand-logo {
                width: min(35%, 80px);
            }
            
            .brand-name {
                font-size: 1.1rem;
            }
            
            .brand-desc {
                font-size: 0.65rem;
            }
            
            .form-panel {
                padding: 1.5rem 1rem;
            }
            
            .form-heading {
                margin-bottom: 1.25rem;
            }
            
            .form-heading h1 {
                font-size: 1.2rem;
            }
        }

        @media (max-width: 380px) {
            .field-input {
                padding: 0 35px 0 40px;
            }
            
            .input-icon {
                left: 10px;
                width: 16px;
                height: 16px;
            }
            
            .btn-login {
                height: 44px;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 280px) {
            .brand-name {
                font-size: 1rem;
            }
            
            .brand-desc {
                font-size: 0.6rem;
            }
            
            .form-heading h1 {
                font-size: 1rem;
            }
            
            .field-input {
                font-size: 0.75rem;
                height: 40px;
            }
            
            .remember-label, .forgot-link {
                font-size: 0.65rem;
            }
        }

        /* Layar besar (> 1400px) - proporsi lebih lapang */
        @media (min-width: 1400px) {
            .brand-content {
                max-width: 500px;
            }
            
            .brand-logo {
                max-width: 200px;
            }
            
            .brand-name {
                font-size: 2rem;
            }
            
            .form-box {
                max-width: 450px;
            }
        }
    </style>
</head>
<body>

<div class="auth-wrapper">
    <div class="brand-panel" aria-hidden="true">
        <div class="deco-strip"></div>
        <div class="deco-bar"></div>
        <div class="brand-content">
            <img src="{{ asset('images/logo.png') }}"
                 alt="PT LEN Industri"
                 class="brand-logo">
            <div class="brand-name">PT <span>LEN</span> Industri</div>
            <div class="brand-tagline">The Top 50 Global Defence Company</div>
            <div class="brand-divider"></div>
            <p class="brand-desc">
                LEN-EXIT – Portal manajemen izin keluar sementara peserta magang PT Len Industri (Persero). Akses terbatas untuk pengguna yang berwenang.
            </p>
        </div>
    </div>

    <main class="form-panel" role="main">
        <div class="top-bar" aria-hidden="true"></div>
        <div class="form-box">
            @if (session('status'))
                <div class="alert-status" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <div class="form-heading">
                <h1>Masuk ke <span>Sistem</span></h1>
                <p>LEN-EXIT | Portal Izin Keluar Magang</p>
            </div>

            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                <div class="field-group">
                    <label class="field-label" for="email">Email</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="m2 7 10 6.5L22 7"/>
                        </svg>
                        <input id="email"
                               class="field-input {{ $errors->has('email') ? 'is-error' : '' }}"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@lenind.co.id"
                               required
                               autofocus
                               autocomplete="username"
                               aria-describedby="{{ $errors->has('email') ? 'email-error' : '' }}">
                    </div>
                    @error('email')
                        <p class="field-error" id="email-error" role="alert">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="password">Password</label>
                    <div class="input-wrap">
                        <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <rect x="3" y="11" width="18" height="11" rx="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <input id="password"
                               class="field-input {{ $errors->has('password') ? 'is-error' : '' }}"
                               type="password"
                               name="password"
                               placeholder="••••••••"
                               required
                               autocomplete="current-password"
                               aria-describedby="{{ $errors->has('password') ? 'password-error' : '' }}">
                        <button type="button"
                                class="eye-btn"
                                id="eyeBtn"
                                aria-label="Tampilkan password"
                                onclick="togglePassword()">
                            <svg id="iconEyeOpen" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M1 12S5 4 12 4s11 8 11 8-4 8-11 8S1 12 1 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg id="iconEyeClosed" width="20" height="20" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true" style="display:none;">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="field-error" id="password-error" role="alert">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="row-meta">
                    <label class="remember-label">
                        <input type="checkbox"
                               class="remember-check"
                               id="remember_me"
                               name="remember">
                        Ingat saya
                    </label>

                    @if (Route::has('password.request'))
                        <a class="forgot-link" href="{{ route('password.request') }}">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-login">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                         aria-hidden="true">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                        <polyline points="10 17 15 12 10 7"/>
                        <line x1="15" y1="12" x2="3" y2="12"/>
                    </svg>
                    Masuk
                </button>
            </form>

            <p class="form-footer">
                &copy; {{ date('Y') }} PT LEN Industri (Persero) - LEN-EXIT<br>
                Sistem Informasi Izin Keluar Sementara Peserta Magang
            </p>
        </div>
    </main>
</div>

<script>
    function togglePassword() {
        var input  = document.getElementById('password');
        var open   = document.getElementById('iconEyeOpen');
        var closed = document.getElementById('iconEyeClosed');

        if (input.type === 'password') {
            input.type = 'text';
            open.style.display   = 'none';
            closed.style.display = '';
        } else {
            input.type = 'password';
            open.style.display   = '';
            closed.style.display = 'none';
        }
    }
</script>

</body>
</html>