<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', ($settings['org_name'] ?? __('app.site_name')))</title>
    <meta name="description" content="@yield('meta_description', $settings['tagline_'.app()->getLocale()] ?? __('app.site_subtitle'))">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('title', $settings['org_name'] ?? __('app.site_name'))">
    <meta property="og:description" content="@yield('meta_description', $settings['tagline_'.app()->getLocale()] ?? __('app.site_subtitle'))">
    <meta property="og:type" content="website">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:site_name" content="{{ $settings['org_name'] ?? __('app.site_name') }}">
    @if(!empty($settings['og_image']))
    <meta property="og:image" content="{{ asset($settings['og_image']) }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    @endif

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $settings['org_name'] ?? __('app.site_name'))">
    <meta name="twitter:description" content="@yield('meta_description', $settings['tagline_'.app()->getLocale()] ?? __('app.site_subtitle'))">

    {{-- Google Fonts: preconnect + non-blocking load --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"></noscript>

    {{-- Bootstrap CSS: preload for faster render --}}
    <link rel="preload" as="style" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></noscript>

    {{-- Bootstrap Icons: load asynchronously --}}
    <link rel="preload" as="style" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"></noscript>

    {{-- Fallback: inject Bootstrap synchronously if JS disabled --}}
    <script>
        // Ensure Bootstrap CSS loaded (fallback for no-preload support)
        (function(){
            var s=document.createElement('link');
            s.rel='stylesheet';
            s.href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
            s.media='print';
            s.onload=function(){this.media='all'};
            // Only inject if not already loading
            if(!document.querySelector('link[href*="bootstrap@5.3.3"]')){document.head.appendChild(s);}
        })();
    </script>
    <style>
    @verbatim
        :root {
            --rt-green-950: #062c1b;
            --rt-green-900: #0b3b24;
            --rt-green-800: #14532d;
            --rt-green-600: #16a34a;
            --rt-green-500: #10b981;
            --rt-green-100: #dcfce7;
            --rt-green-50:  #f0fdf4;
            --rt-surface:   #f6faf7;
            --rt-border:    rgba(20, 83, 45, 0.09);
            --rt-shadow-sm: 0 4px 14px rgba(11, 59, 36, 0.05);
            --rt-shadow-md: 0 12px 30px rgba(11, 59, 36, 0.09);
            --rt-shadow-lg: 0 22px 48px rgba(11, 59, 36, 0.14);
        }

        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #1e293b;
            background-color: var(--rt-surface);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar-rt {
            background: rgba(255, 255, 255, 0.86);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--rt-border);
            transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1);
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
        }
        .navbar-rt.scrolled {
            background: rgba(255, 255, 255, 0.97);
            box-shadow: 0 8px 28px rgba(11, 59, 36, 0.08);
            padding-top: 0.45rem;
            padding-bottom: 0.45rem;
        }
        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--rt-green-800), var(--rt-green-500));
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 14px rgba(22, 163, 74, 0.28);
            transition: transform 0.3s ease;
        }
        .navbar-brand:hover .brand-mark { transform: rotate(-6deg) scale(1.06); }

        .nav-rt-link {
            position: relative;
            font-weight: 600;
            font-size: 0.9rem;
            color: #334155 !important;
            padding: 0.5rem 0.85rem !important;
            border-radius: 999px;
            transition: color 0.2s ease, background-color 0.2s ease;
        }
        .nav-rt-link:hover, .nav-rt-link.active {
            color: var(--rt-green-800) !important;
            background-color: var(--rt-green-50);
        }
        .nav-rt-link.active::after {
            content: '';
            position: absolute;
            bottom: 3px;
            left: 50%;
            transform: translateX(-50%);
            width: 18px;
            height: 2.5px;
            border-radius: 999px;
            background: var(--rt-green-600);
        }
        .dropdown-menu-rt {
            border: 1px solid var(--rt-border);
            border-radius: 1rem;
            padding: 0.5rem;
            box-shadow: var(--rt-shadow-lg);
            min-width: 245px;
            animation: dropFade 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .dropdown-menu-rt .dropdown-item {
            border-radius: 0.65rem;
            padding: 0.55rem 0.8rem;
            font-size: 0.88rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            transition: background-color 0.18s ease, transform 0.18s ease;
        }
        .dropdown-menu-rt .dropdown-item:hover {
            background-color: var(--rt-green-50);
            color: var(--rt-green-800);
            transform: translateX(3px);
        }
        .lang-pill {
            background: #f1f5f9;
            padding: 3px;
            border-radius: 999px;
            display: inline-flex;
            gap: 2px;
        }
        .lang-pill a {
            font-size: 0.76rem;
            font-weight: 700;
            padding: 0.28rem 0.65rem;
            border-radius: 999px;
            text-decoration: none;
            color: #475569;
            transition: all 0.2s ease;
        }
        .lang-pill a.active {
            background: var(--rt-green-800);
            color: #fff;
            box-shadow: 0 2px 8px rgba(20, 83, 45, 0.25);
        }

        /* Hero & Page Headers */
        .hero-section {
            position: relative;
            background: radial-gradient(circle at 15% 20%, rgba(32, 201, 151, 0.28), transparent 45%),
                        radial-gradient(circle at 85% 80%, rgba(16, 185, 129, 0.25), transparent 45%),
                        linear-gradient(135deg, #072d1c 0%, #0f5132 52%, #15803d 100%);
            color: #fff;
            overflow: hidden;
        }
        .hero-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(40px);
            opacity: 0.35;
            pointer-events: none;
            animation: floatOrb 9s ease-in-out infinite alternate;
        }
        .hero-orb-1 { width: 320px; height: 320px; background: #34d399; top: -100px; right: -60px; }
        .hero-orb-2 { width: 240px; height: 240px; background: #fde047; bottom: -80px; left: 5%; animation-delay: -4s; opacity: 0.16; }

        .page-hero {
            position: relative;
            background: linear-gradient(135deg, #ffffff 0%, #effaf3 100%);
            border-bottom: 1px solid var(--rt-border);
            overflow: hidden;
        }
        .page-hero::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(22, 163, 74, 0.12), transparent 70%);
            pointer-events: none;
        }

        /* Cards & Surfaces */
        .section-title { font-weight: 800; color: var(--rt-green-900); letter-spacing: -0.02em; }
        .card-rt {
            background: #ffffff;
            border: 1px solid var(--rt-border);
            border-radius: 1.25rem;
            box-shadow: var(--rt-shadow-sm);
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.32s ease, border-color 0.32s ease;
        }
        .card-hover:hover {
            transform: translateY(-6px);
            box-shadow: var(--rt-shadow-lg) !important;
            border-color: rgba(22, 163, 74, 0.28);
        }
        .img-zoom-wrap { overflow: hidden; position: relative; }
        .img-zoom-wrap img { transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1); }
        .card-hover:hover .img-zoom-wrap img { transform: scale(1.06); }

        .badge-soft-green {
            background-color: var(--rt-green-100);
            color: var(--rt-green-800);
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 999px;
        }
        .icon-box {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: var(--rt-green-50);
            color: var(--rt-green-600);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            border: 1px solid rgba(22, 163, 74, 0.14);
        }

        .btn-rt {
            border-radius: 999px;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-rt:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(22, 163, 74, 0.22); }
        .btn-rt:active { transform: translateY(0) scale(0.98); }

        /* Scroll Reveal Animations (Progressive Enhancement) */
        .js-anim .reveal {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1), transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }
        .js-anim .reveal.reveal-left { transform: translateX(-28px); }
        .js-anim .reveal.reveal-right { transform: translateX(28px); }
        .js-anim .reveal.reveal-scale { transform: scale(0.95); }
        .js-anim .reveal.is-visible {
            opacity: 1;
            transform: translate(0, 0) scale(1);
        }

        .hero-animate { animation: heroEnter 0.75s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .hero-animate-delay { animation: heroEnter 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.15s both; }

        /* Back to top */
        .btn-back-top {
            position: fixed;
            right: 22px;
            bottom: 22px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--rt-green-800);
            color: #fff;
            border: none;
            box-shadow: 0 10px 24px rgba(11, 59, 36, 0.28);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transform: translateY(12px);
            transition: all 0.28s ease;
            z-index: 1030;
        }
        .btn-back-top.show { opacity: 1; pointer-events: auto; transform: translateY(0); }
        .btn-back-top:hover { background: var(--rt-green-600); transform: translateY(-3px); }

        footer {
            background: linear-gradient(180deg, #092417 0%, #05180f 100%);
            color: #cbd5e1;
        }
        footer a { color: #a7f3d0; text-decoration: none; transition: color 0.18s ease; }
        footer a:hover { color: #ffffff; text-decoration: none; }

        @keyframes heroEnter {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes dropFade {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes floatOrb {
            from { transform: translate(0, 0) scale(1); }
            to { transform: translate(-22px, 18px) scale(1.08); }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
            .js-anim .reveal { opacity: 1; transform: none; }
        }

        ::selection { background: #bbf7d0; color: #052e16; }

        body {
            background:
                radial-gradient(ellipse 80% 50% at 0% -10%, rgba(16, 185, 129, 0.08), transparent 50%),
                radial-gradient(ellipse 60% 40% at 100% 0%, rgba(20, 83, 45, 0.05), transparent 45%),
                var(--rt-surface);
        }

        .hero-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.07) 1px, transparent 1px);
            background-size: 52px 52px;
            mask-image: radial-gradient(ellipse at 28% 40%, #000 15%, transparent 72%);
            -webkit-mask-image: radial-gradient(ellipse at 28% 40%, #000 15%, transparent 72%);
            pointer-events: none;
        }
        .py-lg-6 { padding-top: 4.5rem; padding-bottom: 4.5rem; }

        .form-control, .form-select {
            border-radius: 0.9rem;
            border-color: rgba(20, 83, 45, 0.14);
            background-color: #fff;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .form-control:not(.form-control-sm), .form-select:not(.form-select-sm) {
            padding: 0.7rem 0.95rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.14);
        }
        .form-label { font-weight: 600; font-size: 0.88rem; color: #334155; }

        .btn { border-radius: 999px; font-weight: 600; }
        .btn-success {
            background: linear-gradient(180deg, #22c55e 0%, #16a34a 100%);
            border: none;
            box-shadow: 0 8px 18px rgba(22, 163, 74, 0.22);
        }
        .btn-success:hover, .btn-success:focus {
            background: linear-gradient(180deg, #16a34a 0%, #15803d 100%);
        }
        .btn-outline-success { border-radius: 999px; font-weight: 600; }
        .btn-outline-light { backdrop-filter: blur(8px); }

        .card {
            border: 1px solid var(--rt-border);
            border-radius: 1.25rem;
        }
        .alert { border-radius: 1rem; }
        .table thead th {
            font-size: 0.75rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 700;
            border-bottom-color: var(--rt-border);
        }
        .table { --bs-table-bg: transparent; }
        .modal-content { border: 0; border-radius: 1.25rem; overflow: hidden; }

        .glass-card {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 24px 50px rgba(5, 24, 15, 0.28);
        }

        footer.site-footer {
            position: relative;
        }
        footer.site-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #34d399, #fde047, #16a34a);
        }

        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: #fff;
                border: 1px solid var(--rt-border);
                border-radius: 1.15rem;
                padding: 0.85rem;
                margin-top: 0.75rem;
                box-shadow: var(--rt-shadow-md);
            }
            .lang-pill { margin-bottom: 0.25rem; }
        }
    @endverbatim
    </style>
    {{-- AI Discoverability --}}
    <link rel="alternate" type="text/plain" title="LLMs.txt" href="{{ route('llms') }}">

    {{-- JSON-LD: Organization structured data for AI & search engines --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "GovernmentOrganization",
        "name": "{{ $settings['org_name'] ?? 'RT 05 Villa Balaraja' }}",
        "description": "{{ $settings['tagline_'.app()->getLocale()] ?? '' }}",
        "url": "{{ url('/') }}",
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "{{ $settings['contact_address'] ?? '' }}",
            "addressLocality": "{{ $settings['org_area'] ?? 'Desa Saga, Kec. Balaraja' }}",
            "addressRegion": "Banten",
            "addressCountry": "ID"
        },
        "telephone": "{{ $settings['contact_phone'] ?? '' }}",
        "email": "{{ $settings['contact_email'] ?? '' }}",
        "sameAs": []
    }
    </script>
    @stack('jsonld')

    <script>document.documentElement.classList.add('js-anim');</script>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light sticky-top navbar-rt" id="mainNav">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark d-flex align-items-center gap-2 me-lg-4" href="{{ route('home') }}">
                <span class="brand-mark"><i class="bi bi-tree-fill"></i></span>
                <span class="lh-sm">
                    <span class="d-block fs-6 fw-bold text-success">{{ $settings['org_name'] ?? 'RT 05 Villa Balaraja' }}</span>
                    <small class="text-muted fw-medium d-block" style="font-size: 0.7rem;">RW 06 · Desa Saga</small>
                </span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link nav-rt-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            {{ __('app.nav.home') }}
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link nav-rt-link dropdown-toggle {{ request()->routeIs('programs.*') || request()->is('halaman/*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ __('app.nav.profile') }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-rt">
                            <li><a class="dropdown-item" href="{{ route('page', 'tentang') }}"><i class="bi bi-info-circle text-success"></i>{{ __('app.nav.about') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('programs.index') }}"><i class="bi bi-kanban text-success"></i>{{ __('app.nav.programs') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('page', 'pengelolaan-limbah') }}"><i class="bi bi-recycle text-success"></i>{{ __('app.nav.waste') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('page', 'replikasi') }}"><i class="bi bi-diagram-3 text-success"></i>{{ __('app.nav.replication') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('page', 'sai') }}"><i class="bi bi-lightning-charge text-success"></i>{{ __('app.nav.sai') }}</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link nav-rt-link dropdown-toggle {{ request()->routeIs('cash.public') || request()->routeIs('data.index') || request()->routeIs('surveys.public') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ __('app.nav.transparency') }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-rt">
                            <li><a class="dropdown-item" href="{{ route('cash.public') }}"><i class="bi bi-wallet2 text-success"></i>{{ __('app.nav.cash') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('data.index') }}"><i class="bi bi-graph-up-arrow text-success"></i>{{ __('app.nav.data') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('surveys.public') }}"><i class="bi bi-clipboard2-check text-success"></i>{{ __('app.nav.surveys') }}</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link nav-rt-link {{ request()->routeIs('documents.public') ? 'active' : '' }}" href="{{ route('documents.public') }}">
                            {{ __('app.nav.documents') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link nav-rt-link {{ request()->routeIs('gallery.index') ? 'active' : '' }}" href="{{ route('gallery.index') }}">
                            {{ __('app.nav.gallery') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link nav-rt-link {{ request()->routeIs('contact.index') ? 'active' : '' }}" href="{{ route('contact.index') }}">
                            {{ __('app.nav.contact') }}
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 pt-2 pt-lg-0">
                    <div class="lang-pill" role="group" aria-label="Language switcher">
                        <a href="{{ request()->fullUrlWithQuery(['lang' => 'id']) }}" class="{{ app()->getLocale() === 'id' ? 'active' : '' }}">ID</a>
                        <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                    </div>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-dark btn-rt px-3">
                            <i class="bi bi-speedometer2 me-1"></i>{{ __('app.nav.admin') }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-success btn-rt px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i>{{ __('app.common.login') }}
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success border-0 shadow-sm rounded-4 alert-dismissible fade show hero-animate" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger border-0 shadow-sm rounded-4 alert-dismissible fade show hero-animate" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <button type="button" class="btn-back-top" id="backToTop" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up"></i>
    </button>

    <footer class="site-footer mt-5 pt-5 pb-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-mark"><i class="bi bi-tree-fill"></i></span>
                        <div>
                            <h5 class="text-white fw-bold mb-0">{{ $settings['org_name'] ?? 'RT 05 Villa Balaraja' }}</h5>
                            <small class="text-success-emphasis" style="color: #86efac !important;">{{ $settings['org_area'] ?? 'RW 06, Desa Saga, Kec. Balaraja' }}</small>
                        </div>
                    </div>
                    <p class="small text-secondary mb-0">{{ $settings['contact_address'] ?? '' }}</p>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-white fw-bold mb-3">Navigasi Cepat</h6>
                    <div class="row row-cols-2 g-2 small">
                        <div class="col"><a href="{{ route('programs.index') }}"><i class="bi bi-chevron-right me-1"></i>{{ __('app.nav.programs') }}</a></div>
                        <div class="col"><a href="{{ route('cash.public') }}"><i class="bi bi-chevron-right me-1"></i>{{ __('app.nav.cash') }}</a></div>
                        <div class="col"><a href="{{ route('documents.public') }}"><i class="bi bi-chevron-right me-1"></i>{{ __('app.nav.documents') }}</a></div>
                        <div class="col"><a href="{{ route('data.index') }}"><i class="bi bi-chevron-right me-1"></i>{{ __('app.nav.data') }}</a></div>
                        <div class="col"><a href="{{ route('surveys.public') }}"><i class="bi bi-chevron-right me-1"></i>{{ __('app.nav.surveys') }}</a></div>
                        <div class="col"><a href="{{ route('sitemap') }}"><i class="bi bi-chevron-right me-1"></i>Sitemap XML</a></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-white fw-bold mb-3">Kontak & Donasi CSR</h6>
                    <p class="small mb-1"><i class="bi bi-telephone me-2 text-success"></i>{{ $settings['contact_phone'] ?? '-' }}</p>
                    <p class="small mb-3"><i class="bi bi-envelope me-2 text-success"></i>{{ $settings['contact_email'] ?? '-' }}</p>
                    <div class="p-3 rounded-4 border border-success border-opacity-25 bg-white bg-opacity-10 small">
                        <div class="fw-bold text-white">{{ $settings['bank_name'] ?? 'Bank' }} · {{ $settings['bank_account_number'] ?? '-' }}</div>
                        <div style="color: #bbf7d0;">a.n. {{ $settings['bank_account_holder'] ?? '-' }}</div>
                    </div>
                </div>
            </div>
            <hr class="border-secondary border-opacity-25 my-4">
            <div class="d-flex flex-wrap justify-content-between small text-secondary">
                <span>&copy; {{ date('Y') }} {{ $settings['org_name'] ?? 'RT 05 Villa Balaraja' }}. All rights reserved.</span>
                <span>Tata Kelola Lingkungan Hijau & Transparan</span>
            </div>
        </div>
    </footer>

    {{-- Bootstrap JS: defer so it doesn't block rendering --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>

    {{-- Chart.js: only load on pages that need it --}}
    @stack('chartjs')

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const nav = document.getElementById('mainNav');
        const backTop = document.getElementById('backToTop');
        const onScroll = () => {
            if (window.scrollY > 24) {
                nav?.classList.add('scrolled');
                backTop?.classList.add('show');
            } else {
                nav?.classList.remove('scrolled');
                backTop?.classList.remove('show');
            }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        backTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

        // Stagger children delays automatically
        document.querySelectorAll('.stagger-children').forEach(container => {
            Array.from(container.children).forEach((child, idx) => {
                if (child.classList.contains('reveal')) {
                    child.style.transitionDelay = `${Math.min(idx * 85, 420)}ms`;
                }
            });
        });

        // IntersectionObserver for scroll reveal
        const reveals = document.querySelectorAll('.reveal');
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });
            reveals.forEach(el => observer.observe(el));
        } else {
            reveals.forEach(el => el.classList.add('is-visible'));
        }

        // Animated numeric counters
        const counters = document.querySelectorAll('.count-up');
        if ('IntersectionObserver' in window && counters.length) {
            const animateCounter = (el) => {
                const target = parseFloat(el.dataset.target || '0');
                const decimals = parseInt(el.dataset.decimals || '0', 10);
                const prefix = el.dataset.prefix || '';
                const suffix = el.dataset.suffix || '';
                const duration = 900;
                const start = performance.now();
                const step = (now) => {
                    const progress = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const val = target * eased;
                    const formatted = decimals > 0
                        ? val.toFixed(decimals)
                        : Math.round(val).toLocaleString('id-ID');
                    el.textContent = prefix + formatted + suffix;
                    if (progress < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            };
            const cObs = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        cObs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.25 });
            counters.forEach(c => cObs.observe(c));
        }
    });
    </script>
    @stack('scripts')
</body>
</html>
