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
@section('meta_description', app()->getLocale() === 'ar' ? ($member->biography_ar ? Str::limit($member->biography_ar, 160) : 'الملف الأكاديمي لـ ' . $member->full_name_ar . ' بكلية الفجر للعلوم والتكنولوجيا.') : ($member->biography_en ? Str::limit($member->biography_en, 160) : 'Academic profile of ' . $member->full_name_en . ' at Al Fajr College of Science and Technology.'))
@section('meta_keywords', (app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en) . ', ' . ($member->department?->name_ar ?? '') . ', كلية الفجر للعلوم والتكنولوجيا, باحث, أبحاث علمية, السودان')
@section('og_image', $member->photo_url)
@section('og_type', 'profile')
@section('canonical', route('public.faculty.show', ['locale' => 'ar', 'slug' => $member->slug]))

@push('head_meta')
    {{-- Google Scholar & Webometrics Academic Meta Tags --}}
    <meta name="citation_author" content="{{ $member->full_name_en ?: $member->full_name_ar }}">
    <meta name="citation_author_institution" content="Al Fajr College of Science and Technology">
    @if($member->department)
        <meta name="citation_author_department" content="{{ $member->department->name_en ?: $member->department->name_ar }}">
    @endif
    @foreach($publications->take(10) as $pub)
        <meta name="citation_title" content="{{ $pub->title_en ?: $pub->title_ar }}">
        <meta name="citation_publication_date" content="{{ $pub->publication_year }}">
        @if($pub->journal_or_conference_name)
            <meta name="citation_journal_title" content="{{ $pub->journal_or_conference_name }}">
        @endif
        @if($pub->volume)
            <meta name="citation_volume" content="{{ $pub->volume }}">
        @endif
        @if($pub->issue)
            <meta name="citation_issue" content="{{ $pub->issue }}">
        @endif
        @if($pub->doi)
            <meta name="citation_doi" content="{{ $pub->doi }}">
        @endif
        @if($pub->repository_url || $pub->publisher_url)
            <meta name="citation_pdf_url" content="{{ $pub->repository_url ?: $pub->publisher_url }}">
        @endif
    @endforeach
@endpush

@php
    $personSchema = [
        '@type' => 'Person',
        '@id' => route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]) . '#person',
        'name' => $member->full_name_ar,
        'alternateName' => $member->full_name_en,
        'jobTitle' => $member->academicRank?->name_ar ?: $member->academicRank?->name_en,
        'worksFor' => [
            '@type' => 'CollegeOrUniversity',
            '@id' => 'https://fajr.edu.sd#university',
            'name' => 'كلية الفجر للعلوم والتكنولوجيا',
            'alternateName' => 'Al Fajr College of Science and Technology',
            'url' => 'https://fajr.edu.sd',
        ],
        'url' => route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]),
    ];

    if ($member->photo_url) {
        $personSchema['image'] = $member->photo_url;
    }
    if ($member->institutional_email) {
        $personSchema['email'] = 'mailto:' . $member->institutional_email;
    }
    if ($member->department) {
        $personSchema['worksFor']['department'] = [
            '@type' => 'Department',
            'name' => $member->department->name_ar,
            'alternateName' => $member->department->name_en,
        ];
    }
    $bioText = $member->biography_ar ?: $member->biography_en;
    if ($bioText) {
        $personSchema['description'] = Str::limit(strip_tags($bioText), 300);
    }
    $sameAsUrls = $identifiers->map(fn($id) => $id->link_url)->filter()->values()->all();
    if (!empty($sameAsUrls)) {
        $personSchema['sameAs'] = $sameAsUrls;
    }
    if ($qualifications->isNotEmpty()) {
        $personSchema['alumniOf'] = $qualifications->map(fn($q) => [
            '@type' => 'EducationalOrganization',
            'name' => $q->institution_ar ?: $q->institution_en,
        ])->all();
    }
    if ($member->researchInterests->isNotEmpty()) {
        $personSchema['knowsAbout'] = $member->researchInterests->pluck('name_ar')->filter()->values()->all();
    }

    $breadcrumbSchema = [
        '@type' => 'BreadcrumbList',
        '@id' => route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]) . '#breadcrumbs',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home',
                'item' => route('public.home', ['locale' => app()->getLocale()]),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => app()->getLocale() === 'ar' ? 'دليل أعضاء التدريس' : 'Faculty Directory',
                'item' => route('public.faculty.index', ['locale' => app()->getLocale()]),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en,
                'item' => route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]),
            ],
        ],
    ];

    $profilePageSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'ProfilePage',
                '@id' => route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]),
                'url' => route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]),
                'name' => (app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en) . ' — ' . (app()->getLocale() === 'ar' ? 'الملف الأكاديمي' : 'Academic Profile'),
                'isPartOf' => [
                    '@type' => 'WebSite',
                    '@id' => route('public.home', ['locale' => app()->getLocale()]) . '#website',
                    'name' => app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology',
                    'url' => route('public.home', ['locale' => app()->getLocale()]),
                ],
                'mainEntity' => $personSchema,
            ],
            $breadcrumbSchema,
        ],
    ];
