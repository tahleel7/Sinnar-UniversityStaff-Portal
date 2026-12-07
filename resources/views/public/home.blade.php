@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology')
@section('meta_description', app()->getLocale() === 'ar' ? 'المنصة الرسمية المعتمدة لأعضاء هيئة التدريس والباحثين بكلية الفجر للعلوم والتكنولوجيا. تصفح الملفات الأكاديمية والإنتاج العلمي والأبحاث المحكمة والمشاريع.' : 'Official Faculty & Researchers Portal at Al Fajr College of Science and Technology. Explore verified academic profiles, scholarly publications, and research projects.')
@section('meta_keywords', 'كلية الفجر للعلوم والتكنولوجيا, دليل أعضاء هيئة التدريس, أبحاث علمية, باحثين, السودان, تصنيف الجامعات, Webometrics, QS, Al Fajr College of Science and Technology, Faculty Portal, Researchers')
@section('canonical', route('public.home', ['locale' => 'ar']))

@php
    $homeSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'CollegeOrUniversity',
                '@id' => 'https://fajr.edu.sd#university',
                'name' => 'كلية الفجر للعلوم والتكنولوجيا',
                'alternateName' => [
                    'Al Fajr College of Science and Technology',
                    'Al-Fajr College',
                    'كلية الفجر',
                ],
                'url' => 'https://fajr.edu.sd',
                'logo' => asset('images/fajr-logo.png'),
                'sameAs' => [
                    'https://www.facebook.com/fajrcollege',
                    'http://sjhs.fajr.edu.sd/index.php/sjhs',
                    'https://el.fajr.edu.sd/',
                ],
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressCountry' => 'SD',
                    'addressLocality' => 'Khartoum',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => route('public.home', ['locale' => app()->getLocale()]) . '#website',
                'url' => route('public.home', ['locale' => app()->getLocale()]),
                'name' => app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology',
                'publisher' => [
                    '@id' => 'https://fajr.edu.sd#university',
                ],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => [
                        '@type' => 'EntryPoint',
                        'urlTemplate' => route('public.faculty.index', ['locale' => app()->getLocale()]) . '?search={search_term_string}',
                    ],
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            [
                '@type' => 'Periodical',
                '@id' => 'http://sjhs.fajr.edu.sd/index.php/sjhs#journal',
                'name' => 'Sudan Journal of Health Sciences',
                'alternateName' => 'مجلة السودان للعلوم الصحية',
                'url' => 'http://sjhs.fajr.edu.sd/index.php/sjhs',
                'publisher' => [
                    '@id' => 'https://fajr.edu.sd#university',
                ],
                'inLanguage' => ['ar', 'en'],
                'isAccessibleForFree' => true,
                'sameAs' => 'http://sjhs.fajr.edu.sd/index.php/sjhs',
            ],
        ],
    ];
@endphp

