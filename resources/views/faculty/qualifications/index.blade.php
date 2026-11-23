@extends('layouts.faculty')
@section('title', app()->getLocale() === 'ar' ? 'المؤهلات العلمية — بوابة أعضاء هيئة التدريس' : 'Academic Qualifications — Faculty Portal')

@section('content')
<div style="max-width:1400px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-graduation-cap" style="color:var(--primary-gold);"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'المؤهلات والدرجات العلمية' : 'Academic Qualifications' }}</span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                {{ app()->getLocale() === 'ar' ? 'إدارة درجاتك الأكاديمية (البكالوريوس، الماجستير، الدكتوراه، والزمالات).' : 'Manage your undergraduate, graduate, doctoral degrees, and fellowships.' }}
            </p>
        </div>
        <a href="{{ route('faculty.qualifications.create', ['locale' => app()->getLocale()]) }}" class="btn btn-navy">
            <i class="fas fa-plus"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'إضافة مؤهل جديد' : 'Add Qualification' }}</span>
        </a>
    </div>

    @forelse($qualifications as $qual)
    <div class="fajr-card" style="margin-bottom:1.25rem;">
        <div class="fajr-card-body" style="display:flex; align-items:flex-start; justify-content:space-between; gap:1.25rem; flex-wrap:wrap;">
            <div style="display:flex; align-items:flex-start; gap:1.25rem; flex:1; min-width:260px;">
                <div style="width:52px; height:52px; border-radius:14px; background:#eff6ff; border:1px solid #dbeafe; color:var(--primary-blue-mid); display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:1.35rem;">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div>
                    <div style="font-size:1.1rem; font-weight:800; color:var(--primary-navy); line-height:1.3;">
                        {{ $qual->degree_title }}
                        @if($qual->specialization_ar || $qual->specialization_en)
                        <span style="font-weight:600; color:var(--primary-blue-mid);">— {{ app()->getLocale() === 'ar' ? $qual->specialization_ar : ($qual->specialization_en ?: $qual->specialization_ar) }}</span>
                        @endif
                    </div>
                    <div style="font-size:.88rem; color:var(--text-dark); margin-top:.35rem; display:flex; align-items:center; gap:.5rem;">
                        <i class="fas fa-university" style="color:var(--primary-gold); font-size:.8rem;"></i>
                        <span>{{ app()->getLocale() === 'ar' ? $qual->university_ar : ($qual->university_en ?: $qual->university_ar) }}</span>
                        @if($qual->country_ar || $qual->country_en)
                            <span style="color:var(--text-light);">·</span>
                            <span>{{ app()->getLocale() === 'ar' ? $qual->country_ar : ($qual->country_en ?: $qual->country_ar) }}</span>
                        @endif
                    </div>
                    <div style="font-size:.82rem; color:var(--text-muted); margin-top:.35rem; display:flex; align-items:center; gap:.4rem;">
                        <i class="far fa-calendar-alt"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'سنة التخرج:' : 'Graduation Year:' }} <strong>{{ $qual->graduation_year }}</strong></span>
                    </div>
                </div>
            </div>

            <div style="display:flex; align-items:center; gap:.5rem;">
                @if($qual->is_verified)
                    <span class="badge badge-verified"><i class="fas fa-check-circle"></i> {{ app()->getLocale() === 'ar' ? 'معتمد' : 'Verified' }}</span>
                @endif
                <a href="{{ route('faculty.qualifications.edit', ['locale' => app()->getLocale(), 'qualification' => $qual->id]) }}" class="btn btn-outline btn-sm" title="{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('faculty.qualifications.destroy', ['locale' => app()->getLocale(), 'qualification' => $qual->id]) }}" method="POST" onsubmit="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من حذف هذا المؤهل؟' : 'Delete this qualification?' }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline btn-sm" style="color:#dc2626; border-color:#fecaca;" title="{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="fajr-card" style="text-align:center; padding:3.5rem 2rem;">
        <div style="font-size:3.5rem; margin-bottom:1rem; color:var(--primary-gold);"><i class="fas fa-graduation-cap"></i></div>
        <h3 style="font-size:1.25rem; font-weight:800; color:var(--primary-navy); margin-bottom:.5rem;">{{ app()->getLocale() === 'ar' ? 'لم تُضف أي مؤهلات علمية بعد' : 'No qualifications added yet' }}</h3>
        <p style="color:var(--text-muted); margin-bottom:1.5rem;">{{ app()->getLocale() === 'ar' ? 'ابدأ بإضافة شهادات البكالوريوس، الماجستير، أو الدكتوراه الخاصة بك.' : 'Add your undergraduate, master, or doctoral degrees.' }}</p>
        <a href="{{ route('faculty.qualifications.create', ['locale' => app()->getLocale()]) }}" class="btn btn-navy">
            <i class="fas fa-plus"></i> {{ app()->getLocale() === 'ar' ? 'إضافة أول مؤهل' : 'Add First Qualification' }}
        </a>
    </div>
    @endforelse
</div>
@endsection
