@extends('layouts.faculty')
@section('title', app()->getLocale() === 'ar' ? 'الملف الأكاديمي — بوابة أعضاء هيئة التدريس' : 'Academic Profile Overview — Faculty Portal')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/faculty-profile.css') }}">
@endpush

@section('content')
@php
    $pct = $faculty->completion_percentage ?? 0;
@endphp

<div class="profile-overview-wrapper">
    {{-- ── 1. Clean, Simple Profile Header in Theme Colors (No Dark Box / No Clutter) ── --}}
    <div class="profile-header-theme-card">
        <div class="profile-header-main">
            {{-- Clean Circular Avatar --}}
            <div class="profile-header-avatar">
                @if($faculty->photo_path)
                    <img src="{{ Storage::url($faculty->photo_path) }}" alt="{{ $faculty->display_name }}">
                @else
                    <span>{{ Str::upper(Str::substr($faculty->display_name ?? 'ف', 0, 1)) }}</span>
                @endif
            </div>

            {{-- Simple Name & Title --}}
            <div class="profile-header-meta">
                <h1 class="profile-header-name">{{ $faculty->display_name }}</h1>
                <div class="profile-header-sub">
                    <span class="rank-pill">
                        <i class="fas fa-award"></i>
                        {{ app()->getLocale() === 'ar' ? ($faculty->academicRank?->name_ar ?? 'عضو هيئة تدريس') : ($faculty->academicRank?->name_en ?? 'Faculty Member') }}
                    </span>
                    @if($faculty->department)
                        <span class="dept-sep">•</span>
                        <span>{{ app()->getLocale() === 'ar' ? $faculty->department?->name_ar : $faculty->department?->name_en }}</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Simple Actions & Completion --}}
        <div class="profile-header-actions">
            <span class="header-completion-pill" title="{{ app()->getLocale() === 'ar' ? 'نسبة اكتمال الملف' : 'Completion' }}">
                <i class="fas fa-check-circle"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'اكتمال الملف:' : 'Profile:' }} {{ $pct }}%</span>
            </span>

            <a href="{{ route('faculty.profile.personal', ['locale' => app()->getLocale()]) }}" class="btn-theme-edit">
                <i class="fas fa-user-edit"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'تعديل البيانات' : 'Edit Profile' }}</span>
            </a>

            <a href="{{ route('faculty.profile.preview', ['locale' => app()->getLocale()]) }}" target="_blank" class="btn-theme-preview">
                <i class="fas fa-external-link-alt"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'معاينة الملف العام' : 'Public Profile' }}</span>
            </a>
        </div>
    </div>

    {{-- ── 2. Prominent Content Cards Filling Screen ── --}}
    <div class="profile-grid-prominent">
        
        {{-- ── Primary Column (60% width) ── --}}
        <div class="profile-col-primary">
            
            {{-- Card A: Biography & Specialization --}}
            <div class="card-prominent">
                <div class="card-prominent-head">
                    <div class="head-left-group">
                        <div class="head-icon-box icon-blue"><i class="fas fa-align-right"></i></div>
                        <h3>{{ app()->getLocale() === 'ar' ? 'السيرة الذاتية والتخصص' : 'Biography & Specialization' }}</h3>
                    </div>
                    <a href="{{ route('faculty.profile.bio', ['locale' => app()->getLocale()]) }}" class="head-action-btn">
                        <i class="fas fa-pen"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}</span>
                    </a>
                </div>
                <div class="card-prominent-body">
                    @php
                        $mainSpecName = $faculty->specialization ? (app()->getLocale() === 'ar' ? $faculty->specialization->name_ar : $faculty->specialization->name_en) : null;
                        $subSpecName = app()->getLocale() === 'ar' ? $faculty->sub_specialization_ar : ($faculty->sub_specialization_en ?: $faculty->sub_specialization_ar);
                        $isSameSpec = $mainSpecName && $subSpecName && (trim(mb_strtolower($mainSpecName)) === trim(mb_strtolower($subSpecName)));
                    @endphp

                    @if($mainSpecName || $subSpecName)
                        <div class="specialization-highlight-row">
                            @if($isSameSpec)
                                {{-- إذا كان التخصص العام والدقيق متطابقين في الداتا بيز يُعرض وسم موحد بدون تكرار --}}
                                <span class="spec-tag spec-tag-main">
                                    <i class="fas fa-microscope"></i>
                                    <span>{{ app()->getLocale() === 'ar' ? 'التخصص الأكاديمي:' : 'Academic Field:' }} {{ $mainSpecName }}</span>
                                </span>
                            @else
                                {{-- عرض التخصص العام والتخصص الدقيق وفق البيانات المخزنة فعلياً لكل عضو --}}
                                @if($mainSpecName)
                                    <span class="spec-tag spec-tag-main">
                                        <i class="fas fa-microscope"></i>
                                        <span>{{ app()->getLocale() === 'ar' ? 'المجال العام:' : 'Field:' }} {{ $mainSpecName }}</span>
                                    </span>
                                @endif
                                @if($subSpecName)
                                    <span class="spec-tag spec-tag-sub">
                                        <i class="fas fa-bullseye"></i>
                                        <span>{{ app()->getLocale() === 'ar' ? 'التخصص الدقيق:' : 'Sub-Field:' }} {{ $subSpecName }}</span>
                                    </span>
                                @endif
                            @endif
                        </div>
                    @endif

                    <div class="bio-content-text">
                        @if($faculty->biography_ar || $faculty->biography_en)
                            <p style="margin:0;">{{ $faculty->biography_ar ?: $faculty->biography_en }}</p>
                        @else
                            <p style="color:#64748b; margin:0;">
                                {{ app()->getLocale() === 'ar' ? 'لم تتم إضافة نص السيرة الذاتية بعد.' : 'No biography added yet.' }}
                                <a href="{{ route('faculty.profile.bio', ['locale' => app()->getLocale()]) }}" style="color:#0284c7; font-weight:700; margin-inline-start:.4rem;">
                                    {{ app()->getLocale() === 'ar' ? 'إضافة سيرة ذاتية' : 'Add Bio' }} &larr;
                                </a>
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Card B: Academic Qualifications --}}
            <div class="card-prominent">
                <div class="card-prominent-head">
                    <div class="head-left-group">
                        <div class="head-icon-box icon-indigo"><i class="fas fa-graduation-cap"></i></div>
                        <div>
                            <h3>{{ app()->getLocale() === 'ar' ? 'المؤهلات الأكاديمية' : 'Academic Qualifications' }}</h3>
                        </div>
                        <span class="head-pill-count">{{ $faculty->qualifications->count() }} {{ app()->getLocale() === 'ar' ? 'مؤهلات' : 'Degrees' }}</span>
                    </div>
                    <a href="{{ route('faculty.qualifications.index', ['locale' => app()->getLocale()]) }}" class="head-action-btn">
                        <i class="fas fa-list-ul"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'إدارة المؤهلات' : 'Manage' }}</span>
                    </a>
                </div>
                <div class="card-prominent-body">
                    @forelse($faculty->qualifications as $q)
                        <div class="qual-row">
                            <div class="qual-year">{{ $q->graduation_year ?? '—' }}</div>
                            <div class="qual-info">
                                <div class="qual-degree-name">
                                    <span>{{ $q->degree_title }}</span>
                                    @if($q->is_verified)
                                        <span class="qual-badge-verified"><i class="fas fa-check-circle"></i> {{ app()->getLocale() === 'ar' ? 'معتمد' : 'Verified' }}</span>
                                    @endif
                                </div>
                                <div class="qual-field">{{ $q->specialization_ar ?: $q->specialization_en }}</div>
                                <div class="qual-school">
                                    <i class="fas fa-university"></i>
                                    <span>{{ $q->institution_ar ?: $q->institution_en }}</span>
                                    @if($q->country)
                                        <span>•</span>
                                        <span>{{ $q->country }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="color:#64748b; margin:0;">
                            {{ app()->getLocale() === 'ar' ? 'لا توجد مؤهلات مسجلة.' : 'No qualifications added yet.' }}
                            <a href="{{ route('faculty.qualifications.index', ['locale' => app()->getLocale()]) }}" style="color:#0284c7; font-weight:700; margin-inline-start:.4rem;">
                                {{ app()->getLocale() === 'ar' ? 'إضافة مؤهل' : 'Add Degree' }} &larr;
                            </a>
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- Card C: Scholarly Publications --}}
            <div class="card-prominent">
                <div class="card-prominent-head">
                    <div class="head-left-group">
                        <div class="head-icon-box icon-amber"><i class="fas fa-book-open"></i></div>
                        <div>
                            <h3>{{ app()->getLocale() === 'ar' ? 'الإنتاج والمنشورات العلمية' : 'Scholarly Publications' }}</h3>
                        </div>
                        <span class="head-pill-count">{{ $faculty->publications->count() }} {{ app()->getLocale() === 'ar' ? 'أبحاث' : 'Papers' }}</span>
                    </div>
                    <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}" class="head-action-btn">
                        <i class="fas fa-external-link-alt"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View All' }}</span>
                    </a>
                </div>
                <div class="card-prominent-body">
                    @forelse($faculty->publications->take(4) as $p)
                        <div class="pub-row">
                            <div class="pub-year">{{ $p->publication_year ?? '—' }}</div>
                            <div class="pub-info">
                                <h4 class="pub-paper-title">{{ $p->title_ar ?: $p->title_en }}</h4>
                                <div class="pub-meta-line">
                                    @if($p->journal_name)
                                        <span class="pub-venue-name"><i class="fas fa-newspaper"></i> {{ $p->journal_name }}</span>
                                    @elseif($p->conference_name)
                                        <span class="pub-venue-name"><i class="fas fa-users"></i> {{ $p->conference_name }}</span>
                                    @endif
                                    @if($p->doi)
                                        <span><i class="fas fa-link"></i> DOI: {{ $p->doi }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="color:#64748b; margin:0;">
                            {{ app()->getLocale() === 'ar' ? 'لم تتم إضافة أبحاث علمية بعد.' : 'No publications listed yet.' }}
                            <a href="{{ route('faculty.publications.create', ['locale' => app()->getLocale()]) }}" style="color:#0284c7; font-weight:700; margin-inline-start:.4rem;">
                                {{ app()->getLocale() === 'ar' ? 'إضافة بحث' : 'Add Paper' }} &larr;
                            </a>
                        </p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- ── Sidebar Column (40% width) ── --}}
        <div class="profile-col-sidebar">
            
            {{-- Card D: Personal Information --}}
            <div class="card-prominent">
                <div class="card-prominent-head">
                    <div class="head-left-group">
                        <div class="head-icon-box icon-teal"><i class="fas fa-id-card"></i></div>
                        <h3>{{ app()->getLocale() === 'ar' ? 'البيانات الشخصية' : 'Personal Data' }}</h3>
                    </div>
                    <a href="{{ route('faculty.profile.personal', ['locale' => app()->getLocale()]) }}" class="head-action-btn">
                        <i class="fas fa-pen"></i>
                    </a>
                </div>
                <div class="card-prominent-body p-compact">
                    <div class="data-keyval-list">
                        <div class="data-keyval-item">
                            <span class="data-k">{{ app()->getLocale() === 'ar' ? 'الاسم بالعربية' : 'Arabic Name' }}</span>
                            <span class="data-v">{{ $faculty->full_name_ar }}</span>
                        </div>
                        <div class="data-keyval-item">
                            <span class="data-k">{{ app()->getLocale() === 'ar' ? 'الاسم بالإنجليزية' : 'English Name' }}</span>
                            <span class="data-v" dir="ltr">{{ $faculty->full_name_en }}</span>
                        </div>
                        <div class="data-keyval-item">
                            <span class="data-k">{{ app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية' : 'Academic Rank' }}</span>
                            <span class="data-v v-bold">{{ app()->getLocale() === 'ar' ? ($faculty->academicRank?->name_ar ?? '—') : ($faculty->academicRank?->name_en ?? '—') }}</span>
                        </div>
                        <div class="data-keyval-item">
                            <span class="data-k">{{ app()->getLocale() === 'ar' ? 'القسم / البرنامج' : 'Department' }}</span>
                            <span class="data-v">{{ app()->getLocale() === 'ar' ? ($faculty->department?->name_ar ?? '—') : ($faculty->department?->name_en ?? '—') }}</span>
                        </div>
                        <div class="data-keyval-item">
                            <span class="data-k">{{ app()->getLocale() === 'ar' ? 'البريد المؤسسي' : 'Email' }}</span>
                            <span class="data-v v-email" dir="ltr">{{ $faculty->institutional_email ?: '—' }}</span>
                        </div>
                        @if($faculty->phone)
                            <div class="data-keyval-item">
                                <span class="data-k">{{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}</span>
                                <span class="data-v" dir="ltr">{{ $faculty->phone }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Card E: Academic Identifiers --}}
            <div class="card-prominent">
                <div class="card-prominent-head">
                    <div class="head-left-group">
                        <div class="head-icon-box icon-emerald"><i class="fab fa-orcid"></i></div>
                        <div>
                            <h3>{{ app()->getLocale() === 'ar' ? 'المعرّفات الدولية' : 'Scholarly IDs' }}</h3>
                        </div>
                        <span class="head-pill-count">{{ $faculty->academicIdentifiers->count() }}</span>
                    </div>
                    <a href="{{ route('faculty.identifiers', ['locale' => app()->getLocale()]) }}" class="head-action-btn">
                        <i class="fas fa-plus"></i>
                    </a>
                </div>
                <div class="card-prominent-body p-compact">
                    @forelse($faculty->academicIdentifiers as $id)
                        <div class="scholar-id-item type-{{ strtolower($id->identifier_type) }}">
                            <div class="scholar-id-left">
                                <div class="scholar-id-icon">
                                    @if(stripos($id->identifier_type, 'orcid') !== false)
                                        <i class="fab fa-orcid"></i>
                                    @elseif(stripos($id->identifier_type, 'scholar') !== false)
                                        <i class="fas fa-graduation-cap"></i>
                                    @elseif(stripos($id->identifier_type, 'scopus') !== false)
                                        <i class="fas fa-atom"></i>
                                    @else
                                        <i class="fas fa-id-badge"></i>
                                    @endif
                                </div>
                                <div class="scholar-id-details">
                                    <span class="scholar-id-name">{{ ucfirst(str_replace('_',' ',$id->identifier_type)) }}</span>
                                    <span class="scholar-id-val" dir="ltr">{{ Str::limit($id->identifier_value, 22) }}</span>
                                </div>
                            </div>
                            @if($id->url)
                                <a href="{{ $id->url }}" target="_blank" class="head-action-btn" title="{{ app()->getLocale() === 'ar' ? 'فتح الرابط' : 'Open' }}">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            @endif
                        </div>
                    @empty
                        <p style="color:#64748b; font-size:.85rem; margin:0;">
                            {{ app()->getLocale() === 'ar' ? 'لم تقم بربط معرفات علمية (مثل ORCID).' : 'No scholarly IDs linked yet.' }}
                            <a href="{{ route('faculty.identifiers', ['locale' => app()->getLocale()]) }}" style="color:#0284c7; font-weight:700; margin-inline-start:.4rem;">
                                {{ app()->getLocale() === 'ar' ? 'ربط معرّف' : 'Link' }} &larr;
                            </a>
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- Card F: Research Interests --}}
            <div class="card-prominent">
                <div class="card-prominent-head">
                    <div class="head-left-group">
                        <div class="head-icon-box icon-amber"><i class="fas fa-lightbulb"></i></div>
                        <div>
                            <h3>{{ app()->getLocale() === 'ar' ? 'الاهتمامات البحثية' : 'Research Interests' }}</h3>
                        </div>
                        <span class="head-pill-count">{{ $faculty->researchInterests->count() }}</span>
                    </div>
                    <a href="{{ route('faculty.interests', ['locale' => app()->getLocale()]) }}" class="head-action-btn">
                        <i class="fas fa-plus"></i>
                    </a>
                </div>
                <div class="card-prominent-body p-compact">
                    <div class="interests-cloud">
                        @forelse($faculty->researchInterests as $interest)
                            <span class="interest-tag-pill">
                                <i class="fas fa-tag"></i>
                                <span>{{ app()->getLocale() === 'ar' ? $interest->name_ar : $interest->name_en }}</span>
                            </span>
                        @empty
                            <p style="color:#64748b; font-size:.85rem; margin:0;">
                                {{ app()->getLocale() === 'ar' ? 'لم تحدد اهتمامات بحثية بعد.' : 'No interests set.' }}
                                <a href="{{ route('faculty.interests', ['locale' => app()->getLocale()]) }}" style="color:#0284c7; font-weight:700; margin-inline-start:.4rem;">
                                    {{ app()->getLocale() === 'ar' ? 'إضافة اهتمام' : 'Add' }} &larr;
                                </a>
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Card G: Quality Checklist --}}
            <div class="checklist-prominent-box">
                <div class="checklist-title">
                    <i class="fas fa-shield-alt"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'جاهزية الملف الأكاديمي' : 'Profile Readiness' }}</span>
                </div>
                <div class="checklist-items">
                    <div class="check-row done">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'المعلومات الشخصية والاتصال' : 'Personal & Contact Info' }}</span>
                    </div>
                    <div class="check-row done">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'السيرة الذاتية والمؤهلات الأكاديمية' : 'Bio & Qualifications' }}</span>
                    </div>
                    <div class="check-row {{ $faculty->publications->count() > 0 ? 'done' : 'pending' }}">
                        <i class="fas fa-{{ $faculty->publications->count() > 0 ? 'check-circle' : 'circle' }}"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الإنتاج والمنشورات العلمية' : 'Publications' }}</span>
                    </div>
                    <div class="check-row {{ $faculty->academicIdentifiers->count() > 0 ? 'done' : 'pending' }}">
                        <i class="fas fa-{{ $faculty->academicIdentifiers->count() > 0 ? 'check-circle' : 'circle' }}"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'المعرفات الدولية (ORCID / Scopus)' : 'Scholarly IDs' }}</span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection
