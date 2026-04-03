<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PetaPet') — Catatan Kesehatan Hewan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --pink-900: #1a0814;
            --pink-800: #3d1535;
            --pink-700: #6d1a50;
            --pink-600: #c2185b;
            --pink-500: #e91e8c;
            --pink-100: #fce4ec;
            --pink-50:  #fdf5f8;
            --sidebar-w: 255px;
            --topbar-h:  58px;
            --radius-lg: 14px;
            --radius-md: 10px;
            --radius-sm: 7px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,.07), 0 1px 2px rgba(0,0,0,.05);
            --shadow-md: 0 4px 12px rgba(0,0,0,.08), 0 2px 4px rgba(0,0,0,.04);
            --shadow-lg: 0 8px 24px rgba(0,0,0,.10), 0 4px 8px rgba(0,0,0,.06);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #fdf5f8;
            color: #2d0a1e;
            margin: 0;
            font-size: .925rem;
        }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e8b4cc; border-radius: 99px; }

        /* ══════════════════════════════
           SIDEBAR
        ══════════════════════════════ */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--pink-800);
            display: flex;
            flex-direction: column;
            z-index: 1050;
            transition: transform .28s cubic-bezier(.4,0,.2,1);
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-brand {
            padding: 1.25rem 1.1rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.07);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: .75rem;
        }
        .sidebar-brand .brand-logo {
            width: 38px; height: 38px;
            background: var(--pink-600);
            border-radius: var(--radius-sm);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .sidebar-brand .brand-text h5 {
            color: #fff;
            font-weight: 700;
            margin: 0;
            font-size: .95rem;
            letter-spacing: -.3px;
            line-height: 1.2;
        }
        .sidebar-brand .brand-text span {
            color: rgba(255,255,255,.4);
            font-size: .7rem;
        }

        .nav-section-label {
            font-size: .63rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(255,255,255,.25);
            padding: 1.1rem 1.2rem .3rem;
        }

        .sidebar-nav { padding: .25rem 0; flex: 1; }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .45rem .75rem;
            margin: 2px .5rem;
            border-radius: var(--radius-sm);
            color: rgba(255,255,255,.6);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 500;
            transition: all .18s ease;
        }
        .sidebar-link:hover {
            background: rgba(255,255,255,.08);
            color: rgba(255,255,255,.9);
        }
        .sidebar-link:hover .nav-icon { opacity: 1; }
        .sidebar-link.active {
            background: rgba(255,255,255,.13);
            color: #fff;
            font-weight: 600;
        }
        .sidebar-link.active .nav-icon { opacity: 1; }

        /* Icon chip */
        .nav-icon {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: .9rem;
            opacity: .75;
            transition: opacity .18s;
        }

        .sidebar-footer {
            padding: .85rem 1.15rem;
            border-top: 1px solid rgba(255,255,255,.08);
            flex-shrink: 0;
        }
        .user-chip {
            display: flex;
            align-items: center;
            gap: .65rem;
            padding: .5rem .65rem;
            background: rgba(255,255,255,.07);
            border-radius: var(--radius-sm);
            margin-bottom: .65rem;
        }
        .user-avatar {
            width: 32px; height: 32px;
            border-radius: var(--radius-sm);
            background: var(--pink-600);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: .8rem;
            flex-shrink: 0;
        }
        .user-chip .user-name {
            color: #fff;
            font-size: .82rem;
            font-weight: 600;
            line-height: 1.2;
        }
        .user-chip .user-role {
            color: rgba(255,255,255,.4);
            font-size: .7rem;
        }
        .btn-logout {
            width: 100%;
            padding: .45rem;
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: var(--radius-sm);
            color: rgba(255,255,255,.55);
            font-size: .8rem;
            font-weight: 500;
            cursor: pointer;
            transition: all .18s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .45rem;
            margin-top: .5rem;
        }
        .btn-logout:hover {
            background: rgba(231,76,60,.18);
            border-color: rgba(231,76,60,.25);
            color: #ff8a80;
        }

        /* ── OVERLAY ── */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 1040;
            backdrop-filter: blur(2px);
        }
        .sidebar-overlay.show { display: block; }

        /* ══════════════════════════════
           MAIN CONTENT
        ══════════════════════════════ */
        .main-wrap {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left .28s cubic-bezier(.4,0,.2,1);
        }

        /* ── TOPBAR ── */
        .topbar {
            height: var(--topbar-h);
            background: #fff;
            border-bottom: 1px solid #f0d6e4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .topbar-left { display: flex; align-items: center; gap: .75rem; }
        .page-title {
            font-size: .9rem;
            font-weight: 600;
            color: var(--pink-800);
            margin: 0;
        }
        .topbar-right { display: flex; align-items: center; gap: .6rem; }
        .topbar-avatar {
            width: 32px; height: 32px;
            border-radius: var(--radius-sm);
            background: var(--pink-600);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: .78rem;
        }

        .hamburger {
            display: none;
            background: none;
            border: none;
            padding: .35rem .4rem;
            border-radius: var(--radius-sm);
            color: #555;
            cursor: pointer;
            font-size: 1.25rem;
            line-height: 1;
            transition: background .15s;
        }
        .hamburger:hover { background: #fce4ec; }

        /* ── CONTENT ── */
        .content-wrap { padding: 1.5rem; flex: 1; }

        /* ══════════════════════════════
           COMPONENTS
        ══════════════════════════════ */

        /* Cards */
        .card {
            border: 1px solid #f0d6e4;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            background: #fff;
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #f0d6e4;
            border-radius: var(--radius-lg) var(--radius-lg) 0 0 !important;
            padding: 1rem 1.25rem;
            font-weight: 600;
            font-size: .9rem;
            color: var(--pink-800);
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .card-header i { color: var(--pink-600); }

        /* Stat cards */
        .stat-card {
            border-radius: var(--radius-lg);
            padding: 1.35rem 1.5rem;
            border: none;
            position: relative;
            overflow: hidden;
        }
        .stat-card::after {
            content: '';
            position: absolute;
            right: -10px; bottom: -10px;
            width: 80px; height: 80px;
            border-radius: 50%;
            background: rgba(255,255,255,.07);
        }
        .stat-card .stat-label {
            font-size: .78rem;
            font-weight: 500;
            opacity: .82;
            margin-bottom: .35rem;
        }
        .stat-card h2 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0 0 .25rem;
            line-height: 1;
        }
        .stat-card .stat-link {
            font-size: .75rem;
            color: rgba(255,255,255,.7);
            text-decoration: none;
        }
        .stat-card .stat-link:hover { color: #fff; }
        .stat-card .stat-icon {
            position: absolute;
            right: 1.25rem; top: 50%;
            transform: translateY(-50%);
            font-size: 2.5rem;
            opacity: .15;
        }

        /* Buttons */
        .btn {
            font-weight: 500;
            font-size: .875rem;
            border-radius: var(--radius-sm);
            padding: .45rem 1rem;
            transition: all .18s ease;
        }
        .btn-primary {
            background: var(--pink-600);
            border-color: var(--pink-600);
            color: #fff;
        }
        .btn-primary:hover {
            background: var(--pink-700);
            border-color: var(--pink-700);
            color: #fff;
        }
        .btn-success { border-radius: var(--radius-sm); }
        .btn-sm { padding: .3rem .7rem; font-size: .8rem; }

        /* Tables */
        .table { font-size: .875rem; }
        .table thead th {
            background: #fef5f8;
            color: #5a2040;
            font-weight: 600;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            border-bottom: 1px solid #f0d6e4;
            padding: .75rem 1rem;
        }
        .table tbody td {
            padding: .75rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #fdf0f5;
            color: #2d0a1e;
        }
        .table tbody tr:last-child td { border-bottom: none; }

        /* Badges */
        .badge {
            font-size: .72rem;
            font-weight: 600;
            padding: .32em .65em;
            border-radius: 5px;
        }
        .badge-sehat    { background: #dcf5e3; color: #1a6b35; }
        .badge-sakit    { background: #fde8e8; color: #b71c1c; }
        .badge-perawatan{ background: #fff8e1; color: #8c6d00; }

        /* Forms */
        .form-label { font-weight: 500; font-size: .85rem; color: #3a1a2e; margin-bottom: .35rem; }
        .form-control, .form-select {
            border: 1px solid #e8c0d0;
            border-radius: var(--radius-sm);
            font-size: .875rem;
            padding: .5rem .85rem;
            background: #fff;
            transition: border-color .18s, box-shadow .18s;
            color: #2d0a1e;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--pink-600);
            box-shadow: 0 0 0 3px rgba(194,24,91,.15);
            outline: none;
        }
        .form-control::placeholder { color: #c09ab0; }
        .input-group-text {
            background: #fdf5f8;
            border: 1px solid #e8c0d0;
            color: #9a5a72;
            font-size: .875rem;
            border-radius: var(--radius-sm);
        }
        .invalid-feedback { font-size: .78rem; }

        /* Alerts */
        .alert {
            border: none;
            border-radius: var(--radius-md);
            font-size: .875rem;
            font-weight: 500;
            padding: .8rem 1rem;
        }
        .alert-success {
            background: #e8f5e9;
            color: #1b5e20;
        }
        .alert-danger {
            background: #fdecea;
            color: #b71c1c;
        }

        /* Pagination */
        .pagination { gap: .2rem; }
        .page-link {
            border-radius: var(--radius-sm) !important;
            border: 1px solid #f0d6e4;
            color: var(--pink-600);
            font-size: .82rem;
            padding: .35rem .65rem;
        }
        .page-item.active .page-link {
            background: var(--pink-600);
            border-color: var(--pink-600);
        }

        /* Nav tabs */
        .nav-tabs { border-bottom: 2px solid #f0d6e4; gap: .25rem; }
        .nav-tabs .nav-link {
            border: none;
            color: #9a5a72;
            font-weight: 500;
            font-size: .875rem;
            padding: .6rem 1rem;
            border-radius: var(--radius-sm) var(--radius-sm) 0 0;
            transition: all .18s;
        }
        .nav-tabs .nav-link:hover { color: var(--pink-600); background: var(--pink-50); }
        .nav-tabs .nav-link.active {
            color: var(--pink-600);
            background: transparent;
            border-bottom: 2px solid var(--pink-600);
            margin-bottom: -2px;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 3rem 1.5rem;
            color: #b07a90;
        }
        .empty-state i { font-size: 2.8rem; opacity: .3; display: block; margin-bottom: .75rem; }
        .empty-state h6 { color: #7a3a5a; font-weight: 600; margin-bottom: .5rem; }
        .empty-state p { font-size: .85rem; margin-bottom: 1rem; }

        /* ══════════════════════════════
           RESPONSIVE
        ══════════════════════════════ */
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrap { margin-left: 0 !important; }
            .hamburger { display: flex; align-items: center; }
            .content-wrap { padding: 1rem; }
        }
        @media (max-width: 575.98px) {
            .content-wrap { padding: .85rem .75rem; }
            .topbar { padding: 0 .9rem; }
            .stat-card { padding: 1.1rem; }
            .stat-card h2 { font-size: 1.6rem; }
        }
    </style>
    @stack('styles')
</head>
<body>

@auth
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo">
            <i class="bi bi-heart-pulse-fill text-white" style="font-size:1.1rem"></i>
        </div>
        <div class="brand-text">
            <h5>PetaPet</h5>
            <span>Kesehatan Hewan</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Menu</div>

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon" style="background:rgba(99,179,237,.25)">
                <i class="bi bi-grid-1x2-fill" style="color:#fff"></i>
            </span>
            Dashboard
        </a>

        <a href="{{ route('pets.index') }}"
           class="sidebar-link {{ request()->routeIs('pets.*') ? 'active' : '' }}">
            <span class="nav-icon" style="background:rgba(240,98,146,.3)">
                <i class="bi bi-heart-fill" style="color:#fff"></i>
            </span>
            Hewan Peliharaan
        </a>

        @if(auth()->user()->isAdmin())
        <div class="nav-section-label">Admin</div>
        <a href="{{ route('users.index') }}"
           class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <span class="nav-icon" style="background:rgba(206,147,216,.25)">
                <i class="bi bi-people-fill" style="color:#fff"></i>
            </span>
            Pengguna
        </a>
        @endif

        <div class="nav-section-label">Lainnya</div>
        <a href="{{ route('about') }}"
           class="sidebar-link {{ request()->routeIs('about') ? 'active' : '' }}">
            <span class="nav-icon" style="background:rgba(255,213,79,.2)">
                <i class="bi bi-info-circle-fill" style="color:#fff"></i>
            </span>
            Tentang
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-chip">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="overflow-hidden">
                <div class="user-name text-truncate">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </form>
    </div>
</aside>
@endauth

<div class="{{ auth()->check() ? 'main-wrap' : '' }}">

    @auth
    <header class="topbar">
        <div class="topbar-left">
            <button class="hamburger" id="hamburgerBtn">
                <i class="bi bi-list"></i>
            </button>
            <h6 class="page-title">@yield('page-title', 'Dashboard')</h6>
        </div>
        <div class="topbar-right">
            <span class="badge d-none d-sm-inline"
                  style="background:#fce4ec;color:#c2185b;font-size:.72rem;padding:.35em .7em">
                {{ ucfirst(auth()->user()->role) }}
            </span>
            <div class="topbar-avatar d-none d-lg-flex">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
        </div>
    </header>
    @endauth

    <main class="{{ auth()->check() ? 'content-wrap' : '' }}">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/cinema.js') }}" defer></script>
<script>
(function () {
    const btn     = document.getElementById('hamburgerBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    if (!btn || !sidebar) return;

    function open()  {
        sidebar.classList.add('open');
        overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
        btn.querySelector('i').className = 'bi bi-x-lg';
    }
    function close() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
        document.body.style.overflow = '';
        btn.querySelector('i').className = 'bi bi-list';
    }

    btn.addEventListener('click', () => sidebar.classList.contains('open') ? close() : open());
    overlay.addEventListener('click', close);
    sidebar.querySelectorAll('.sidebar-link').forEach(l => l.addEventListener('click', () => { if (window.innerWidth < 992) close(); }));
    window.addEventListener('resize', () => { if (window.innerWidth >= 992) close(); });
})();
</script>
@stack('scripts')
</body>
</html>