@endphp

@push('schema')
<script type="application/ld+json">
{!! json_encode($profilePageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/public-faculty-show.css') }}">
@endpush

@section('content')

{{-- ── Profile Hero Banner ── --}}
<div class="profile-hero-banner">
    @include('partials.hero-shapes')
    <div class="container" style="position: relative; z-index: 3;">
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

                @php
                    $orderedIdentifiers = $identifiers->sortBy(function($id) {
                        $priority = [
                            'orcid' => 1,
                            'google_scholar' => 2,
                            'scopus' => 3,
                            'researchgate' => 4,
                            'linkedin' => 5,
                        ];
                        return $priority[$id->identifier_type] ?? 99;
                    });
                @endphp

                <div class="profile-hero-actions-bar">
                    @if($member->cv_url)
                        <div class="hero-cv-actions">
                            <a href="{{ route('public.faculty.cv.download', ['locale' => app()->getLocale(), 'slug' => $member->slug]) }}" class="btn-hero-cv-download">
                                <i class="fas fa-file-pdf"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'تحميل السيرة الذاتية (CV)' : 'Download CV' }}</span>
                                <i class="fas fa-arrow-down" style="font-size:0.75rem; opacity:0.85;"></i>
                            </a>
                            <a href="{{ route('public.faculty.cv.view', ['locale' => app()->getLocale(), 'slug' => $member->slug]) }}" target="_blank" class="btn-hero-cv-view">
                                <i class="fas fa-eye"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'معاينة في المتصفح' : 'View in Browser' }}</span>
                                <i class="fas fa-external-link-alt" style="font-size:0.7rem; opacity:0.75;"></i>
                            </a>
                        </div>
                    @endif

                    @if($orderedIdentifiers->isNotEmpty())
                        @if($member->cv_url)
                            <div class="hero-actions-divider" aria-hidden="true"></div>
                        @endif
                        <div class="hero-identifiers-group" title="{{ app()->getLocale() === 'ar' ? 'المعرفات والحسابات الأكاديمية المعتمدة' : 'Verified Academic Profiles' }}">
                            @foreach($orderedIdentifiers as $id)
                                <a href="{{ $id->link_url ?: '#' }}"
                                   target="{{ $id->link_url ? '_blank' : '_self' }}"
                                   rel="noopener noreferrer"
                                   class="hero-identifier-btn id-{{ $id->identifier_type }}"
                                   title="{{ $id->type_label }}{{ $id->identifier_value ? ' (' . $id->identifier_value . ')' : '' }}"
                                   aria-label="{{ $id->type_label }}">
                                    @if($id->identifier_type === 'orcid')
                                        <i class="fab fa-orcid"></i>
                                    @elseif($id->identifier_type === 'google_scholar')
                                        <i class="fab fa-google"></i>
                                    @elseif($id->identifier_type === 'researchgate')
                                        <i class="fab fa-researchgate"></i>
                                    @elseif($id->identifier_type === 'scopus')
                                        <i class="fas fa-atom"></i>
                                    @elseif($id->identifier_type === 'linkedin')
                                        <i class="fab fa-linkedin-in"></i>
                                    @else
                                        <i class="fas fa-graduation-cap"></i>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @include('partials.hero-curve')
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

                    @if($member->cv_url)
                    <div class="sidebar-cv-box">
                        <a href="{{ route('public.faculty.cv.download', ['locale' => app()->getLocale(), 'slug' => $member->slug]) }}" class="btn-sidebar-cv">
                            <i class="fas fa-file-pdf" style="color:#ef4444; font-size:1.15rem;"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'تحميل السيرة الذاتية (CV)' : 'Download CV' }}</span>
                        </a>
                        <a href="{{ route('public.faculty.cv.view', ['locale' => app()->getLocale(), 'slug' => $member->slug]) }}" target="_blank" class="btn-sidebar-cv" style="margin-top:0.45rem; background:#ffffff; color:#475569 !important; border-color:#e2e8f0;">
                            <i class="fas fa-eye" style="color:#0284c7;"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'معاينة في المتصفح' : 'View in Browser' }}</span>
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
                        @if($member->cv_url)
                            <div class="bio-cv-actions" style="display:flex; gap:0.5rem; align-items:center; flex-wrap:wrap;">
                                <a href="{{ route('public.faculty.cv.download', ['locale' => app()->getLocale(), 'slug' => $member->slug]) }}" class="btn-sidebar-cv" style="width:auto; padding:0.45rem 1.15rem; font-size:0.84rem; border-radius:20px; white-space:nowrap;">
                                    <i class="fas fa-file-pdf" style="color:#ef4444;"></i>
                                    <span>{{ app()->getLocale() === 'ar' ? 'تحميل السيرة الذاتية (CV)' : 'Download CV Document' }}</span>
                                </a>
                                <a href="{{ route('public.faculty.cv.view', ['locale' => app()->getLocale(), 'slug' => $member->slug]) }}" target="_blank" class="btn-sidebar-cv" style="width:auto; padding:0.45rem 1rem; font-size:0.84rem; border-radius:20px; background:#ffffff; color:#475569 !important; border-color:#e2e8f0; white-space:nowrap;">
                                    <i class="fas fa-eye" style="color:#0284c7;"></i>
                                    <span>{{ app()->getLocale() === 'ar' ? 'معاينة' : 'View' }}</span>
                                </a>
                            </div>
                        @endif
                    </div>
                    <div class="profile-card-body">
                        @if($member->biography_ar || $member->biography_en)
                            <p class="profile-bio-text">
                                {{ app()->getLocale() === 'ar' ? ($member->biography_ar ?: $member->biography_en) : ($member->biography_en ?: $member->biography_ar) }}
                            </p>
                        @else
                            <div style="background:#f8fafc; border:1px dashed #cbd5e1; border-radius:12px; padding:1.25rem; text-align:center; color:#64748b; font-size:0.92rem; margin-bottom:1.5rem;">
                                <i class="fas fa-info-circle" style="color:#0284c7; margin-inline-end:0.4rem;"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'لم تتم إضافة النبذة التعريفية بعد.' : 'No biography added yet.' }}</span>
                            </div>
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

@push('scripts')
@php
    $schemaIdentifiers = $identifiers->where('identifier_type','orcid')->first();
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfilePage',
        'mainEntity' => array_filter([
            '@type' => 'Person',
            'name' => $member->full_name_en,
            'givenName' => $member->first_name_en,
            'familyName' => $member->last_name_en,
            'jobTitle' => $member->academicRank->name_en ?? '',
            'worksFor' => [
                '@type' => 'EducationalOrganization',
                'name' => 'Al Fajr College of Science and Technology',
                'url' => 'https://fajr.edu.sd/ar',
            ],
            'image' => $member->photo_url,
            'email' => $member->institutional_email ?: null,
            'identifier' => $schemaIdentifiers ? [
                '@type' => 'PropertyValue',
                'propertyID' => 'ORCID',
                'value' => $schemaIdentifiers->identifier_value,
            ] : null,
        ]),
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush
