@extends('layouts.admin')
@section('title', (app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en) . ' — ' . (app()->getLocale() === 'ar' ? 'ملف عضو التدريس' : 'Faculty Dossier'))
@section('page-title', app()->getLocale() === 'ar' ? 'ملف عضو هيئة التدريس الإداري' : 'Faculty Administrative Dossier')

@section('content')
<div style="margin-bottom:1.5rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
    <a href="{{ route('admin.faculty.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm">
        <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i>
        <span>{{ app()->getLocale() === 'ar' ? 'الرجوع لقائمة الأساتذة' : 'Back to Faculty List' }}</span>
    </a>

    <div style="display:flex; align-items:center; gap:.5rem;">
        <a href="{{ route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]) }}" target="_blank" class="btn btn-outline btn-sm">
            <i class="fas fa-external-link-alt"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'معاينة الملف العام' : 'Public Profile' }}</span>
        </a>
    </div>
</div>

{{-- Top Profile Card --}}
<div class="card" style="margin-bottom:1.5rem;">
    <div class="card-body" style="display:flex; align-items:center; justify-content:space-between; gap:1.5rem; flex-wrap:wrap;">
        <div style="display:flex; align-items:center; gap:1.5rem;">
            <div style="width:84px; height:84px; border-radius:50%; background:var(--navy); border:3px solid var(--gold); overflow:hidden; display:flex; align-items:center; justify-content:center; color:var(--gold); font-size:2rem; font-weight:800; flex-shrink:0;">
                @if($member->photo_path)
                    <img src="{{ Storage::url($member->photo_path) }}" alt="" style="width:100%; height:100%; object-fit:cover;">
                @else
                    {{ Str::upper(Str::substr($member->display_name ?? 'ف', 0, 1)) }}
                @endif
            </div>
            <div>
                <div style="display:flex; align-items:center; gap:.5rem; margin-bottom:.3rem;">
                    <span class="badge badge-{{ $member->profile_status }}">{{ ucfirst(str_replace('_',' ',$member->profile_status)) }}</span>
                    @if($member->verification_status === 'verified')
                        <span class="badge badge-approved"><i class="fas fa-check-circle"></i> {{ app()->getLocale() === 'ar' ? 'معتمد' : 'Verified' }}</span>
                    @endif
                </div>
                <h2 style="font-size:1.4rem; font-weight:800; color:var(--navy); margin-bottom:.2rem;">{{ $member->display_name }}</h2>
                <div style="font-size:.88rem; color:var(--gray-600); display:flex; align-items:center; gap:.5rem;">
                    <i class="fas fa-award" style="color:var(--gold);"></i>
                    <span>{{ app()->getLocale() === 'ar' ? $member->academicRank?->name_ar : $member->academicRank?->name_en }}</span>
                    <span>·</span>
                    <span>{{ app()->getLocale() === 'ar' ? $member->department?->name_ar : $member->department?->name_en }}</span>
                </div>
            </div>
        </div>

        <div style="text-align:center; padding:1rem 1.5rem; background:var(--gray-50); border-radius:12px; border:1px solid var(--gray-200);">
            <div style="font-size:1.8rem; font-weight:900; color:var(--navy);">{{ $member->completion_percentage ?? 0 }}%</div>
            <div style="font-size:.78rem; color:var(--gray-500); font-weight:700;">{{ app()->getLocale() === 'ar' ? 'اكتمال الملف' : 'Completion' }}</div>
        </div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
    {{-- Qualifications --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-graduation-cap"></i> {{ app()->getLocale() === 'ar' ? 'المؤهلات العلمية' : 'Qualifications' }} ({{ $member->qualifications->count() }})</h2>
        </div>
        <div class="card-body">
            @forelse($member->qualifications as $q)
            <div style="padding:.65rem 0; border-bottom:1px solid var(--gray-100);">
                <div style="font-weight:700; color:var(--navy); font-size:.9rem;">{{ $q->degree_title }} - {{ $q->specialization_ar ?: $q->specialization_en }}</div>
                <div style="font-size:.8rem; color:var(--gray-600); margin-top:.2rem;">{{ $q->university_ar ?: $q->university_en }} ({{ $q->graduation_year }})</div>
            </div>
            @empty
            <div style="color:var(--gray-400); text-align:center; padding:1.5rem;">{{ app()->getLocale() === 'ar' ? 'لا توجد مؤهلات مسجلة' : 'No qualifications' }}</div>
            @endforelse
        </div>
    </div>

    {{-- Publications --}}
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-book-open"></i> {{ app()->getLocale() === 'ar' ? 'المنشورات والأبحاث' : 'Publications' }} ({{ $member->publications->count() }})</h2>
        </div>
        <div class="card-body">
            @forelse($member->publications as $p)
            <div style="padding:.65rem 0; border-bottom:1px solid var(--gray-100);">
                <div style="font-weight:700; color:var(--navy); font-size:.9rem;">{{ $p->publication_year }} - {{ $p->title_ar ?: $p->title_en }}</div>
                <div style="font-size:.78rem; color:var(--gray-500); margin-top:.2rem;">{{ $p->journal_or_conference_name }}</div>
            </div>
            @empty
            <div style="color:var(--gray-400); text-align:center; padding:1.5rem;">{{ app()->getLocale() === 'ar' ? 'لا توجد أبحاث مسجلة' : 'No publications' }}</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
