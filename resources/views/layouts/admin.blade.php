<!DOCTYPE html>
<html lang="id" data-bs-theme="auto">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#14532d">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Panel Pengurus — RT 05 Villa Balaraja')</title>

    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --rt-green: #14532d;
            --rt-green-dark: #0d3b1f;
            --rt-green-light: #d1f7dc;
            --rt-accent: #6ee7b7;
            --rt-bg: #f8fafc;
            --rt-card: #ffffff;
            --rt-text: #0f172a;
            --rt-text-muted: #64748b;
            --rt-border: #e2e8f0;
        }

        * { scroll-behavior: smooth; }

        body {
            background-color: var(--rt-bg);
            color: var(--rt-text);
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
        }

        /* ---------- Sidebar ---------- */
        .rt-sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--rt-green-dark) 0%, #0f291e 100%);
            color: #e2e8f0;
            flex-shrink: 0;
            transition: all .3s ease;
            box-shadow: 4px 0 20px rgba(0,0,0,.08);
            z-index: 1030;
        }

        .rt-sidebar.collapsed { width: 80px; }

        .rt-sidebar .brand {
            display: flex; align-items: center; gap: .65rem;
            padding: 1.1rem 1rem;
            color: #fff; text-decoration: none; font-weight: 700; font-size: 1.1rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .rt-sidebar.collapsed .brand-text { display: none; }

        .rt-sidebar .user-card {
            padding: 1rem;
            background: rgba(255,255,255,.06);
            border-radius: 1rem;
            margin: 1rem;
            border: 1px solid rgba(255,255,255,.1);
        }

        .rt-sidebar.collapsed .user-card { display: none; }

        .rt-sidebar .nav-link {
            color: #cbd5e1;
            border-radius: .75rem;
            margin: .15rem 1rem;
            padding: .62rem .9rem;
            font-weight: 500;
            font-size: .9rem;
            transition: all .2s ease;
            display: flex; align-items: center; gap: .75rem;
            border: 1px solid transparent;
        }

        .rt-sidebar .nav-link i { width: 1.25rem; text-align: center; }

        .rt-sidebar .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
            border-color: rgba(255,255,255,.2);
            transform: translateX(4px);
        }

        .rt-sidebar .nav-link.active {
            background: #ffffff;
            color: var(--rt-green-dark);
            border-color: var(--rt-accent);
            box-shadow: 0 4px 12px rgba(20,83,45,.15);
        }

        .rt-sidebar.collapsed .nav-link { justify-content: center; padding: .62rem; }
        .rt-sidebar.collapsed .nav-link span { display: none; }
        .rt-sidebar.collapsed .nav-link i { margin-right: 0; }

        .rt-sidebar-heading {
            font-size: .68rem; text-transform: uppercase; letter-spacing: .1em;
            color: var(--rt-accent); font-weight: 700;
            margin: 1.5rem 1rem .5rem; display: block;
        }

        .rt-sidebar.collapsed .rt-sidebar-heading { display: none; }

        /* ---------- Main Content ---------- */
        .rt-main {
            flex-grow: 1;
            min-width: 0;
            padding: 1.5rem 1.5rem 3rem;
            min-height: 100vh;
            background: var(--rt-bg);
        }

        @media (max-width: 991.98px) {
            .rt-sidebar { position: fixed; left: 0; top: 0; z-index: 1050; transform: translateX(-100%); box-shadow: 6px 0 24px rgba(0,0,0,.12); }
            .rt-sidebar.show { transform: translateX(0); }
            .rt-sidebar.collapsed { width: 250px; transform: translateX(-100%); }
            .rt-main { margin-top: 0; }
        }

        /* ---------- Header ---------- */
        .rt-header {
            display: none; align-items: center; justify-content: space-between;
            background: #fff; border-bottom: 1px solid var(--rt-border);
            padding: .85rem 1.5rem; border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.04);
            margin-bottom: 1.5rem;
        }

        @media (max-width: 991.98px) { .rt-header { display: flex; } }

        .rt-header h2 { margin: 0; font-size: 1.25rem; font-weight: 700; color: var(--rt-text); }
        .rt-header p { margin: 0; font-size: .85rem; color: var(--rt-text-muted); }

        .rt-toggle-sidebar {
            background: var(--rt-green-dark); border: none; color: #fff;
            width: 34px; height: 34px; border-radius: .6rem;
            display: inline-flex; align-items: center; justify-content: center;
        }

        /* ---------- Stat Cards ---------- */
        .stat-card {
            background: var(--rt-card); border: 1px solid var(--rt-border);
            border-radius: 1.25rem; padding: 1.25rem 1.5rem;
            box-shadow: 0 4px 14px rgba(0,0,0,.04);
            transition: transform .2s ease, box-shadow .2s ease;
            position: relative; overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(0,0,0,.08);
        }

        .stat-card .badge-icon {
            width: 48px; height: 48px; border-radius: 1rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; margin-bottom: .75rem;
        }

        .stat-card .label { font-size: .78rem; text-transform: uppercase; letter-spacing: .05em; color: var(--rt-text-muted); font-weight: 600; margin-bottom: .25rem; }
        .stat-card .value { font-size: 1.6rem; font-weight: 700; color: var(--rt-text); display: block; }

        .stat-card.bg-green .badge-icon { background: #dcfce7; color: var(--rt-green-dark); }
        .stat-card.bg-blue .badge-icon { background: #dbeafe; color: #1d4ed8; }
        .stat-card.bg-orange .badge-icon { background: #fed7aa; color: #c2410c; }
        .stat-card.bg-purple .badge-icon { background: #ede9fe; color: #6d28d9; }
        .stat-card.bg-dark .badge-icon { background: #f1f5f9; color: var(--rt-green-dark); }

        .stat-card .trend {
            font-size: .78rem; font-weight: 600; margin-top: .35rem;
        }
        .trend.up { color: #15803d; }
        .trend.down { color: #dc2626; }

        /* ---------- Tables ---------- */
        .table-container { background: #fff; border: 1px solid var(--rt-border); border-radius: 1rem; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,.03); }
        .table-container table { margin-bottom: 0; }
        .table-container thead th {
            background: #f8fafc; color: var(--rt-text-muted);
            font-size: .78rem; text-transform: uppercase; letter-spacing: .05em; font-weight: 600;
            border-bottom: 1px solid var(--rt-border); padding: .85rem 1rem;
        }
        .table-container td { vertical-align: middle; border-bottom: 1px solid var(--rt-border); font-size: .9rem; }

        /* ---------- Cards ---------- */
        .rt-card {
            background: #fff; border: 1px solid var(--rt-border);
            border-radius: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,.03);
            margin-bottom: 1.5rem; overflow: hidden;
        }
        .rt-card-header {
            background: #fff; border-bottom: 1px solid var(--rt-border);
            padding: 1rem 1.25rem; display: flex; align-items: center; justify-content: space-between;
        }
        .rt-card-header h5 { margin: 0; font-size: 1rem; font-weight: 700; color: var(--rt-text); display: flex; align-items: center; gap: .5rem; }
        .rt-card-body { padding: 1.25rem; }

        /* ---------- Alerts ---------- */
        .alert { border: none; border-radius: .9rem; padding: 1rem 1.25rem; box-shadow: 0 2px 6px rgba(0,0,0,.05); }
        .alert-success { background: #dcfce7; color: var(--rt-green-dark); }
        .alert-danger { background: #fee2e2; color: #b91c1c; }
        .alert-warning { background: #fef3c7; color: #92400e; }
        .alert-info { background: #dbeafe; color: #1e40af; }

        /* ---------- Buttons ---------- */
        .btn { border-radius: .7rem; font-weight: 500; font-size: .88rem; }
        .btn-success { background: var(--rt-green); border-color: var(--rt-green); }
        .btn-success:hover { background: var(--rt-green-dark); border-color: var(--rt-green-dark); }
        .btn-outline-success { border-color: var(--rt-green); color: var(--rt-green); }
        .btn-outline-success:hover { background: var(--rt-green); color: #fff; }
        .btn-sm { padding: .4rem .85rem; }

        .btn-group-sm > .btn, .btn-group > .btn-sm {
            padding: .35rem .7rem; font-size: .8rem;
        }

        /* ---------- Forms ---------- */
        .form-label { font-size: .85rem; font-weight: 600; color: var(--rt-text); margin-bottom: .35rem; }
        .form-control, .form-select {
            border: 1px solid var(--rt-border); border-radius: .7rem;
            font-size: .9rem; padding: .55rem .85rem;
        }
        .form-control:focus, .form-select:focus { border-color: var(--rt-accent); box-shadow: 0 0 0 .2rem rgba(110,231,183,.25); }

        /* ---------- Role Badge ---------- */
        .role-badge { font-size: .78rem; padding: .45rem .8rem; border-radius: 2rem; font-weight: 600; }

        /* ---------- Log table ---------- */
        .log-row { font-size: .85rem; }

        /* ---------- Offcanvas mobile sidebar ---------- */
        #rtSidebarOffcanvas .offcanvas-header { background: var(--rt-green-dark); color: #fff; }
        #rtSidebarOffcanvas .offcanvas-title { color: #fff; }

        /* ---------- Print / Export ---------- */
        .export-btn { font-size: .8rem; padding: .4rem .8rem; }
    </style>
</head>
<body>

<div class="d-lg-flex min-vh-100">
<!-- Desktop Sidebar -->
<aside class="rt-sidebar d-none d-lg-block">
    <a href="{{ route('admin.dashboard') }}" class="brand">
        <i class="bi bi-tree-fill text-success me-2"></i>
        <span class="brand-text">RT 05 Admin</span>
    </a>

    <div class="user-card">
        <div class="fw-semibold text-white">{{ auth()->user()->name }}</div>
        <span class="badge bg-success">{{ \App\Models\User::ROLES[auth()->user()->role] ?? auth()->user()->role }}</span>
    </div>

    <ul class="nav flex-column gap-1 mt-2">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
            </a>
        </li>

        @if(auth()->user()->canViewHouseholds())
            <span class="rt-sidebar-heading">Modul Kas RT & Warga</span>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.cash.index') ? 'active' : '' }}" href="{{ route('admin.cash.index') }}"><i class="bi bi-journal-text"></i> <span>Buku Kas & Transaksi</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.cash.invoices') ? 'active' : '' }}" href="{{ route('admin.cash.invoices') }}"><i class="bi bi-receipt"></i> <span>Tagihan, Iuran & Tunggakan</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.households.menetap') ? 'active' : '' }}" href="{{ route('admin.households.menetap') }}"><i class="bi bi-house-check"></i> <span>Warga Menetap</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.households.kontrak') ? 'active' : '' }}" href="{{ route('admin.households.kontrak') }}"><i class="bi bi-house-gear"></i> <span>Warga Kontrak</span></a></li>
        @endif

        <span class="rt-sidebar-heading">Layanan Warga</span>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}" href="{{ route('admin.documents.index') }}"><i class="bi bi-file-earmark-text"></i> <span>Dokumen & Formulir</span></a></li>

        @if(auth()->user()->canManageCms())
            <span class="rt-sidebar-heading">Konten Website (CMS)</span>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}" href="{{ route('admin.pages.index') }}"><i class="bi bi-file-richtext"></i> <span>Halaman & Seksi</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.programs.*') ? 'active' : '' }}" href="{{ route('admin.programs.index') }}"><i class="bi bi-kanban"></i> <span>Program & CSR</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}" href="{{ route('admin.gallery.index') }}"><i class="bi bi-images"></i> <span>Galeri Kegiatan</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.datasets.*') ? 'active' : '' }}" href="{{ route('admin.datasets.index') }}"><i class="bi bi-bar-chart-line"></i> <span>Data Lingkungan</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}" href="{{ route('admin.testimonials.index') }}"><i class="bi bi-chat-quote"></i> <span>Testimoni</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}"><i class="bi bi-envelope"></i> <span>Pesan Masuk</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.surveys.*') ? 'active' : '' }}" href="{{ route('admin.surveys.index') }}"><i class="bi bi-clipboard2-data"></i> <span>Survei Warga</span></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}"><i class="bi bi-sliders"></i> <span>Pengaturan Situs</span></a></li>
        @endif

        <span class="rt-sidebar-heading">Sistem</span>
        @if(auth()->user()->isSuperAdmin())
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i> <span>Kelola Pengguna</span></a></li>
        @endif
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.logs') ? 'active' : '' }}" href="{{ route('admin.logs') }}"><i class="bi bi-clock-history"></i> <span>Log Aktivitas</span></a></li>

        <li class="nav-item mt-4 pt-3 border-top border-secondary px-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100"><i class="bi bi-box-arrow-left me-1"></i> <span>Keluar</span></button>
            </form>
        </li>
    </ul>
</aside>

<div class="rt-main">
    <!-- Mobile Header -->
    <header class="rt-header">
        <button class="rt-toggle-sidebar" type="button" data-bs-toggle="offcanvas" data-bs-target="#rtSidebarOffcanvas" aria-controls="rtSidebarOffcanvas">
            <i class="bi bi-list"></i>
        </button>
        <div class="text-start">
            <h2>@yield('page_title', 'Dashboard')</h2>
            <p class="mb-0">@yield('page_subtitle', '')</p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary" title="Kunjungi Situs Publik"><i class="bi bi-globe me-1"></i> Situs</a>
    </header>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> Ada kesalahan pada form:
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            <ul class="mb-0 mt-2 small">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    @yield('content')
</div>
</div>

<!-- Mobile Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="rtSidebarOffcanvas">
    <div class="offcanvas-header bg-success border-0">
        <h5 class="offcanvas-title"><i class="bi bi-tree-fill me-2"></i>Menu Admin RT 05</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="user-card text-white mb-3">
            <div class="fw-semibold">{{ auth()->user()->name }}</div>
            <span class="badge bg-light text-dark">{{ \App\Models\User::ROLES[auth()->user()->role] ?? auth()->user()->role }}</span>
        </div>
        <ul class="nav flex-column gap-1">
            <li class="nav-item"><a class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>

            @if(auth()->user()->canViewHouseholds())
                <li class="nav-item"><a class="nav-link text-white {{ request()->routeIs('admin.cash.index') ? 'active' : '' }}" href="{{ route('admin.cash.index') }}"><i class="bi bi-journal-text me-2"></i> Buku Kas</a></li>
                <li class="nav-item"><a class="nav-link text-white {{ request()->routeIs('admin.cash.invoices') ? 'active' : '' }}" href="{{ route('admin.cash.invoices') }}"><i class="bi bi-receipt me-2"></i> Tagihan</a></li>
                <li class="nav-item"><a class="nav-link text-white {{ request()->routeIs('admin.households.menetap') ? 'active' : '' }}" href="{{ route('admin.households.menetap') }}"><i class="bi bi-house-check me-2"></i> Warga Menetap</a></li>
                <li class="nav-item"><a class="nav-link text-white {{ request()->routeIs('admin.households.kontrak') ? 'active' : '' }}" href="{{ route('admin.households.kontrak') }}"><i class="bi bi-house-gear me-2"></i> Warga Kontrak</a></li>
            @endif

            <li class="nav-item"><a class="nav-link text-white {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}" href="{{ route('admin.documents.index') }}"><i class="bi bi-file-earmark-text me-2"></i> Dokumen</a></li>

            @if(auth()->user()->canManageCms())
                <li class="nav-item"><a class="nav-link text-white {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}" href="{{ route('admin.pages.index') }}"><i class="bi bi-file-richtext me-2"></i> Halaman</a></li>
                <li class="nav-item"><a class="nav-link text-white {{ request()->routeIs('admin.programs.*') ? 'active' : '' }}" href="{{ route('admin.programs.index') }}"><i class="bi bi-kanban me-2"></i> Program</a></li>
                <li class="nav-item"><a class="nav-link text-white {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}" href="{{ route('admin.gallery.index') }}"><i class="bi bi-images me-2"></i> Galeri</a></li>
                <li class="nav-item"><a class="nav-link text-white {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}"><i class="bi bi-envelope me-2"></i> Pesan Masuk</a></li>
                <li class="nav-item"><a class="nav-link text-white {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}"><i class="bi bi-sliders me-2"></i> Pengaturan</a></li>
            @endif

            <li class="nav-item mt-3 pt-3 border-top border-secondary"><form method="POST" action="{{ route('logout') }}">@csrf <button class="btn btn-danger btn-sm w-100">Keluar</button></form></li>
        </ul>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')

<script>
    // Auto-dismiss alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function () {
        var alertEl = document.querySelector('.alert');
        if (alertEl) {
            setTimeout(function () {
                var bsAlert = new bootstrap.Alert(alertEl);
                bsAlert.close();
            }, 5000);
        }
    });
</script>
</body>
</html>