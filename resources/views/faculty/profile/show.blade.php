@extends('layouts.faculty')
@section('title', app()->getLocale() === 'ar' ? 'الملف الأكاديمي — بوابة أعضاء هيئة التدريس' : 'Academic Profile Overview — Faculty Portal')

@push('styles')
<style>
    /* ── Full Width & Minimal Side Gutters ── */
    .profile-overview-wrapper {
        width: 100%;
        max-width: 100%;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    /* ── 1. University Smart Blue Theme Profile Header ── */
    .profile-header-theme-card {
        background: linear-gradient(135deg, #02598b 0%, #0284c7 50%, #0369a1 100%);
        border: 1.5px solid rgba(255, 255, 255, 0.25);
        border-radius: 20px;
        padding: 1.5rem 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        box-shadow: 0 14px 35px -5px rgba(2, 132, 199, 0.3), 0 4px 12px rgba(3, 105, 161, 0.2);
        flex-wrap: wrap;
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }
    .profile-header-theme-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 10% 20%, rgba(255, 255, 255, 0.18) 0%, transparent 45%),
                    radial-gradient(circle at 90% 80%, rgba(56, 189, 248, 0.25) 0%, transparent 55%);
        pointer-events: none;
    }
    .profile-header-main {
        display: flex;
        align-items: center;
        gap: 1.35rem;
        flex: 1;
        min-width: 280px;
        position: relative;
        z-index: 2;
    }
    .profile-header-avatar {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        border: 3px solid #ffffff;
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
        font-size: 2rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
    }
    .profile-header-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .profile-header-meta {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }
    .profile-header-name {
        font-size: 1.6rem;
        font-weight: 800;
        color: #ffffff;
        margin: 0;
        line-height: 1.25;
        text-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        font-family: 'Cairo', sans-serif;
    }
    .profile-header-sub {
        font-size: 0.92rem;
        font-weight: 600;
        color: #f0f9ff;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex-wrap: wrap;
    }
    /* Logo Sunrise Orange Rank Pill */
    .profile-header-sub .rank-pill {
        background: linear-gradient(135deg, #ea580c 0%, #d97706 100%);
        color: #ffffff;
        font-weight: 800;
        padding: 0.25rem 0.85rem;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 2px 8px rgba(234, 88, 12, 0.35);
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
    }
    .profile-header-sub .dept-sep {
        color: rgba(255, 255, 255, 0.6);
    }

    /* Actions & Completion on Header */
    .profile-header-actions {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        flex-wrap: wrap;
        position: relative;
        z-index: 2;
    }
    .header-completion-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        background: rgba(16, 185, 129, 0.2);
        border: 1px solid rgba(110, 231, 183, 0.45);
        color: #a7f3d0;
        font-size: 0.86rem;
        font-weight: 800;
        backdrop-filter: blur(6px);
    }
    .header-completion-pill i {
        color: #34d399;
    }
    .btn-theme-edit {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.55rem 1.25rem;
        border-radius: 12px;
        background: #ffffff;
        color: #0369a1;
        font-size: 0.88rem;
        font-weight: 800;
        text-decoration: none;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
        transition: all 0.2s ease;
    }
    .btn-theme-edit:hover {
        background: #f0f9ff;
        color: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
    }
    .btn-theme-preview {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.55rem 1.25rem;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        border: 1.5px solid rgba(255, 255, 255, 0.25);
        font-size: 0.88rem;
        font-weight: 700;
        text-decoration: none;
        backdrop-filter: blur(6px);
        transition: all 0.2s ease;
    }
    .btn-theme-preview:hover {
        color: #ffffff;
        border-color: #ffffff;
        background: rgba(255, 255, 255, 0.22);
        transform: translateY(-1px);
    }

    /* ── 2. Prominent Content Cards with Professional Borders ── */
    .profile-grid-prominent {
        display: grid;
        grid-template-columns: 1.35fr 1fr;
        gap: 1.5rem;
        align-items: start;
        width: 100%;
    }

    .card-prominent {
        background: #ffffff;
        border: 1.5px solid #cbd5e1; /* Professional, distinct borders */
        border-radius: 20px;
        box-shadow: 0 4px 18px -2px rgba(11, 31, 58, 0.06), 0 1px 3px rgba(11, 31, 58, 0.04);
        margin-bottom: 1.5rem;
        overflow: hidden;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }
    .card-prominent:last-child {
        margin-bottom: 0;
    }
    .card-prominent:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px -4px rgba(11, 31, 58, 0.1), 0 2px 6px rgba(11, 31, 58, 0.05);
        border-color: #0284c7; /* Highlight border with brand blue on hover */
    }

    .card-prominent-head {
        padding: 1.15rem 1.6rem;
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
        border-bottom: 1.5px solid #e2e8f0; /* Crisp header border */
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .head-left-group {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .head-icon-box {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.05);
    }
    .icon-blue { background: #e0f2fe; color: #0284c7; }
    .icon-indigo { background: #e0e7ff; color: #4f46e5; }
    .icon-amber { background: #fef3c7; color: #d97706; }
    .icon-teal { background: #ccfbf1; color: #0f766e; }
    .icon-emerald { background: #ecfdf5; color: #059669; }

    .head-left-group h2, .head-left-group h3 {
        font-size: 1.12rem;
        font-weight: 800;
        color: #071527;
        margin: 0;
        line-height: 1.25;
    }
    .head-pill-count {
        font-size: 0.78rem;
        font-weight: 800;
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 0.2rem 0.65rem;
        border-radius: 9999px;
        margin-inline-start: 0.4rem;
    }

    .head-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.42rem 0.95rem;
        border-radius: 9999px;
        font-size: 0.82rem;
        font-weight: 700;
        color: #0284c7;
        background: #f0f9ff;
        border: 1.5px solid #bae6fd;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .head-action-btn:hover {
        color: #ffffff;
        border-color: #0284c7;
        background: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);
    }

    .card-prominent-body {
        padding: 1.45rem 1.6rem;
    }
    .card-prominent-body.p-compact {
        padding: 1rem 1.35rem;
    }

    /* Specialization Tags Row */
    .specialization-highlight-row {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-bottom: 1.1rem;
        padding-bottom: 1rem;
        border-bottom: 1.5px solid #f1f5f9;
    }
    .spec-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.45rem 1rem;
        border-radius: 11px;
        font-size: 0.88rem;
        font-weight: 800;
    }
    .spec-tag-main {
        background: #f0f9ff;
        color: #0284c7;
        border: 1.5px solid #bae6fd;
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.08);
    }
    .spec-tag-sub {
        background: #fffbeb;
        color: #b45309;
        border: 1.5px solid #fde68a;
        box-shadow: 0 2px 6px rgba(217, 119, 6, 0.08);
    }

    /* Bio typography */
    .bio-content-text {
        font-size: 0.95rem;
        line-height: 1.85;
        color: #334155;
        margin: 0;
    }

    /* Qualifications Rows */
    .qual-row {
        display: flex;
        align-items: flex-start;
        gap: 1.15rem;
        padding: 1.05rem 1.25rem;
        border-radius: 14px;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        margin-bottom: 0.85rem;
        transition: all 0.25s ease;
    }
    .qual-row:last-child { margin-bottom: 0; }
    .qual-row:hover {
        background: #ffffff;
        box-shadow: 0 4px 16px rgba(11, 31, 58, 0.06);
        border-color: #0284c7;
    }
    .qual-year {
        padding: 0.4rem 0.85rem;
        border-radius: 10px;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #ffffff;
        font-size: 0.86rem;
        font-weight: 800;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.25);
    }
    .qual-info {
        flex: 1;
        min-width: 0;
    }
    .qual-degree-name {
        font-size: 0.98rem;
        font-weight: 800;
        color: #071527;
        display: flex;
        align-items: center;
        gap: 0.55rem;
        margin-bottom: 0.3rem;
        flex-wrap: wrap;
    }
    .qual-badge-verified {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.18rem 0.55rem;
        border-radius: 6px;
        background: #ecfdf5;
        color: #059669;
        font-size: 0.74rem;
        font-weight: 800;
        border: 1px solid #a7f3d0;
    }
    .qual-field {
        font-size: 0.9rem;
        font-weight: 700;
        color: #0284c7;
        margin-bottom: 0.3rem;
    }
    .qual-school {
        font-size: 0.84rem;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 0.45rem;
        font-weight: 500;
        flex-wrap: wrap;
    }

    /* Publications Rows */
    .pub-row {
        display: flex;
        align-items: flex-start;
        gap: 1.15rem;
        padding: 1.05rem 1.25rem;
        border-radius: 14px;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        margin-bottom: 0.85rem;
        transition: all 0.25s ease;
    }
    .pub-row:last-child { margin-bottom: 0; }
    .pub-row:hover {
        background: #ffffff;
        box-shadow: 0 4px 16px rgba(11, 31, 58, 0.06);
        border-color: #0284c7;
    }
    .pub-year {
        padding: 0.4rem 0.85rem;
        border-radius: 10px;
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
        color: #ffffff;
        font-size: 0.86rem;
        font-weight: 800;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(217, 119, 6, 0.25);
    }
    .pub-info {
        flex: 1;
        min-width: 0;
    }
    .pub-paper-title {
        font-size: 0.96rem;
        font-weight: 800;
        color: #071527;
        margin: 0 0 0.4rem 0;
        line-height: 1.45;
    }
    .pub-meta-line {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        font-size: 0.82rem;
        color: #64748b;
    }
    .pub-venue-name {
        color: #0284c7;
        font-weight: 700;
    }

    /* Personal Data Rows */
    .data-keyval-list {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
    }
    .data-keyval-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.8rem 1rem;
        border-radius: 10px;
        font-size: 0.88rem;
        gap: 0.85rem;
        background: #fafcff;
        border: 1px solid #edf2f7;
        transition: all 0.2s ease;
    }
    .data-keyval-item:hover {
        background: #f0f7ff;
        border-color: #bae6fd;
    }
    .data-k {
        font-weight: 800;
        color: #475569;
        flex-shrink: 0;
    }
    .data-v {
        font-weight: 700;
        color: #0f172a;
        text-align: {{ app()->getLocale() === 'ar' ? 'left' : 'right' }};
        word-break: break-word;
    }
    .data-v.v-bold {
        color: #071527;
        font-weight: 900;
    }
    .data-v.v-email {
        color: #0284c7;
        font-family: 'Fira Code', monospace;
        font-size: 0.86rem;
        font-weight: 700;
    }

    /* Scholarly Identifiers Cards */
    .scholar-id-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        background: #f8fafc;
        border: 1.5px solid #edf2f7;
        margin-bottom: 0.65rem;
        transition: all 0.25s ease;
    }
    .scholar-id-item:last-child { margin-bottom: 0; }
    .scholar-id-item:hover {
        background: #ffffff;
        box-shadow: 0 4px 14px rgba(0,0,0,0.06);
        border-color: #cbd5e1;
    }
    .scholar-id-left {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }
    .scholar-id-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
    }
    .type-orcid .scholar-id-icon { background: #ecfdf5; color: #10b981; }
    .type-google_scholar .scholar-id-icon { background: #e0f2fe; color: #0284c7; }
    .type-scopus .scholar-id-icon { background: #fff7ed; color: #ea580c; }
    .scholar-id-details {
        display: flex;
        flex-direction: column;
        line-height: 1.35;
    }
    .scholar-id-name {
        font-size: 0.85rem;
        font-weight: 800;
        color: #0f172a;
    }
    .scholar-id-val {
        font-size: 0.78rem;
        color: #64748b;
        font-family: 'Fira Code', monospace;
        font-weight: 600;
    }

    /* Tags Cloud */
    .interests-cloud {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
    }
    .interest-tag-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.42rem 0.85rem;
        border-radius: 10px;
        background: #f1f5f9;
        border: 1.5px solid #e2e8f0;
        font-size: 0.86rem;
        font-weight: 800;
        color: #0b1f3a;
        transition: all 0.2s ease;
    }
    .interest-tag-pill:hover {
        background: #e2e8f0;
        transform: translateY(-1px);
    }
    .interest-tag-pill i {
        color: #0284c7;
        font-size: 0.78rem;
    }

    /* Profile Checklist Box */
    .checklist-prominent-box {
        background: #f0fdf4;
        border: 1.5px solid #bbf7d0;
        border-radius: 16px;
        padding: 1.2rem 1.35rem;
    }
    .checklist-title {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        font-size: 0.95rem;
        font-weight: 900;
        color: #166534;
        margin-bottom: 0.85rem;
    }
    .checklist-items {
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }
    .check-row {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        font-size: 0.84rem;
        font-weight: 700;
    }
    .check-row.done { color: #15803d; }
    .check-row.pending { color: #94a3b8; }

    /* ── Mobile & Tablet Responsiveness ── */
    @media (max-width: 1024px) {
        .profile-grid-prominent {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }
    }
    @media (max-width: 768px) {
        .profile-header-theme-card {
            flex-direction: column;
            align-items: stretch;
            padding: 1.25rem 1rem;
            gap: 1.15rem;
        }
        .profile-header-main {
            flex-direction: column;
            text-align: center;
            align-items: center;
            gap: 0.85rem;
        }
        .profile-header-sub {
            justify-content: center;
        }
        .profile-header-actions {
            flex-direction: column;
            width: 100%;
            gap: 0.65rem;
        }
        .btn-theme-edit, .btn-theme-preview, .header-completion-pill {
            width: 100%;
            justify-content: center;
            padding: 0.65rem 1rem;
        }
        .card-prominent-head {
            padding: 1rem 1.15rem;
            flex-wrap: wrap;
            gap: 0.65rem;
        }
        .card-prominent-body {
            padding: 1.15rem 1.15rem;
        }
        .card-prominent-body.p-compact {
            padding: 0.9rem 1rem;
        }
        .qual-row, .pub-row {
            flex-direction: column;
            gap: 0.65rem;
            padding: 1rem;
        }
        .qual-year, .pub-year {
            align-self: flex-start;
        }
    }
    @media (max-width: 480px) {
        .data-keyval-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
            padding: 0.65rem 0.45rem;
        }
        .data-v {
            text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        }
    }
</style>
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
