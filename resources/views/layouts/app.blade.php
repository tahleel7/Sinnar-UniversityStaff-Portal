<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology')</title>
    <meta name="description" content="@yield('meta_description', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين بكلية الفجر للعلوم والتكنولوجيا — منصة متكاملة لإدارة البيانات الأكاديمية والإنتاج البحثي والمشاريع العلمية.' : 'The official Faculty and Researchers Portal of Al Fajr College of Science and Technology.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Fonts: Tajawal & Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary-navy:       #0d2b4d;
            --primary-navy-dark:  #081c33;
            --primary-blue:       #0056b3;
            --primary-blue-mid:   #09488a;
            --primary-blue-light: #1877f2;
            --primary-gold:       #e5a823;
            --primary-gold-hover: #d49712;
            --accent-gold-line:   #f5be38;
            --bg-light:           #edf3f9;
            --white:              #ffffff;
            --card-border:        #d9e5f0;
            --text-dark:          #1a2a3a;
            --text-muted:         #5f738a;
            --text-light:         #8c9ba5;
            --radius-card:        20px;
            --radius-btn:         10px;
            --radius-pill:        30px;
            --shadow-subtle:      0 8px 24px rgba(13, 43, 77, 0.06);
            --shadow-hover:       0 14px 34px rgba(13, 43, 77, 0.12);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: {{ app()->getLocale() === 'ar' ? "'Tajawal', sans-serif" : "'Plus Jakarta Sans', sans-serif" }};
            background-color: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* ── Header Navbar (Exact Replica of Reference) ── */
        .fajr-navbar {
            background: var(--white);
            box-shadow: 0 2px 16px rgba(13, 43, 77, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(217, 229, 240, 0.8);
        }
        .fajr-nav-container {
            max-width: 1400px;
            margin: auto;
            padding: 0.85rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
        }

        /* Right / Start: Brand Logo */
        .fajr-brand {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            text-decoration: none;
        }
        .fajr-logo-icon {
            width: 46px;
            height: 46px;
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--primary-blue-mid) 100%);
            border-radius: 12px;
            border: 2px solid var(--primary-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(13, 43, 77, 0.15);
            flex-shrink: 0;
        }
        .fajr-logo-icon svg {
            width: 28px;
            height: 28px;
            fill: none;
            stroke: var(--primary-gold);
            stroke-width: 2;
        }
        .fajr-brand-text {
            display: flex;
            flex-direction: column;
        }
        .fajr-brand-title {
            font-size: 1.08rem;
            font-weight: 800;
            color: var(--primary-navy);
            line-height: 1.25;
        }
        .fajr-brand-subtitle {
            font-size: 0.78rem;
            color: var(--primary-blue-mid);
            font-weight: 600;
        }

        /* Center: Nav Links */
        .fajr-nav-menu {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            list-style: none;
        }
        .fajr-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.5rem 1.15rem;
            border-radius: var(--radius-pill);
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--primary-navy);
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .fajr-nav-link:hover {
            color: var(--primary-blue);
            background: rgba(0, 86, 179, 0.06);
        }
        .fajr-nav-link.active {
            background: var(--primary-blue-mid);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(9, 72, 138, 0.25);
        }

        /* Left / End: Actions */
        .fajr-nav-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .btn-lang-pill {
            background: var(--white);
            border: 1.5px solid var(--card-border);
            padding: 0.45rem 1rem;
            border-radius: var(--radius-pill);
            font-size: 0.88rem;
            font-weight: 800;
            color: var(--primary-navy);
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }
        .btn-lang-pill:hover {
            background: var(--bg-light);
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }
        .btn-fajr-gold {
            background: linear-gradient(135deg, var(--primary-gold) 0%, #f7c03d 100%);
            color: var(--primary-navy-dark);
            font-weight: 800;
            font-size: 0.92rem;
            padding: 0.55rem 1.35rem;
            border-radius: var(--radius-pill);
            text-decoration: none;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(229, 168, 35, 0.35);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.25s ease;
        }
        .btn-fajr-gold:hover {
            background: linear-gradient(135deg, #df9f14 0%, #ebb22e 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(229, 168, 35, 0.45);
            color: var(--primary-navy-dark);
        }

        main { flex: 1; }

        /* ── Signature Wave Hero Styles ── */
        .hero-wave-wrapper {
            background-color: #071f3a;
            background-image: 
                linear-gradient(135deg, rgba(7, 31, 58, 0.90) 0%, rgba(13, 56, 102, 0.82) 45%, rgba(10, 40, 75, 0.92) 100%),
                url("{{ asset('images/fajr-building.jpg') }}");
            background-size: cover;
            background-position: center 35%;
            background-repeat: no-repeat;
            position: relative;
            color: var(--white);
            overflow: hidden;
            padding: 3.5rem 0 6rem;
        }
        .hero-wave-wrapper::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 20% 40%, rgba(0, 86, 179, 0.35) 0%, transparent 60%);
            pointer-events: none;
            z-index: 1;
        }
        .hero-wave-container {
            max-width: 1400px;
            margin: auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            position: relative;
            z-index: 2;
        }
        .hero-campus-image-card {
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.35);
            border: 4px solid rgba(255, 255, 255, 0.15);
            height: 340px;
        }
        .hero-campus-image-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .hero-text-content {
            text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        }
        .hero-main-title {
            font-size: clamp(2rem, 3.5vw, 3rem);
            font-weight: 900;
            color: var(--white);
            line-height: 1.25;
            margin-bottom: 0.75rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        .hero-sub-title {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, 0.88);
            line-height: 1.7;
            margin-bottom: 1.75rem;
            max-width: 580px;
        }
        .hero-cta-buttons {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .btn-cta-gold {
            background: linear-gradient(135deg, var(--primary-gold) 0%, #f7c03d 100%);
            color: var(--primary-navy-dark);
            font-weight: 800;
            font-size: 1rem;
            padding: 0.8rem 1.8rem;
            border-radius: var(--radius-pill);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            box-shadow: 0 6px 18px rgba(229, 168, 35, 0.4);
            transition: all 0.25s ease;
        }
        .btn-cta-gold:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 26px rgba(229, 168, 35, 0.55);
            color: var(--primary-navy-dark);
        }
        .btn-cta-outline {
            background: rgba(255, 255, 255, 0.08);
            color: var(--white);
            border: 2px solid rgba(255, 255, 255, 0.7);
            font-weight: 800;
            font-size: 1rem;
            padding: 0.75rem 1.8rem;
            border-radius: var(--radius-pill);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.25s ease;
            backdrop-filter: blur(6px);
        }
        .btn-cta-outline:hover {
            background: var(--white);
            color: var(--primary-navy);
            border-color: var(--white);
            transform: translateY(-3px);
        }

        /* ── Wave Divider SVG (Exact Wave from Mockup Image 2) ── */
        .hero-curved-wave {
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
            z-index: 1;
        }
        .hero-curved-wave svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 75px;
        }
        .wave-fill-bg {
            fill: var(--bg-light);
        }
        .wave-accent-stroke {
            fill: none;
            stroke: var(--primary-gold);
            stroke-width: 4;
        }

        /* ── Clean Unified Footer ── */
        .fajr-footer-bar {
            background: var(--white);
            border-top: 1px solid var(--card-border);
            padding: 1.5rem 2rem;
            text-align: center;
            color: var(--primary-navy);
            font-weight: 700;
            font-size: 0.95rem;
            margin-top: 4rem;
        }
        .fajr-footer-bar a {
            color: var(--primary-blue-mid);
            text-decoration: none;
        }

        /* ── Reusable Component Design System ── */
        .container {
            max-width: 1360px;
            margin: 0 auto;
            padding: 0 1.5rem;
            width: 100%;
        }
        .section-sm {
            padding: 2.5rem 0;
        }

        /* ── Page Sub-Hero Banner ── */
        .page-hero-banner {
            background: linear-gradient(135deg, #071f3a 0%, #0d3866 50%, #155592 100%);
            color: var(--white);
            padding: 2.5rem 0 3.25rem;
            position: relative;
            overflow: hidden;
            border-bottom: 3px solid var(--primary-gold);
        }
        .page-hero-banner .breadcrumbs {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.75);
            margin-bottom: 0.75rem;
        }
        .page-hero-banner .breadcrumbs a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: color 0.2s;
        }
        .page-hero-banner .breadcrumbs a:hover {
            color: var(--primary-gold);
        }
        .page-hero-banner h1 {
            font-size: clamp(1.8rem, 2.5vw, 2.4rem);
            font-weight: 900;
            margin-bottom: 0.4rem;
            color: var(--white);
        }
        .page-hero-banner p {
            color: rgba(255, 255, 255, 0.85);
            font-size: 1rem;
            max-width: 700px;
        }

        /* ── Form Controls & Search Bar ── */
        .search-wrapper {
            background: var(--white);
            border: 1.5px solid var(--card-border);
            border-radius: var(--radius-card);
            padding: 1.25rem 1.5rem;
            box-shadow: var(--shadow-subtle);
        }
        .search-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-icon {
            position: absolute;
            {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 1rem;
            color: var(--text-light);
            font-size: 0.95rem;
            pointer-events: none;
        }
        .form-control {
            width: 100%;
            padding: 0.7rem 1.15rem;
            padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 2.75rem;
            background: var(--white);
            border: 1.5px solid var(--card-border);
            border-radius: 12px;
            font-size: 0.92rem;
            color: var(--text-dark);
            font-family: inherit;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.12);
        }
        select.form-control {
            padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 1rem;
            cursor: pointer;
        }

        /* ── Buttons ── */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.65rem 1.35rem;
            border-radius: 12px;
            font-size: 0.92rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all 0.2s ease;
            font-family: inherit;
        }
        .btn-navy {
            background: var(--primary-navy);
            color: var(--white);
        }
        .btn-navy:hover {
            background: var(--primary-blue-mid);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(13, 43, 77, 0.2);
        }
        .btn-primary {
            background: var(--primary-blue-mid);
            color: var(--white);
        }
        .btn-primary:hover {
            background: var(--primary-blue);
            color: var(--white);
            transform: translateY(-2px);
        }
        .btn-gold {
            background: linear-gradient(135deg, var(--primary-gold) 0%, #f7c03d 100%);
            color: var(--primary-navy-dark);
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #df9f14 0%, #ebb22e 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(229, 168, 35, 0.4);
        }
        .btn-outline {
            background: var(--white);
            border: 1.5px solid var(--card-border);
            color: var(--text-dark);
        }
        .btn-outline:hover {
            background: var(--bg-light);
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }
        .btn-sm {
            padding: 0.4rem 0.85rem;
            font-size: 0.82rem;
            border-radius: 8px;
        }
        .btn-circle {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            color: var(--primary-blue);
            transition: all 0.25s ease;
        }
        .btn-circle:hover {
            background: var(--primary-blue);
            color: var(--white);
            transform: scale(1.08);
        }

        /* ── Grid Layouts ── */
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }
        .grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        /* ── Faculty Cards ── */
        .faculty-card {
            background: var(--white);
            border: 1.5px solid var(--card-border);
            border-radius: var(--radius-card);
            overflow: hidden;
            box-shadow: var(--shadow-subtle);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .faculty-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
            border-color: var(--primary-gold);
        }
        .faculty-card-photo {
            height: 230px;
            width: 100%;
            overflow: hidden;
            position: relative;
            background: linear-gradient(135deg, #0d2b4d 0%, #155592 100%);
        }
        .faculty-card-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            transition: transform 0.4s ease;
        }
        .faculty-card:hover .faculty-card-photo img {
            transform: scale(1.05);
        }
        .faculty-card-body {
            padding: 1.5rem 1.35rem 1rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .faculty-card-name {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--primary-navy);
            margin-bottom: 0.35rem;
            line-height: 1.3;
        }
        .faculty-card-rank {
            font-size: 0.85rem;
            color: var(--primary-blue-mid);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            margin-bottom: 0.35rem;
        }
        .faculty-card-dept {
            font-size: 0.82rem;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 0.4rem;
            margin-bottom: 0.75rem;
        }
        .faculty-card-interests {
            display: flex;
            flex-wrap: wrap;
            gap: 0.35rem;
            margin-top: auto;
            padding-top: 0.75rem;
        }
        .faculty-card-footer {
            padding: 0.9rem 1.35rem 1.25rem;
            border-top: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem;
            background: #fafcff;
        }

        /* ── Department & Publication Cards ── */
        .dept-card-box {
            background: var(--white);
            border: 1.5px solid var(--card-border);
            border-radius: var(--radius-card);
            padding: 1.75rem 1.5rem;
            box-shadow: var(--shadow-subtle);
            text-decoration: none;
            color: inherit;
            transition: all 0.25s ease;
            display: flex;
            flex-direction: column;
        }
        .dept-card-box:hover {
            border-color: var(--primary-gold);
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }

        .pub-item-card {
            background: var(--white);
            border: 1.5px solid var(--card-border);
            border-radius: var(--radius-card);
            padding: 1.75rem;
            box-shadow: var(--shadow-subtle);
            transition: all 0.25s ease;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            position: relative;
        }
        .pub-item-card:hover {
            border-color: var(--primary-blue);
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }

        /* ── Badges & Tags ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.75rem;
            border-radius: var(--radius-pill);
            font-size: 0.78rem;
            font-weight: 800;
        }
        .badge-verified {
            background: #d1fae5;
            color: #065f46;
        }
        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .badge-draft {
            background: #f1f5f9;
            color: #475569;
        }
        .tag {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.65rem;
            border-radius: 6px;
            font-size: 0.76rem;
            font-weight: 600;
        }
        .tag-navy {
            background: #eff6ff;
            color: var(--primary-blue-mid);
            border: 1px solid #dbeafe;
        }

        /* ── Alerts ── */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.92rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }
        .alert-success { background: #d1fae5; color: #065f46; border: 1.5px solid #a7f3d0; }
        .alert-danger, .alert-error { background: #fee2e2; color: #991b1b; border: 1.5px solid #fecaca; }
        .alert-warning { background: #fef3c7; color: #92400e; border: 1.5px solid #fde68a; }
        .alert-info { background: #dbeafe; color: #1e40af; border: 1.5px solid #bfdbfe; }

        @media (max-width: 992px) {
            .hero-wave-container { grid-template-columns: 1fr; gap: 2rem; }
            .hero-campus-image-card { height: 260px; }
            .fajr-nav-menu { display: none; }
            .grid-3 { grid-template-columns: repeat(2, 1fr); }
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 640px) {
            .grid-3, .grid-2, .grid-4 { grid-template-columns: 1fr; }
            .search-row { flex-direction: column; align-items: stretch; }
        }
    </style>
    @stack('styles')
</head>
<body>

    {{-- ── Top Navigation Bar (matching image 2) ── --}}
    <nav class="fajr-navbar">
        <div class="fajr-nav-container">
            {{-- Right: Logo and College Name --}}
            <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}" class="fajr-brand">
                <div class="fajr-logo-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 4.5V20M12 4.5C10 3 6 3 2 4.5V19C6 17.5 10 17.5 12 19M12 4.5C14 3 18 3 22 4.5V19C18 17.5 14 17.5 12 19" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 1V3M8 2L9 4M16 2L15 4" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="fajr-brand-text">
                    <span class="fajr-brand-title">{{ app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس' : 'Faculty Portal' }}</span>
                    <span class="fajr-brand-subtitle">{{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College of Science and Technology' }}</span>
                </div>
            </a>

            {{-- Center: Links --}}
            <ul class="fajr-nav-menu">
                <li>
                    <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}" class="fajr-nav-link {{ request()->routeIs('public.home') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        {{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" class="fajr-nav-link {{ request()->routeIs('public.faculty*') ? 'active' : '' }}">
                        {{ app()->getLocale() === 'ar' ? 'دليل أعضاء التدريس' : 'Faculty Directory' }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('public.departments.index', ['locale' => app()->getLocale()]) }}" class="fajr-nav-link {{ request()->routeIs('public.departments*') ? 'active' : '' }}">
                        {{ app()->getLocale() === 'ar' ? 'الأقسام الأكاديمية' : 'Departments' }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('public.publications.index', ['locale' => app()->getLocale()]) }}" class="fajr-nav-link {{ request()->routeIs('public.publications*') ? 'active' : '' }}">
                        {{ app()->getLocale() === 'ar' ? 'الكليات والمنشورات' : 'Publications' }}
                    </a>
                </li>
            </ul>

            {{-- Left: Language Switcher & Login Button --}}
            <div class="fajr-nav-actions">
                <a href="{{ route('language.switch', ['locale' => app()->getLocale() === 'ar' ? 'en' : 'ar']) }}" class="btn-lang-pill">
                    <i class="fas fa-globe"></i>
                    {{ app()->getLocale() === 'ar' ? 'EN' : 'العربية' }}
                </a>

                @auth
                    <a href="{{ auth()->user()->isSuperAdmin() || auth()->user()->canReviewProfiles() ? route('admin.dashboard', ['locale' => app()->getLocale()]) : route('faculty.dashboard', ['locale' => app()->getLocale()]) }}" class="btn-fajr-gold">
                        <i class="fas fa-user-circle"></i>
                        {{ app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard' }}
                    </a>
                @else
                    <a href="{{ route('login', ['locale' => app()->getLocale()]) }}" class="btn-fajr-gold">
                        <i class="fas fa-sign-in-alt"></i>
                        {{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Sign In' }}
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Main Content Slot --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer matching image --}}
    <footer class="fajr-footer-bar">
        <div style="display:flex; align-items:center; justify-content:center; gap:.5rem;">
            <i class="fas fa-graduation-cap" style="color:var(--primary-gold); font-size:1.1rem;"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا .. نحو مستقبل أفضل' : 'Al Fajr College of Science and Technology .. Towards a Better Future' }}</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
