@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'الرئيسية — بوابة أعضاء هيئة التدريس والباحثين' : 'Home — Faculty & Researchers Portal')

@push('styles')
<style>
    /* Metric Cards Section (Directly from Mockup Image 2) */
    .metric-cards-section {
        max-width: 1400px;
        margin: -2.5rem auto 3.5rem;
        padding: 0 2rem;
        position: relative;
        z-index: 10;
    }
    .metrics-grid-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
    }
    .fajr-stat-card {
        background: var(--white);
        border: 1.5px solid var(--card-border);
        border-radius: var(--radius-card);
        padding: 2rem 1.5rem 1.75rem;
        text-align: center;
        box-shadow: var(--shadow-subtle);
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .fajr-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
        border-color: var(--primary-gold);
    }
    /* Subtle decorative wave at bottom of each card */
    .fajr-stat-card::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 24px;
        background: radial-gradient(ellipse 120% 100% at 50% 100%, rgba(0, 86, 179, 0.08) 0%, transparent 100%);
        pointer-events: none;
    }
    .stat-card-icon {
        width: 58px;
        height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.75rem;
        color: var(--primary-blue-mid);
        font-size: 2.2rem;
    }
    .stat-card-number {
        font-size: 2.6rem;
        font-weight: 900;
        color: var(--primary-navy);
        line-height: 1;
        margin-bottom: 0.4rem;
        font-family: {{ app()->getLocale() === 'ar' ? "'Tajawal', sans-serif" : "'Plus Jakarta Sans', sans-serif" }};
    }
    .stat-card-label {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--primary-navy);
    }

    /* Section Headers */
    .section-title-wrap {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 2rem;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .section-title-h2 {
        font-size: 1.65rem;
        font-weight: 900;
        color: var(--primary-navy);
        position: relative;
        padding-bottom: 0.45rem;
    }
    .section-title-h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 0;
        width: 48px;
        height: 4px;
        background: var(--primary-gold);
        border-radius: 2px;
    }
    .section-title-sub {
        font-size: 0.95rem;
        color: var(--text-muted);
        margin-top: 0.35rem;
    }

    /* Faculty Cards Grid */
    .faculty-cards-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 3.5rem;
    }
    .fajr-member-box {
        background: var(--white);
        border: 1.5px solid var(--card-border);
        border-radius: var(--radius-card);
        overflow: hidden;
        box-shadow: var(--shadow-subtle);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }
    .fajr-member-box:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-hover);
        border-color: var(--primary-blue);
    }
    .member-top-banner {
        padding: 2rem 1.5rem 1.25rem;
        text-align: center;
        background: linear-gradient(to bottom, #f4f8fc 0%, var(--white) 100%);
        border-bottom: 1px solid rgba(217, 229, 240, 0.6);
        position: relative;
    }
    .member-photo-circle {
        width: 104px;
        height: 104px;
        border-radius: 50%;
        object-fit: cover;
        border: 3.5px solid var(--primary-gold);
        box-shadow: 0 8px 20px rgba(13, 43, 77, 0.15);
        margin: 0 auto 1rem;
        display: block;
    }
    .member-name-text {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--primary-navy);
        line-height: 1.3;
    }
    .member-rank-label {
        font-size: 0.88rem;
        font-weight: 800;
        color: var(--primary-blue-mid);
        margin-top: 0.3rem;
    }
    .member-dept-label {
        font-size: 0.82rem;
        color: var(--text-muted);
        margin-top: 0.2rem;
    }
    .member-info-content {
        padding: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .member-spec-line {
        font-size: 0.86rem;
        color: var(--text-muted);
        margin-bottom: 1rem;
        line-height: 1.5;
    }
    .member-pills-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        margin-bottom: 1.5rem;
    }
    .tag-badge-pill {
        background: rgba(0, 86, 179, 0.08);
        color: var(--primary-blue-mid);
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.25rem 0.75rem;
        border-radius: var(--radius-pill);
    }
    .member-box-bottom {
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid var(--card-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .btn-view-profile {
        background: var(--primary-navy);
        color: var(--white);
        font-size: 0.88rem;
        font-weight: 800;
        padding: 0.5rem 1.15rem;
        border-radius: var(--radius-btn);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.2s;
    }
    .btn-view-profile:hover {
        background: var(--primary-blue-mid);
        color: var(--white);
    }

    /* Departments Row */
    .depts-grid-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 3.5rem;
    }
    .dept-card-item {
        background: var(--white);
        border: 1.5px solid var(--card-border);
        border-radius: var(--radius-card);
        padding: 1.75rem 1.5rem;
        box-shadow: var(--shadow-subtle);
        text-decoration: none;
        color: inherit;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        gap: 1.15rem;
    }
    .dept-card-item:hover {
        border-color: var(--primary-gold);
        transform: translateY(-3px);
        box-shadow: var(--shadow-hover);
    }
    .dept-card-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: var(--primary-navy);
        color: var(--primary-gold);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }

    @media (max-width: 992px) {
        .metrics-grid-row { grid-template-columns: 1fr 1fr; }
        .faculty-cards-grid { grid-template-columns: 1fr 1fr; }
        .depts-grid-cards { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 640px) {
        .metrics-grid-row { grid-template-columns: 1fr; }
        .faculty-cards-grid { grid-template-columns: 1fr; }
        .depts-grid-cards { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

{{-- ── 1. Hero Wave Section (Exact Replica of Mockup Image 2) ── --}}
<section class="hero-wave-wrapper">
    <div class="hero-wave-container">
        {{-- Campus / Faculty Picture Card (Left in RTL, Right in LTR) --}}
        <div class="hero-campus-image-card">
            <img src="{{ asset('images/faculty-members-hero.jpg') }}" alt="{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty Members & Researchers — Al Fajr College of Science and Technology' }}">
        </div>

        {{-- Text & CTAs (Right in RTL, Left in LTR) --}}
        <div class="hero-text-content">
            <h1 class="hero-main-title">
                {{ app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين' : 'Faculty & Researchers Portal' }}
            </h1>
            <p class="hero-sub-title">
                {{ app()->getLocale() === 'ar'
                    ? 'اكتشف الكفاءات الأكاديمية وتصفح الملفات الشخصية للأساتذة والباحثين، واستعرض الإنتاج العلمي للمجتمع الأكاديمي.'
                    : 'Discover academic competencies, browse faculty & researcher profiles, and explore scholarly publications of our academic community.'
                }}
            </p>
            <div class="hero-cta-buttons">
                <a href="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" class="btn-cta-gold">
                    <i class="fas fa-user-friends"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'تصفح دليل الأساتذة' : 'Browse Faculty Directory' }}</span>
                </a>
                <a href="{{ route('public.publications.index', ['locale' => app()->getLocale()]) }}" class="btn-cta-outline">
                    <i class="fas fa-book-open"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Research & Publications' }}</span>
                </a>
            </div>
        </div>
    </div>

    {{-- The Signature Curved Wave with Golden Stroke (Exact curve from image 2) --}}
    <div class="hero-curved-wave">
        <svg viewBox="0 0 1440 95" preserveAspectRatio="none">
            {{-- Gold decorative outline curve --}}
            <path class="wave-accent-stroke" d="M0,60 C400,90 900,10 1440,70 L1440,95 L0,95 Z"></path>
            {{-- Main solid background fill curve --}}
            <path class="wave-fill-bg" d="M0,64 C400,94 900,14 1440,74 L1440,95 L0,95 Z"></path>
        </svg>
    </div>
</section>

{{-- ── 2. Metric Cards Section (Exact 4 Cards from Mockup Image 2) ── --}}
<section class="metric-cards-section">
    <div class="metrics-grid-row">
        {{-- Card 1: 2 برامج أكاديمية --}}
        <div class="fajr-stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="stat-card-number">{{ $stats['departments'] ?? 2 }}</div>
            <div class="stat-card-label">{{ app()->getLocale() === 'ar' ? 'برامج أكاديمية وكليات' : 'Academic Programs' }}</div>
        </div>

        {{-- Card 2: 5 أعضاء هيئة تدريس --}}
        <div class="fajr-stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-university"></i>
            </div>
            <div class="stat-card-number">{{ $stats['faculty'] ?? 5 }}</div>
            <div class="stat-card-label">{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة تدريس' : 'Faculty Members' }}</div>
        </div>

        {{-- Card 3: 3 أقسام علمية --}}
        <div class="fajr-stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-card-number">{{ $departments->count() }}</div>
            <div class="stat-card-label">{{ app()->getLocale() === 'ar' ? 'أقسام علمية' : 'Scientific Departments' }}</div>
        </div>

        {{-- Card 4: أبحاث ومنشورات --}}
        <div class="fajr-stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-microscope"></i>
            </div>
            <div class="stat-card-number">{{ $stats['publications'] ?? 1 }}</div>
            <div class="stat-card-label">{{ app()->getLocale() === 'ar' ? 'مؤسسة بحثية وإنتاج علمي' : 'Research Publications' }}</div>
        </div>
    </div>
</section>

{{-- ── 3. Faculty Members Showcase ── --}}
<div class="container" style="max-width:1400px; padding:0 2rem;">
    <div class="section-title-wrap">
        <div>
            <h2 class="section-title-h2">{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس والباحثين' : 'Faculty Members & Researchers' }}</h2>
            <p class="section-title-sub">{{ app()->getLocale() === 'ar' ? 'الملفات الأكاديمية المعتمدة لنخبة الأساتذة والباحثين في كلية الفجر للعلوم والتكنولوجيا' : 'Verified academic profiles of distinguished faculty members' }}</p>
        </div>
        <a href="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" class="btn-cta-gold" style="font-size:.88rem; padding:.5rem 1.25rem;">
            <span>{{ app()->getLocale() === 'ar' ? 'عرض الدليل كاملاً' : 'View Full Directory' }}</span>
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
        </a>
    </div>

    <div class="faculty-cards-grid">
        @foreach($featuredFaculty as $member)
        <div class="fajr-member-box">
            <div class="member-top-banner">
                <img src="{{ $member->photo_url }}" alt="{{ $member->full_name }}" class="member-photo-circle">
                <h3 class="member-name-text">{{ $member->full_name }}</h3>
                <div class="member-rank-label">
                    {{ app()->getLocale() === 'ar' ? $member->academicRank?->name_ar : $member->academicRank?->name_en }}
                </div>
                <div class="member-dept-label">
                    <i class="fas fa-building" style="font-size:.72rem;"></i>
                    {{ app()->getLocale() === 'ar' ? $member->department?->name_ar : $member->department?->name_en }}
                </div>
            </div>

            <div class="member-info-content">
                @if($member->sub_specialization)
                <div class="member-spec-line">
                    <i class="fas fa-tag" style="color:var(--primary-gold); font-size:.78rem;"></i>
                    {{ $member->sub_specialization }}
                </div>
                @endif

                @if($member->researchInterests->isNotEmpty())
                <div class="member-pills-row">
                    @foreach($member->researchInterests->take(3) as $interest)
                    <span class="tag-badge-pill">{{ app()->getLocale() === 'ar' ? $interest->name_ar : $interest->name_en }}</span>
                    @endforeach
                </div>
                @endif

                <div class="member-box-bottom">
                    <span style="font-size:.82rem; font-weight:700; color:var(--text-muted);">
                        <i class="fas fa-book" style="color:var(--primary-blue-mid);"></i>
                        {{ $member->publications->count() }} {{ app()->getLocale() === 'ar' ? 'بحث موثق' : 'Publications' }}
                    </span>
                    <a href="{{ route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]) }}" class="btn-view-profile">
                        <span>{{ app()->getLocale() === 'ar' ? 'عرض الملف' : 'View Profile' }}</span>
                        <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size:.75rem;"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ── 4. Academic Departments Showcase ── --}}
    <div class="section-title-wrap">
        <div>
            <h2 class="section-title-h2">{{ app()->getLocale() === 'ar' ? 'الأقسام الأكاديمية' : 'Academic Departments' }}</h2>
            <p class="section-title-sub">{{ app()->getLocale() === 'ar' ? 'تصفح أعضاء هيئة التدريس حسب الأقسام العلمية المعتمدة' : 'Browse faculty members grouped by academic departments' }}</p>
        </div>
        <a href="{{ route('public.departments.index', ['locale' => app()->getLocale()]) }}" class="btn-lang-pill">
            <span>{{ app()->getLocale() === 'ar' ? 'جميع الأقسام' : 'All Departments' }}</span>
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
        </a>
    </div>

    <div class="depts-grid-cards">
        @foreach($departments as $dept)
        <a href="{{ route('public.departments.show', ['locale' => app()->getLocale(), 'slug' => $dept->slug]) }}" class="dept-card-item">
            <div class="dept-card-icon">
                <i class="fas fa-flask"></i>
            </div>
            <div style="flex:1;">
                <div style="font-weight:800; font-size:1.05rem; color:var(--primary-navy); line-height:1.3;">
                    {{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }}
                </div>
                <div style="font-size:0.8rem; color:var(--text-muted); margin-top:0.25rem;">
                    {{ app()->getLocale() === 'ar' ? $dept->college?->name_ar : $dept->college?->name_en }}
                </div>
                <div style="font-size:0.82rem; font-weight:800; color:var(--primary-gold-hover); margin-top:0.4rem; display:inline-flex; align-items:center; gap:0.35rem;">
                    <span>{{ $dept->faculty_members_count }} {{ app()->getLocale() === 'ar' ? 'عضو هيئة تدريس' : 'Faculty Members' }}</span>
                    <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size:.7rem;"></i>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>

@endsection

