<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology')</title>

    {{-- Google Fonts: Exact match with fath-school.online (Cairo, Tajawal, Plus Jakarta Sans, Fira Code) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800;900&family=Fira+Code:wght@500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        [dir="rtl"], [dir="rtl"] body {
            font-family: 'Tajawal', sans-serif;
        }
        [dir="rtl"] h1, [dir="rtl"] h2, [dir="rtl"] h3, [dir="rtl"] h4, [dir="rtl"] h5, [dir="rtl"] h6, [dir="rtl"] .font-heading {
            font-family: 'Cairo', sans-serif;
        }
        [dir="ltr"], [dir="ltr"] body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        [dir="ltr"] h1, [dir="ltr"] h2, [dir="ltr"] h3, [dir="ltr"] h4, [dir="ltr"] h5, [dir="ltr"] h6, [dir="ltr"] .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-numeric {
            font-family: 'Fira Code', monospace;
        }

        :root {
            --primary-navy:       #0b1f3a;
            --primary-navy-dark:  #071527;
            --primary-blue:       #1e4f8a;
            --primary-blue-mid:   #132f54;
            --primary-blue-light: #2563eb;
            --primary-gold:       #0284c7;
            --primary-gold-hover: #0369a1;
            --primary-gold-light: #38bdf8;
            --smart-blue:         #0284c7;
            --smart-blue-light:   #38bdf8;
            --uni-gold-gradient:  linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            --bg-light:           #f8fafc;
            --white:              #ffffff;
            --card-border:        #e2e8f0;
            --text-dark:          #0f172a;
            --text-muted:         #64748b;
            --text-light:         #cbd5e1;
            --radius-card:        20px;
            --radius-pill:        30px;
            --shadow-subtle:      0 8px 24px rgba(11, 31, 58, 0.06);
            --shadow-hover:       0 16px 36px rgba(11, 31, 58, 0.12);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* ── University Utility Topbar (Signature Smart Blue Luxury Gradient) ── */
        .neelain-topbar {
            background-color: #0369a1;
            background-image: linear-gradient(135deg, #02598b 0%, #0284c7 50%, #0369a1 100%);
            color: #ffffff;
            font-size: 0.82rem;
            padding: 0.42rem 0;
            position: relative;
            z-index: 1001;
            border-bottom: 1.5px solid rgba(255, 255, 255, 0.22);
            box-shadow: 0 4px 16px rgba(2, 132, 199, 0.25);
        }
        .neelain-topbar-container {
            max-width: 1840px;
            width: 97%;
            margin: auto;
            padding: 0 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
        }
        .neelain-portals-links {
            display: flex;
            align-items: center;
            gap: 1rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .neelain-portals-links li {
            display: flex;
            align-items: center;
        }
        .neelain-portals-links li:not(:last-child)::after {
            content: '|';
            margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 1rem;
            color: rgba(255, 255, 255, 0.35);
            font-weight: 300;
        }
        .neelain-portals-links a {
            color: #e0f2fe;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.84rem;
            transition: all 0.2s ease;
        }
        .neelain-portals-links a:hover {
            color: #ffffff;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.6);
        }
        .neelain-portals-links .active-portal {
            font-weight: 900;
            color: #0369a1;
            background: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.8);
            padding: 0.22rem 0.85rem;
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }
        .neelain-topbar-right {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }
        .neelain-social-group {
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }
        .neelain-social-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            text-decoration: none;
            transition: all 0.25s ease;
        }
        .neelain-social-circle:hover {
            background: #ffffff;
            color: #0284c7;
            transform: scale(1.1);
        }
        .neelain-lang-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .neelain-lang-btn:hover {
            background: #ffffff;
            color: #0369a1;
        }

        /* ── Top Bar matching Mockup Images 1 & 3 ── */
        .fajr-topbar {
            background: var(--white);
            border-bottom: 1px solid var(--card-border);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(13, 43, 77, 0.04);
        }
        .fajr-topbar-inner {
            max-width: 1840px;
            width: 97%;
            margin: auto;
            padding: 0.5rem 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            white-space: nowrap;
        }

        /* Brand Block */
        .portal-brand-block {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            text-decoration: none;
        }
        .brand-logo-img {
            height: 48px;
            width: auto;
            max-width: 150px;
            object-fit: contain;
            display: block;
        }
        .brand-text-col {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .brand-portal-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--primary-navy);
            line-height: 1.25;
            letter-spacing: -0.01em;
        }
        .brand-college-sub {
            font-size: 0.78rem;
            color: #475569;
            font-weight: 600;
            line-height: 1.2;
        }

        /* Center Nav Menu */
        .portal-nav-pills {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .portal-nav-item a {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.42rem 0.95rem;
            border-radius: var(--radius-pill);
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--primary-navy);
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .portal-nav-item a:hover {
            color: #0284c7;
            background: rgba(2, 132, 199, 0.08);
        }
        .portal-nav-item.active a {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.42) !important;
        }
        .portal-nav-item.active a i {
            color: #ffffff !important;
        }

        /* User & Actions Block */
        .portal-user-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .bell-notify-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f0f5fa;
            border: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-navy);
            position: relative;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .bell-notify-btn:hover {
            background: #e2eefb;
            color: var(--primary-blue);
        }
        .notify-badge-count {
            position: absolute;
            top: -2px;
            {{ app()->getLocale() === 'ar' ? 'left: -2px' : 'right: -2px' }};
            background: #ef4444;
            color: white;
            font-size: 0.68rem;
            font-weight: 900;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
        }
        .btn-lang-switch {
            background: var(--white);
            border: 1.5px solid var(--card-border);
            padding: 0.4rem 0.85rem;
            border-radius: var(--radius-pill);
            font-size: 0.82rem;
            font-weight: 800;
            color: var(--primary-navy);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: all 0.2s ease;
        }
        .btn-lang-switch:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }
        .btn-nav-logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.45rem 0.95rem;
            height: 38px;
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff !important;
            border: none;
            border-radius: 12px;
            font-size: 0.82rem;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.3);
            transition: all 0.2s ease;
            text-decoration: none;
        }
        .btn-nav-logout:hover {
            background: linear-gradient(135deg, #0369a1 0%, #075985 100%);
            box-shadow: 0 6px 18px rgba(2, 132, 199, 0.45);
            transform: translateY(-1px);
            color: #ffffff !important;
        }
        .btn-nav-logout i {
            font-size: 0.9rem;
        }
        @media (max-width: 640px) {
            .btn-nav-logout span {
                display: none;
            }
            .btn-nav-logout {
                width: 38px;
                height: 38px;
                padding: 0;
                border-radius: 50%;
            }
        }
        .user-profile-pill {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.35rem 0.85rem 0.35rem 0.5rem;
            border-radius: var(--radius-pill);
            background: #f4f8fc;
            border: 1.5px solid var(--card-border);
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .user-profile-pill:hover {
            border-color: var(--primary-gold);
            background: #edf5fe;
        }
        .user-pill-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary-gold);
            background: var(--primary-navy);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.95rem;
        }
        .user-pill-info {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
            text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        }
        .user-pill-name {
            font-size: 0.86rem;
            font-weight: 800;
            color: var(--primary-navy);
        }
        .user-pill-role {
            font-size: 0.72rem;
            color: var(--text-muted);
            font-weight: 600;
        }

        /* ── Secondary Sub-Navigation for Inner Pages ── */
        .portal-subnav-bar {
            background: var(--white);
            border-bottom: 1px solid var(--card-border);
            box-shadow: 0 1px 3px rgba(13, 43, 77, 0.03);
            padding: 0.35rem 0;
            overflow: visible;
        }
        .portal-subnav-container {
            max-width: 1840px;
            width: 97%;
            margin: auto;
            padding: 0 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .subnav-tabs-group {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: nowrap;
        }
        .subnav-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.42rem 0.85rem;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 700;
            color: #475569;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .subnav-tab-btn:hover {
            color: var(--primary-navy);
            background: #f1f5f9;
        }
        .subnav-tab-btn.active {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.35);
        }
        .subnav-tab-btn.active i {
            color: #ffffff !important;
        }
        .subnav-tab-btn i {
            font-size: 0.82rem;
        }
        .subnav-actions-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: nowrap;
        }
        .subnav-action-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.38rem 0.85rem;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 700;
            color: #0369a1;
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
        }
        .subnav-action-btn:hover {
            background: #0284c7;
            color: #ffffff;
            border-color: #0284c7;
        }

        /* ── Global Container & Main ── */
        .portal-container {
            max-width: 1840px;
            width: 97%;
            margin: auto;
            padding: 1rem 1rem;
            flex: 1;
        }

        /* Cards, Buttons & Inputs */
        .fajr-card {
            background: var(--white);
            border: 1.5px solid var(--card-border);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-subtle);
            overflow: hidden;
            transition: all 0.25s ease;
        }
        .fajr-card-header {
            padding: 1.25rem 1.75rem;
            background: #fafcff;
            border-bottom: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .fajr-card-header h2, .fajr-card-header h3 {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--primary-navy);
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin: 0;
        }
        .fajr-card-body {
            padding: 1.75rem;
        }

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
        .btn-navy { background: var(--primary-navy); color: var(--white); }
        .btn-navy:hover { background: var(--primary-blue-mid); color: var(--white); transform: translateY(-2px); }
        .btn-gold { background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff !important; font-weight: 800; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.35); }
        .btn-gold:hover { background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); transform: translateY(-2px); box-shadow: 0 8px 22px rgba(2, 132, 199, 0.5); color: #ffffff !important; }
        .btn-outline { background: var(--white); border: 1.5px solid var(--card-border); color: var(--text-dark); }
        .btn-outline:hover { background: var(--bg-light); border-color: var(--primary-blue); color: var(--primary-blue); }
        .btn-sm { padding: 0.4rem 0.85rem; font-size: 0.82rem; border-radius: 8px; }
        .btn-danger { background: #ef4444; color: white; }
        .btn-danger:hover { background: #dc2626; }

        .form-group { margin-bottom: 1.35rem; }
        .form-label { display: block; font-size: 0.88rem; font-weight: 700; color: var(--primary-navy); margin-bottom: 0.45rem; }
        .form-label .required { color: var(--primary-gold); }
        .form-control {
            width: 100%;
            padding: 0.7rem 1rem;
            background: var(--white);
            border: 1.5px solid var(--card-border);
            border-radius: 12px;
            font-size: 0.92rem;
            font-family: inherit;
            color: var(--text-dark);
            transition: all 0.2s ease;
        }
        .form-control:focus { outline: none; border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(0,86,179,0.12); }
        .form-hint { font-size: 0.78rem; color: var(--text-muted); margin-top: 0.35rem; }
        .form-error { font-size: 0.8rem; color: #dc2626; margin-top: 0.35rem; font-weight: 600; }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }

        .badge { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.3rem 0.75rem; border-radius: var(--radius-pill); font-size: 0.78rem; font-weight: 800; }
        .badge-verified, .badge-approved, .badge-published { background: #d1fae5; color: #065f46; }
        .badge-pending, .badge-under_review { background: #fef3c7; color: #92400e; }
        .badge-draft { background: #f1f5f9; color: #475569; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }

        .alert { padding: 1rem 1.25rem; border-radius: 12px; margin-bottom: 1.5rem; font-size: 0.92rem; display: flex; align-items: flex-start; gap: 0.75rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1.5px solid #a7f3d0; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1.5px solid #fecaca; }
        .alert-warning { background: #fef3c7; color: #92400e; border: 1.5px solid #fde68a; }
        .alert-info { background: #dbeafe; color: #1e40af; border: 1.5px solid #bfdbfe; }

        /* ── Global University Standard Footer (Clean, Modern & Prestigious) ── */
        .portal-footer {
            background-color: #071f3a;
            background-image: linear-gradient(180deg, #071f3a 0%, #05162a 100%);
            border-top: 3px solid #0284c7;
            color: #cbd5e1;
            padding: 3rem 0 1.5rem;
            margin-top: auto;
        }
        .portal-footer-inner {
            max-width: 1840px;
            width: 97%;
            margin: auto;
            padding: 0 1rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }
        .portal-footer-grid {
            display: grid;
            grid-template-columns: 1.2fr 1.6fr 1fr;
            gap: 3rem;
            align-items: flex-start;
        }
        .portal-footer-brand {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            text-decoration: none;
            color: #ffffff;
            margin-bottom: 0.85rem;
        }
        .footer-logo-img {
            height: 52px;
            width: auto;
            object-fit: contain;
        }
        .footer-brand-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.25;
        }
        .footer-brand-sub {
            font-size: 0.8rem;
            color: #38bdf8;
            font-weight: 600;
        }
        .footer-mission-text {
            color: #94a3b8;
            font-size: 0.88rem;
            line-height: 1.65;
            margin-bottom: 1.25rem;
        }
        .footer-social-icons {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .footer-social-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.25s ease;
        }
        .footer-social-circle:hover {
            background: #0284c7;
            border-color: #38bdf8;
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 6px 14px rgba(2, 132, 199, 0.4);
        }
        .footer-section-title {
            font-size: 1.1rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 1.15rem;
            display: flex;
            align-items: center;
            gap: 0.55rem;
            position: relative;
            padding-bottom: 0.5rem;
        }
        .footer-section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            {{ app()->getLocale() === 'ar' ? 'right: 0' : 'left: 0' }};
            width: 40px;
            height: 2px;
            background: #0284c7;
            border-radius: 2px;
        }
        .footer-contact-list {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }
        .footer-contact-row {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }
        .contact-icon-bubble {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(2, 132, 199, 0.18);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: #38bdf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            flex-shrink: 0;
            margin-top: 0.15rem;
        }
        .contact-row-text {
            display: flex;
            flex-direction: column;
            font-size: 0.86rem;
            line-height: 1.45;
        }
        .contact-label {
            font-weight: 800;
            color: #e2e8f0;
            font-size: 0.84rem;
        }
        .contact-val {
            color: #94a3b8;
            font-weight: 500;
        }
        .contact-link {
            color: #38bdf8;
            text-decoration: none;
            font-weight: 700;
            transition: color 0.2s ease;
        }
        .contact-link:hover {
            color: #ffffff;
            text-decoration: underline;
        }
        .footer-links-vertical {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }
        .footer-links-vertical a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.86rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            transition: all 0.2s ease;
        }
        .footer-links-vertical a i {
            color: #0284c7;
            font-size: 0.75rem;
            transition: transform 0.2s ease;
        }
        .footer-links-vertical a:hover {
            color: #ffffff;
            transform: translateX({{ app()->getLocale() === 'ar' ? '-4px' : '4px' }});
        }
        .footer-links-vertical a:hover i {
            color: #38bdf8;
        }
        .portal-footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.85rem;
            color: #94a3b8;
            flex-wrap: wrap;
        }
        .footer-copyright {
            font-weight: 600;
            color: #94a3b8;
        }
        .developer-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(2, 132, 199, 0.18);
            border: 1px solid rgba(56, 189, 248, 0.4);
            color: #e0f2fe;
            padding: 0.35rem 0.95rem;
            border-radius: 9999px;
            font-size: 0.82rem;
            font-weight: 700;
        }
        .developer-pill i {
            color: #38bdf8;
        }
        .developer-pill strong {
            color: #ffffff;
            font-weight: 900;
        }
        @media (max-width: 1024px) {
            .portal-footer-grid { grid-template-columns: 1fr; gap: 2rem; }
            .portal-footer-bottom { flex-direction: column; text-align: center; }
        }

        @media (max-width: 992px) {
            .portal-nav-pills { display: none; }
            .form-grid-2 { grid-template-columns: 1fr; }
            .fajr-topbar-inner { padding: 0.5rem 1rem; }
            .portal-container { padding: 1rem; }
            .portal-subnav-container { padding: 0 1rem; flex-wrap: wrap; gap: 0.5rem; }
            .subnav-tabs-group { overflow-x: auto; max-width: 100%; padding-bottom: 2px; scrollbar-width: none; }
            .subnav-tabs-group::-webkit-scrollbar { display: none; }
        }
    </style>
    @stack('styles')
</head>
<body>

    @php
        $faculty = auth()->user()?->facultyMember;
        $pct = $faculty ? $faculty->calculateCompletionPercentage() : 0;
        
        // Exact real-time notifications: counts approved/rejected decisions not yet viewed
        // Disappears immediately when opening the requests page
        $unreadNotificationCount = 0;
        if ($faculty && !request()->routeIs('faculty.requests*')) {
            $unreadNotificationCount = \App\Models\ProfileUpdateRequest::where('faculty_member_id', $faculty->id)
                ->whereNotNull('reviewed_at')
                ->whereNull('read_at')
                ->count();
        }
    @endphp

    {{-- ── Top Utility Bar: Neelain University Style (Unified with Public Portal) ── --}}
    <div class="neelain-topbar">
        <div class="neelain-topbar-container">
            {{-- University Portals Links separated by vertical pipes --}}
            <ul class="neelain-portals-links">
                <li>
                    <span class="active-portal">{{ app()->getLocale() === 'ar' ? 'بوابة التدريس والبحوث' : 'Faculty Portal' }}</span>
                </li>
                <li>
                    <a href="http://sjhs.fajr.edu.sd/index.php/sjhs" target="_blank">{{ app()->getLocale() === 'ar' ? 'المجلات العلمية' : 'Scientific Journals' }}</a>
                </li>
                <li>
                    <a href="https://c97.lon.cloudhosting.net:2096/webmaillogout.cgi" target="_blank">{{ app()->getLocale() === 'ar' ? 'البريد الجامعي' : 'Webmail' }}</a>
                </li>
                <li>
                    <a href="https://el.fajr.edu.sd/" target="_blank">{{ app()->getLocale() === 'ar' ? 'التعليم الإلكتروني' : 'E-Learning' }}</a>
                </li>
                <li>
                    <a href="https://fajr.edu.sd/{{ app()->getLocale() }}" target="_blank">{{ app()->getLocale() === 'ar' ? 'الموقع الرئيسي' : 'Main Site' }}</a>
                </li>
            </ul>

            {{-- Social Icons + Language Switcher --}}
            <div class="neelain-topbar-right">
                <div class="neelain-social-group">
                    <a href="https://www.facebook.com/fajrcollege?mibextid=LQQJ4d" target="_blank" class="neelain-social-circle" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://wa.me/249122009545" target="_blank" class="neelain-social-circle" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>

                {{-- Language Selector Pill --}}
                <a href="{{ route('language.switch', ['locale' => app()->getLocale() === 'ar' ? 'en' : 'ar']) }}" class="neelain-lang-btn">
                    <i class="fas fa-globe"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</span>
                    <i class="fas fa-chevron-down" style="font-size:0.7rem; opacity:0.8;"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- ── Top Navigation Bar (matching Mockup Image 3) ── --}}
    <header class="fajr-topbar">
        <div class="fajr-topbar-inner">
            {{-- Brand Logo & Official Titles --}}
            <a href="{{ route('faculty.dashboard', ['locale' => app()->getLocale()]) }}" class="portal-brand-block">
                <img src="{{ asset('images/fajr-logo.png') }}" alt="{{ app()->getLocale() === 'ar' ? 'شعار كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College Logo' }}" class="brand-logo-img">
                <div class="brand-text-col">
                    <span class="brand-portal-title">{{ app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين' : 'Faculty & Researchers Portal' }}</span>
                    <span class="brand-college-sub">{{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College of Science and Technology' }}</span>
                </div>
            </a>

            {{-- Center Navigation Pills --}}
            <ul class="portal-nav-pills">
                <li class="portal-nav-item {{ request()->routeIs('faculty.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('faculty.dashboard', ['locale' => app()->getLocale()]) }}">
                        <i class="fas fa-home"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Dashboard' }}</span>
                    </a>
                </li>
                <li class="portal-nav-item {{ request()->routeIs('faculty.profile*') || request()->routeIs('faculty.qualifications*') || request()->routeIs('faculty.employment*') ? 'active' : '' }}">
                    <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}">
                        <i class="fas fa-id-card"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'البيانات الأكاديمية' : 'Academic Profile' }}</span>
                    </a>
                </li>
                <li class="portal-nav-item {{ request()->routeIs('faculty.publications*') || request()->routeIs('faculty.interests*') || request()->routeIs('faculty.identifiers*') ? 'active' : '' }}">
                    <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}">
                        <i class="fas fa-microscope"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'البحث العلمي' : 'Research' }}</span>
                    </a>
                </li>
                <li class="portal-nav-item {{ request()->routeIs('faculty.requests*') ? 'active' : '' }}">
                    <a href="{{ route('faculty.requests.index', ['locale' => app()->getLocale()]) }}">
                        <i class="fas fa-clipboard-check"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'طلبات التحديث والاعتماد' : 'Update Requests' }}</span>
                    </a>
                </li>
                @if(auth()->check() && (auth()->user()->isProgramCoordinator() || auth()->user()->isSuperAdmin()))
                <li class="portal-nav-item {{ request()->routeIs('admin*') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard', ['locale' => app()->getLocale()]) }}">
                        <i class="fas fa-gauge-high" style="color:#0284c7;"></i>
                        <span>{{ auth()->user()->isSuperAdmin() ? (app()->getLocale() === 'ar' ? 'لوحة إدارة النظام' : 'Admin Portal') : (app()->getLocale() === 'ar' ? 'لوحة إدارة البرنامج' : 'Program Portal') }}</span>
                    </a>
                </li>
                @endif
                <li class="portal-nav-item">
                    <a href="https://fajr.edu.sd/{{ app()->getLocale() }}" target="_blank">
                        <i class="fas fa-external-link-alt"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الموقع الرئيسي' : 'Main Website' }}</span>
                    </a>
                </li>
            </ul>

            {{-- User, Notification & Language --}}
            <div class="portal-user-actions">
                {{-- Notifications Bell --}}
                <a href="{{ route('faculty.requests.index', ['locale' => app()->getLocale()]) }}" class="bell-notify-btn" title="{{ app()->getLocale() === 'ar' ? 'الإشعارات وقرارات الاعتماد' : 'Notifications & Decisions' }}">
                    <i class="fas fa-bell"></i>
                    @if($unreadNotificationCount > 0)
                        <span class="notify-badge-count">{{ $unreadNotificationCount }}</span>
                    @endif
                </a>

                {{-- User Profile Pill with Logout --}}
                <div style="display:flex; align-items:center; gap:.65rem;">
                    <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}" class="user-profile-pill">
                        @if($faculty?->photo_path)
                            <img src="{{ Storage::url($faculty->photo_path) }}" alt="" class="user-pill-avatar">
                        @else
                            <div class="user-pill-avatar">
                                {{ Str::upper(Str::substr(auth()->user()->name ?? 'ف', 0, 1)) }}
                            </div>
                        @endif
                        <div class="user-pill-info">
                            <span class="user-pill-name">{{ $faculty?->display_name ?? auth()->user()->name }}</span>
                            <span class="user-pill-role">
                                @if(auth()->user()->isSuperAdmin())
                                    {{ app()->getLocale() === 'ar' ? 'مدير النظام' : 'System Administrator' }}
                                @elseif(auth()->user()->hasRole('program_coordinator'))
                                    @php $uDepts = auth()->user()->getManagedDepartmentsList(); @endphp
                                    @if($uDepts->count() > 1)
                                        {{ app()->getLocale() === 'ar' ? ('منسق: ' . $uDepts->pluck('name_ar')->implode(' + ')) : ('Coordinator: ' . $uDepts->pluck('name_en')->implode(' + ')) }}
                                    @elseif($uDepts->isNotEmpty())
                                        {{ app()->getLocale() === 'ar' ? ('منسق ' . $uDepts->first()->name_ar) : ('Coordinator - ' . $uDepts->first()->name_en) }}
                                    @else
                                        {{ app()->getLocale() === 'ar' ? 'منسق البرنامج' : 'Program Coordinator' }}
                                    @endif
                                @else
                                    {{ app()->getLocale() === 'ar' ? ($faculty?->academicRank?->name_ar ?? 'عضو هيئة تدريس') : ($faculty?->academicRank?->name_en ?? 'Faculty Member') }}
                                @endif
                            </span>
                        </div>
                    </a>

                    <form method="POST" action="{{ route('logout', ['locale' => app()->getLocale()]) }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn-nav-logout" title="{{ app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Logout' }}">
                            <i class="fas fa-sign-out-alt" style="{{ app()->getLocale() === 'ar' ? 'transform:scaleX(-1);' : '' }}"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'خروج' : 'Logout' }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    {{-- ── Secondary Sub-Navigation for Inner Pages (Contextual & Responsive - No Scroll) ── --}}
    @if(!request()->routeIs('faculty.dashboard'))
    <nav class="portal-subnav-bar">
        <div class="portal-subnav-container">
            @if(request()->routeIs('faculty.profile*') || request()->routeIs('faculty.qualifications*') || request()->routeIs('faculty.employment*'))
                {{-- 1. Academic Profile Section Tabs (Fits completely without horizontal scroll) --}}
                <div class="subnav-tabs-group">
                    <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.profile.show') ? 'active' : '' }}">
                        <i class="fas fa-eye"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'نظرة عامة' : 'Overview' }}</span>
                    </a>
                    <a href="{{ route('faculty.profile.personal', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.profile.personal') ? 'active' : '' }}">
                        <i class="fas fa-id-badge"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'البيانات الشخصية' : 'Personal Info' }}</span>
                    </a>
                    <a href="{{ route('faculty.profile.bio', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.profile.bio') ? 'active' : '' }}">
                        <i class="fas fa-align-left"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'السيرة الذاتية' : 'Biography' }}</span>
                    </a>
                    <a href="{{ route('faculty.qualifications.index', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.qualifications*') ? 'active' : '' }}">
                        <i class="fas fa-graduation-cap"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'المؤهلات العلمية' : 'Qualifications' }}</span>
                    </a>
                    <a href="{{ route('faculty.employment.index', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.employment*') ? 'active' : '' }}">
                        <i class="fas fa-briefcase"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الخبرات المهنية' : 'Employment' }}</span>
                    </a>
                </div>
                <div class="subnav-actions-group">
                    <a href="{{ route('faculty.profile.preview', ['locale' => app()->getLocale()]) }}" target="_blank" class="subnav-action-btn">
                        <i class="fas fa-external-link-alt"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'معاينة الملف العام' : 'Public Profile' }}</span>
                    </a>
                </div>

            @elseif(request()->routeIs('faculty.publications*') || request()->routeIs('faculty.interests*') || request()->routeIs('faculty.identifiers*'))
                {{-- 2. Research Section Tabs --}}
                <div class="subnav-tabs-group">
                    <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.publications*') ? 'active' : '' }}">
                        <i class="fas fa-book-open"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الإنتاج والمنشورات' : 'Publications' }}</span>
                    </a>
                    <a href="{{ route('faculty.interests', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.interests*') ? 'active' : '' }}">
                        <i class="fas fa-lightbulb"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الاهتمامات البحثية' : 'Interests' }}</span>
                    </a>
                    <a href="{{ route('faculty.identifiers', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.identifiers*') ? 'active' : '' }}">
                        <i class="fab fa-orcid"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'المعرّفات العلمية' : 'Academic IDs' }}</span>
                    </a>
                </div>
                <div class="subnav-actions-group">
                    <a href="{{ route('faculty.publications.create', ['locale' => app()->getLocale()]) }}" class="subnav-action-btn">
                        <i class="fas fa-plus"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'إضافة بحث جديد' : 'Add Publication' }}</span>
                    </a>
                </div>

            @elseif(request()->routeIs('faculty.requests*'))
                {{-- 3. Update Requests Section Tabs --}}
                <div class="subnav-tabs-group">
                    <a href="{{ route('faculty.requests.index', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn active">
                        <i class="fas fa-clipboard-check"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'سجل طلبات التحديث والاعتماد' : 'Update Requests' }}</span>
                    </a>
                </div>
                <div class="subnav-actions-group">
                    <a href="{{ route('faculty.profile.personal', ['locale' => app()->getLocale()]) }}" class="subnav-action-btn">
                        <i class="fas fa-edit"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'تحديث البيانات' : 'Request Update' }}</span>
                    </a>
                </div>

            @else
                {{-- Fallback --}}
                <div class="subnav-tabs-group">
                    <a href="{{ route('faculty.dashboard', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn">
                        <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'العودة للوحة التحكم' : 'Back to Dashboard' }}</span>
                    </a>
                </div>
            @endif
        </div>
    </nav>
    @endif

    {{-- ── Main Content Area ── --}}
    <main class="portal-container">
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle" style="margin-top:.15rem;"></i> <span>{{ session('success') }}</span></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle" style="margin-top:.15rem;"></i> <span>{{ session('error') }}</span></div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning"><i class="fas fa-exclamation-triangle" style="margin-top:.15rem;"></i> <span>{{ session('warning') }}</span></div>
        @endif
        @if(isset($errors) && $errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle" style="margin-top:.15rem;"></i>
                <div>
                    <strong>{{ app()->getLocale() === 'ar' ? 'يرجى مراجعة وتصحيح الحقول التالية:' : 'Please review and fix the following errors:' }}</strong>
                    <ul style="margin:.5rem 0 0 1rem; font-size:.85rem;">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- ── Global University Standard Footer (Prestigious, Complete & Clean) ── --}}
    @include('partials.footer')

    @stack('scripts')
</body>
</html>

