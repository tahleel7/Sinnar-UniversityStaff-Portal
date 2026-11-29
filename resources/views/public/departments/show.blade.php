@extends('layouts.app')
@section('title', (app()->getLocale() === 'ar' ? $department->name_ar : $department->name_en) . ' — ' . (app()->getLocale() === 'ar' ? 'البرامج الأكاديمية — كلية الفجر للعلوم والتكنولوجيا' : 'Academic Program — Al Fajr College'))
@section('meta_description', app()->getLocale() === 'ar' ? 'تعرف على برنامج ' . $department->name_ar . ' بكلية الفجر للعلوم والتكنولوجيا وأعضاء هيئة التدريس والإنتاج البحثي التابع له.' : 'Learn about the ' . $department->name_en . ' program at Al Fajr College, its faculty members and research.')
@section('meta_keywords', (app()->getLocale() === 'ar' ? $department->name_ar : $department->name_en) . ', كلية الفجر, برامج أكاديمية, أساتذة, أبحاث')

@php
    $deptShowSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Department',
                '@id' => route('public.departments.show', ['locale' => app()->getLocale(), 'slug' => $department->slug]) . '#department',
                'name' => $department->name_ar,
                'alternateName' => $department->name_en,
                'url' => route('public.departments.show', ['locale' => app()->getLocale(), 'slug' => $department->slug]),
                'parentOrganization' => [
                    '@type' => 'CollegeOrUniversity',
                    'name' => 'كلية الفجر للعلوم والتكنولوجيا',
                    'url' => 'https://fajr.edu.sd',
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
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
                        'name' => app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs',
                        'item' => route('public.departments.index', ['locale' => app()->getLocale()]),
                    ],
                    [
                        '@type' => 'ListItem',
                        'position' => 3,
                        'name' => app()->getLocale() === 'ar' ? $department->name_ar : $department->name_en,
                        'item' => route('public.departments.show', ['locale' => app()->getLocale(), 'slug' => $department->slug]),
                    ],
                ],
            ],
        ],
    ];
@endphp

@push('schema')
<script type="application/ld+json">
{!! json_encode($deptShowSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<div class="page-hero-banner">
    @include('partials.hero-shapes')
    <div class="container" style="position: relative; z-index: 3;">
        <div class="breadcrumbs">
            <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}"><i class="fas fa-home"></i> {{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}</a>
            <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size:.65rem; opacity:.7;"></i>
            <a href="{{ route('public.departments.index', ['locale' => app()->getLocale()]) }}">{{ app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs' }}</a>
            <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size:.65rem; opacity:.7;"></i>
            <span>{{ app()->getLocale() === 'ar' ? $department->name_ar : $department->name_en }}</span>
        </div>
        <div style="display:flex; align-items:center; gap:1.5rem; flex-wrap:wrap;">
            <div style="width:68px; height:68px; background:linear-gradient(135deg, #071f3a 0%, #155592 100%); border-radius:18px; border:2px solid var(--primary-gold); display:flex; align-items:center; justify-content:center; flex-shrink:0; box-shadow:0 8px 20px rgba(0,0,0,0.3);">
                <i class="fas fa-microscope" style="color:var(--primary-gold); font-size:1.6rem;"></i>
            </div>
            <div>
                <h1 style="margin-bottom:.25rem;">{{ app()->getLocale() === 'ar' ? $department->name_ar : $department->name_en }}</h1>
                <div style="color:rgba(255,255,255,0.85); font-size:.95rem; font-weight:700;">
                    <i class="fas fa-university" style="color:var(--primary-gold);"></i>
                    {{ app()->getLocale() === 'ar' ? $department->college?->name_ar : $department->college?->name_en }}
                </div>
            </div>
        </div>
        @if($department->description_ar || $department->description_en)
        <p style="margin-top:1.25rem; max-width:850px; font-size:1rem; line-height:1.8;">
            {{ app()->getLocale() === 'ar' ? ($department->description_ar ?: $department->description_en) : ($department->description_en ?: $department->description_ar) }}
        </p>
        @endif
    </div>
    @include('partials.hero-curve')
</div>

<section class="section-sm">
    <div class="container">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:2rem;">
            <h2 style="font-size:1.45rem; font-weight:900; color:var(--primary-navy); display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-users" style="color:var(--primary-gold);"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس بالبرنامج' : 'Faculty Members in this Program' }}</span>
                <span style="font-size:1rem; font-weight:700; color:var(--text-muted);">({{ $faculty->count() }})</span>
            </h2>
        </div>

        @if($faculty->isEmpty())
        <div class="search-wrapper" style="text-align:center; padding:3.5rem;">
            <div style="font-size:3rem; margin-bottom:.75rem; color:var(--text-light);"><i class="fas fa-user-friends"></i></div>
            <h3 style="color:var(--primary-navy); font-weight:800;">{{ app()->getLocale() === 'ar' ? 'لا يوجد أعضاء هيئة تدريس معتمدين في هذا البرنامج حالياً' : 'No verified faculty members in this program yet' }}</h3>
        </div>
        @else
        <div class="grid-3">
            @foreach($faculty as $member)
            <article class="faculty-card" itemscope itemtype="https://schema.org/Person">
                <div class="faculty-card-photo">
                    <img src="{{ $member->photo_url }}"
                         alt="{{ app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en }}"
                         itemprop="image" loading="lazy">
                </div>
                <div class="faculty-card-body">
                    <h3 class="faculty-card-name" itemprop="name">
                        <a href="{{ route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]) }}" style="color:inherit; text-decoration:none;">
                            {{ app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en }}
                        </a>
                    </h3>
                    <div class="faculty-card-rank">
                        <i class="fas fa-award"></i>
                        <span>{{ app()->getLocale() === 'ar' ? $member->academicRank?->name_ar : $member->academicRank?->name_en }}</span>
                    </div>

                    @if($member->sub_specialization_ar || $member->sub_specialization_en)
                    <div style="font-size:.82rem; color:var(--text-muted); margin-top:.4rem;">
                        <i class="fas fa-microscope" style="font-size:.75rem; color:var(--primary-blue);"></i>
                        <span>{{ app()->getLocale() === 'ar' ? $member->sub_specialization_ar : $member->sub_specialization_en }}</span>
                    </div>
                    @endif
                </div>

                <div class="faculty-card-footer">
                    <a href="{{ route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]) }}" class="btn btn-navy btn-sm" style="flex:1; justify-content:center;">
                        <i class="fas fa-user-circle"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الملف الأكاديمي' : 'View Profile' }}</span>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection
