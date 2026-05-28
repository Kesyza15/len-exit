<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>LEN-EXIT - {{ $title ?? 'Dashboard' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_pt_len.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_pt_len.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700;800&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --red:        #C8282E;
            --red-soft:   #E8484E;
            --red-pale:   #FDF0F0;
            --red-border: #F2C4C5;
            --navy:       #1A2B6D;
            --navy-mid:   #2D3E8A;
            --navy-pale:  #EEF1FA;
            --navy-border:#C4CCE8;
            --white:      #FFFFFF;
            --bg:         #F5F6FA;
            --bg-card:    #FFFFFF;
            --border:     #E4E7EF;
            --border-mid: #CDD1DD;
            --text-dark:  #1C2333;
            --text-mid:   #4A5068;
            --text-soft:  #8A91A8;
            --nav-h:      62px;
        }

        html, body {
            height: 100%;
            font-family: 'Barlow', sans-serif;
            background: var(--bg);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .app-nav {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: var(--nav-h);
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            z-index: 100;
        }

        .nav-red-line {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--red);
        }

        .nav-inner {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .nav-logo {
            height: 32px;
            width: auto;
            object-fit: contain;
        }

        .nav-divider {
            width: 1px;
            height: 24px;
            background: var(--border);
        }

        .nav-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .nav-brand-name {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1rem;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .nav-brand-name em { color: var(--red); font-style: normal; }

        .nav-brand-sub {
            font-size: 0.6rem;
            font-weight: 600;
            color: var(--text-soft);
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .nav-sep { flex: 1; }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .nav-user-info {
            text-align: right;
            line-height: 1.2;
        }

        .nav-user-name {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--text-dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 160px;
            display: block;
        }

        .nav-user-role {
            font-size: 0.62rem;
            font-weight: 700;
            color: var(--red);
            letter-spacing: 0.07em;
            text-transform: uppercase;
        }

        .nav-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--navy-pale);
            border: 2px solid var(--navy-border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 0.85rem;
            font-weight: 800;
            color: var(--navy);
            flex-shrink: 0;
        }

        .nav-logout {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 6px 13px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 7px;
            color: var(--text-mid);
            font-family: 'Barlow', sans-serif;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.18s;
            white-space: nowrap;
        }

        .nav-logout:hover {
            background: var(--red-pale);
            border-color: var(--red-border);
            color: var(--red);
        }

        .page-wrapper {
            flex: 1 0 auto;
            margin-top: var(--nav-h);
            width: 100%;
        }

        .page-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
            width: 100%;
        }

        .page-header {
            margin-bottom: 1.75rem;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-breadcrumb {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.73rem;
            color: var(--text-soft);
            margin-bottom: 0.35rem;
            flex-wrap: wrap;
        }

        .page-breadcrumb a { color: var(--text-soft); text-decoration: none; transition: color 0.15s; }
        .page-breadcrumb a:hover { color: var(--red); }
        .page-breadcrumb .bc-sep { color: var(--border-mid); }
        .page-breadcrumb .bc-cur { color: var(--text-mid); font-weight: 600; }

        .page-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(1.35rem, 4vw, 1.7rem);
            font-weight: 800;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            line-height: 1.1;
        }

        .page-title em { color: var(--red); font-style: normal; }

        .form-container {
            max-width: 720px;
            width: 100%;
            margin: 0 auto;
        }

        .card {
            background: var(--bg-card);
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        .card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 0.9rem;
            font-weight: 800;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .card-title-bar {
            width: 3px;
            height: 16px;
            background: var(--red);
            border-radius: 2px;
            flex-shrink: 0;
        }

        .greeting-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--red);
        }

        .greeting-avatar {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: var(--navy-pale);
            border: 2px solid var(--navy-border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--navy);
            flex-shrink: 0;
        }

        .greeting-text { flex: 1; min-width: 0; }

        .greeting-hello {
            font-size: 0.72rem;
            font-weight: 600;
            color: var(--text-soft);
            letter-spacing: 0.07em;
            text-transform: uppercase;
            margin-bottom: 0.2rem;
        }

        .greeting-name {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(1.05rem, 4vw, 1.3rem);
            font-weight: 800;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.03em;
            line-height: 1.1;
            margin-bottom: 0.3rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .greeting-meta { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }

        .meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 9px;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .meta-pill-navy {
            background: var(--navy-pale);
            color: var(--navy-mid);
            border: 1px solid var(--navy-border);
        }

        .meta-pill-red {
            background: var(--red-pale);
            color: var(--red);
            border: 1px solid var(--red-border);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
            width: 100%;
        }

        .stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.1rem 1.25rem;
            border-top: 3px solid var(--border);
            transition: box-shadow 0.2s, transform 0.18s;
        }

        .stat-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.06); transform: translateY(-2px); }
        .stat-card.sc-red   { border-top-color: var(--red); }
        .stat-card.sc-navy  { border-top-color: var(--navy); }
        .stat-card.sc-green { border-top-color: #2E7D32; }
        .stat-card.sc-amber { border-top-color: #D97706; }

        .stat-label {
            font-size: 0.68rem;
            font-weight: 700;
            color: var(--text-soft);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 0.4rem;
        }

        .stat-value {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            color: var(--navy);
            line-height: 1;
            margin-bottom: 0.25rem;
        }

        .stat-sub { font-size: 0.7rem; color: var(--text-soft); }

        .alert {
            border-radius: 8px;
            padding: 0.85rem 1rem;
            font-size: 0.875rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 1.25rem;
            line-height: 1.5;
        }

        .alert-icon { flex-shrink: 0; margin-top: 1px; }
        .alert-warning { background: #FFFBEB; border: 1px solid #FDE68A; color: #854D0E; }
        .alert-success { background: #F0FDF4; border: 1px solid #BBF7D0; color: #166534; }
        .alert-danger  { background: var(--red-pale); border: 1px solid var(--red-border); color: var(--red); }

        .table-wrap { 
            overflow-x: auto; 
            -webkit-overflow-scrolling: touch; 
            border-radius: 0 0 12px 12px;
            width: 100%;
        }

        .len-table {
            width: 100%;
            border-collapse: collapse;
            font-size: clamp(0.78rem, 3vw, 0.865rem);
            min-width: 500px;
        }

        .len-table thead tr { border-bottom: 1.5px solid var(--border); }

        .len-table thead th {
            padding: 0.75rem 1rem;
            text-align: left;
            font-size: 0.68rem;
            font-weight: 700;
            color: var(--text-soft);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            white-space: nowrap;
            background: #FAFBFD;
        }

        .len-table tbody tr { border-bottom: 1px solid var(--border); transition: background 0.12s; }
        .len-table tbody tr:last-child { border-bottom: none; }
        .len-table tbody tr:hover { background: #FAFBFD; }
        .len-table tbody td { padding: 0.85rem 1rem; color: var(--text-dark); vertical-align: middle; }

        .td-empty {
            text-align: center;
            color: var(--text-soft);
            padding: 3rem 1rem;
            font-size: 0.875rem;
            line-height: 2;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .badge-pending  { background: #FFFBEB; color: #92400E; border: 1px solid #FDE68A; }
        .badge-mentor   { background: var(--navy-pale); color: var(--navy-mid); border: 1px solid var(--navy-border); }
        .badge-hcs      { background: #F0FDF4; color: #166534; border: 1px solid #BBF7D0; }
        .badge-rejected { background: var(--red-pale); color: var(--red); border: 1px solid var(--red-border); }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 0 1rem;
            height: 38px;
            border-radius: 8px;
            font-family: 'Barlow', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.18s;
            white-space: nowrap;
        }

        .btn:active { transform: scale(0.97); }

        .btn-primary {
            background: var(--red);
            color: var(--white);
        }

        .btn-primary:hover { background: #A8212B; box-shadow: 0 3px 10px rgba(200,40,46,0.25); }

        .btn-secondary {
            background: var(--white);
            color: var(--text-mid);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover { background: var(--bg); border-color: var(--border-mid); }

        .btn-success {
            background: #F0FDF4;
            color: #166534;
            border: 1px solid #BBF7D0;
            font-size: 0.75rem;
            height: 30px;
            padding: 0 10px;
            border-radius: 6px;
            gap: 4px;
        }

        .btn-success:hover { background: #DCFCE7; }

        .btn-lg {
            height: 46px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0 1.5rem;
        }

        .form-group { margin-bottom: 1.25rem; }

        .form-label {
            display: block;
            font-size: 0.77rem;
            font-weight: 700;
            color: var(--text-dark);
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 0.45rem;
        }

        .form-label .req { color: var(--red); margin-left: 2px; }

        .form-control {
            width: 100%;
            height: 44px;
            padding: 0 13px;
            font-family: 'Barlow', sans-serif;
            font-size: 0.9rem;
            color: var(--text-dark);
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s;
            -webkit-appearance: none;
            appearance: none;
        }

        .form-control:focus { border-color: var(--navy-mid); box-shadow: 0 0 0 3px rgba(26,43,109,0.08); }
        .form-control.is-error { border-color: var(--red); background: var(--red-pale); }
        .form-control.is-error:focus { box-shadow: 0 0 0 3px rgba(200,40,46,0.08); }

        textarea.form-control { height: auto; min-height: 100px; padding: 11px 13px; resize: vertical; line-height: 1.55; }

        .form-error {
            margin-top: 0.4rem;
            font-size: 0.77rem;
            color: var(--red);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .form-hint { margin-top: 0.35rem; font-size: 0.73rem; color: var(--text-soft); }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        .pagination-wrap {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .app-footer {
            flex-shrink: 0;
            text-align: center;
            padding: 1.25rem;
            font-size: 0.7rem;
            color: var(--text-soft);
            border-top: 1px solid var(--border);
            background: var(--white);
            width: 100%;
        }

        .link-subtle {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--red);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            transition: color 0.15s;
        }

        .link-subtle:hover { color: #A8212B; }

        .info-box {
            background: var(--navy-pale);
            border: 1px solid var(--navy-border);
            border-radius: 8px;
            padding: 0.9rem 1rem;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 0.82rem;
            color: var(--navy-mid);
            line-height: 1.55;
        }

        .info-box svg { flex-shrink: 0; margin-top: 1px; color: var(--navy); }

        .pagination {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .pagination-item {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 8px;
            border-radius: 8px;
            background: var(--white);
            border: 1px solid var(--border);
            color: var(--text-mid);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.18s;
        }

        .pagination-item:hover:not(.disabled) {
            background: var(--navy-pale);
            border-color: var(--navy-border);
            color: var(--navy);
        }

        .pagination-item.active {
            background: var(--red);
            border-color: var(--red);
            color: white;
        }

        .pagination-item.disabled {
            opacity: 0.4;
            pointer-events: none;
        }

        @media (min-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 1.25rem;
            }
        }

        @media (min-width: 1280px) {
            .page-content {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }

        @media (min-width: 1920px) {
            .page-content {
                max-width: 1600px;
            }
        }

        @media (max-width: 768px) {
            .nav-inner { padding: 0 1rem; }
            .nav-brand-sub { display: none; }
            .nav-user-info { display: none; }
            .nav-logout span { display: none; }
            .nav-logout { padding: 6px 9px; }
            .page-content { padding: 1.25rem 1rem; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
            .form-row { grid-template-columns: 1fr; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 0.75rem; }
            .greeting-card { padding: 1rem; }
            .form-container { max-width: 100%; }
        }

        @media (max-width: 480px) {
            :root { --nav-h: 54px; }
            .nav-logo { height: 26px; }
            .nav-brand-name { font-size: 0.88rem; }
            .stats-grid { gap: 0.6rem; }
            .stat-value { font-size: 1.6rem; }
            .len-table { min-width: 440px; }
            .greeting-avatar { width: 44px; height: 44px; font-size: 1rem; }
        }

        @media (max-width: 380px) {
            .nav-logo { height: 22px; }
            .nav-brand-name { font-size: 0.8rem; }
            .stat-card { padding: 0.85rem; }
            .stat-value { font-size: 1.4rem; }
            .btn-lg { height: 42px; font-size: 0.88rem; }
            .form-control { height: 42px; font-size: 0.85rem; }
        }
    </style>
</head>
<body>

<nav class="app-nav">
    <div class="nav-red-line"></div>
    <div class="nav-inner">
        <a class="nav-brand" href="{{ route('peserta.dashboard') }}">
            <img src="{{ asset('images/logo.png') }}" alt="LEN" class="nav-logo">
            <div class="nav-divider"></div>
            <div class="nav-brand-text">
                <span class="nav-brand-name">LEN-<em>EXIT</em></span>
                <span class="nav-brand-sub">Portal Izin Keluar</span>
            </div>
        </a>

        <div class="nav-sep"></div>

        <div class="nav-right">
            <div class="nav-user-info">
                <span class="nav-user-name">{{ Auth::user()->name }}</span>
                <span class="nav-user-role">{{ ucfirst(Auth::user()->role) }} Magang</span>
            </div>
            <div class="nav-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', Auth::user()->name)[1] ?? '', 0, 1)) }}
            </div>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="nav-logout">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="page-wrapper">
    <div class="page-content">
        @yield('content')
    </div>
</div>

<footer class="app-footer">
    <div class="page-content" style="padding:0;">
        &copy; {{ date('Y') }} PT LEN Industri (Persero) — LEN-EXIT &nbsp;·&nbsp; Sistem Informasi Izin Keluar Sementara Peserta Magang
    </div>
</footer>

</body>
</html>