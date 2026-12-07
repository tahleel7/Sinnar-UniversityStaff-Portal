@extends('layouts.app')
@section('title', app()->getLocale() === 'ar' ? 'البرامج الأكاديمية والأقسام — كلية الفجر للعلوم والتكنولوجيا' : 'Academic Programs & Departments — Al Fajr College of Science and Technology')
@section('meta_description', app()->getLocale() === 'ar' ? 'استعرض البرامج الأكاديمية والأقسام العلمية في كلية الفجر للعلوم والتكنولوجيا وكوادرها التدريسية والبحثية.' : 'Explore academic programs, faculties, and departments at Al Fajr College of Science and Technology and their teaching faculty.')
@section('meta_keywords', 'البرامج الأكاديمية, أقسام كلية الفجر, هندسة, حاسوب, طب بشري, تمريض, علوم وتكنولوجيا, السودان')
@section('canonical', route('public.departments.index', ['locale' => 'ar']))

@php
    $departmentsIndexSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => app()->getLocale() === 'ar' ? 'البرامج الأكاديمية والأقسام — كلية الفجر للعلوم والتكنولوجيا' : 'Academic Programs & Departments — Al Fajr College of Science and Technology',
        'url' => route('public.departments.index', ['locale' => app()->getLocale()]),
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => $departments->values()->map(fn($dept, $idx) => [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'url' => route('public.departments.show', ['locale' => app()->getLocale(), 'slug' => $dept->slug]),
                'name' => app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en,
            ])->all(),
        ],
    ];
@endphp

@push('schema')
<script type="application/ld+json">
{!! json_encode($departmentsIndexSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<div class="page-hero-banner">
    @include('partials.hero-shapes')
    <div class="container" style="max-width: 1560px; padding: 0 2.5rem; position: relative; z-index: 3;">
        <div class="breadcrumbs">
            <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}"><i class="fas fa-home"></i> {{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}</a>
            <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size:.65rem; opacity:.7;"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs' }}</span>
        </div>
        <h1>{{ app()->getLocale() === 'ar' ? 'البرامج الأكاديمية والمراكز العلمية' : 'Academic Programs & Scientific Centers' }}</h1>
    </div>
    @include('partials.hero-curve')
</div>

<section class="section-sm">
    <div class="container">
        <div class="grid-3">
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
            <a href="{{ route('public.departments.show', ['locale' => app()->getLocale(), 'slug' => $dept->slug]) }}" class="dept-card-box">
                <div class="dept-card-box-header">
                    <div class="dept-card-icon">
                        <i class="fas {{ $icon }}"></i>
                    </div>
                    @if($dept->code)
                    <span class="dept-card-badge">{{ $dept->code }}</span>
                    @endif
                </div>

                <div class="dept-card-box-body">
                    <h2 class="dept-card-box-title">
                        {{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }}
                    </h2>
                    @if($dept->description_ar || $dept->description_en)
                    <p class="dept-card-box-desc">
                        {{ app()->getLocale() === 'ar' ? ($dept->description_ar ?: $dept->description_en) : ($dept->description_en ?: $dept->description_ar) }}
                    </p>
                    @endif
                </div>

                <div class="dept-card-box-footer">
                    <div class="dept-card-faculty-pill">
                        <i class="fas fa-user-graduate"></i>
                        <span>{{ $dept->faculty_members_count }} {{ app()->getLocale() === 'ar' ? ($dept->faculty_members_count == 1 ? 'عضو هيئة تدريس' : ($dept->faculty_members_count == 2 ? 'عضوان بهيئة التدريس' : ($dept->faculty_members_count >= 3 && $dept->faculty_members_count <= 10 ? 'أعضاء هيئة تدريس' : 'عضو هيئة تدريس'))) : 'Faculty Members' }}</span>
                    </div>
                    <div class="btn-circle dept-card-arrow" title="{{ app()->getLocale() === 'ar' ? 'عرض تفاصيل البرنامج' : 'View Program' }}">
                        <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endsection

