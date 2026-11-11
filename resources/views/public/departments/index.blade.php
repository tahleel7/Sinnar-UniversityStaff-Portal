@extends('layouts.app')
@section('title', app()->getLocale() === 'ar' ? 'الأقسام الأكاديمية — كلية الفجر للعلوم والتكنولوجيا' : 'Academic Departments — Al Fajr College')

@section('content')
<div class="page-hero-banner">
    <div class="container">
        <div class="breadcrumbs">
            <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}"><i class="fas fa-home"></i> {{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}</a>
            <i class="fas fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}" style="font-size:.65rem; opacity:.7;"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'الأقسام الأكاديمية' : 'Academic Departments' }}</span>
        </div>
        <h1>{{ app()->getLocale() === 'ar' ? 'الأقسام الأكاديمية والمراكز العلمية' : 'Academic Departments & Scientific Centers' }}</h1>
        <p>{{ app()->getLocale() === 'ar' ? 'استكشف الأقسام العلمية في كلية الفجر للعلوم والتكنولوجيا وكوادرها التدريسية والبحثية.' : 'Explore departments and faculty rosters across Al Fajr College.' }}</p>
    </div>
</div>

<section class="section-sm">
    <div class="container">
        <div class="grid-3">
            @foreach($departments as $dept)
            <a href="{{ route('public.departments.show', ['locale' => app()->getLocale(), 'slug' => $dept->slug]) }}" class="dept-card-box">
                <div style="display:flex; align-items:flex-start; gap:1.25rem; margin-bottom:1.25rem;">
                    <div style="width:56px; height:56px; background:linear-gradient(135deg, #071f3a 0%, #155592 100%); border-radius:16px; border:2px solid var(--primary-gold); display:flex; align-items:center; justify-content:center; flex-shrink:0; box-shadow:0 6px 16px rgba(13,43,77,0.15);">
                        <i class="fas fa-microscope" style="color:var(--primary-gold); font-size:1.35rem;"></i>
                    </div>
                    <div>
                        <h2 style="font-size:1.2rem; font-weight:800; color:var(--primary-navy); line-height:1.3; margin-bottom:.3rem;">
                            {{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }}
                        </h2>
                        <div style="font-size:.84rem; color:var(--text-muted); font-weight:600;">
                            <i class="fas fa-university" style="color:var(--primary-blue); font-size:.75rem;"></i>
                            {{ app()->getLocale() === 'ar' ? $dept->college->name_ar : $dept->college->name_en }}
                        </div>
                    </div>
                </div>

                <div style="margin-top:auto; padding-top:1rem; border-top:1px solid #edf2f7; display:flex; align-items:center; justify-content:space-between;">
                    <div style="display:flex; align-items:baseline; gap:.4rem;">
                        <span style="font-size:1.6rem; font-weight:900; color:var(--primary-navy);">{{ $dept->faculty_members_count }}</span>
                        <span style="font-size:.84rem; color:var(--text-muted); font-weight:700;">{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة تدريس' : 'Faculty Members' }}</span>
                    </div>
                    <div class="btn-circle" title="{{ app()->getLocale() === 'ar' ? 'عرض تفاصيل القسم' : 'View Department' }}">
                        <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endsection

