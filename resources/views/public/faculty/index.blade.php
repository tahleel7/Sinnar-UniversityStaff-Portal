@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'دليل أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty Directory — Al Fajr College')
@section('meta_description', app()->getLocale() === 'ar' ? 'تصفح نخبة أعضاء هيئة التدريس والباحثين في كلية الفجر للعلوم والتكنولوجيا، وتعرف على تخصصاتهم وإنتاجهم الأكاديمي.' : 'Browse the faculty members and researchers of Al Fajr College of Science and Technology.')

@section('content')

{{-- ── Page Hero Banner ── --}}
<div class="page-hero-banner">
    <div class="container">
        <div class="breadcrumbs">
            <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}"><i class="fas fa-home"></i> {{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}</a>
            <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size:.65rem; opacity:.7;"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'دليل أعضاء هيئة التدريس' : 'Faculty Directory' }}</span>
        </div>
        <h1>{{ app()->getLocale() === 'ar' ? 'دليل أعضاء هيئة التدريس والباحثين' : 'Faculty & Researchers Directory' }}</h1>
        <p>{{ app()->getLocale() === 'ar' ? 'تصفح نخبة الكفاءات الأكاديمية والبحثية في كلية الفجر للعلوم والتكنولوجيا وتعرف على أبحاثهم ومشاريعهم العلمية.' : 'Explore distinguished academic and research leaders at Al Fajr College.' }}</p>
    </div>
</div>

