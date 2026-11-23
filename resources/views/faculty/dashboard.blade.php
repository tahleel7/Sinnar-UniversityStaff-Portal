@extends('layouts.faculty')

@section('title', app()->getLocale() === 'ar' ? 'لوحة تحكم عضو هيئة التدريس — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty Dashboard — Al Fajr College')

@push('styles')
<style>
    /* ── Grand Atmospheric Campus Hero Banner ── */
    .dashboard-hero-banner {
        background-color: #071f3a;
        background-image: 
            linear-gradient(to left, rgba(5, 18, 36, 0.96) 0%, rgba(7, 27, 54, 0.88) 45%, rgba(9, 44, 82, 0.62) 100%),
            url("{{ asset('images/fajr-building.jpg') }}?v={{ file_exists(public_path('images/fajr-building.jpg')) ? filemtime(public_path('images/fajr-building.jpg')) : time() }}");
        background-size: cover;
        background-position: center 36%;
        background-repeat: no-repeat;
        border-radius: 22px;
        color: var(--white);
        position: relative;
        overflow: hidden;
        margin-bottom: 1.5rem;
        min-height: 510px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 16px 40px rgba(7, 31, 58, 0.22);
        border: 1px solid rgba(255, 255, 255, 0.12);
    }
    .hero-banner-inner {
        padding: 3.25rem 4rem;
        display: grid;
        grid-template-columns: 1fr 370px;
        gap: 3.5rem;
        align-items: center;
        position: relative;
        z-index: 2;
    }

    /* ── Right: Typography, Badges & Action Buttons ── */
    .hero-title-group {
        text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
        justify-content: center;
    }
    .hero-welcome-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: rgba(2, 132, 199, 0.35);
        backdrop-filter: blur(12px);
        border: 1.5px solid rgba(56, 189, 248, 0.75);
        color: #ffffff;
        padding: 0.45rem 1.35rem;
        border-radius: 9999px;
        font-size: 0.95rem;
        font-weight: 800;
        width: fit-content;
        box-shadow: 0 4px 15px rgba(2, 132, 199, 0.25);
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.5);
    }
    .hero-welcome-badge i {
        color: #38bdf8;
    }
    .hero-faculty-name {
        font-size: clamp(2.4rem, 4vw, 3.5rem);
        font-weight: 900;
        color: #ffffff;
        line-height: 1.18;
        margin: 0;
        letter-spacing: -0.015em;
        text-shadow: 0 4px 22px rgba(0, 0, 0, 0.75), 0 2px 6px rgba(0, 0, 0, 0.55);
    }
    .hero-academic-meta {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        flex-wrap: wrap;
    }
    .meta-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.48rem 1.25rem;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.98rem;
        backdrop-filter: blur(8px);
        transition: transform 0.2s ease;
    }
    .meta-pill:hover {
        transform: translateY(-2px);
    }
    .rank-pill {
        background: rgba(217, 119, 6, 0.18);
        border: 2px solid #d97706;
        color: #fef3c7;
        box-shadow: 0 4px 14px rgba(217, 119, 6, 0.35);
        font-weight: 800;
        text-shadow: 0 1px 4px rgba(0, 0, 0, 0.5);
    }
    .rank-pill i {
        color: #d97706;
    }
    .dept-pill {
        background: rgba(15, 23, 42, 0.6);
        border: 1.5px solid rgba(56, 189, 248, 0.55);
        color: #f8fafc;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
        font-weight: 700;
        text-shadow: 0 1px 4px rgba(0, 0, 0, 0.5);
    }
    .dept-pill i {
        color: #38bdf8;
    }
    .hero-faculty-desc {
        color: #f8fafc;
        font-size: 1.08rem;
        line-height: 1.7;
        max-width: 680px;
        margin: 0;
        font-weight: 500;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.7);
    }
    .hero-action-buttons {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        margin-top: 0.35rem;
        flex-wrap: wrap;
    }
    .hero-btn-solid {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #ffffff !important;
        padding: 0.62rem 1.45rem;
        border-radius: 9999px;
        font-size: 0.92rem;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 4px 15px rgba(2, 132, 199, 0.4);
        transition: all 0.25s ease;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    .hero-btn-solid:hover {
        background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.5);
    }
    .hero-btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff !important;
        padding: 0.62rem 1.4rem;
        border-radius: 9999px;
        font-size: 0.92rem;
        font-weight: 700;
        text-decoration: none !important;
        border: 1.5px solid rgba(255, 255, 255, 0.35);
        backdrop-filter: blur(8px);
        transition: all 0.25s ease;
    }
    .hero-btn-outline:hover {
        background: rgba(255, 255, 255, 0.24);
        border-color: rgba(255, 255, 255, 0.65);
        transform: translateY(-2px);
    }

    /* ── Left: Faculty Member Large Circular Frame (Identical to Public Site) ── */
    .hero-avatar-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .hero-avatar-circle {
        width: 370px;
        height: 370px;
        border-radius: 50%;
        border: 7px solid rgba(255, 255, 255, 0.98);
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.65), 0 0 0 12px rgba(56, 189, 248, 0.5);
        overflow: hidden;
        background: linear-gradient(135deg, #0284c7, #075985);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        flex-shrink: 0;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
    }
    .hero-avatar-circle:hover {
        transform: scale(1.03);
        box-shadow: 0 28px 70px rgba(0, 0, 0, 0.75), 0 0 0 14px rgba(56, 189, 248, 0.7);
    }
    .hero-avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
    }
    .hero-avatar-initial {
        font-size: 9rem;
        font-weight: 900;
        color: #ffffff;
        line-height: 1;
        text-shadow: 0 6px 20px rgba(0, 0, 0, 0.5);
        font-family: inherit;
        user-select: none;
    }

    .hero-banner-wave {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        line-height: 0;
        z-index: 1;
        opacity: 0.15;
    }

    /* ── The 4 Cards in Exact Public Homepage Gateway Design ── */
    .metrics-grid-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        width: 100%;
        margin-bottom: 2rem;
    }
    .quick-gateway-card {
        position: relative;
        display: flex !important;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        border-radius: 20px;
        padding: 1.55rem 1.4rem 1.4rem;
        text-decoration: none !important;
        box-shadow: 0 10px 25px rgba(11, 31, 58, 0.08), 0 2px 6px rgba(11, 31, 58, 0.03);
        border: 2px solid #e2e8f0;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        text-align: center;
    }
    .quick-gateway-card .card-accent-bar {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--card-accent, #0284c7);
        transition: height 0.3s ease;
    }
    .quick-gateway-card.card-blue {
        --card-accent: #0284c7;
        --card-accent-glow: rgba(2, 132, 199, 0.35);
        --card-icon-bg: #e0f2fe;
        --card-icon-color: #0284c7;
        --card-border-hover: #0284c7;
        --btn-bg: #f0f9ff;
        --btn-text: #0369a1;
        --btn-hover-bg: #0284c7;
    }
    .quick-gateway-card.card-indigo {
        --card-accent: #4f46e5;
        --card-accent-glow: rgba(79, 70, 229, 0.35);
        --card-icon-bg: #eef2ff;
        --card-icon-color: #4f46e5;
        --card-border-hover: #4f46e5;
        --btn-bg: #f5f3ff;
        --btn-text: #4338ca;
        --btn-hover-bg: #4f46e5;
    }
    .quick-gateway-card.card-amber {
        --card-accent: #d97706;
        --card-accent-glow: rgba(217, 119, 6, 0.35);
        --card-icon-bg: #fef3c7;
        --card-icon-color: #d97706;
        --card-border-hover: #d97706;
        --btn-bg: #fffbeb;
        --btn-text: #b45309;
        --btn-hover-bg: #d97706;
    }
    .quick-gateway-card.card-emerald {
        --card-accent: #059669;
        --card-accent-glow: rgba(5, 150, 105, 0.35);
        --card-icon-bg: #ecfdf5;
        --card-icon-color: #059669;
        --card-border-hover: #059669;
        --btn-bg: #f0fdf4;
        --btn-text: #047857;
        --btn-hover-bg: #059669;
    }
    .quick-gateway-card .gateway-icon-box {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: var(--card-icon-bg);
        color: var(--card-icon-color);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin: 0 auto 0.65rem;
        transition: all 0.35s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.04);
        border: 2px solid rgba(255, 255, 255, 0.95);
    }
    .quick-gateway-card .gateway-stat-num {
        font-size: 2.35rem;
        font-weight: 900;
        color: #071527;
        line-height: 1;
        margin-bottom: 0.3rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        letter-spacing: -0.02em;
    }
    .quick-gateway-card .gateway-title {
        color: #0b1f3a;
        font-size: 1.02rem;
        font-weight: 800;
        line-height: 1.3;
        margin: 0 0 0.85rem 0;
        transition: color 0.3s ease;
    }
    .quick-gateway-card .gateway-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        background: var(--btn-bg);
        color: var(--btn-text);
        font-size: 0.82rem;
        font-weight: 800;
        padding: 0.42rem 1.15rem;
        border-radius: 20px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.25s ease;
        width: auto;
    }
    .quick-gateway-card .gateway-action-btn i {
        font-size: 0.74rem;
        transition: transform 0.25s ease;
    }
    .quick-gateway-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(7, 21, 39, 0.16), 0 0 0 2px var(--card-border-hover);
        border-color: transparent;
    }
    .quick-gateway-card:hover .card-accent-bar {
        height: 7px;
    }
    .quick-gateway-card:hover .gateway-icon-box {
        background: var(--card-accent);
        color: #ffffff;
        transform: scale(1.1);
        box-shadow: 0 8px 20px var(--card-accent-glow);
    }
    .quick-gateway-card:hover .gateway-title,
    .quick-gateway-card:hover .gateway-stat-num {
        color: var(--card-accent);
    }
    .quick-gateway-card:hover .gateway-action-btn {
        background: var(--btn-hover-bg);
        color: #ffffff;
        box-shadow: 0 4px 12px var(--card-accent-glow);
    }
    html[dir="rtl"] .quick-gateway-card:hover .gateway-action-btn i {
        transform: translateX(-4px);
    }
    html[dir="ltr"] .quick-gateway-card:hover .gateway-action-btn i {
        transform: translateX(4px);
    }

    @media (max-width: 1200px) {
        .hero-banner-inner { grid-template-columns: 1fr 310px; gap: 2.5rem; padding: 2.75rem 2.5rem; }
        .hero-avatar-circle { width: 310px; height: 310px; }
        .hero-avatar-initial { font-size: 7.5rem; }
    }
    @media (max-width: 1024px) {
        .dashboard-hero-banner { min-height: 440px; }
        .hero-banner-inner { grid-template-columns: 1fr; justify-items: center; text-align: center; padding: 2.5rem 1.75rem; gap: 2.25rem; }
        .hero-avatar-circle { width: 230px; height: 230px; }
        .hero-avatar-initial { font-size: 5.5rem; }
        .hero-title-group { align-items: center; text-align: center; }
        .hero-academic-meta { justify-content: center; }
        .hero-action-buttons { justify-content: center; }
        .metrics-grid-row { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .metrics-grid-row { grid-template-columns: 1fr; }
        .hero-avatar-circle { width: 190px; height: 190px; }
        .hero-avatar-initial { font-size: 4.5rem; }
    }
</style>
@endpush

@section('content')

@php
    $pct = $completionPercentage ?? ($faculty ? $faculty->calculateCompletionPercentage() : 0);
    $cleanName = preg_replace('/^(د\.|أ\.د\.|دكتور|دكتورة|بروفيسور|أستاذ|م\.)\s+/u', '', $faculty?->full_name_ar ?: ($faculty?->display_name ?: auth()->user()->name));
    $initialChar = mb_substr(trim($cleanName), 0, 1, 'UTF-8');
    $hasPhoto = $faculty?->photo_path && (Storage::disk('public')->exists($faculty->photo_path) || file_exists(public_path('storage/' . $faculty->photo_path)) || file_exists(public_path($faculty->photo_path)));
@endphp

{{-- ── 1. Grand Atmospheric Campus Hero Banner ── --}}
<section class="dashboard-hero-banner">
    <div class="hero-banner-inner">
        {{-- Right Side (Col 1 in RTL): Typography, Badges, Academic Meta & Actions --}}
        <div class="hero-title-group">
            <div class="hero-welcome-badge">
                <i class="fas fa-hand-sparkles"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'مرحباً بعودتك إلى بوابتك الأكاديمية' : 'Welcome to your Academic Portal' }}</span>
            </div>
            
            <h1 class="hero-faculty-name">
                {{ $faculty?->display_name ?? auth()->user()->name }}
            </h1>

            <div class="hero-academic-meta">
                <div class="meta-pill rank-pill">
                    <i class="fas fa-award"></i>
                    <span>{{ $faculty?->academicRank ? (app()->getLocale() === 'ar' ? $faculty->academicRank->name_ar : $faculty->academicRank->name_en) : (app()->getLocale() === 'ar' ? 'عضو هيئة تدريس' : 'Faculty Member') }}</span>
                </div>
                @if($faculty?->department)
                    <div class="meta-pill dept-pill">
                        <i class="fas fa-graduation-cap"></i>
                        <span>{{ app()->getLocale() === 'ar' ? $faculty->department->name_ar : $faculty->department->name_en }}</span>
                    </div>
                @endif
            </div>

            <p class="hero-faculty-desc">
                {{ app()->getLocale() === 'ar'
                    ? 'كلية الفجر للعلوم والتكنولوجيا — منصة متكاملة لإدارة ملفك الأكاديمي، متابعة أبحاثك العلمية المحكمة، وتوثيق مساهماتك العلمية والمؤسسية.'
                    : 'Al Fajr College of Science & Technology — Integrated platform for managing your academic profile, scholarly publications, and institutional contributions.'
                }}
            </p>

            <div class="hero-action-buttons">
                <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}" class="hero-btn-solid">
                    <i class="fas fa-user-edit"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'إدارة الملف الأكاديمي' : 'Manage Profile' }}</span>
                </a>
                <a href="{{ route('faculty.profile.preview', ['locale' => app()->getLocale()]) }}" target="_blank" class="hero-btn-outline">
                    <i class="fas fa-external-link-alt"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'معاينة الملف العام' : 'Public Profile' }}</span>
                </a>
            </div>
        </div>

        {{-- Left Side (Col 2 in RTL): Faculty Member Large Circular Frame (Enlarged like Public Site) --}}
        <div class="hero-avatar-wrapper">
            <div class="hero-avatar-circle" title="{{ $faculty?->display_name ?? auth()->user()->name }}">
                @if($hasPhoto)
                    <img src="{{ $faculty->photo_url }}" alt="{{ $faculty?->display_name ?? auth()->user()->name }}" class="hero-avatar-img">
                @else
                    <div class="hero-avatar-initial">
                        {{ $initialChar ?: 'ف' }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Subtle SVG wave --}}
    <div class="hero-banner-wave">
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none" style="width:100%; height:45px;">
            <path fill="white" d="M0,32 C320,80 720,0 1440,48 L1440,80 L0,80 Z"></path>
        </svg>
    </div>
