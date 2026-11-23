<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() === 'ar' ? 'rtl' : 'ltr'); ?>" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين بكلية الفجر للعلوم والتكنولوجيا — منصة متكاملة لإدارة البيانات الأكاديمية والإنتاج البحثي والمشاريع العلمية.' : 'The official Faculty and Researchers Portal of Al Fajr College of Science and Technology.'); ?>">
    <link rel="canonical" href="<?php echo $__env->yieldContent('canonical', url()->current()); ?>">

    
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
            --primary-blue:       #0284c7;
            --primary-blue-mid:   #0369a1;
            --primary-blue-light: #38bdf8;
            --smart-blue:         #0284c7;
            --smart-blue-hover:   #0369a1;
            --smart-blue-light:   #38bdf8;
            --smart-blue-soft:    #f0f9ff;
            --smart-blue-border:  #bae6fd;
            --primary-gold:       #0284c7; /* Updated to Fath Smart Blue */
            --primary-gold-hover: #0369a1;
            --primary-gold-light: #38bdf8;
            --accent-gold-line:   #0ea5e9;
            --uni-gold-gradient:  linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            --smart-blue-gradient: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            --smart-blue-hover-gradient: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            --bg-light:           #f8fafc;
            --white:              #ffffff;
            --card-border:        #e2e8f0;
            --text-dark:          #0f172a;
            --text-muted:         #64748b;
            --text-light:         #cbd5e1;
            --radius-card:        20px;
            --radius-btn:         10px;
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
            max-width: 1650px;
            margin: auto;
            padding: 0 2.5rem;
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
            margin-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>: 1rem;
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
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        .neelain-lang-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: #ffffff;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 800;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.25rem 0.95rem;
            border-radius: 20px;
            border: 1.5px solid rgba(255, 255, 255, 0.45);
            transition: all 0.2s ease;
        }
        .neelain-lang-btn:hover {
            background: #ffffff;
            color: #0284c7;
            border-color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
        }

        /* ── Header Navbar (Luxury Executive Smart Blue Alignment) ── */
        .fajr-navbar {
            background: #ffffff;
            box-shadow: 0 2px 20px rgba(7, 21, 39, 0.06);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1.5px solid rgba(226, 232, 240, 0.9);
        }
        .fajr-nav-container {
            max-width: 1650px;
            margin: auto;
            padding: 0.85rem 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
        }

        /* Right / Start: Brand Logo firmly anchored to far-right */
        .fajr-brand {
            display: flex;
            align-items: center;
            gap: 1.15rem;
            text-decoration: none;
            flex-shrink: 0;
        }
        .fajr-logo-img {
            height: 64px;
            width: auto;
            max-width: 175px;
            object-fit: contain;
            display: block;
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.06));
            transition: transform 0.25s ease;
        }
        .fajr-logo-img:hover {
            transform: scale(1.03);
        }
        .fajr-brand-text {
            display: flex;
            flex-direction: column;
            gap: 0.15rem;
        }
        .fajr-brand-title {
            font-size: 1.18rem;
            font-weight: 900;
            color: #0b1f3a;
            line-height: 1.25;
            letter-spacing: -0.01em;
        }
        .fajr-brand-subtitle {
            font-size: 0.82rem;
            color: #0284c7;
            font-weight: 800;
            letter-spacing: 0.01em;
        }

        /* Center: Nav Links */
        .fajr-nav-menu {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .fajr-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.55rem 1.2rem;
            border-radius: var(--radius-pill);
            font-size: 0.94rem;
            font-weight: 800;
            color: #0b1f3a;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .fajr-nav-link:hover {
            color: #0284c7;
            background: #f0f7ff;
        }
        .fajr-nav-link.active {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.35);
        }

        /* Left / End: Actions firmly anchored to far-left */
        .fajr-nav-actions {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            flex-shrink: 0;
        }
        .btn-lang-pill {
            background: #f0f7ff;
            border: 1.5px solid #bae6fd;
            padding: 0.48rem 1rem;
            border-radius: var(--radius-pill);
            font-size: 0.86rem;
            font-weight: 800;
            color: #0284c7;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .btn-lang-pill:hover {
            background: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
        }
        .btn-fajr-gold {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff !important;
            font-weight: 800;
            font-size: 0.92rem;
            padding: 0.52rem 1.35rem;
            border-radius: var(--radius-pill);
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.2);
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(2, 132, 199, 0.35);
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            transition: all 0.25s ease;
        }
        .btn-fajr-gold:hover {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(2, 132, 199, 0.5);
            color: #ffffff !important;
        }
        }
        .btn-fajr-gold:hover {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(2, 132, 199, 0.55);
            color: #ffffff !important;
        }

        main { flex: 1; }

        /* ── Signature Wave Hero Styles ── */
        .hero-wave-wrapper {
            background-color: #071527;
            background-image: 
                linear-gradient(<?php echo e(app()->getLocale() === 'ar' ? 'to left' : 'to right'); ?>, rgba(7, 21, 39, 0.90) 0%, rgba(7, 21, 39, 0.70) 45%, rgba(11, 31, 58, 0.20) 80%, rgba(11, 31, 58, 0.05) 100%),
                url("<?php echo e(asset('images/fajr-building.jpg')); ?>?v=<?php echo e(file_exists(public_path('images/fajr-building.jpg')) ? filemtime(public_path('images/fajr-building.jpg')) : time()); ?>");
            background-size: cover;
            background-position: left 25%;
            background-repeat: no-repeat;
            position: relative;
            color: var(--white);
            overflow: hidden;
            padding: 2.8rem 0 5.6rem;
        }
        .hero-wave-wrapper::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(7, 21, 39, 0.7) 0%, rgba(7, 21, 39, 0.15) 60%, transparent 100%);
            pointer-events: none;
            z-index: 1;
        }
        .hero-wave-container {
            max-width: 1560px;
            margin: auto;
            padding: 0 2.5rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3.5rem;
            align-items: center;
            position: relative;
            z-index: 2;
        }
        .hero-circular-frame-wrap {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            <?php echo e(app()->getLocale() === 'ar' ? 'margin-right: 2.5rem;' : 'margin-left: 2.5rem;'); ?>

        }
        .hero-circular-portal {
            width: 440px;
            height: 440px;
            max-width: min(440px, 88vw);
            max-height: min(440px, 88vw);
            aspect-ratio: 1 / 1;
            border-radius: 50%;
            position: relative;
            overflow: hidden;
            border: 8px solid rgba(255, 255, 255, 0.98);
            box-shadow: 0 0 0 12px rgba(2, 132, 199, 0.40), 0 0 0 26px rgba(2, 132, 199, 0.18), 0 35px 75px rgba(0, 0, 0, 0.65);
            background: #0b1f3a;
            transition: transform 0.45s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.45s ease;
        }
        .hero-circular-portal:hover {
            transform: scale(1.02);
            box-shadow: 0 0 0 15px rgba(2, 132, 199, 0.50), 0 0 0 32px rgba(2, 132, 199, 0.24), 0 45px 90px rgba(0, 0, 0, 0.75);
        }
        .hero-circular-portal img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center center;
            display: block;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .hero-circular-portal:hover img {
            transform: scale(1.06);
        }
        .hero-text-content {
            text-align: <?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>;
            position: relative;
            z-index: 5;
            background: none !important;
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
        }
        .hero-main-title {
            font-size: clamp(2.1rem, 3.4vw, 3.2rem);
            font-weight: 900;
            line-height: 1.25;
            margin-bottom: 1rem;
            letter-spacing: -0.015em;
        }
        .hero-title-light {
            display: block;
            color: #ffffff;
            text-shadow: 0 3px 12px rgba(0, 0, 0, 0.95), 0 6px 25px rgba(0, 0, 0, 0.85);
        }
        .hero-title-gradient {
            display: inline-block;
            background: linear-gradient(135deg, #38bdf8 0%, #7dd3fc 45%, #ffffff 90%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 4px 18px rgba(2, 132, 199, 0.9)) drop-shadow(0 2px 6px rgba(0, 0, 0, 0.95));
        }
        .hero-sub-title {
            font-size: 1.08rem;
            color: #ffffff;
            line-height: 1.8;
            margin-bottom: 1.75rem;
            max-width: 620px;
            font-weight: 600;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.95), 0 4px 16px rgba(0, 0, 0, 0.85);
        }
        .hero-cta-buttons {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .btn-cta-gold {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff !important;
            font-weight: 800;
            font-size: 1rem;
            padding: 0.8rem 1.8rem;
            border-radius: var(--radius-pill);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            box-shadow: 0 6px 20px rgba(2, 132, 199, 0.45);
            transition: all 0.25s ease;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }
        .btn-cta-gold:hover {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            transform: translateY(-3px);
            box-shadow: 0 10px 28px rgba(2, 132, 199, 0.6);
            color: #ffffff !important;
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
            height: 48px;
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

        /* ── Unified Signature Page Hero Banner (Exact match with Faculty Directory) ── */
        .page-hero-banner {
            position: relative;
            background-color: #071527;
            background-image: 
                radial-gradient(circle at 18% 28%, rgba(56, 189, 248, 0.25) 0%, transparent 45%),
                radial-gradient(circle at 82% 65%, rgba(2, 132, 199, 0.32) 0%, transparent 50%),
                radial-gradient(circle at 50% 0%, rgba(14, 165, 233, 0.18) 0%, transparent 55%),
                linear-gradient(135deg, #071527 0%, #0a2544 35%, #0369a1 80%, #0284c7 100%);
            color: #ffffff;
            padding: 2.75rem 0 4.8rem;
            overflow: hidden;
            z-index: 1;
            border-bottom: none;
        }
        .page-hero-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
            background-size: 38px 38px;
            mask-image: radial-gradient(ellipse at 50% 45%, #000 65%, transparent 95%);
            -webkit-mask-image: radial-gradient(ellipse at 50% 45%, #000 65%, transparent 95%);
            pointer-events: none;
        }
        .page-hero-banner .breadcrumbs {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 0.35rem 0.95rem;
            border-radius: 9999px;
            font-size: 0.82rem;
            color: #e0f2fe;
            margin-bottom: 1.15rem;
            position: relative;
            z-index: 3;
        }
        .page-hero-banner .breadcrumbs a {
            color: #ffffff;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-weight: 600;
            transition: color 0.2s;
        }
        .page-hero-banner .breadcrumbs a:hover {
            color: #38bdf8;
        }
        .page-hero-banner h1 {
            font-family: 'Cairo', sans-serif;
            font-size: clamp(1.85rem, 2.7vw, 2.45rem);
            font-weight: 900;
            color: #ffffff;
            margin: 0;
            line-height: 1.3;
            letter-spacing: -0.3px;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
            position: relative;
            z-index: 3;
        }
        .page-hero-banner p {
            color: rgba(255, 255, 255, 0.88);
            font-size: 0.98rem;
            max-width: 760px;
            margin-top: 0.6rem;
            line-height: 1.7;
            position: relative;
            z-index: 3;
        }
        .page-hero-curve {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            line-height: 0;
            z-index: 2;
            pointer-events: none;
        }
        .page-hero-curve svg {
            width: 100%;
            height: 38px;
            display: block;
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
            <?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>: 1rem;
            color: var(--text-light);
            font-size: 0.95rem;
            pointer-events: none;
        }
        .form-control {
            width: 100%;
            padding: 0.7rem 1.15rem;
            padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>: 2.75rem;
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
            border-color: #0284c7;
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.15);
        }
        select.form-control {
            padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>: 1rem;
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
            background: linear-gradient(135deg, #0b1f3a 0%, #1e3a8a 100%);
            color: var(--white);
            box-shadow: 0 4px 14px rgba(11, 31, 58, 0.2);
        }
        .btn-navy:hover {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(2, 132, 199, 0.35);
        }
        .btn-primary {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: var(--white);
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25);
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(2, 132, 199, 0.4);
        }
        .btn-gold {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.3);
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(2, 132, 199, 0.45);
            color: #ffffff;
        }
        .btn-outline {
            background: var(--white);
            border: 1.5px solid var(--card-border);
            color: var(--text-dark);
        }
        .btn-outline:hover {
            background: var(--bg-light);
            border-color: #0284c7;
            color: #0284c7;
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
            color: #0284c7;
            transition: all 0.25s ease;
        }
        .btn-circle:hover {
            background: #0284c7;
            color: var(--white);
            transform: scale(1.08);
            box-shadow: 0 4px 14px rgba(2, 132, 199, 0.35);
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
            box-shadow: 0 18px 36px rgba(2, 132, 199, 0.18);
            border-color: #0284c7;
        }
        .faculty-card-photo {
            height: 230px;
            width: 100%;
            overflow: hidden;
            position: relative;
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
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
            color: #0369a1;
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
            border-color: #0284c7;
            transform: translateY(-4px);
            box-shadow: 0 18px 36px rgba(2, 132, 199, 0.18);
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
            .hero-circular-portal { width: 340px; height: 340px; }
            .hero-campus-image-card { height: 260px; }
            .fajr-nav-menu { display: none; }
            .grid-3 { grid-template-columns: repeat(2, 1fr); }
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 640px) {
            .hero-circular-portal { width: 260px; height: 260px; }
            .grid-3, .grid-2, .grid-4 { grid-template-columns: 1fr; }
            .search-row { flex-direction: column; align-items: stretch; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

    
    <div class="neelain-topbar">
        <div class="neelain-topbar-container">
            
            <ul class="neelain-portals-links">
                <li>
                    <span class="active-portal"><?php echo e(app()->getLocale() === 'ar' ? 'بوابة التدريس والبحوث' : 'Faculty Portal'); ?></span>
                </li>
                <li>
                    <a href="http://sjhs.fajr.edu.sd/index.php/sjhs" target="_blank"><?php echo e(app()->getLocale() === 'ar' ? 'المجلات العلمية' : 'Scientific Journals'); ?></a>
                </li>
                <li>
                    <a href="https://c97.lon.cloudhosting.net:2096/webmaillogout.cgi" target="_blank"><?php echo e(app()->getLocale() === 'ar' ? 'البريد الجامعي' : 'Webmail'); ?></a>
                </li>
                <li>
                    <a href="https://el.fajr.edu.sd/" target="_blank"><?php echo e(app()->getLocale() === 'ar' ? 'التعليم الإلكتروني' : 'E-Learning'); ?></a>
                </li>
                <li>
                    <a href="https://fajr.edu.sd/<?php echo e(app()->getLocale()); ?>" target="_blank"><?php echo e(app()->getLocale() === 'ar' ? 'الموقع الرئيسي' : 'Main Site'); ?></a>
                </li>
            </ul>

            
            <div class="neelain-topbar-right">
                <div class="neelain-social-group">
                    <a href="https://www.facebook.com/fajrcollege?mibextid=LQQJ4d" target="_blank" class="neelain-social-circle" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://wa.me/249122009545" target="_blank" class="neelain-social-circle" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>

                
                <a href="<?php echo e(route('language.switch', ['locale' => app()->getLocale() === 'ar' ? 'en' : 'ar'])); ?>" class="neelain-lang-btn">
                    <i class="fas fa-globe"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'English' : 'العربية'); ?></span>
                    <i class="fas fa-chevron-down" style="font-size:0.7rem; opacity:0.8;"></i>
                </a>
            </div>
        </div>
    </div>

    
    <nav class="fajr-navbar">
        <div class="fajr-nav-container">
            
            <a href="<?php echo e(route('public.home', ['locale' => app()->getLocale()])); ?>" class="fajr-brand">
                <img src="<?php echo e(asset('images/fajr-logo.png')); ?>" alt="Al Fajr College of Science & Technology" class="fajr-logo-img">
                <div class="fajr-brand-text">
                    <span class="fajr-brand-title"><?php echo e(app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين' : 'Faculty & Researchers Portal'); ?></span>
                    <span class="fajr-brand-subtitle"><?php echo e(app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al-Fajr College of Science & Technology'); ?></span>
                </div>
            </a>

            
            <ul class="fajr-nav-menu">
                <li>
                    <a href="<?php echo e(route('public.home', ['locale' => app()->getLocale()])); ?>" class="fajr-nav-link <?php echo e(request()->routeIs('public.home') ? 'active' : ''); ?>">
                        <i class="fas fa-home"></i>
                        <?php echo e(app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home'); ?>

                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('public.faculty.index', ['locale' => app()->getLocale()])); ?>" class="fajr-nav-link <?php echo e(request()->routeIs('public.faculty*') ? 'active' : ''); ?>">
                        <?php echo e(app()->getLocale() === 'ar' ? 'دليل أعضاء التدريس' : 'Faculty Directory'); ?>

                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('public.departments.index', ['locale' => app()->getLocale()])); ?>" class="fajr-nav-link <?php echo e(request()->routeIs('public.departments*') ? 'active' : ''); ?>">
                        <?php echo e(app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs'); ?>

                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('public.publications.index', ['locale' => app()->getLocale()])); ?>" class="fajr-nav-link <?php echo e(request()->routeIs('public.publications*') ? 'active' : ''); ?>">
                        <?php echo e(app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Research & Publications'); ?>

                    </a>
                </li>
            </ul>

            
            <div class="fajr-nav-actions">
                <a href="<?php echo e(route('language.switch', ['locale' => app()->getLocale() === 'ar' ? 'en' : 'ar'])); ?>" class="btn-lang-pill">
                    <i class="fas fa-globe"></i>
                    <?php echo e(app()->getLocale() === 'ar' ? 'EN' : 'العربية'); ?>

                </a>

                <?php if(auth()->guard()->check()): ?>
                    <div style="display:inline-flex; align-items:center; gap:.5rem;">
                        <a href="<?php echo e(auth()->user()->isSuperAdmin() ? route('admin.dashboard', ['locale' => app()->getLocale()]) : route('faculty.dashboard', ['locale' => app()->getLocale()])); ?>" class="btn-fajr-gold">
                            <i class="fas fa-user-circle"></i>
                            <?php echo e(app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard'); ?>

                        </a>
                        <form method="POST" action="<?php echo e(route('logout', ['locale' => app()->getLocale()])); ?>" style="margin:0; display:inline;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-outline btn-sm" title="<?php echo e(app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Logout'); ?>" style="padding:.55rem .85rem; border-radius:var(--radius-pill); color:var(--primary-navy); border:1.5px solid var(--card-border); background:var(--white); cursor:pointer;">
                                <i class="fas fa-sign-out-alt"></i>
                                <span style="font-size:.82rem; font-weight:700;"><?php echo e(app()->getLocale() === 'ar' ? 'خروج' : 'Logout'); ?></span>
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e(route('login', ['locale' => app()->getLocale()])); ?>" class="btn-fajr-gold">
                        <i class="fas fa-sign-in-alt"></i>
                        <?php echo e(app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Sign In'); ?>

                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    
    <main style="flex: 1;">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views/layouts/app.blade.php ENDPATH**/ ?>