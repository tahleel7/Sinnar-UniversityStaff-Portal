@extends('layouts.faculty')
@section('title', app()->getLocale() === 'ar' ? 'تفاصيل طلب التحديث — بوابة أعضاء هيئة التدريس' : 'Request Details — Faculty Portal')

@section('content')
<div style="max-width:850px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-file-signature" style="color:var(--primary-gold);"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'تفاصيل طلب الاعتماد الأكاديمي' : 'Verification Request Details' }}</span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                {{ app()->getLocale() === 'ar' ? 'بيانات المراجعة الإدارية والتعليقات الخاصة بطلب التحديث.' : 'Administrative review details and verification comments.' }}
            </p>
        </div>
        <a href="{{ route('faculty.requests.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline">
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'الرجوع للقائمة' : 'Back to Requests' }}</span>
        </a>
    </div>

    {{-- Request Status Card --}}
    <div class="fajr-card" style="margin-bottom:2rem;">
        <div class="fajr-card-header">
            <h2><i class="fas fa-info-circle"></i> {{ app()->getLocale() === 'ar' ? 'حالة الطلب والقرار' : 'Request Status & Decision' }}</h2>
            <span class="badge badge-{{ $request->status }}" style="font-size:.85rem; padding:.4rem .9rem;">
                {{ ucfirst(str_replace('_',' ',$request->status)) }}
            </span>
        </div>
        <div class="fajr-card-body">
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:1.5rem; margin-bottom:1.5rem;">
                <div>
                    <div class="form-label">{{ app()->getLocale() === 'ar' ? 'تاريخ تقديم الطلب' : 'Submission Date' }}</div>
                    @if($request->submitted_at)
                    @php $subSudan = $request->submitted_at->timezone('Africa/Khartoum'); @endphp
                    <div style="font-size:.95rem; font-weight:800; color:var(--primary-navy); display:flex; align-items:center; gap:.5rem; flex-wrap:wrap;">
                        <span>{{ $subSudan->translatedFormat('d F Y') }}</span>
                        <span style="color:#cbd5e1;">|</span>
                        <span dir="ltr"><i class="far fa-clock" style="color:var(--primary-blue-mid); font-size:.85rem;"></i> {{ $subSudan->translatedFormat('h:i A') }}</span>
                    </div>
                    @else
                    <div style="color:var(--text-muted);">-</div>
                    @endif
                </div>
                @if($request->reviewed_at)
                <div>
                    <div class="form-label">{{ app()->getLocale() === 'ar' ? 'تاريخ صدور القرار' : 'Decision Date' }}</div>
                    @php $revSudan = $request->reviewed_at->timezone('Africa/Khartoum'); @endphp
                    <div style="font-size:.95rem; font-weight:800; color:var(--primary-navy); display:flex; align-items:center; gap:.5rem; flex-wrap:wrap;">
                        <span>{{ $revSudan->translatedFormat('d F Y') }}</span>
                        <span style="color:#cbd5e1;">|</span>
                        <span dir="ltr"><i class="far fa-clock" style="color:var(--primary-blue-mid); font-size:.85rem;"></i> {{ $revSudan->translatedFormat('h:i A') }}</span>
                    </div>
                </div>
                @endif
                @if($request->reviewedBy)
                <div>
                    <div class="form-label">{{ app()->getLocale() === 'ar' ? 'المسؤول المراجع' : 'Reviewed By' }}</div>
                    <div style="font-size:.95rem; font-weight:800; color:var(--primary-navy);">{{ $request->reviewedBy?->name }}</div>
                </div>
                @endif
            </div>

            @if($request->review_decision_notes)
            <div style="padding:1.25rem; background:{{ $request->status === 'rejected' ? '#fee2e2' : ($request->status === 'approved' ? '#d1fae5' : '#fef3c7') }}; border-radius:12px; border:1px solid {{ $request->status === 'rejected' ? '#fecaca' : ($request->status === 'approved' ? '#a7f3d0' : '#fde68a') }};">
                <div style="font-weight:800; font-size:.9rem; color:{{ $request->status === 'rejected' ? '#991b1b' : ($request->status === 'approved' ? '#065f46' : '#92400e') }}; margin-bottom:.35rem;">
                    <i class="fas fa-comment-alt"></i>
                    {{ app()->getLocale() === 'ar' ? 'ملاحظات وتوجيهات لجنة المراجعة:' : 'Review Committee Notes:' }}
                </div>
                <div style="font-size:.92rem; color:var(--text-dark); line-height:1.6;">{{ $request->review_decision_notes }}</div>
            </div>
            @endif
        </div>
    </div>

    {{-- Comments Timeline --}}
    @if($request->comments->isNotEmpty())
    <div class="fajr-card">
        <div class="fajr-card-header">
            <h2><i class="fas fa-comments"></i> {{ app()->getLocale() === 'ar' ? 'سجل المحادثات والملاحظات' : 'Communication Log' }}</h2>
        </div>
        <div class="fajr-card-body">
            @foreach($request->comments as $comment)
            <div style="display:flex; gap:1rem; margin-bottom:1.25rem; padding-bottom:1.25rem; border-bottom:1px solid #edf2f7;">
                <div style="width:42px; height:42px; border-radius:50%; background:var(--primary-navy); color:var(--primary-gold); display:flex; align-items:center; justify-content:center; font-weight:800; flex-shrink:0;">
                    {{ Str::upper(Str::substr($comment->commenter?->name ?? 'ف', 0, 1)) }}
                </div>
                <div style="flex:1;">
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.25rem;">
                        <span style="font-weight:800; font-size:.95rem; color:var(--primary-navy);">{{ $comment->commenter?->name }}</span>
                        <span style="font-size:.78rem; color:var(--text-muted);">{{ $comment->created_at?->diffForHumans() }}</span>
                    </div>
                    <p style="margin:0; font-size:.92rem; color:var(--text-dark); line-height:1.6;">{{ $comment->comment_text }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
