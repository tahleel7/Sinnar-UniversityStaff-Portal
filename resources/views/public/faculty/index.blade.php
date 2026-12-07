@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'دليل أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty Directory — Al Fajr College')
@section('meta_description', app()->getLocale() === 'ar' ? 'تصفح نخبة أعضاء هيئة التدريس والباحثين في كلية الفجر للعلوم والتكنولوجيا، وتعرف على تخصصاتهم وإنتاجهم الأكاديمي المعتمد.' : 'Browse the faculty members and researchers of Al Fajr College of Science and Technology, their academic specializations and publications.')
@section('meta_keywords', 'دليل أعضاء التدريس, أساتذة كلية الفجر, باحثين كلية الفجر, Al Fajr Faculty, Faculty Directory, Professors, Researchers')
@section('canonical', route('public.faculty.index', ['locale' => 'ar']))

@php
    $facultyIndexSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => app()->getLocale() === 'ar' ? 'دليل أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty Directory — Al Fajr College of Science and Technology',
        'url' => route('public.faculty.index', ['locale' => app()->getLocale()]),
        'description' => app()->getLocale() === 'ar' ? 'تصفح نخبة أعضاء هيئة التدريس والباحثين في كلية الفجر للعلوم والتكنولوجيا.' : 'Browse the faculty members and researchers of Al Fajr College.',
        'mainEntity' => [
            '@type' => 'ItemList',
            'numberOfItems' => method_exists($faculty, 'total') ? $faculty->total() : $faculty->count(),
            'itemListElement' => $faculty->values()->map(fn($m, $idx) => [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'url' => route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $m->slug]),
                'name' => app()->getLocale() === 'ar' ? $m->full_name_ar : $m->full_name_en,
            ])->all(),
        ],
    ];
@endphp

@push('schema')
<script type="application/ld+json">
{!! json_encode($facultyIndexSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/public-faculty.css') }}?v={{ filemtime(public_path('css/public-faculty.css')) }}">
@endpush

@section('content')

{{-- ── 1. Page Hero Banner with Theme Graphics & Shapes ── --}}
<div class="faculty-hero-banner">
    @include('partials.hero-shapes')

    {{-- Hero Text Content --}}
    <div class="container" style="max-width: 1560px; padding: 0 2.5rem;">
        <div class="faculty-hero-content">
            {{-- Breadcrumbs Pill --}}
            <div class="faculty-breadcrumbs-pill">
                <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}">
                    <i class="fas fa-home"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}</span>
                </a>
                <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size:0.65rem; opacity:0.7;"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'دليل أعضاء هيئة التدريس' : 'Faculty Directory' }}</span>
            </div>

            <h1 class="faculty-hero-title">
                {{ app()->getLocale() === 'ar' ? 'دليل أعضاء هيئة التدريس' : 'Faculty & Researchers' }}
                <span class="title-highlight-cyan">{{ app()->getLocale() === 'ar' ? 'والباحثين' : 'Directory' }}</span>
            </h1>
        </div>
    </div>

    @include('partials.hero-curve')
</div>

{{-- ── 2. Directory Content (Filters & Faculty Grid) ── --}}
<section style="background-color: #f8fafc; padding-bottom: 5rem;">
    <div class="container" style="max-width: 1560px; padding: 0 2.5rem;">
        
        {{-- Search & Filters Bar --}}
        <div class="search-wrapper-luxury">
            <form method="GET" action="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" id="filterForm">
                <input type="hidden" name="locale" value="{{ app()->getLocale() }}">
                <div class="search-row-luxury">
                    <div class="search-input-group">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث بالاسم، التخصص الدقيق، أو البرنامج الأكاديمي...' : 'Search by name, specialization, or program...' }}"
                               class="search-input-luxury" autocomplete="off">
                    </div>

                    <select name="department" class="search-select-luxury" onchange="document.getElementById('filterForm').submit()">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'جميع البرامج الأكاديمية' : 'All Academic Programs' }}</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->slug }}" {{ request('department') == $dept->slug ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }}
                            </option>
                        @endforeach
                    </select>

                    <select name="rank" class="search-select-luxury" onchange="document.getElementById('filterForm').submit()">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'جميع الرتب الأكاديمية' : 'All Academic Ranks' }}</option>
                        @foreach($ranks as $rank)
                            <option value="{{ $rank->slug }}" {{ request('rank') == $rank->slug ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? $rank->name_ar : $rank->name_en }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn-filter-luxury">
                        <i class="fas fa-filter"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'تصفية' : 'Filter' }}</span>
                    </button>

                    @if(request('search') || request('department') || request('rank'))
                        <a href="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" class="btn-reset-luxury">
                            <i class="fas fa-undo"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'إعادة تعيين' : 'Reset' }}</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Results Count & Active Filters Indicator --}}
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:.75rem;">
            <div style="color:#071527; font-size:1.02rem; font-weight:800; display:flex; align-items:center; gap:.55rem;">
                <i class="fas fa-user-check" style="color:#0284c7;"></i>
                <span>
                    {{ app()->getLocale() === 'ar'
                        ? "عرض ({$faculty->total()}) عضو هيئة تدريس معتمد"
                        : "Showing ({$faculty->total()}) verified faculty members"
                    }}
                </span>
            </div>

            @if(request('search') || request('department') || request('rank'))
            <div style="font-size:0.85rem; color:#64748b; font-weight:700;">
                <i class="fas fa-filter" style="color:#0284c7;"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'تم تطبيق معايير التصفية' : 'Filtered results active' }}</span>
            </div>
            @endif
        </div>

        {{-- Faculty Members Modern Cards Grid --}}
        @if($faculty->isEmpty())
            <div style="text-align:center; padding:4.5rem 2rem; background:#ffffff; border:1.5px dashed #cbd5e1; border-radius:22px; box-shadow:0 8px 24px rgba(11,31,58,0.04);">
                <div style="font-size:3.5rem; margin-bottom:1rem; color:#94a3b8;"><i class="fas fa-search"></i></div>
                <h3 style="color:#071527; font-weight:800; margin-bottom:.5rem;">{{ app()->getLocale() === 'ar' ? 'لا توجد نتائج مطابقة لبحثك' : 'No matching results found' }}</h3>
                <p style="color:#64748b; margin-bottom:1.5rem;">{{ app()->getLocale() === 'ar' ? 'يرجى تجربة كلمات بحث أخرى أو إزالة الفلاتر.' : 'Try adjusting your filters or search keywords.' }}</p>
                <a href="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" class="btn-filter-luxury">
                    <i class="fas fa-undo"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'عرض جميع الأساتذة' : 'View All Faculty' }}</span>
                </a>
            </div>
        @else
            <div class="faculty-cards-grid-modern">
                @foreach($faculty as $member)
                <div class="faculty-member-card-luxury">
                    {{-- Top Banner: Avatar, Verified Badge, Name, Rank, Department --}}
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

                    {{-- Info Content: Specialization, Tags, Publications, Action CTA --}}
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

                            @php $orcid = $member->academicIdentifiers->where('identifier_type', 'orcid')->first(); @endphp
                            @if($orcid && $orcid->url)
                            <a href="{{ $orcid->url }}" target="_blank" rel="noopener noreferrer" title="ORCID" class="btn-orcid-icon">
                                <i class="fab fa-orcid"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div style="margin-top: 3.5rem; display:flex; justify-content:center;">
                {{ $faculty->withQueryString()->links() }}
            </div>
        @endif
    </div>
</section>

@endsection