</section>



{{-- ── 2. The 4 Cards in Exact Public Home Page Gateway Design ── --}}
<section class="metrics-grid-row">
    {{-- Card 1: ملفي الأكاديمي --}}
    <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}" class="quick-gateway-card card-blue">
        <div class="card-accent-bar"></div>
        <div class="gateway-icon-box">
            <i class="fas fa-id-card"></i>
        </div>
        <div class="gateway-stat-num">{{ $pct }}%</div>
        <h3 class="gateway-title">{{ app()->getLocale() === 'ar' ? 'ملفي الأكاديمي' : 'Academic Profile' }}</h3>
        <span class="gateway-action-btn">
            <span>{{ app()->getLocale() === 'ar' ? 'معاينة وتعديل الملف' : 'View Profile' }}</span>
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
        </span>
    </a>

    {{-- Card 2: المؤهلات العلمية --}}
    <a href="{{ route('faculty.qualifications.index', ['locale' => app()->getLocale()]) }}" class="quick-gateway-card card-indigo">
        <div class="card-accent-bar"></div>
        <div class="gateway-icon-box">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="gateway-stat-num">{{ $qualificationCount ?? 0 }}</div>
        <h3 class="gateway-title">{{ app()->getLocale() === 'ar' ? 'المؤهلات والدرجات' : 'Qualifications' }}</h3>
        <span class="gateway-action-btn">
            <span>{{ app()->getLocale() === 'ar' ? 'إدارة المؤهلات' : 'Manage Degrees' }}</span>
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
        </span>
    </a>

    {{-- Card 3: المنشورات والأبحاث --}}
    <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}" class="quick-gateway-card card-amber">
        <div class="card-accent-bar"></div>
        <div class="gateway-icon-box">
            <i class="fas fa-book-open"></i>
        </div>
        <div class="gateway-stat-num">{{ $publicationCount ?? 0 }}</div>
        <h3 class="gateway-title">{{ app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Publications' }}</h3>
        <span class="gateway-action-btn">
            <span>{{ app()->getLocale() === 'ar' ? 'استعراض الأبحاث' : 'View Research' }}</span>
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
        </span>
    </a>

    {{-- Card 4: طلبات الاعتماد --}}
    <a href="{{ route('faculty.requests.index', ['locale' => app()->getLocale()]) }}" class="quick-gateway-card card-emerald">
        <div class="card-accent-bar"></div>
        <div class="gateway-icon-box">
            <i class="fas fa-clipboard-check"></i>
        </div>
        <div class="gateway-stat-num">{{ $pendingRequests ?? 0 }}</div>
        <h3 class="gateway-title">{{ app()->getLocale() === 'ar' ? 'طلبات الاعتماد' : 'Update Requests' }}</h3>
        <span class="gateway-action-btn">
            <span>{{ app()->getLocale() === 'ar' ? 'متابعة الطلبات' : 'Track Requests' }}</span>
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
        </span>
    </a>
</section>

@endsection