@push('schema')
<script type="application/ld+json">
{!! json_encode($homeSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@push('styles')
    @if(!empty($heroCircularImageUrl))
    <link rel="preload" as="image" href="{{ $heroCircularImageUrl }}" fetchpriority="high">
    @endif
    <link rel="stylesheet" href="{{ asset('css/public-home.css') }}">
@endpush

@section('content')

{{-- ── 1. Hero Wave Section (Clean Luxury Focus) ── --}}
<section class="hero-wave-wrapper">
    <div class="hero-wave-container {{ empty($heroCircularImageUrl) ? 'hero-no-image' : '' }}">
        {{-- Text & CTAs (Right in RTL, Left in LTR) with High Contrast Typography --}}
        <div class="hero-text-content">
            <h1 class="hero-main-title">
                <span class="hero-title-light">{{ app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس' : 'Faculty & Researchers' }}</span>
                <span class="hero-title-gradient">{{ app()->getLocale() === 'ar' ? 'والباحثين المعتمدين' : 'Official Portal' }}</span>
            </h1>

            <p class="hero-sub-title">
                {{ app()->getLocale() === 'ar'
                    ? 'اكتشف الكفاءات الأكاديمية وتصفح الملفات الشخصية المعتمدة للأساتذة والباحثين، واستعرض الإنتاج العلمي والمشاريع البحثية لمجتمع كلية الفجر للعلوم والتكنولوجيا.'
                    : 'Discover academic competencies, browse verified faculty & researcher profiles, and explore scholarly publications of our academic community.'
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

        @php
            $slidesList = !empty($heroSlides) ? $heroSlides : (!empty($heroCircularImageUrl) ? [$heroCircularImageUrl] : []);
        @endphp
        @if(!empty($slidesList))
        {{-- Campus / Faculty Grand Circular Portal Frame (Left in RTL, Right in LTR, Top on Mobile) --}}
        <div class="hero-circular-frame-wrap">
            {{-- Grand Circular Luxury Showcase Portal --}}
            <div class="hero-circular-portal" id="heroCircularPortal">
                @foreach($slidesList as $sIdx => $slideUrl)
                <img src="{{ $slideUrl }}"
                     alt="{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty Members & Researchers — Al Fajr College of Science and Technology' }}"
                     class="hero-slide-img {{ $sIdx === 0 ? 'is-active' : '' }}"
                     @if($sIdx === 0) fetchpriority="high" @else loading="lazy" @endif>
                @endforeach
            </div>

            @if(count($slidesList) > 1)
            <div class="hero-slider-dots" id="heroSliderDots" aria-label="{{ app()->getLocale() === 'ar' ? 'التنقل بين الصور' : 'Slide navigation' }}">
                @foreach($slidesList as $sIdx => $slideUrl)
                <button type="button"
                        class="hero-slider-dot {{ $sIdx === 0 ? 'is-active' : '' }}"
                        data-slide-index="{{ $sIdx }}"
                        aria-label="{{ ($sIdx + 1) }}"></button>
                @endforeach
            </div>
            @endif
        </div>
        @endif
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

{{-- ── 2. High Contrast Compact Metric Cards (Clean, Bold, Focused) ── --}}
<section class="metric-cards-section">
    <div class="metrics-grid-row">
        {{-- Card 1: Academic Programs --}}
        <a href="{{ route('public.departments.index', ['locale' => app()->getLocale()]) }}" class="quick-gateway-card card-gold">
            <div class="card-accent-bar"></div>
            <div class="gateway-icon-box">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="gateway-stat-num" data-count="{{ $stats['departments'] ?? 5 }}">0</div>
            <h3 class="gateway-title">{{ app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs' }}</h3>
            <span class="gateway-action-btn">
                <span>{{ app()->getLocale() === 'ar' ? 'استكشف البرامج' : 'Explore Programs' }}</span>
                <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </span>
        </a>

        {{-- Card 2: Faculty Members --}}
        <a href="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" class="quick-gateway-card card-blue">
            <div class="card-accent-bar"></div>
            <div class="gateway-icon-box">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="gateway-stat-num" data-count="{{ $stats['faculty'] ?? 2 }}">0</div>
            <h3 class="gateway-title">{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس' : 'Faculty Members' }}</h3>
            <span class="gateway-action-btn">
                <span>{{ app()->getLocale() === 'ar' ? 'تصفح الدليل الأكاديمي' : 'Browse Directory' }}</span>
                <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </span>
        </a>

        {{-- Card 3: Research & Journal --}}
        <a href="{{ route('public.publications.index', ['locale' => app()->getLocale()]) }}" class="quick-gateway-card card-amber">
            <div class="card-accent-bar"></div>
            <div class="gateway-icon-box">
                <i class="fas fa-microscope"></i>
            </div>
            <div class="gateway-stat-num" data-count="{{ $stats['publications'] ?? 3 }}">0</div>
            <h3 class="gateway-title">{{ app()->getLocale() === 'ar' ? 'أبحاث ومنشورات محكمة' : 'Scholarly Publications' }}</h3>
            <span class="gateway-action-btn">
                <span>{{ app()->getLocale() === 'ar' ? 'دليل الأبحاث والمجلة' : 'Explore Research' }}</span>
                <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
            </span>
        </a>
    </div>
</section>

{{-- ── 3. Faculty Members Showcase Section ── --}}
<section class="home-band home-band-soft">
<div class="container" style="max-width:1560px; padding:0 2.5rem;">
    {{-- Main Luxury Section Header (Oxford/Main Site Style) --}}
    <div class="portal-section-header">
        <span class="portal-section-tag">{{ app()->getLocale() === 'ar' ? 'نخبة الكفاءات' : 'Faculty Competencies' }}</span>
        <h2>{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس والباحثين' : 'Faculty Members & Researchers' }}</h2>
        <p>{{ app()->getLocale() === 'ar' ? 'الملفات الأكاديمية والمهنية المعتمدة لنخبة الأساتذة والباحثين في كلية الفجر للعلوم والتكنولوجيا' : 'Verified academic and professional portfolios of esteemed faculty members and researchers' }}</p>
        <div class="portal-section-header-line"></div>
    </div>

    <div class="section-title-wrap">
        <span style="font-size:0.92rem; font-weight:700; color:#64748b;">
            <i class="fas fa-user-check" style="color:#0284c7;"></i>
            {{ app()->getLocale() === 'ar' ? 'الملفات الأكاديمية النشطة والمحدثة' : 'Active and verified faculty profiles' }}
        </span>
        <a href="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" class="btn-cta-gold" style="font-size:.88rem; padding:.55rem 1.4rem;">
            <span>{{ app()->getLocale() === 'ar' ? 'عرض الدليل الأكاديمي كاملاً' : 'View Full Directory' }}</span>
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
        </a>
    </div>

    <div class="faculty-cards-grid">
        @foreach($featuredFaculty as $member)
        <div class="fajr-member-box">
            <div class="member-top-banner">
                <div class="member-photo-frame">
                    <img src="{{ $member->photo_url }}" alt="{{ $member->full_name }}" class="member-photo-circle" loading="lazy" decoding="async">
                    <span class="member-verified-badge" title="{{ app()->getLocale() === 'ar' ? 'عضو معتمد' : 'Verified Faculty' }}">
                        <i class="fas fa-check"></i>
                    </span>
                </div>
                <h3 class="member-name-text">{{ $member->full_name }}</h3>
                @if($member->academicRank)
                <div>
                    <span class="member-rank-badge">
                        <i class="fas fa-award" style="margin-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 4px; color:#0284c7;"></i>
                        {{ app()->getLocale() === 'ar' ? $member->academicRank?->name_ar : $member->academicRank?->name_en }}
                    </span>
                </div>
                @endif
                <div class="member-dept-label">
                    <i class="fas fa-university" style="font-size:.78rem; color:#0284c7;"></i>
                    <span>{{ app()->getLocale() === 'ar' ? $member->department?->name_ar : $member->department?->name_en }}</span>
                </div>
            </div>

            <div class="member-info-content">
                @if($member->sub_specialization)
                <div class="member-spec-line">
                    <i class="fas fa-brain" style="color:#0284c7; font-size:.82rem;"></i>
                    <span>{{ $member->sub_specialization }}</span>
                </div>
                @endif

                @if($member->researchInterests->isNotEmpty())
                <div class="member-pills-row">
                    @foreach($member->researchInterests->take(3) as $interest)
                    <span class="tag-badge-pill">{{ app()->getLocale() === 'ar' ? $interest->name_ar : $interest->name_en }}</span>
                    @endforeach
                </div>
                @endif

                {{-- Member Academic Identifiers: Small Circular Buttons --}}
                @if($member->academicIdentifiers->isNotEmpty())
                <div class="member-identifiers-circles">
                    @foreach($member->academicIdentifiers as $id)
                    <a href="{{ $id->link_url ?: route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]) }}" 
                       target="{{ $id->link_url ? '_blank' : '_self' }}" 
                       rel="noopener noreferrer" 
                       class="btn-identifier-circle id-{{ $id->identifier_type }}" 
                       title="{{ $id->type_label }}">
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
                            <i class="fas fa-link"></i>
                        @endif
                    </a>
                    @endforeach
                </div>
                @endif

                <div class="member-box-bottom">
                    <span class="member-stat-pub">
                        <i class="fas fa-file-lines"></i>
                        <span>{{ $member->publications->count() }} {{ app()->getLocale() === 'ar' ? 'بحث موثق' : 'Publications' }}</span>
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
</div>
</section>

{{-- ── 4. Academic Programs Showcase ── --}}
<section class="home-band home-band-warm">
<div class="container" style="max-width:1560px; padding:0 2.5rem;">
    <div id="departments-section" class="portal-section-header">
        <span class="portal-section-tag" style="background:#e0f2fe; color:#0284c7; border-color:#bae6fd;">{{ app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs' }}</span>
        <h2>{{ app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs' }}</h2>
        <p>{{ app()->getLocale() === 'ar' ? 'استعرض الكادر التدريسي والأبحاث المعتمدة مصنفة وفق البرامج الأكاديمية بكلية الفجر' : 'Explore faculty staff and scientific publications categorized by academic program' }}</p>
        <div class="portal-section-header-line"></div>
    </div>

    <div class="section-title-wrap">
        <span style="font-size:0.92rem; font-weight:700; color:#64748b;">
            <i class="fas fa-layer-group" style="color:#0284c7;"></i>
            {{ app()->getLocale() === 'ar' ? 'البرامج التخصصية المعتمدة' : 'Accredited academic programs' }}
        </span>
        <a href="{{ route('public.departments.index', ['locale' => app()->getLocale()]) }}" class="btn-lang-pill">
            <span>{{ app()->getLocale() === 'ar' ? 'جميع البرامج الأكاديمية' : 'All Academic Programs' }}</span>
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
        </a>
    </div>

    <div class="depts-grid-cards">
        @foreach($departments as $dept)
        @php
            $icons = [
                'CSIT' => 'fa-laptop-code',
                'EEE'  => 'fa-bolt',
                'MLS'  => 'fa-microscope',
                'AFS'  => 'fa-chart-pie',
                'BSC'  => 'fa-atom',
            ];
            $icon = $icons[$dept->code] ?? 'fa-graduation-cap';
        @endphp
        <a href="{{ route('public.departments.show', ['locale' => app()->getLocale(), 'slug' => $dept->slug]) }}" class="dept-card-item">
            <div>
                <div class="dept-card-header">
                    <div class="dept-card-icon">
                        <i class="fas {{ $icon }}"></i>
                    </div>
                    @if($dept->code)
                    <span class="dept-code-badge">{{ $dept->code }}</span>
                    @endif
                </div>

                <div class="dept-card-name">
                    {{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }}
                </div>

                @if($dept->specializations_count > 0)
                <div class="dept-card-specs">
                    <i class="fas fa-layer-group" style="color:#0284c7; font-size:.78rem;"></i>
                    <span>{{ $dept->specializations_count }} {{ app()->getLocale() === 'ar' ? 'تخصصات دقيقة معتمدة' : 'Specializations' }}</span>
                </div>
                @endif
            </div>

            <div class="dept-card-footer">
                <span class="dept-faculty-pill">
                    <i class="fas fa-user-graduate"></i>
                    <span>{{ $dept->faculty_members_count }} {{ app()->getLocale() === 'ar' ? ($dept->faculty_members_count == 1 ? 'عضو هيئة تدريس' : ($dept->faculty_members_count == 2 ? 'عضوان بهيئة التدريس' : ($dept->faculty_members_count >= 3 && $dept->faculty_members_count <= 10 ? 'أعضاء هيئة تدريس' : 'عضو هيئة تدريس'))) : 'Faculty Members' }}</span>
                </span>
                <span class="dept-action-arrow">
                    <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                </span>
            </div>
        </a>
        @endforeach
    </div>
</div>
</section>

{{-- ── 5. Scholarly Research & Publications Showcase ── --}}
<section class="home-band home-band-sky">
<div class="container" style="max-width:1560px; padding:0 2.5rem;">
    <div id="publications-section" class="portal-section-header">
        <span class="portal-section-tag" style="background:#e0f2fe; color:#0284c7; border-color:#bae6fd;">{{ app()->getLocale() === 'ar' ? 'الإنتاج العلمي' : 'Scholarly Output' }}</span>
        <h2>{{ app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Research & Publications' }}</h2>
        <p>{{ app()->getLocale() === 'ar' ? 'أحدث الأبحاث العلمية والأوراق المحكمة المنشورة لأعضاء هيئة التدريس والباحثين' : 'Latest peer-reviewed scientific research and publications by faculty members' }}</p>
        <div class="portal-section-header-line"></div>
    </div>

    <div class="section-title-wrap">
        <span style="font-size:0.92rem; font-weight:700; color:#64748b;">
            <i class="fas fa-microscope" style="color:#0284c7;"></i>
            {{ app()->getLocale() === 'ar' ? 'أحدث الأبحاث العلمية المعتمدة' : 'Recent Verified Publications' }}
        </span>
        <a href="{{ route('public.publications.index', ['locale' => app()->getLocale()]) }}" class="btn-lang-pill">
            <span>{{ app()->getLocale() === 'ar' ? 'جميع الأبحاث والمنشورات' : 'All Research & Publications' }}</span>
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
        </a>
    </div>

    <div class="pubs-grid-cards">
        @forelse($recentPublications as $pub)
        @php
            $typeIcons = [
                'journal_article'  => 'fa-newspaper',
                'conference_paper' => 'fa-chalkboard-teacher',
                'book'             => 'fa-book',
                'book_chapter'     => 'fa-book-open',
                'thesis'           => 'fa-graduation-cap',
            ];
            $typeIcon = $typeIcons[$pub->publication_type] ?? 'fa-file-lines';
            $pubUrl = $pub->doi ? "https://doi.org/{$pub->doi}" : route('public.publications.index', ['locale' => app()->getLocale(), 'search' => $pub->title]);
        @endphp
        <div class="pub-clean-card">
            <div>
                {{-- Top: Type Badge & Year Badge --}}
                <div class="pub-card-top">
                    <span class="pub-type-badge">
                        <i class="fas {{ $typeIcon }}"></i>
                        <span>{{ $pub->type_label }}</span>
                    </span>
                    <span class="pub-year-badge">
                        <i class="far fa-calendar-alt"></i>
                        <span>{{ $pub->publication_year }}</span>
                    </span>
                </div>

                {{-- Title --}}
                <h4 class="pub-card-title">
                    <a href="{{ $pubUrl }}" {!! $pub->doi ? 'target="_blank" rel="noopener noreferrer"' : '' !!} title="{{ $pub->title }}">
                        {{ $pub->title }}
                    </a>
                </h4>
            </div>

            {{-- Footer: Venue & Action Link --}}
            <div class="pub-card-footer">
                @if($pub->journal_or_conference_name)
                <span class="pub-venue-text" title="{{ $pub->journal_or_conference_name }}">
                    <i class="fas fa-bookmark"></i>
                    <span>{{ Str::limit($pub->journal_or_conference_name, 40) }}</span>
                </span>
                @else
                <span class="pub-venue-text" style="color:#94a3b8;">
                    <i class="fas fa-university"></i>
                    <span>كلية الفجر للعلوم والتكنولوجيا</span>
                </span>
                @endif

                <a href="{{ $pubUrl }}" {!! $pub->doi ? 'target="_blank" rel="noopener noreferrer"' : '' !!} class="pub-card-action" title="{{ app()->getLocale() === 'ar' ? 'عرض البحث' : 'View Publication' }}">
                    <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                </a>
            </div>
        </div>
        @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 18px; color: #64748b;">
            <i class="fas fa-book-open" style="font-size: 2.2rem; color: #94a3b8; margin-bottom: 0.8rem;"></i>
            <p style="font-size: 1rem; font-weight: 700; margin: 0;">{{ app()->getLocale() === 'ar' ? 'لا توجد أبحاث منشورة حالياً' : 'No publications available yet' }}</p>
        </div>
        @endforelse
    </div>
</div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Circular Hero Multi-Image Slider
    const portal = document.getElementById('heroCircularPortal');
    if (portal) {
        const slides = Array.from(portal.querySelectorAll('.hero-slide-img'));
        const dots = Array.from(document.querySelectorAll('#heroSliderDots .hero-slider-dot'));
        if (slides.length > 1) {
            let current = 0;
            let timer = null;

            function goToSlide(idx) {
                slides[current].classList.remove('is-active');
                if (dots[current]) dots[current].classList.remove('is-active');
                current = (idx + slides.length) % slides.length;
                slides[current].classList.add('is-active');
                if (dots[current]) dots[current].classList.add('is-active');
            }

            function startAuto() {
                stopAuto();
                timer = setInterval(() => goToSlide(current + 1), 4500);
            }

            function stopAuto() {
                if (timer) {
                    clearInterval(timer);
                    timer = null;
                }
            }

            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    goToSlide(parseInt(dot.dataset.slideIndex, 10));
                    startAuto();
                });
            });

            portal.addEventListener('mouseenter', stopAuto);
            portal.addEventListener('mouseleave', startAuto);

            // Touch swipe support on mobile
            let touchStartX = 0;
            portal.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });
            portal.addEventListener('touchend', (e) => {
                const diff = e.changedTouches[0].screenX - touchStartX;
                if (Math.abs(diff) > 35) {
                    goToSlide(diff < 0 ? current + 1 : current - 1);
                    startAuto();
                }
            }, { passive: true });

            startAuto();
        }
    }

    // 2. Animated Stat Numbers (Count-Up with easeOutCubic)
    const statElements = document.querySelectorAll('.gateway-stat-num[data-count]');
    function animateCounter(el) {
        if (el.dataset.animated === '1') return;
        el.dataset.animated = '1';
        const target = parseInt(el.dataset.count, 10) || 0;
        if (target === 0) {
            el.textContent = '0';
            return;
        }
        const duration = 1100;
        const startTime = performance.now();

        function tick(now) {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(target * eased).toLocaleString('en-US');
            if (progress < 1) {
                requestAnimationFrame(tick);
            } else {
                el.textContent = target.toLocaleString('en-US');
                el.classList.add('is-counted');
            }
        }
        requestAnimationFrame(tick);
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        statElements.forEach((el) => {
            el.textContent = (parseInt(el.dataset.count, 10) || 0).toLocaleString('en-US');
        });
        return;
    }

    const statObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.25 });

    statElements.forEach((el) => statObserver.observe(el));
});
</script>
@endpush

