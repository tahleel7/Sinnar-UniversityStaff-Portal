@extends('layouts.app')
@section('title', app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات العلمية — كلية الفجر للعلوم والتكنولوجيا' : 'Research & Publications — Al Fajr College')
@section('meta_description', app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات العلمية المحكمة لأعضاء هيئة التدريس في كلية الفجر للعلوم والتكنولوجيا' : 'Peer-reviewed publications and research by Al Fajr College faculty members')

@section('content')
<div class="page-hero-banner">
    <div class="container">
        <div class="breadcrumbs">
            <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}"><i class="fas fa-home"></i> {{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}</a>
            <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size:.65rem; opacity:.7;"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات العلمية' : 'Research & Publications' }}</span>
        </div>
        <h1>{{ app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات العلمية' : 'Scholarly Research & Publications' }}</h1>
        <p>{{ app()->getLocale() === 'ar' ? 'استعرض الإنتاج العلمي والبحوث المحكمة المنشورة في المجلات والمؤتمرات الدولية بواسطة أعضاء هيئة التدريس.' : 'Explore peer-reviewed publications, articles, and conference proceedings by our faculty members.' }}</p>
    </div>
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
            <div class="pub-item-card">
                <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                    <div style="display:flex; align-items:center; gap:.6rem; flex-wrap:wrap;">
                        <span class="tag tag-navy">{{ $pub->type_label }}</span>
                        @if($pub->is_peer_reviewed)
                            <span class="badge badge-verified"><i class="fas fa-check-circle"></i> {{ app()->getLocale() === 'ar' ? 'محكّم' : 'Peer-reviewed' }}</span>
                        @endif
                    </div>
                    <div style="font-size:1.35rem; font-weight:900; color:var(--primary-navy); background:#f0f5fa; padding:.2rem .8rem; border-radius:10px;">
                        {{ $pub->publication_year }}
                    </div>
                </div>

                <h2 style="font-size:1.2rem; font-weight:800; color:var(--primary-navy); line-height:1.4; margin-top:.2rem;">
                    {{ app()->getLocale() === 'ar' && $pub->title_ar ? $pub->title_ar : $pub->title_en }}
                </h2>

                <div style="font-size:.92rem; color:var(--primary-blue-mid); font-weight:700; display:flex; align-items:center; gap:.4rem;">
                    <i class="fas fa-user-edit" style="font-size:.8rem;"></i>
                    <span>{{ $pub->authors_text }}</span>
                </div>

                @if($pub->journal_or_conference_name)
                    <div style="font-size:.88rem; color:var(--text-muted); font-style:italic;">
                        <i class="fas fa-book-reader" style="font-size:.75rem;"></i>
                        {{ $pub->journal_or_conference_name }}
                    </div>
                @endif

                <div style="display:flex; align-items:center; justify-content:space-between; margin-top:.5rem; padding-top:1rem; border-top:1px solid #edf2f7; flex-wrap:wrap; gap:.75rem;">
                    @if($pub->facultyMember)
                        <a href="{{ route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $pub->facultyMember->slug]) }}" style="font-size:.88rem; font-weight:700; color:var(--primary-navy); text-decoration:none; display:inline-flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-user-circle" style="color:var(--primary-gold);"></i>
                            <span>{{ app()->getLocale() === 'ar' ? $pub->facultyMember->full_name_ar : $pub->facultyMember->full_name_en }}</span>
                        </a>
                    @else
                        <span></span>
                    @endif

                    @if($pub->doi)
                        <a href="https://doi.org/{{ $pub->doi }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">
                            <i class="fas fa-external-link-alt"></i>
                            <span>DOI: {{ $pub->doi }}</span>
                        </a>
                    @endif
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

