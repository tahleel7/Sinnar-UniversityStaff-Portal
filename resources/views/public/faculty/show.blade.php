@extends('layouts.app')

@php
    $member = $member ?? $faculty ?? null;
    $qualifications = $qualifications ?? $member?->qualifications ?? collect();
    $employment = $employment ?? $member?->employmentHistories ?? collect();
    $publications = $publications ?? $member?->publications ?? collect();
    $projects = $projects ?? $member?->projects ?? collect();
    $identifiers = $identifiers ?? $member?->academicIdentifiers ?? collect();
@endphp

@section('title', (app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en) . ' — ' . (app()->getLocale() === 'ar' ? 'الملف الأكاديمي — كلية الفجر للعلوم والتكنولوجيا' : 'Academic Profile — Al Fajr College'))
@section('meta_description', app()->getLocale() === 'ar' ? ($member->biography_ar ? Str::limit($member->biography_ar, 160) : 'الملف الأكاديمي لـ ' . $member->full_name_ar) : ($member->biography_en ? Str::limit($member->biography_en, 160) : 'Academic profile of ' . $member->full_name_en))
@section('og_image', $member->photo_url)

@push('styles')
<style>
    /* ── Profile Hero Header ── */
    .profile-hero-banner {
        background: linear-gradient(135deg, #071f3a 0%, #0d3866 50%, #155592 100%);
        color: var(--white);
        padding: 3rem 0 3.5rem;
        position: relative;
        overflow: hidden;
        border-bottom: 3px solid var(--primary-gold);
    }
    .profile-hero-grid {
        display: flex;
        align-items: center;
        gap: 2.5rem;
        flex-wrap: wrap;
    }
    .profile-avatar-wrap {
        position: relative;
        flex-shrink: 0;
    }
    .profile-avatar-img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 4px solid var(--primary-gold);
        object-fit: cover;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
        background: var(--primary-navy);
    }
    .profile-verified-badge {
        position: absolute;
        bottom: 6px;
        {{ app()->getLocale() === 'ar' ? 'left: 6px' : 'right: 6px' }};
        background: #10b981;
        color: white;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid #0d3866;
        box-shadow: 0 4px 10px rgba(0,0,0,0.25);
    }
    .profile-hero-details {
        flex: 1;
        min-width: 280px;
    }
    .profile-hero-name {
        font-size: clamp(1.8rem, 3vw, 2.4rem);
        font-weight: 900;
        color: var(--white);
        line-height: 1.25;
        margin-bottom: 0.35rem;
    }
    .profile-hero-rank {
        font-size: 1.1rem;
        color: var(--primary-gold);
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.35rem;
    }
    .profile-hero-affiliation {
        font-size: 0.95rem;
        color: rgba(255, 255, 255, 0.85);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    .profile-identifiers-pills {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex-wrap: wrap;
    }
    .pill-identifier {
        background: rgba(255, 255, 255, 0.12);
        color: var(--white);
        padding: 0.4rem 0.9rem;
        border-radius: var(--radius-pill);
        font-size: 0.82rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        border: 1px solid rgba(255, 255, 255, 0.25);
        transition: all 0.2s ease;
        backdrop-filter: blur(4px);
    }
    .pill-identifier:hover {
        background: var(--white);
        color: var(--primary-navy);
        border-color: var(--white);
        transform: translateY(-2px);
    }

    /* ── Layout & Sections ── */
    .profile-layout-grid {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 2rem;
        margin-top: 2rem;
    }
    .profile-sidebar-rail {
        position: sticky;
        top: 90px;
    }
    .profile-nav-card {
        background: var(--white);
        border: 1.5px solid var(--card-border);
        border-radius: var(--radius-card);
        padding: 1.25rem 1rem;
        box-shadow: var(--shadow-subtle);
    }
    .profile-nav-title {
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        color: var(--text-light);
        padding: 0.4rem 0.75rem 0.6rem;
        letter-spacing: 0.05em;
    }
    .profile-nav-item {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.65rem 0.85rem;
        border-radius: 10px;
        color: var(--primary-navy);
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 700;
        transition: all 0.15s ease;
        margin-bottom: 0.25rem;
    }
    .profile-nav-item:hover {
        background: #eff6ff;
        color: var(--primary-blue-mid);
    }
    .profile-nav-item i {
        width: 18px;
        text-align: center;
        color: var(--primary-blue);
    }

    /* ── Content Cards ── */
    .profile-content-card {
        background: var(--white);
        border: 1.5px solid var(--card-border);
        border-radius: var(--radius-card);
        overflow: hidden;
        box-shadow: var(--shadow-subtle);
        margin-bottom: 2rem;
    }
    .profile-card-head {
        padding: 1.25rem 1.75rem;
        background: #fafcff;
        border-bottom: 1px solid var(--card-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .profile-card-head h2 {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--primary-navy);
        display: flex;
        align-items: center;
        gap: 0.6rem;
        margin: 0;
    }
    .profile-card-head h2 i {
        color: var(--primary-gold);
    }
    .profile-card-body {
        padding: 1.75rem;
    }

    /* Timeline and Items */
    .timeline-item-row {
        display: flex;
        gap: 1.25rem;
        padding: 1.2rem 0;
        border-bottom: 1px solid #edf2f7;
    }
    .timeline-item-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .timeline-icon-badge {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #eff6ff;
        color: var(--primary-blue-mid);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    @media (max-width: 992px) {
        .profile-layout-grid { grid-template-columns: 1fr; }
        .profile-sidebar-rail { display: none; }
    }
</style>

<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "ProfilePage",
    "mainEntity": {
        "@@type": "Person",
        "name": "{{ $member->full_name_en }}",
        "givenName": "{{ $member->first_name_en }}",
        "familyName": "{{ $member->last_name_en }}",
        "jobTitle": "{{ $member->academicRank->name_en ?? '' }}",
        "worksFor": {
            "@@type": "EducationalOrganization",
            "name": "Al Fajr College of Science and Technology",
            "url": "https://fajr.edu.sd/ar"
        },
        "image": "{{ $member->photo_url }}"
        @if($member->institutional_email),"email": "{{ $member->institutional_email }}"@endif
        @if($identifiers->where('identifier_type','orcid')->where('is_verified',true)->isNotEmpty())
        ,"identifier": {
            "@@type": "PropertyValue",
            "propertyID": "ORCID",
            "value": "{{ $identifiers->where('identifier_type','orcid')->first()->identifier_value }}"
        }
        @endif
    }
}
</script>
@endpush

@section('content')

{{-- ── Profile Hero Banner ── --}}
<div class="profile-hero-banner">
    <div class="container">
        <div class="breadcrumbs" style="margin-bottom: 1.25rem;">
            <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}"><i class="fas fa-home"></i> {{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}</a>
            <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size:.65rem; opacity:.7;"></i>
            <a href="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}">{{ app()->getLocale() === 'ar' ? 'دليل أعضاء التدريس' : 'Faculty Directory' }}</a>
            <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size:.65rem; opacity:.7;"></i>
            <span>{{ app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en }}</span>
        </div>

        <div class="profile-hero-grid">
            <div class="profile-avatar-wrap">
                <img src="{{ $member->photo_url }}"
                     alt="{{ app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en }}"
                     class="profile-avatar-img">
                <div class="profile-verified-badge" title="{{ app()->getLocale() === 'ar' ? 'عضو هيئة تدريس معتمد' : 'Verified Faculty Member' }}">
                    <i class="fas fa-check" style="font-size:.85rem;"></i>
                </div>
            </div>

            <div class="profile-hero-details">
                <h1 class="profile-hero-name">
                    {{ app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en }}
                </h1>
                <div class="profile-hero-rank">
                    <i class="fas fa-award"></i>
                    <span>{{ app()->getLocale() === 'ar' ? $member->academicRank?->name_ar : $member->academicRank?->name_en }}</span>
                </div>
                <div class="profile-hero-affiliation">
                    <i class="fas fa-university" style="color:var(--primary-gold);"></i>
                    <span>
                        {{ app()->getLocale() === 'ar' ? $member->department?->name_ar : $member->department?->name_en }}
                        &nbsp;—&nbsp;
                        {{ app()->getLocale() === 'ar' ? $member->department?->college?->name_ar : $member->department?->college?->name_en }}
                    </span>
                </div>

                <div class="profile-identifiers-pills">
                    @foreach($identifiers->where('is_verified', true) as $id)
                        <a href="{{ $id->url }}" target="_blank" rel="noopener noreferrer" class="pill-identifier">
                            @if($id->identifier_type === 'orcid') <i class="fab fa-orcid" style="color:#a6ce39;"></i>
                            @elseif($id->identifier_type === 'google_scholar') <i class="fab fa-google" style="color:#4285F4;"></i>
                            @elseif($id->identifier_type === 'researchgate') <i class="fab fa-researchgate" style="color:#00CCBB;"></i>
                            @elseif($id->identifier_type === 'scopus') <i class="fas fa-atom" style="color:#f59e0b;"></i>
                            @else <i class="fas fa-id-badge"></i> @endif
                            <span>{{ $id->type_label }}</span>
                            <i class="fas fa-external-link-alt" style="font-size:.65rem; opacity:.7;"></i>
                        </a>
                    @endforeach
                </div>

                @if($member->cv_path)
                <div style="margin-top:1.15rem;">
                    <a href="{{ asset('storage/' . $member->cv_path) }}" target="_blank" download style="display:inline-flex; align-items:center; gap:.65rem; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; padding:.65rem 1.45rem; border-radius:30px; font-weight:800; font-size:.88rem; text-decoration:none; box-shadow:0 6px 20px rgba(2,132,199,0.35); transition:all .25s ease;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 24px rgba(2,132,199,0.45)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 20px rgba(2,132,199,0.35)'">
                        <i class="fas fa-file-arrow-down" style="font-size:1.05rem;"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'تحميل السيرة الذاتية (CV)' : 'Download Curriculum Vitae (CV)' }}</span>
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ── Main Layout with Sidebar TOC ── --}}
<section class="section-sm">
    <div class="container">
        <div class="profile-layout-grid">
            {{-- Sticky Navigation Rail --}}
            <aside class="profile-sidebar-rail">
                <div class="profile-nav-card">
                    <div class="profile-nav-title">{{ app()->getLocale() === 'ar' ? 'فهرس الملف الأكاديمي' : 'Profile Navigation' }}</div>
                    <a href="#biography" class="profile-nav-item"><i class="fas fa-user-tie"></i> {{ app()->getLocale() === 'ar' ? 'السيرة الذاتية' : 'Biography' }}</a>
                    @if($qualifications->isNotEmpty())
                        <a href="#qualifications" class="profile-nav-item"><i class="fas fa-graduation-cap"></i> {{ app()->getLocale() === 'ar' ? 'المؤهلات العلمية' : 'Qualifications' }}</a>
                    @endif
                    @if($employment->isNotEmpty())
                        <a href="#employment" class="profile-nav-item"><i class="fas fa-briefcase"></i> {{ app()->getLocale() === 'ar' ? 'التجربة المهنية' : 'Employment' }}</a>
                    @endif
                    @if($member->researchInterests->isNotEmpty())
                        <a href="#interests" class="profile-nav-item"><i class="fas fa-lightbulb"></i> {{ app()->getLocale() === 'ar' ? 'الاهتمامات البحثية' : 'Research Interests' }}</a>
                    @endif
                    @if($publications->isNotEmpty())
                        <a href="#publications" class="profile-nav-item"><i class="fas fa-book-open"></i> {{ app()->getLocale() === 'ar' ? 'المنشورات العلمية' : 'Publications' }} ({{ $publications->count() }})</a>
                    @endif
                    @if($projects->isNotEmpty())
                        <a href="#projects" class="profile-nav-item"><i class="fas fa-project-diagram"></i> {{ app()->getLocale() === 'ar' ? 'المشاريع البحثية' : 'Projects' }}</a>
                    @endif

                    @if($member->cv_path)
                    <div style="margin-top:1.25rem; padding-top:1.1rem; border-top:1px dashed #cbd5e1;">
                        <a href="{{ asset('storage/' . $member->cv_path) }}" target="_blank" download style="display:flex; align-items:center; justify-content:center; gap:.5rem; width:100%; padding:.65rem 1rem; background:#f0f9ff; color:#0284c7; border:1.5px solid #bae6fd; border-radius:12px; font-weight:800; font-size:.85rem; text-decoration:none; transition:all .2s; box-shadow:0 2px 6px rgba(2,132,199,0.08);" onmouseover="this.style.background='#0284c7'; this.style.color='#ffffff'" onmouseout="this.style.background='#f0f9ff'; this.style.color='#0284c7'">
                            <i class="fas fa-file-pdf" style="color:#ef4444; font-size:1.1rem;"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'تحميل السيرة الذاتية (CV)' : 'Download CV' }}</span>
                        </a>
                    </div>
                    @endif
                </div>
            </aside>

            {{-- Main Content Column --}}
            <main>
                {{-- 1. Biography & Contact --}}
                <section id="biography" class="profile-content-card">
                    <div class="profile-card-head" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
                        <h2><i class="fas fa-user-tie"></i> {{ app()->getLocale() === 'ar' ? 'السيرة الذاتية ومعلومات الاتصال' : 'Biography & Contact Info' }}</h2>
                        @if($member->cv_path)
                            <a href="{{ asset('storage/' . $member->cv_path) }}" target="_blank" download class="btn btn-sm" style="background:#f0f9ff; color:#0284c7; border:1.5px solid #bae6fd; font-weight:800; font-size:.84rem; padding:.45rem 1.15rem; border-radius:20px; text-decoration:none; display:inline-flex; align-items:center; gap:.5rem; transition:all .2s;" onmouseover="this.style.background='#0284c7'; this.style.color='#ffffff'" onmouseout="this.style.background='#f0f9ff'; this.style.color='#0284c7'">
                                <i class="fas fa-download"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'تحميل ملف الـ CV' : 'Download CV Document' }}</span>
                            </a>
                        @endif
                    </div>
                    <div class="profile-card-body">
                        @if($member->biography_ar || $member->biography_en)
                            <p style="font-size:1rem; line-height:1.9; color:var(--text-dark); margin-bottom:1.5rem;">
                                {{ app()->getLocale() === 'ar' ? ($member->biography_ar ?: $member->biography_en) : ($member->biography_en ?: $member->biography_ar) }}
                            </p>
                        @endif

                        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:1.25rem; padding-top:1.25rem; border-top:1px solid #edf2f7;">
                            @if($member->institutional_email)
                            <div>
                                <div style="font-size:.78rem; font-weight:800; color:var(--primary-blue-mid); text-transform:uppercase; margin-bottom:.3rem;">
                                    <i class="fas fa-envelope"></i> {{ app()->getLocale() === 'ar' ? 'البريد المؤسسي' : 'Institutional Email' }}
                                </div>
                                <a href="mailto:{{ $member->institutional_email }}" style="color:var(--primary-navy); font-weight:700; text-decoration:none;">{{ $member->institutional_email }}</a>
                            </div>
                            @endif

                            @if($member->specialization_id || $member->sub_specialization_ar || $member->sub_specialization_en)
                            <div>
                                <div style="font-size:.78rem; font-weight:800; color:var(--primary-blue-mid); text-transform:uppercase; margin-bottom:.3rem;">
                                    <i class="fas fa-microscope"></i> {{ app()->getLocale() === 'ar' ? 'التخصص الدقيق المعتمد' : 'Specialization' }}
                                </div>
                                <span style="color:var(--text-dark); font-weight:800;">
                                    {{ $member->specialization?->name ?? (app()->getLocale() === 'ar' ? $member->sub_specialization_ar : $member->sub_specialization_en) }}
                                </span>
                            </div>
                            @endif
                        </div>
                    </div>
                </section>

                {{-- 2. Qualifications --}}
                @if($qualifications->isNotEmpty())
                <section id="qualifications" class="profile-content-card">
                    <div class="profile-card-head">
                        <h2><i class="fas fa-graduation-cap"></i> {{ app()->getLocale() === 'ar' ? 'المؤهلات والدرجات العلمية' : 'Academic Qualifications' }}</h2>
                    </div>
                    <div class="profile-card-body">
                        @foreach($qualifications as $qual)
                        <div class="timeline-item-row">
                            <div class="timeline-icon-badge">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div style="flex:1;">
                                <div style="font-size:1.05rem; font-weight:800; color:var(--primary-navy);">{{ $qual->degree_title }}</div>
                                <div style="color:var(--primary-blue-mid); font-weight:700; font-size:.92rem; margin-top:.15rem;">
                                    {{ app()->getLocale() === 'ar' ? $qual->specialization_ar : ($qual->specialization_en ?: $qual->specialization_ar) }}
                                </div>
                                <div style="font-size:.85rem; color:var(--text-muted); margin-top:.35rem; display:flex; gap:1.25rem; flex-wrap:wrap;">
                                    <span><i class="fas fa-university" style="color:var(--primary-gold);"></i> {{ app()->getLocale() === 'ar' ? $qual->university_ar : ($qual->university_en ?: $qual->university_ar) }}</span>
                                    <span><i class="fas fa-map-pin"></i> {{ app()->getLocale() === 'ar' ? $qual->country_ar : ($qual->country_en ?: $qual->country_ar) }}</span>
                                    <span><i class="fas fa-calendar-alt"></i> {{ $qual->graduation_year }}</span>
                                </div>
                            </div>
                            @if($qual->is_verified)
                                <div><span class="badge badge-verified"><i class="fas fa-check-circle"></i> {{ app()->getLocale() === 'ar' ? 'معتمد' : 'Verified' }}</span></div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </section>
                @endif

                {{-- 3. Employment History --}}
                @if($employment->isNotEmpty())
                <section id="employment" class="profile-content-card">
                    <div class="profile-card-head">
                        <h2><i class="fas fa-briefcase"></i> {{ app()->getLocale() === 'ar' ? 'الخبرات والتجربة المهنية' : 'Employment & Career History' }}</h2>
                    </div>
                    <div class="profile-card-body">
                        @foreach($employment as $job)
                        <div class="timeline-item-row">
                            <div class="timeline-icon-badge" style="background:#fef3c7; color:#b45309;">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <div style="flex:1;">
                                <div style="font-size:1.05rem; font-weight:800; color:var(--primary-navy);">
                                    {{ app()->getLocale() === 'ar' ? $job->position_ar : ($job->position_en ?: $job->position_ar) }}
                                </div>
                                <div style="font-size:.92rem; color:var(--text-dark); margin-top:.15rem;">
                                    {{ app()->getLocale() === 'ar' ? $job->institution_ar : ($job->institution_en ?: $job->institution_ar) }}
                                </div>
                                <div style="font-size:.84rem; color:var(--text-muted); margin-top:.35rem; display:flex; align-items:center; gap:.5rem;">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>{{ $job->start_date?->format('Y') }} – {{ $job->is_current ? (app()->getLocale() === 'ar' ? 'حتى الآن' : 'Present') : ($job->end_date ? $job->end_date->format('Y') : 'Present') }}</span>
                                    @if($job->is_current)
                                        <span class="badge badge-verified" style="font-size:.72rem;">{{ app()->getLocale() === 'ar' ? 'الوظيفة الحالية' : 'Current Role' }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
                @endif

                {{-- 4. Research Interests --}}
                @if($member->researchInterests->isNotEmpty())
                <section id="interests" class="profile-content-card">
                    <div class="profile-card-head">
                        <h2><i class="fas fa-lightbulb"></i> {{ app()->getLocale() === 'ar' ? 'الاهتمامات البحثية ومجالات التخصص' : 'Research Interests & Fields' }}</h2>
                    </div>
                    <div class="profile-card-body">
                        <div style="display:flex; flex-wrap:wrap; gap:.6rem;">
                            @foreach($member->researchInterests as $interest)
                                <span class="tag tag-navy" style="font-size:.92rem; padding:.45rem 1rem; border-radius:30px;">
                                    <i class="fas fa-atom" style="font-size:.75rem; color:var(--primary-gold);"></i>
                                    {{ app()->getLocale() === 'ar' ? $interest->name_ar : $interest->name_en }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </section>
                @endif

                {{-- 5. Publications --}}
                @if($publications->isNotEmpty())
                <section id="publications" class="profile-content-card">
                    <div class="profile-card-head">
                        <h2><i class="fas fa-book-open"></i> {{ app()->getLocale() === 'ar' ? 'الإنتاج العلمي والمنشورات' : 'Scholarly Publications' }}</h2>
                        <span class="badge badge-verified">{{ $publications->count() }} {{ app()->getLocale() === 'ar' ? 'أبحاث منشورة' : 'Publications' }}</span>
                    </div>
                    <div class="profile-card-body">
                        @foreach($publications as $pub)
                        <div class="pub-item-card" style="margin-bottom:1.25rem; padding:1.25rem; border-radius:14px; border:1px solid #e2e8f0; background:#ffffff; box-shadow:0 2px 10px rgba(0,0,0,0.02);">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:.75rem; flex-wrap:wrap;">
                                <div style="display:flex; align-items:center; gap:.5rem;">
                                    <span class="tag tag-navy" style="background:#0f2942; color:#ffffff; font-weight:800; font-size:.76rem; border-radius:6px; padding:.25rem .7rem;">
                                        {{ $pub->type_label }}
                                    </span>
                                </div>
                                <span style="font-size:1.15rem; font-weight:900; color:var(--primary-navy); background:#f0f5fa; padding:.15rem .7rem; border-radius:8px; border:1px solid #e2e8f0;">
                                    {{ $pub->publication_year }}
                                </span>
                            </div>

                            <h3 style="font-size:1.12rem; font-weight:900; color:var(--primary-navy); line-height:1.45; margin-top:.45rem; margin-bottom:.4rem;">
                                {{ app()->getLocale() === 'ar' && $pub->title_ar ? $pub->title_ar : ($pub->title_en ?: $pub->title_ar) }}
                            </h3>

                            {{-- Author Details (Name & Academic Rank) --}}
                            <div style="font-size:.86rem; color:#0284c7; font-weight:800; display:flex; align-items:center; gap:.4rem; margin-bottom:.45rem; flex-wrap:wrap;">
                                <i class="fas fa-user-graduate" style="color:#0284c7;"></i>
                                <span>{{ $member->display_name }}</span>
                                <span style="color:#94a3b8;">—</span>
                                <span style="color:#475569; font-weight:700;">{{ $member->academicRank?->name_ar }}</span>
                            </div>

                            @if($pub->journal_or_conference_name)
                                <div style="font-size:.88rem; color:var(--text-muted); font-style:italic; margin-bottom:.45rem; display:flex; align-items:center; gap:.35rem;">
                                    <i class="fas fa-newspaper" style="font-size:.75rem; color:#0284c7;"></i>
                                    <span>{{ $pub->journal_or_conference_name }}</span>
                                </div>
                            @endif

                            <div style="display:flex; align-items:center; gap:.5rem; margin-top:.6rem; flex-wrap:wrap;">
                                @if($pub->doi)
                                    <a href="https://doi.org/{{ $pub->doi }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm" style="font-size:.78rem; font-weight:800; border-radius:8px; padding:.3rem .75rem; display:inline-flex; align-items:center; gap:.35rem;">
                                        <i class="fas fa-external-link-alt" style="font-size:.7rem;"></i>
                                        <span>DOI: {{ $pub->doi }}</span>
                                    </a>
                                @endif

                                @if($pub->publisher_url)
                                    <a href="{{ $pub->publisher_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm" style="font-size:.78rem; font-weight:800; border-radius:8px; padding:.3rem .75rem; display:inline-flex; align-items:center; gap:.35rem;">
                                        <i class="fas fa-link" style="font-size:.7rem;"></i>
                                        <span>{{ app()->getLocale() === 'ar' ? 'رابط البحث' : 'View Paper' }}</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
                @endif

                {{-- 6. Research Projects --}}
                @if($projects->isNotEmpty())
                <section id="projects" class="profile-content-card">
                    <div class="profile-card-head">
                        <h2><i class="fas fa-project-diagram"></i> {{ app()->getLocale() === 'ar' ? 'المشاريع والمنح البحثية' : 'Research Projects & Grants' }}</h2>
                    </div>
                    <div class="profile-card-body">
                        @foreach($projects as $project)
                        <div class="pub-item-card" style="margin-bottom:1.25rem;">
                            <div style="display:flex; align-items:center; gap:.5rem; flex-wrap:wrap;">
                                <span class="badge @if($project->status === 'ongoing') badge-pending @elseif($project->status === 'completed') badge-verified @else badge-draft @endif">
                                    {{ $project->status_label }}
                                </span>
                                @if($project->pivot->role)
                                    <span class="tag tag-navy">{{ ucfirst(str_replace('_', ' ', $project->pivot->role)) }}</span>
                                @endif
                            </div>
                            <h3 style="font-size:1.1rem; font-weight:800; color:var(--primary-navy);">
                                {{ app()->getLocale() === 'ar' && $project->title_ar ? $project->title_ar : $project->title_en }}
                            </h3>
                            @if($project->funding_source)
                                <div style="font-size:.88rem; color:var(--text-muted);"><i class="fas fa-hand-holding-usd" style="color:var(--primary-gold);"></i> {{ $project->funding_source }}</div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </section>
                @endif
            </main>
        </div>
    </div>
</section>
@endsection

