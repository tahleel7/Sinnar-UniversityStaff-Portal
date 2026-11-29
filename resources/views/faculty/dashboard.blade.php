@extends('layouts.faculty')

@section('title', app()->getLocale() === 'ar' ? 'لوحة تحكم عضو هيئة التدريس — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty Dashboard — Al Fajr College')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/faculty-dashboard.css') }}?v={{ time() }}">
@endpush

@section('content')

@php
    $pct = $completionPercentage ?? ($faculty ? $faculty->calculateCompletionPercentage() : 0);
    $cleanName = preg_replace('/^(د\.|أ\.د\.|دكتور|دكتورة|بروفيسور|أستاذ|م\.)\s+/u', '', $faculty?->full_name_ar ?: ($faculty?->display_name ?: auth()->user()->name));
    $initialChar = mb_substr(trim($cleanName), 0, 1, 'UTF-8');
    $hasPhoto = $faculty?->photo_path && (Storage::disk('public')->exists($faculty->photo_path) || file_exists(public_path('storage/' . $faculty->photo_path)) || file_exists(public_path($faculty->photo_path)));
@endphp

<div class="faculty-dashboard-container">
    
    {{-- ── 1. Grand Atmospheric Campus Hero Banner (Edge-to-Edge: No Top/Side Margins) ── --}}
    <section class="dashboard-hero-banner">
        {{-- Blueprint Grid Overlay --}}
        <div class="hero-blueprint-grid"></div>

        <div class="hero-banner-inner">
            {{-- Right Side (Col 1 in RTL): Professor details & actions --}}
            <div class="hero-title-group">
                {{-- Greeting Pill --}}
                <div class="hero-welcome-badge">
                    <i class="fas fa-sparkles"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'مرحباً بعودتك إلى بوابتك الأكاديمية' : 'Welcome to your Academic Portal' }}</span>
                </div>

                {{-- Name --}}
                <h1 class="hero-faculty-name">
                    {{ $faculty?->display_name ?? auth()->user()->name }}
                </h1>

                {{-- Meta Badges Row --}}
                <div class="hero-academic-meta">
                    {{-- Academic Rank Badge (Exact match with Overview / Profile page) --}}
                    <span class="rank-pill">
                        <i class="fas fa-award"></i>
                        <span>{{ $faculty?->academicRank ? (app()->getLocale() === 'ar' ? $faculty->academicRank->name_ar : $faculty->academicRank->name_en) : (app()->getLocale() === 'ar' ? 'عضو هيئة تدريس' : 'Faculty Member') }}</span>
                    </span>

                    {{-- Program / Department Badge --}}
                    @if($faculty?->department)
                        <span class="dept-pill">
                            <i class="fas fa-graduation-cap"></i>
                            <span>{{ app()->getLocale() === 'ar' ? $faculty->department->name_ar : $faculty->department->name_en }}</span>
                        </span>
                    @endif
                </div>

                {{-- Description --}}
                <p class="hero-faculty-desc">
                    {{ app()->getLocale() === 'ar'
                        ? 'كلية الفجر للعلوم والتكنولوجيا — منصة متكاملة لإدارة ملفك الأكاديمي، متابعة أبحاثك العلمية المحكمة، وتوثيق مساهماتك العلمية والمؤسسية.'
                        : 'Al Fajr College of Science & Technology — Integrated platform for managing your academic profile, scholarly publications, and institutional contributions.'
                    }}
                </p>

                {{-- Action Buttons --}}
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

            {{-- Left Side (Col 2 in RTL): Enlarged Circular Avatar Frame --}}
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
            <svg viewBox="0 0 1440 80" preserveAspectRatio="none" style="width:100%; height:36px;">
                <path fill="white" d="M0,32 C320,80 720,0 1440,48 L1440,80 L0,80 Z"></path>
            </svg>
        </div>
    </section>

    {{-- ── 2. The 4 Quick Gateway Cards (Titles Only - No Subtext - Perfect Height) ── --}}
    <div class="dashboard-cards-container">
        <section class="gateway-metrics-grid">
            
            {{-- Card 1: ملفي الأكاديمي --}}
            <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}" class="quick-gateway-card card-blue">
                <div class="card-accent-bar"></div>
                <div>
                    <div class="gateway-card-header">
                        <div class="gateway-icon-box">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <div class="gateway-stat-num">{{ $pct }}%</div>
                    </div>
                    <div class="gateway-card-body">
                        <h3 class="gateway-title">{{ app()->getLocale() === 'ar' ? 'ملفي الأكاديمي' : 'Academic Profile' }}</h3>
                    </div>
                </div>
                <div class="gateway-card-footer">
                    <span>{{ app()->getLocale() === 'ar' ? 'معاينة وتعديل الملف' : 'View & Edit Profile' }}</span>
                    <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                </div>
            </a>

            {{-- Card 2: المؤهلات والدرجات --}}
            <a href="{{ route('faculty.qualifications.index', ['locale' => app()->getLocale()]) }}" class="quick-gateway-card card-indigo">
                <div class="card-accent-bar"></div>
                <div>
                    <div class="gateway-card-header">
                        <div class="gateway-icon-box">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="gateway-stat-num">{{ $qualificationCount ?? 0 }}</div>
                    </div>
                    <div class="gateway-card-body">
                        <h3 class="gateway-title">{{ app()->getLocale() === 'ar' ? 'المؤهلات والدرجات' : 'Qualifications' }}</h3>
                    </div>
                </div>
                <div class="gateway-card-footer">
                    <span>{{ app()->getLocale() === 'ar' ? 'إدارة المؤهلات' : 'Manage Degrees' }}</span>
                    <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                </div>
            </a>

            {{-- Card 3: المنشورات والأبحاث --}}
            <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}" class="quick-gateway-card card-amber">
                <div class="card-accent-bar"></div>
                <div>
                    <div class="gateway-card-header">
                        <div class="gateway-icon-box">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="gateway-stat-num">{{ $publicationCount ?? 0 }}</div>
                    </div>
                    <div class="gateway-card-body">
                        <h3 class="gateway-title">{{ app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Publications' }}</h3>
                    </div>
                </div>
                <div class="gateway-card-footer">
                    <span>{{ app()->getLocale() === 'ar' ? 'استعراض الأبحاث' : 'View Research' }}</span>
                    <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                </div>
            </a>

            {{-- Card 4: الخبرات الوظيفية والمهنية --}}
            <a href="{{ route('faculty.employment.index', ['locale' => app()->getLocale()]) }}" class="quick-gateway-card card-emerald">
                <div class="card-accent-bar"></div>
                <div>
                    <div class="gateway-card-header">
                        <div class="gateway-icon-box">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="gateway-stat-num">{{ $employmentCount ?? 0 }}</div>
                    </div>
                    <div class="gateway-card-body">
                        <h3 class="gateway-title">{{ app()->getLocale() === 'ar' ? 'الخبرات والمسيرة المهنية' : 'Career & Experience' }}</h3>
                    </div>
                </div>
                <div class="gateway-card-footer">
                    <span>{{ app()->getLocale() === 'ar' ? 'إدارة السيرة المهنية' : 'Manage Experience' }}</span>
                    <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                </div>
            </a>

        </section>
    </div>

</div>
@endsection
