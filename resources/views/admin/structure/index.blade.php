@extends('layouts.admin')
@section('title', app()->getLocale() === 'ar' ? 'الهيكل الأكاديمي' : 'Academic Structure')
@section('page-title', app()->getLocale() === 'ar' ? 'الهيكل الأكاديمي' : 'Academic Structure')

@section('content')
<div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
    {{-- Colleges --}}
    <div class="card">
        <div class="card-header">
            <h2>{{ app()->getLocale() === 'ar' ? 'الكليات' : 'Colleges' }}</h2>
            <span style="font-size:.8rem; color:var(--gray-500);">{{ $colleges->count() }} {{ app()->getLocale() === 'ar' ? 'كلية' : 'colleges' }}</span>
        </div>
        <div class="card-body">
            @forelse($colleges as $college)
            <div style="padding:.75rem; border-radius:8px; border:1px solid var(--gray-200); margin-bottom:.5rem;">
                <div style="font-weight:600; color:var(--navy);">{{ app()->getLocale() === 'ar' ? $college->name_ar : $college->name_en }}</div>
                <div style="font-size:.78rem; color:var(--gray-500); margin-top:.2rem;">{{ app()->getLocale() === 'ar' ? $college->name_en : $college->name_ar }}</div>
                <div style="font-size:.75rem; color:var(--gray-400); margin-top:.3rem;">{{ $college->departments_count ?? 0 }} {{ app()->getLocale() === 'ar' ? 'قسم' : 'departments' }}</div>
            </div>
            @empty
            <p style="color:var(--gray-400); text-align:center; padding:1rem;">{{ app()->getLocale() === 'ar' ? 'لا توجد كليات بعد' : 'No colleges yet' }}</p>
            @endforelse
        </div>
    </div>

    {{-- Departments --}}
    <div class="card">
        <div class="card-header">
            <h2>{{ app()->getLocale() === 'ar' ? 'الأقسام' : 'Departments' }}</h2>
            <span style="font-size:.8rem; color:var(--gray-500);">{{ $departments->count() }} {{ app()->getLocale() === 'ar' ? 'قسم' : 'departments' }}</span>
        </div>
        <div class="card-body">
            @forelse($departments as $dept)
            <div style="padding:.75rem; border-radius:8px; border:1px solid var(--gray-200); margin-bottom:.5rem; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <div style="font-weight:600; color:var(--navy); font-size:.9rem;">{{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }}</div>
                    <div style="font-size:.75rem; color:var(--gray-500);">{{ app()->getLocale() === 'ar' ? $dept->college?->name_ar : $dept->college?->name_en }}</div>
                </div>
                <span class="badge badge-submitted">{{ $dept->faculty_members_count ?? 0 }} {{ app()->getLocale() === 'ar' ? 'عضو' : 'members' }}</span>
            </div>
            @empty
            <p style="color:var(--gray-400); text-align:center; padding:1rem;">{{ app()->getLocale() === 'ar' ? 'لا توجد أقسام بعد' : 'No departments yet' }}</p>
            @endforelse
        </div>
    </div>

    {{-- Academic Ranks --}}
    <div class="card">
        <div class="card-header">
            <h2>{{ app()->getLocale() === 'ar' ? 'الرتب الأكاديمية' : 'Academic Ranks' }}</h2>
        </div>
        <div class="card-body">
            @forelse($academicRanks ?? [] as $rank)
            <div style="display:flex; align-items:center; justify-content:space-between; padding:.5rem 0; border-bottom:1px solid var(--gray-100);">
                <div>
                    <div style="font-weight:600; font-size:.88rem;">{{ app()->getLocale() === 'ar' ? $rank->name_ar : $rank->name_en }}</div>
                    <div style="font-size:.75rem; color:var(--gray-500);">{{ app()->getLocale() === 'ar' ? 'المستوى' : 'Level' }} {{ $rank->order_level ?? $rank->level ?? 1 }}</div>
                </div>
                <span class="badge badge-submitted">{{ $rank->faculty_members_count ?? 0 }}</span>
            </div>
            @empty
            <p style="color:var(--gray-400); text-align:center; padding:1rem;">{{ app()->getLocale() === 'ar' ? 'لا توجد رتب' : 'No ranks yet' }}</p>
            @endforelse
        </div>
    </div>

    {{-- Specializations --}}
    <div class="card">
        <div class="card-header">
            <h2>{{ app()->getLocale() === 'ar' ? 'التخصصات' : 'Specializations' }}</h2>
        </div>
        <div class="card-body">
            @forelse($specializations ?? [] as $spec)
            <div style="display:flex; align-items:center; justify-content:space-between; padding:.5rem 0; border-bottom:1px solid var(--gray-100);">
                <div style="font-weight:600; font-size:.88rem;">{{ app()->getLocale() === 'ar' ? $spec->name_ar : $spec->name_en }}</div>
                <span class="badge badge-submitted">{{ $spec->faculty_members_count ?? 0 }}</span>
            </div>
            @empty
            <p style="color:var(--gray-400); text-align:center; padding:1rem;">{{ app()->getLocale() === 'ar' ? 'لا توجد تخصصات' : 'No specializations yet' }}</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
