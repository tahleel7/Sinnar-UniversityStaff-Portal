@extends('layouts.app')
@section('title', app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات العلمية — كلية الفجر للعلوم والتكنولوجيا' : 'Research & Publications — Al Fajr College of Science and Technology')
@section('meta_description', app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات العلمية المحكمة والأوراق البحثية المنشورة لأعضاء هيئة التدريس في كلية الفجر للعلوم والتكنولوجيا.' : 'Peer-reviewed scholarly publications, conference papers, and research produced by Al Fajr College faculty members.')
@section('meta_keywords', 'أبحاث كلية الفجر, منشورات علمية, مجلات محكمة, أوراق بحثية, السودان, تصنيف الجامعات, Webometrics, Scholarly Publications, Research Papers, Al Fajr College')
@section('canonical', route('public.publications.index', ['locale' => 'ar']))

@push('head_meta')
    @foreach($publications->take(15) as $pub)
        <meta name="citation_title" content="{{ $pub->title_en ?: $pub->title_ar }}">
        <meta name="citation_publication_date" content="{{ $pub->publication_year }}">
        @if($pub->journal_or_conference_name)
            <meta name="citation_journal_title" content="{{ $pub->journal_or_conference_name }}">
        @endif
        @if($pub->doi)
            <meta name="citation_doi" content="{{ $pub->doi }}">
        @endif
        @if($pub->volume)
            <meta name="citation_volume" content="{{ $pub->volume }}">
        @endif
        @if($pub->issue)
            <meta name="citation_issue" content="{{ $pub->issue }}">
        @endif
        @foreach($pub->authors as $auth)
            <meta name="citation_author" content="{{ $auth->author_name_en ?: $auth->author_name_ar }}">
        @endforeach
    @endforeach
@endpush

@php
    $publicationsList = $publications->take(20)->values()->map(function($pub, $idx) {
        $item = [
            '@type' => 'ScholarlyArticle',
            'headline' => $pub->title_ar ?: $pub->title_en,
            'name' => $pub->title_en ?: $pub->title_ar,
            'datePublished' => (string)$pub->publication_year,
            'author' => $pub->authors->map(fn($a) => [
                '@type' => 'Person',
                'name' => $a->author_name_ar ?: $a->author_name_en,
            ])->all(),
        ];
        if ($pub->doi) {
            $item['sameAs'] = 'https://doi.org/' . $pub->doi;
        }
        if ($pub->journal_or_conference_name) {
            $item['isPartOf'] = [
                '@type' => 'Periodical',
                'name' => $pub->journal_or_conference_name,
            ];
        }
        return [
            '@type' => 'ListItem',
            'position' => $idx + 1,
            'item' => $item,
        ];
    })->all();

    $publicationsSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات العلمية — كلية الفجر للعلوم والتكنولوجيا' : 'Research & Publications — Al Fajr College of Science and Technology',
        'url' => route('public.publications.index', ['locale' => app()->getLocale()]),
        'description' => app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات العلمية المحكمة لأعضاء هيئة التدريس في كلية الفجر للعلوم والتكنولوجيا.' : 'Peer-reviewed publications and research by Al Fajr College faculty members.',
        'mainEntity' => [
            '@type' => 'ItemList',
            'numberOfItems' => $publications->total() ?? $publications->count(),
            'itemListElement' => $publicationsList,
        ],
    ];
@endphp

@push('schema')
<script type="application/ld+json">
{!! json_encode($publicationsSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<div class="page-hero-banner">
    @include('partials.hero-shapes')
    <div class="container" style="max-width: 1560px; padding: 0 2.5rem; position: relative; z-index: 3;">
        <div class="breadcrumbs">
            <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}"><i class="fas fa-home"></i> {{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}</a>
            <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size:.65rem; opacity:.7;"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات العلمية' : 'Research & Publications' }}</span>
        </div>
        <h1>{{ app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات العلمية' : 'Scholarly Research & Publications' }}</h1>
    </div>
    @include('partials.hero-curve')
</div>

<section class="section-sm">
    <div class="container">
        {{-- Search & Filters Bar --}}
        <div class="search-wrapper" style="margin-bottom:2.5rem; margin-top:-1.75rem; position:relative; z-index:10;">
            <form method="GET" id="pubFilter">
                <div class="search-row">
                    <div class="input-group" style="flex:2; min-width:240px;">
                        <i class="fas fa-search input-icon"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="{{ app()->getLocale() === 'ar' ? 'بحث في عنوان البحث، المجلة، أو المؤلفين...' : 'Search by title, journal, or authors...' }}"
                               class="form-control" autocomplete="off">
                    </div>
                    <select name="type" class="form-control" style="flex:1; min-width:160px;" onchange="document.getElementById('pubFilter').submit()">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'جميع أنواع المنشورات' : 'All Publication Types' }}</option>
                        <option value="journal_article" {{ request('type') === 'journal_article' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'مقالة في مجلة علمية' : 'Journal Article' }}</option>
                        <option value="conference_paper" {{ request('type') === 'conference_paper' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'ورقة مؤتمر' : 'Conference Paper' }}</option>
                        <option value="book" {{ request('type') === 'book' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'كتاب علمي' : 'Book' }}</option>
                        <option value="book_chapter" {{ request('type') === 'book_chapter' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'فصل في كتاب' : 'Book Chapter' }}</option>
                        <option value="thesis" {{ request('type') === 'thesis' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'أطروحة علمية' : 'Thesis' }}</option>
                    </select>
                    <select name="year" class="form-control" style="min-width:140px;" onchange="document.getElementById('pubFilter').submit()">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'جميع السنوات' : 'All Years' }}</option>
                        @foreach($years as $yr)
                            <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-navy">
                        <i class="fas fa-filter"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'تصفية' : 'Filter' }}</span>
                    </button>
                    @if(request('search') || request('type') || request('year'))
                        <a href="{{ route('public.publications.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline">
                            <i class="fas fa-undo"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'إعادة ضبط' : 'Reset' }}</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Results Count --}}
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem;">
            <div style="font-size:1rem; font-weight:800; color:var(--primary-navy); display:flex; align-items:center; gap:.5rem;">
                <i class="fas fa-book-open" style="color:var(--primary-gold);"></i>
                <span>{{ app()->getLocale() === 'ar' ? "إجمالي الإنتاج العلمي: ({$publications->total()}) بحث محكّم" : "Total Publications: ({$publications->total()}) peer-reviewed" }}</span>
            </div>
        </div>

        @if($publications->isEmpty())
        <div class="search-wrapper" style="text-align:center; padding:4rem 2rem;">
            <div style="font-size:3.5rem; margin-bottom:1rem; color:var(--text-light);"><i class="fas fa-book"></i></div>
            <h3 style="color:var(--primary-navy); font-weight:800;">{{ app()->getLocale() === 'ar' ? 'لا توجد أبحاث مطابقة لمعايير البحث' : 'No publications match your criteria' }}</h3>
            <p style="color:var(--text-muted); margin-top:.5rem;">{{ app()->getLocale() === 'ar' ? 'يرجى تجربة كلمات بحث أخرى أو إزالة الفلاتر.' : 'Try adjusting your search terms or filters.' }}</p>
        </div>
        @else
        <div style="display:flex; flex-direction:column; gap:1.25rem;">
            @foreach($publications as $pub)
            <div class="pub-item-card" style="padding:1.4rem; border-radius:16px; border:1px solid #e2e8f0; background:#ffffff; box-shadow:0 3px 12px rgba(0,0,0,0.03); margin-bottom:1.25rem;">
                <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                    <div style="display:flex; align-items:center; gap:.6rem; flex-wrap:wrap;">
                        <span class="tag tag-navy" style="background:#0f2942; color:#ffffff; font-weight:800; font-size:.76rem; border-radius:6px; padding:.25rem .7rem;">
                            {{ $pub->type_label }}
                        </span>
                        @if($pub->verification_status === 'verified')
                            <span class="badge badge-verified" style="background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-weight:800; font-size:.74rem; border-radius:6px; padding:.2rem .6rem;">
                                <i class="fas fa-check-circle"></i> {{ app()->getLocale() === 'ar' ? 'بحث معتمد ومحكّم' : 'Peer-reviewed & Verified' }}
                            </span>
                        @endif
                    </div>
                    <div style="font-size:1.15rem; font-weight:900; color:var(--primary-navy); background:#f0f5fa; padding:.2rem .8rem; border-radius:8px; border:1px solid #e2e8f0;">
                        {{ $pub->publication_year }}
                    </div>
                </div>

                {{-- Paper Title --}}
                <h2 style="font-size:1.2rem; font-weight:900; color:var(--primary-navy); line-height:1.45; margin-top:.45rem; margin-bottom:.55rem;">
                    {{ app()->getLocale() === 'ar' && $pub->title_ar ? $pub->title_ar : ($pub->title_en ?: $pub->title_ar) }}
                </h2>

                {{-- Author Info (Faculty Member + Academic Rank + Department) --}}
                @php
                    $fm = $pub->facultyMember;
                @endphp
                <div style="font-size:.9rem; color:#0284c7; font-weight:800; display:flex; align-items:center; gap:.5rem; margin-bottom:.5rem; flex-wrap:wrap;">
                    <i class="fas fa-user-graduate" style="color:#0284c7;"></i>
                    @if($fm)
                        <a href="{{ route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $fm->slug]) }}" style="color:#0284c7; text-decoration:none; font-weight:900;">
                            {{ $fm->display_name }}
                        </a>
                        <span style="color:#94a3b8;">—</span>
                        <span style="color:#475569; font-weight:700;">{{ $fm->academicRank?->name_ar }}</span>
                        @if($fm->department)
                            <span style="color:#94a3b8;">·</span>
                            <span style="color:#64748b; font-weight:600;">{{ $fm->department->name_ar }}</span>
                        @endif
                    @elseif($pub->authors_text)
                        <span>{{ $pub->authors_text }}</span>
                    @endif
                </div>

                {{-- Journal or Conference Name --}}
                @if($pub->journal_or_conference_name)
                    <div style="font-size:.88rem; color:var(--text-muted); font-style:italic; margin-bottom:.5rem; display:flex; align-items:center; gap:.4rem;">
                        <i class="fas fa-newspaper" style="font-size:.8rem; color:#0284c7;"></i>
                        <span>{{ $pub->journal_or_conference_name }}</span>
                    </div>
                @endif

                {{-- Bottom Action Rail --}}
                <div style="display:flex; align-items:center; justify-content:space-between; margin-top:.6rem; padding-top:.9rem; border-top:1px solid #edf2f7; flex-wrap:wrap; gap:.75rem;">
                    @if($fm)
                        <a href="{{ route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $fm->slug]) }}" style="font-size:.85rem; font-weight:800; color:var(--primary-navy); text-decoration:none; display:inline-flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-id-badge" style="color:var(--primary-gold);"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'عرض السيرة الذاتية وملف الباحث' : 'View Faculty Profile' }}</span>
                        </a>
                    @else
                        <span></span>
                    @endif

                    <div style="display:flex; align-items:center; gap:.5rem; flex-wrap:wrap;">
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
            </div>
            @endforeach
        </div>

        <div style="margin-top:3rem; display:flex; justify-content:center;">
            {{ $publications->withQueryString()->links() }}
        </div>
        @endif
    </div>
</section>
@endsection

