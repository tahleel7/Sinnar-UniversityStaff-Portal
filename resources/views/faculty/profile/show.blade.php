@extends('layouts.faculty')
@section('title', app()->getLocale() === 'ar' ? 'الملف الأكاديمي — بوابة أعضاء هيئة التدريس' : 'Academic Profile Overview — Faculty Portal')

@section('content')
@php
    $pct = $faculty->completion_percentage ?? 0;
@endphp

<div style="max-width:1050px; margin: 0 auto;">
    {{-- Header Profile Card --}}
    <div class="fajr-card" style="margin-bottom:2rem; overflow:hidden;">
        <div style="background:linear-gradient(135deg, #071f3a 0%, #155592 100%); padding:2.5rem 2rem; color:white; display:flex; align-items:center; justify-content:space-between; gap:2rem; flex-wrap:wrap;">
            <div style="display:flex; align-items:center; gap:1.75rem;">
                <div style="width:100px; height:100px; border-radius:50%; border:4px solid var(--primary-gold); background:var(--primary-navy); overflow:hidden; display:flex; align-items:center; justify-content:center; font-size:2.5rem; font-weight:800; color:var(--primary-gold); flex-shrink:0; box-shadow:0 8px 24px rgba(0,0,0,0.3);">
                    @if($faculty->photo_path)
                        <img src="{{ Storage::url($faculty->photo_path) }}" alt="" style="width:100%; height:100%; object-fit:cover;">
                    @else
                        {{ Str::upper(Str::substr($faculty->display_name ?? 'ف', 0, 1)) }}
                    @endif
                </div>
                <div>
                    <div style="display:flex; align-items:center; gap:.6rem; margin-bottom:.35rem;">
                        <span class="badge badge-{{ $faculty->profile_status ?? 'draft' }}">
                            {{ ucfirst(str_replace('_',' ', $faculty->profile_status ?? 'draft')) }}
                        </span>
                    </div>
                    <h1 style="font-size:1.85rem; font-weight:900; margin:0 0 .35rem; line-height:1.2;">{{ $faculty->display_name }}</h1>
                    <div style="color:var(--primary-gold); font-weight:800; font-size:1rem; display:flex; align-items:center; gap:.5rem;">
                        <i class="fas fa-award"></i>
                        <span>{{ app()->getLocale() === 'ar' ? $faculty->academicRank?->name_ar : $faculty->academicRank?->name_en }}</span>
                        @if($faculty->department)
                            <span style="color:rgba(255,255,255,0.6);">·</span>
                            <span style="color:white; font-weight:600;">{{ app()->getLocale() === 'ar' ? $faculty->department?->name_ar : $faculty->department?->name_en }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div style="text-align:center; background:rgba(255,255,255,0.1); backdrop-filter:blur(6px); border:1px solid rgba(255,255,255,0.2); padding:1rem 1.75rem; border-radius:18px;">
                <div style="font-size:2.2rem; font-weight:900; color:var(--primary-gold); line-height:1;">{{ $pct }}%</div>
                <div style="font-size:.82rem; color:rgba(255,255,255,0.85); font-weight:700; margin-top:.3rem;">{{ app()->getLocale() === 'ar' ? 'اكتمال الملف' : 'Profile Complete' }}</div>
            </div>
        </div>

        <div class="fajr-card-body" style="background:#fafcff; display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
            <div style="display:flex; align-items:center; gap:1.5rem; flex-wrap:wrap; font-size:.88rem; color:var(--text-dark);">
                @if($faculty->institutional_email)
                    <div><i class="fas fa-envelope" style="color:var(--primary-blue);"></i> {{ $faculty->institutional_email }}</div>
                @endif
                @if($faculty->office_location)
                    <div><i class="fas fa-map-marker-alt" style="color:var(--primary-gold);"></i> {{ $faculty->office_location }}</div>
                @endif
            </div>

            <div style="display:flex; align-items:center; gap:.75rem;">
                <a href="{{ route('faculty.profile.preview', ['locale' => app()->getLocale()]) }}" target="_blank" class="btn btn-outline btn-sm">
                    <i class="fas fa-external-link-alt"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'معاينة الملف العام' : 'Public Profile' }}</span>
                </a>
                <a href="{{ route('faculty.profile.personal', ['locale' => app()->getLocale()]) }}" class="btn btn-navy btn-sm">
                    <i class="fas fa-edit"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'تعديل البيانات' : 'Edit Info' }}</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Grid of Profile Modules --}}
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:1.5rem; margin-bottom:2rem;">
        {{-- 1. Personal & Contact --}}
        <div class="fajr-card">
            <div class="fajr-card-header">
                <h2><i class="fas fa-id-card"></i> {{ app()->getLocale() === 'ar' ? 'البيانات الشخصية' : 'Personal Info' }}</h2>
                <a href="{{ route('faculty.profile.personal', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
            </div>
            <div class="fajr-card-body">
                <div style="display:flex; flex-direction:column; gap:.75rem; font-size:.9rem;">
                    <div><strong>{{ app()->getLocale() === 'ar' ? 'الاسم بالعربية:' : 'Arabic Name:' }}</strong> {{ $faculty->full_name_ar }}</div>
                    <div><strong>{{ app()->getLocale() === 'ar' ? 'الاسم بالإنجليزية:' : 'English Name:' }}</strong> {{ $faculty->full_name_en }}</div>
                    <div><strong>{{ app()->getLocale() === 'ar' ? 'البريد المؤسسي:' : 'Email:' }}</strong> {{ $faculty->institutional_email ?: '—' }}</div>
                </div>
            </div>
        </div>

        {{-- 2. Biography & Sub-Specialization --}}
        <div class="fajr-card">
            <div class="fajr-card-header">
                <h2><i class="fas fa-align-left"></i> {{ app()->getLocale() === 'ar' ? 'السيرة الذاتية' : 'Biography' }}</h2>
                <a href="{{ route('faculty.profile.bio', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
            </div>
            <div class="fajr-card-body">
                <p style="font-size:.88rem; color:var(--text-muted); line-height:1.7; margin:0;">
                    {{ Str::limit($faculty->biography_ar ?: ($faculty->biography_en ?: (app()->getLocale() === 'ar' ? 'لم تتم إضافة سيرة ذاتية بعد.' : 'No biography added yet.')), 160) }}
                </p>
                @if($faculty->sub_specialization_ar)
                    <div style="margin-top:.75rem; font-size:.84rem; font-weight:700; color:var(--primary-navy);">
                        <i class="fas fa-microscope" style="color:var(--primary-gold);"></i> {{ $faculty->sub_specialization_ar }}
                    </div>
                @endif
            </div>
        </div>

        {{-- 3. Qualifications --}}
        <div class="fajr-card">
            <div class="fajr-card-header">
                <h2><i class="fas fa-graduation-cap"></i> {{ app()->getLocale() === 'ar' ? 'المؤهلات العلمية' : 'Qualifications' }}</h2>
                <a href="{{ route('faculty.qualifications.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm"><i class="fas fa-list"></i></a>
            </div>
            <div class="fajr-card-body">
                <div style="display:flex; align-items:baseline; gap:.4rem; margin-bottom:.5rem;">
                    <span style="font-size:1.8rem; font-weight:900; color:var(--primary-navy);">{{ $faculty->qualifications->count() }}</span>
                    <span style="font-size:.85rem; color:var(--text-muted);">{{ app()->getLocale() === 'ar' ? 'مؤهلات مسجلة' : 'Registered' }}</span>
                </div>
                @foreach($faculty->qualifications->take(2) as $q)
                    <div style="font-size:.85rem; color:var(--text-dark); margin-top:.4rem; padding-top:.4rem; border-top:1px solid #edf2f7;">
                        <strong>{{ $q->degree_title }}</strong> - {{ $q->specialization_ar ?: $q->specialization_en }} ({{ $q->graduation_year }})
                    </div>
                @endforeach
            </div>
        </div>

        {{-- 4. Publications --}}
        <div class="fajr-card">
            <div class="fajr-card-header">
                <h2><i class="fas fa-book-open"></i> {{ app()->getLocale() === 'ar' ? 'الإنتاج والمنشورات' : 'Publications' }}</h2>
                <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm"><i class="fas fa-list"></i></a>
            </div>
            <div class="fajr-card-body">
                <div style="display:flex; align-items:baseline; gap:.4rem; margin-bottom:.5rem;">
                    <span style="font-size:1.8rem; font-weight:900; color:var(--primary-navy);">{{ $faculty->publications->count() }}</span>
                    <span style="font-size:.85rem; color:var(--text-muted);">{{ app()->getLocale() === 'ar' ? 'أبحاث منشورة' : 'Publications' }}</span>
                </div>
                @foreach($faculty->publications->take(2) as $p)
                    <div style="font-size:.84rem; color:var(--text-dark); margin-top:.4rem; padding-top:.4rem; border-top:1px solid #edf2f7; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                        <strong>{{ $p->publication_year }}</strong> - {{ $p->title_ar ?: $p->title_en }}
                    </div>
                @endforeach
            </div>
        </div>

        {{-- 5. Research Interests --}}
        <div class="fajr-card">
            <div class="fajr-card-header">
                <h2><i class="fas fa-lightbulb"></i> {{ app()->getLocale() === 'ar' ? 'الاهتمامات البحثية' : 'Research Interests' }}</h2>
                <a href="{{ route('faculty.interests', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
            </div>
            <div class="fajr-card-body">
                <div style="display:flex; flex-wrap:wrap; gap:.4rem;">
                    @forelse($faculty->researchInterests as $interest)
                        <span class="tag tag-navy">{{ app()->getLocale() === 'ar' ? $interest->name_ar : $interest->name_en }}</span>
                    @empty
                        <span style="font-size:.85rem; color:var(--text-muted);">{{ app()->getLocale() === 'ar' ? 'لم تُحدد بعد' : 'Not set yet' }}</span>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- 6. Academic Identifiers --}}
        <div class="fajr-card">
            <div class="fajr-card-header">
                <h2><i class="fab fa-orcid"></i> {{ app()->getLocale() === 'ar' ? 'المعرّفات الدولية' : 'Scholarly IDs' }}</h2>
                <a href="{{ route('faculty.identifiers', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
            </div>
            <div class="fajr-card-body">
                <div style="display:flex; flex-wrap:wrap; gap:.5rem;">
                    @forelse($faculty->academicIdentifiers as $id)
                        <span class="badge badge-verified" style="font-size:.78rem;">
                            {{ ucfirst(str_replace('_',' ',$id->identifier_type)) }}
                        </span>
                    @empty
                        <span style="font-size:.85rem; color:var(--text-muted);">{{ app()->getLocale() === 'ar' ? 'لم يتم ربط أي معرفات بعد' : 'No identifiers linked' }}</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
