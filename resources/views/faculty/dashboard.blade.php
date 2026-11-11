@extends('layouts.faculty')

@section('title', app()->getLocale() === 'ar' ? 'لوحة تحكم عضو هيئة التدريس — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty Dashboard — Al Fajr College')

@push('styles')
<style>
    /* ── Hero Wave Banner (Exact Replica of Mockup Image 3) ── */
    .dashboard-hero-banner {
        background-color: #071f3a;
        background-image: 
            linear-gradient(135deg, rgba(7, 31, 58, 0.90) 0%, rgba(13, 56, 102, 0.82) 45%, rgba(10, 40, 75, 0.92) 100%),
            url("{{ asset('images/fajr-building.jpg') }}");
        background-size: cover;
        background-position: center 35%;
        background-repeat: no-repeat;
        border-radius: 24px;
        color: var(--white);
        position: relative;
        overflow: hidden;
        margin-bottom: 2.5rem;
        box-shadow: 0 16px 40px rgba(13, 43, 77, 0.15);
    }
    .hero-banner-inner {
        padding: 2.5rem 3rem;
        display: grid;
        grid-template-columns: 360px 1fr auto;
        gap: 2.5rem;
        align-items: center;
        position: relative;
        z-index: 2;
    }
    .hero-campus-thumbnail {
        height: 200px;
        border-radius: 18px;
        overflow: hidden;
        border: 3px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
    }
    .hero-campus-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .hero-title-group {
        text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
    }
    .hero-welcome-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(229, 168, 35, 0.18);
        border: 1px solid var(--primary-gold);
        color: var(--primary-gold);
        padding: 0.35rem 0.95rem;
        border-radius: var(--radius-pill);
        font-size: 0.82rem;
        font-weight: 800;
        margin-bottom: 0.75rem;
    }
    .hero-faculty-h1 {
        font-size: clamp(1.8rem, 2.5vw, 2.4rem);
        font-weight: 900;
        color: var(--white);
        line-height: 1.25;
        margin-bottom: 0.5rem;
    }
    .hero-faculty-p {
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.6;
        max-width: 620px;
    }
    .hero-3d-graphic {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .hero-3d-cap-icon {
        font-size: 6rem;
        color: var(--primary-gold);
        opacity: 0.9;
        filter: drop-shadow(0 10px 20px rgba(0,0,0,0.3));
    }

    /* Decorative bottom wave for hero */
    .hero-banner-wave {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        line-height: 0;
        z-index: 1;
        opacity: 0.15;
    }

    /* ── The 6 Core Service Cards (from Mockup Image 3) ── */
    .services-grid-6 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }
    .service-card-item {
        background: var(--white);
        border: 1.5px solid var(--card-border);
        border-radius: var(--radius-card);
        padding: 2rem 1.75rem;
        box-shadow: var(--shadow-subtle);
        text-decoration: none;
        color: inherit;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .service-card-item:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
        border-color: var(--primary-gold);
    }
    /* Subtle decorative curved shading on card bottom */
    .service-card-item::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 30px;
        background: radial-gradient(ellipse 120% 100% at 50% 100%, rgba(0, 86, 179, 0.08) 0%, transparent 100%);
        pointer-events: none;
    }
    .service-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }
    .service-icon-bubble {
        width: 64px;
        height: 64px;
        border-radius: 18px;
        background: linear-gradient(135deg, #e8f1fd 0%, #f0f6ff 100%);
        border: 1px solid #d4e4f7;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.65rem;
        color: var(--primary-blue-mid);
        box-shadow: 0 6px 16px rgba(0, 86, 179, 0.08);
        transition: transform 0.3s ease;
    }
    .service-card-item:hover .service-icon-bubble {
        transform: scale(1.08);
        background: linear-gradient(135deg, var(--primary-navy) 0%, var(--primary-blue) 100%);
        color: var(--primary-gold);
    }
    .service-action-arrow {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #f0f5fa;
        border: 1px solid var(--card-border);
        color: var(--primary-blue-mid);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        transition: all 0.25s ease;
    }
    .service-card-item:hover .service-action-arrow {
        background: var(--primary-blue-mid);
        color: var(--white);
        border-color: var(--primary-blue-mid);
        transform: scale(1.1);
    }
    .service-card-info {
        margin-top: auto;
    }
    .service-title-ar {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--primary-navy);
        line-height: 1.3;
        margin-bottom: 0.25rem;
    }
    .service-title-en {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--primary-blue-mid);
        margin-bottom: 0.4rem;
    }
    .service-desc-text {
        font-size: 0.85rem;
        color: var(--text-muted);
        line-height: 1.5;
    }

    /* ── Bottom 2 Feature Sections (Announcements & Welcome Guide) ── */
    .dashboard-bottom-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    /* Announcements Card */
    .announcements-box {
        background: var(--white);
        border: 1.5px solid var(--card-border);
        border-radius: var(--radius-card);
        overflow: hidden;
        box-shadow: var(--shadow-subtle);
        display: flex;
        flex-direction: column;
    }
    .announcements-head {
        padding: 1.15rem 1.5rem;
        background: linear-gradient(135deg, #071f3a 0%, #155592 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .announcements-head h3 {
        font-size: 1.05rem;
        font-weight: 800;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    .announcements-head a {
        color: var(--primary-gold);
        text-decoration: none;
        font-size: 0.82rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .announcements-list {
        padding: 1.25rem 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        flex: 1;
    }
    .announcement-item-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid #edf2f7;
    }
    .announcement-item-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .announcement-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: var(--primary-navy);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .announcement-title::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--primary-blue-mid);
        flex-shrink: 0;
    }
    .announcement-date-badge {
        background: #f0f5fa;
        color: var(--primary-blue-mid);
        padding: 0.3rem 0.65rem;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        white-space: nowrap;
    }

    /* Welcome Guide Card */
    .welcome-guide-box {
        background: linear-gradient(135deg, #eaf2fb 0%, #f4f8fe 100%);
        border: 1.5px solid #d0e2f5;
        border-radius: var(--radius-card);
        padding: 2rem 2.25rem;
        box-shadow: var(--shadow-subtle);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }
    .welcome-guide-content h3 {
        font-size: 1.3rem;
        font-weight: 900;
        color: var(--primary-navy);
        margin-bottom: 0.6rem;
    }
    .welcome-guide-content p {
        font-size: 0.95rem;
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 1.5rem;
        max-width: 440px;
    }
    .welcome-guide-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .welcome-3d-artwork {
        position: absolute;
        bottom: -15px;
        {{ app()->getLocale() === 'ar' ? 'left: 10px' : 'right: 10px' }};
        font-size: 6.5rem;
        color: var(--primary-blue);
        opacity: 0.15;
        pointer-events: none;
    }

    /* Profile Progress Ribbon */
    .profile-progress-ribbon {
        background: var(--white);
        border: 1px solid var(--card-border);
        border-radius: 14px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.25rem;
    }

    @media (max-width: 1100px) {
        .hero-banner-inner { grid-template-columns: 1fr; }
        .hero-campus-thumbnail { display: none; }
        .hero-3d-graphic { display: none; }
        .services-grid-6 { grid-template-columns: repeat(2, 1fr); }
        .dashboard-bottom-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .services-grid-6 { grid-template-columns: 1fr; }
        .hero-banner-inner { padding: 1.75rem 1.5rem; }
    }
</style>
@endpush

@section('content')

@php
    $faculty = auth()->user()?->facultyMember;
    $pct = $faculty?->completion_percentage ?? 0;
@endphp

{{-- ── 1. Curved Wave Hero Banner (Mockup Image 3) ── --}}
<section class="dashboard-hero-banner">
    <div class="hero-banner-inner">
        {{-- Campus Building Thumbnail --}}
        <div class="hero-campus-thumbnail">
            <img src="{{ asset('images/faculty-members-hero.jpg') }}" alt="Al Fajr Faculty & Researchers">
        </div>

        {{-- Main Banner Title & Welcome --}}
        <div class="hero-title-group">
            <div class="hero-welcome-badge">
                <i class="fas fa-university"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'مرحباً بعودتك د. ' . ($faculty?->display_name ?? auth()->user()->name) : 'Welcome, ' . ($faculty?->display_name ?? auth()->user()->name) }}</span>
            </div>
            <h1 class="hero-faculty-h1">
                {{ app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين' : 'Faculty & Researchers Portal' }}
            </h1>
            <p class="hero-faculty-p">
                {{ app()->getLocale() === 'ar'
                    ? 'منصة متكاملة لإدارة بياناتك الأكاديمية والبحثية، وتحديث مؤهلاتك ونشر إنتاجك العلمي.'
                    : 'Integrated academic platform to manage your scholarly profile, update qualifications, and publish research.'
                }}
            </p>
        </div>

        {{-- 3D Academic Artwork / Cap --}}
        <div class="hero-3d-graphic">
            <div class="hero-3d-cap-icon">
                <i class="fas fa-graduation-cap"></i>
            </div>
        </div>
    </div>

    {{-- Subtle SVG wave --}}
    <div class="hero-banner-wave">
        <svg viewBox="0 0 1440 80" preserveAspectRatio="none" style="width:100%; height:50px;">
            <path fill="white" d="M0,32 C320,80 720,0 1440,48 L1440,80 L0,80 Z"></path>
        </svg>
    </div>
</section>

{{-- ── 2. The 6 Main Interactive Service Cards (Mockup Image 3) ── --}}
<section class="services-grid-6">
    {{-- Card 1: ملفي الأكاديمي (Academic Profile) --}}
    <a href="{{ route('faculty.profile.personal', ['locale' => app()->getLocale()]) }}" class="service-card-item">
        <div class="service-card-top">
            <div class="service-icon-bubble">
                <i class="fas fa-user-cog"></i>
            </div>
            <div class="service-action-arrow">
                <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </div>
        </div>
        <div class="service-card-info">
            <div class="service-title-ar">{{ app()->getLocale() === 'ar' ? 'ملفي الأكاديمي' : 'Academic Profile' }}</div>
            <div class="service-title-en">Academic Profile</div>
            <div class="service-desc-text">{{ app()->getLocale() === 'ar' ? 'إدارة بياناتك الأكاديمية والدرجات العلمية' : 'Manage your personal and academic info' }}</div>
        </div>
    </a>

    {{-- Card 2: إدارة الأبحاث (Research Management) --}}
    <a href="{{ route('faculty.publications.create', ['locale' => app()->getLocale()]) }}" class="service-card-item">
        <div class="service-card-top">
            <div class="service-icon-bubble">
                <i class="fas fa-file-contract"></i>
            </div>
            <div class="service-action-arrow">
                <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </div>
        </div>
        <div class="service-card-info">
            <div class="service-title-ar">{{ app()->getLocale() === 'ar' ? 'إدارة الأبحاث' : 'Research Management' }}</div>
            <div class="service-title-en">Research Management</div>
            <div class="service-desc-text">{{ app()->getLocale() === 'ar' ? 'إضافة وتوثيق أبحاثك وأوراقك العلمية' : 'Add and manage your research papers' }}</div>
        </div>
    </a>

    {{-- Card 3: المنشورات العلمية (Publications) --}}
    <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}" class="service-card-item">
        <div class="service-card-top">
            <div class="service-icon-bubble">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="service-action-arrow">
                <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </div>
        </div>
        <div class="service-card-info">
            <div class="service-title-ar">{{ app()->getLocale() === 'ar' ? 'المنشورات العلمية' : 'Publications' }}</div>
            <div class="service-title-en">Publications ({{ $faculty?->publications?->count() ?? 0 }})</div>
            <div class="service-desc-text">{{ app()->getLocale() === 'ar' ? 'إدارة واستعراض منشوراتك المحكّمة' : 'View and manage peer-reviewed publications' }}</div>
        </div>
    </a>

    {{-- Card 4: الجدول والأنشطة البحثية (Research Schedule & Interests) --}}
    <a href="{{ route('faculty.interests', ['locale' => app()->getLocale()]) }}" class="service-card-item">
        <div class="service-card-top">
            <div class="service-icon-bubble">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="service-action-arrow">
                <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </div>
        </div>
        <div class="service-card-info">
            <div class="service-title-ar">{{ app()->getLocale() === 'ar' ? 'الجدول البحثي والاهتمامات' : 'Research Schedule' }}</div>
            <div class="service-title-en">Research Schedule & Interests</div>
            <div class="service-desc-text">{{ app()->getLocale() === 'ar' ? 'متابعة اهتماماتك ومجالاتك البحثية' : 'Track your research interests and milestones' }}</div>
        </div>
    </a>

    {{-- Card 5: المشاريع والخبرات (Research Projects & Experience) --}}
    <a href="{{ route('faculty.employment.index', ['locale' => app()->getLocale()]) }}" class="service-card-item">
        <div class="service-card-top">
            <div class="service-icon-bubble">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="service-action-arrow">
                <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </div>
        </div>
        <div class="service-card-info">
            <div class="service-title-ar">{{ app()->getLocale() === 'ar' ? 'المشاريع والخبرات' : 'Research Projects' }}</div>
            <div class="service-title-en">Research Projects & Career</div>
            <div class="service-desc-text">{{ app()->getLocale() === 'ar' ? 'إدارة مسيرتك المهنية ومشاريعك' : 'Manage your career history and projects' }}</div>
        </div>
    </a>

    {{-- Card 6: الشهادات والخطابات (Certificates & Letters / Update Requests) --}}
    <a href="{{ route('faculty.requests.index', ['locale' => app()->getLocale()]) }}" class="service-card-item">
        <div class="service-card-top">
            <div class="service-icon-bubble">
                <i class="fas fa-certificate"></i>
            </div>
            <div class="service-action-arrow">
                <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </div>
        </div>
        <div class="service-card-info">
            <div class="service-title-ar">{{ app()->getLocale() === 'ar' ? 'الشهادات والخطابات' : 'Certificates & Letters' }}</div>
            <div class="service-title-en">Certificates & Approvals</div>
            <div class="service-desc-text">{{ app()->getLocale() === 'ar' ? 'طلب اعتمادات وتحديثات الملف الأكاديمي' : 'Request profile verification and certificates' }}</div>
        </div>
    </a>
</section>

{{-- ── 3. Bottom Two Cards (Announcements & Welcome Guide) ── --}}
<section class="dashboard-bottom-grid">
    {{-- Left Box: أحدث الإعلانات (Latest Announcements) --}}
    <div class="announcements-box">
        <div class="announcements-head">
            <h3>
                <i class="fas fa-bullhorn" style="color:var(--primary-gold);"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'أحدث الإعلانات والتعميمات الأكاديمية' : 'Latest Academic Announcements' }}</span>
            </h3>
            <a href="#">
                <span>{{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View All' }}</span>
                <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </a>
        </div>
        <div class="announcements-list">
            <div class="announcement-item-row">
                <div class="announcement-title">
                    <span>{{ app()->getLocale() === 'ar' ? 'بدء استقبال أبحاث المؤتمر العلمي السنوي لكلية الفجر' : 'Call for Papers: Al Fajr Annual Scientific Conference' }}</span>
                </div>
                <div class="announcement-date-badge">
                    <i class="far fa-calendar-alt"></i>
                    <span>2026/11/10</span>
                </div>
            </div>

            <div class="announcement-item-row">
                <div class="announcement-title">
                    <span>{{ app()->getLocale() === 'ar' ? 'موعد تسليم تقارير الأنشطة والإنتاج البحثي الفصلي' : 'Deadline for Quarterly Research Activity Reports' }}</span>
                </div>
                <div class="announcement-date-badge">
                    <i class="far fa-calendar-alt"></i>
                    <span>2026/10/25</span>
                </div>
            </div>

            <div class="announcement-item-row">
                <div class="announcement-title">
                    <span>{{ app()->getLocale() === 'ar' ? 'إرشادات النشر وتحديث المعرفات العلمية (ORCID / Scopus)' : 'Guidelines for Academic Identifiers (ORCID / Scopus)' }}</span>
                </div>
                <div class="announcement-date-badge">
                    <i class="far fa-calendar-alt"></i>
                    <span>2026/10/15</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Box: مرحباً بك في بوابة أعضاء هيئة التدريس --}}
    <div class="welcome-guide-box">
        <div class="welcome-guide-content">
            <h3>{{ app()->getLocale() === 'ar' ? 'مرحباً بك في بوابة أعضاء هيئة التدريس' : 'Welcome to Faculty & Researchers Portal' }}</h3>
            <p>
                {{ app()->getLocale() === 'ar'
                    ? 'يمكنك من خلال هذه البوابة الوصول إلى جميع الخدمات الأكاديمية والبحثية بسهولة وأمان، وتحديث بياناتك الشخصية.'
                    : 'Access all academic and research services securely, update your personal record, and publish your work.'
                }}
            </p>

            {{-- Profile Completion Track --}}
            <div class="profile-progress-ribbon">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:.5rem;">
                    <span style="font-size:.84rem; font-weight:800; color:var(--primary-navy);">
                        <i class="fas fa-tasks" style="color:var(--primary-blue);"></i>
                        {{ app()->getLocale() === 'ar' ? 'نسبة اكتمال ملفك الأكاديمي' : 'Profile Completion Status' }}
                    </span>
                    <span style="font-size:1.1rem; font-weight:900; color:{{ $pct >= 80 ? '#059669' : 'var(--primary-blue-mid)' }};">{{ $pct }}%</span>
                </div>
                <div style="height:8px; background:#e2e8f0; border-radius:4px; overflow:hidden;">
                    <div style="height:100%; width:{{ $pct }}%; background:linear-gradient(90deg, var(--primary-blue) 0%, var(--primary-gold) 100%); border-radius:4px; transition:width .4s;"></div>
                </div>
            </div>

            <div class="welcome-guide-actions">
                <a href="{{ route('faculty.profile.preview', ['locale' => app()->getLocale()]) }}" target="_blank" class="btn btn-navy">
                    <i class="fas fa-external-link-alt"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'معاينة ملفك العام' : 'Preview Public Profile' }}</span>
                </a>
                <a href="{{ route('faculty.profile.personal', ['locale' => app()->getLocale()]) }}" class="btn btn-outline">
                    <i class="fas fa-edit"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'تحديث البيانات' : 'Update Info' }}</span>
                </a>
            </div>
        </div>

        <div class="welcome-3d-artwork">
            <i class="fas fa-graduation-cap"></i>
        </div>
    </div>
</section>

@endsection