<section class="section-sm">
    <div class="container">
        {{-- ── Search & Filters Bar ── --}}
        <div class="search-wrapper" style="margin-bottom: 2.5rem; margin-top: -1.75rem; position: relative; z-index: 10;">
            <form method="GET" action="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" id="filterForm">
                <input type="hidden" name="locale" value="{{ app()->getLocale() }}">
                <div class="search-row">
                    <div class="input-group" style="flex: 2; min-width: 240px;">
                        <i class="fas fa-search input-icon"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث بالاسم، التخصص الدقيق، أو القسم الأكاديمي...' : 'Search by name, specialization, or department...' }}"
                               class="form-control" autocomplete="off">
                    </div>
                    <select name="department" class="form-control" style="flex: 1; min-width: 170px;" onchange="document.getElementById('filterForm').submit()">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'جميع الأقسام الأكاديمية' : 'All Departments' }}</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->slug }}" {{ request('department') == $dept->slug ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }}
                            </option>
                        @endforeach
                    </select>
                    <select name="rank" class="form-control" style="flex: 1; min-width: 170px;" onchange="document.getElementById('filterForm').submit()">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'جميع الرتب الأكاديمية' : 'All Academic Ranks' }}</option>
                        @foreach($ranks as $rank)
                            <option value="{{ $rank->slug }}" {{ request('rank') == $rank->slug ? 'selected' : '' }}>
                                {{ app()->getLocale() === 'ar' ? $rank->name_ar : $rank->name_en }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-navy">
                        <i class="fas fa-filter"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'تصفية' : 'Filter' }}</span>
                    </button>
                    @if(request('search') || request('department') || request('rank'))
                        <a href="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline">
                            <i class="fas fa-undo"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'إعادة تعيين' : 'Reset' }}</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- ── Results Count ── --}}
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; flex-wrap:wrap; gap:.5rem;">
            <div style="color:var(--primary-navy); font-size:1rem; font-weight:800; display:flex; align-items:center; gap:.5rem;">
                <i class="fas fa-users" style="color:var(--primary-gold);"></i>
                <span>
                    {{ app()->getLocale() === 'ar'
                        ? "عرض ({$faculty->total()}) عضو هيئة تدريس معتمد"
                        : "Showing ({$faculty->total()}) verified faculty members"
                    }}
                </span>
            </div>
        </div>

        {{-- ── Faculty Members Grid ── --}}
        @if($faculty->isEmpty())
            <div class="search-wrapper" style="text-align:center; padding:4rem 2rem;">
                <div style="font-size:3.5rem; margin-bottom:1rem; color:var(--text-light);"><i class="fas fa-search"></i></div>
                <h3 style="color:var(--primary-navy); font-weight:800; margin-bottom:.5rem;">{{ app()->getLocale() === 'ar' ? 'لا توجد نتائج مطابقة لبحثك' : 'No matching results found' }}</h3>
                <p style="color:var(--text-muted); margin-bottom:1.5rem;">{{ app()->getLocale() === 'ar' ? 'يرجى تجربة كلمات بحث أخرى أو إزالة الفلاتر.' : 'Try adjusting your filters or search keywords.' }}</p>
                <a href="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" class="btn btn-navy">
                    <i class="fas fa-undo"></i> {{ app()->getLocale() === 'ar' ? 'عرض جميع الأساتذة' : 'View All Faculty' }}
                </a>
            </div>
        @else
            <div class="grid-3">
                @foreach($faculty as $member)
                <article class="faculty-card" itemscope itemtype="https://schema.org/Person">
                    <div class="faculty-card-photo">
                        <img src="{{ $member->photo_url }}"
                             alt="{{ app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en }}"
                             itemprop="image" loading="lazy">
                        <div style="position:absolute; top:12px; {{ app()->getLocale() === 'ar' ? 'right:12px' : 'left:12px' }}; background:rgba(13,43,77,0.85); backdrop-filter:blur(4px); color:white; padding:.25rem .65rem; border-radius:30px; font-size:.74rem; font-weight:700; display:flex; align-items:center; gap:.35rem; border:1px solid rgba(255,255,255,0.2);">
                            <i class="fas fa-check-circle" style="color:var(--primary-gold);"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'معتمد' : 'Verified' }}</span>
                        </div>
                    </div>
                    <div class="faculty-card-body">
                        <h2 class="faculty-card-name" itemprop="name">
                            {{ app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en }}
                        </h2>
                        <div class="faculty-card-rank" itemprop="jobTitle">
                            <i class="fas fa-award"></i>
                            <span>{{ app()->getLocale() === 'ar' ? $member->academicRank?->name_ar : $member->academicRank?->name_en }}</span>
                        </div>
                        <div class="faculty-card-dept" itemprop="affiliation">
                            <i class="fas fa-university"></i>
                            <span>{{ app()->getLocale() === 'ar' ? $member->department?->name_ar : $member->department?->name_en }}</span>
                        </div>

                        @if($member->sub_specialization_ar || $member->sub_specialization_en)
                            <div style="font-size:.82rem; color:var(--primary-navy); margin-bottom:.5rem; font-weight:600; display:flex; align-items:center; gap:.4rem;">
                                <i class="fas fa-microscope" style="color:var(--primary-blue); font-size:.75rem;"></i>
                                <span>{{ app()->getLocale() === 'ar' ? $member->sub_specialization_ar : $member->sub_specialization_en }}</span>
                            </div>
                        @endif

                        @if($member->researchInterests->isNotEmpty())
                            <div class="faculty-card-interests">
                                @foreach($member->researchInterests->take(3) as $interest)
                                    <span class="tag tag-navy">{{ app()->getLocale() === 'ar' ? $interest->name_ar : $interest->name_en }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="faculty-card-footer">
                        <a href="{{ route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]) }}" class="btn btn-navy btn-sm" style="flex:1; justify-content:center; font-weight:800;">
                            <i class="fas fa-user-circle"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'الملف الأكاديمي' : 'View Profile' }}</span>
                        </a>

                        @php $orcid = $member->academicIdentifiers->where('identifier_type', 'orcid')->first(); @endphp
                        @if($orcid && $orcid->url)
                            <a href="{{ $orcid->url }}" target="_blank" rel="noopener noreferrer" title="ORCID" class="btn btn-sm" style="background:#a6ce39; color:white; padding:.45rem .75rem; border-radius:8px;">
                                <i class="fab fa-orcid"></i>
                            </a>
                        @endif
                    </div>
                </article>
                @endforeach
            </div>

            {{-- ── Pagination ── --}}
            <div style="margin-top: 3rem; display:flex; justify-content:center;">
                {{ $faculty->withQueryString()->links() }}
            </div>
        @endif
    </div>
</section>
@endsection

