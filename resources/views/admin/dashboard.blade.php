@extends('layouts.admin')
@section('title', !empty($isCoordinator) ? (app()->getLocale() === 'ar' ? 'لوحة تحكم منسق البرامج' : 'Coordinator Dashboard') : (app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Admin Dashboard'))
@section('page-title', !empty($isCoordinator) ? (app()->getLocale() === 'ar' ? 'لوحة تحكم منسق البرامج الأكاديمية' : 'Academic Coordinator Dashboard') : (app()->getLocale() === 'ar' ? 'لوحة التحكم الرئيسية' : 'Admin Dashboard'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
@endpush

@section('content')
<div class="dashboard-container">

    {{-- ── 1. Top Welcome Banner ── --}}
    @if(!empty($isCoordinator))
    <div class="welcome-banner">
        <div style="display:flex; align-items:center; gap:1.15rem;">
            <div style="width:58px; height:58px; border-radius:16px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#fff; display:flex; align-items:center; justify-content:center; font-size:1.75rem; flex-shrink:0; box-shadow:0 6px 18px rgba(2,132,199,0.3);">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div>
                <div class="welcome-badge">
                    <i class="fas fa-user-tie"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'منسق البرامج الأكاديمية' : 'Academic Program Coordinator' }}</span>
                    @if(!empty($managedDepts) && $managedDepts->count() > 1)
                        <span style="background:#0284c7; color:#fff; font-size:.7rem; padding:.1rem .5rem; border-radius:999px;">{{ $managedDepts->count() }} برامج</span>
                    @endif
                </div>
                <h2 style="font-size:1.4rem; font-weight:900; color:#0f172a; margin:0 0 .25rem 0;">
                    {{ app()->getLocale() === 'ar' ? ('مرحباً، ' . auth()->user()->name) : ('Welcome, ' . auth()->user()->name) }}
                </h2>
                <p style="margin:0; font-size:.88rem; color:#475569; font-weight:600;">
                    @if(!empty($managedDepts) && $managedDepts->count() > 1)
                        {{ app()->getLocale() === 'ar'
                            ? ('أنت تتولى إدارة وتنسيق البرامج: ' . $managedDepts->pluck('name_ar')->implode(' + '))
                            : ('Managing coordinator for: ' . $managedDepts->pluck('name_en')->implode(', ')) }}
                    @else
                        @php $firstDept = !empty($managedDepts) && $managedDepts->isNotEmpty() ? $managedDepts->first() : ($department ?? null); @endphp
                        {{ app()->getLocale() === 'ar'
                            ? ('أنت تتولى إدارة وتنسيق ' . ($firstDept?->name_ar ?? 'البرنامج الأكاديمي') . ' (' . ($firstDept?->college?->name_ar ?? 'كلية الفجر') . ')')
                            : ('Managing coordinator for ' . ($firstDept?->name_en ?? 'Program') . ' (' . ($firstDept?->college?->name_en ?? 'Al Fajr College') . ')') }}
                    @endif
                </p>
            </div>
        </div>
        <div style="display:flex; align-items:center; gap:.75rem; flex-wrap:wrap;">
            <a href="{{ route('admin.faculty.index', ['locale' => app()->getLocale(), 'open_modal' => 1]) }}" class="btn" style="background:#0284c7; color:#fff; font-weight:800; border-radius:12px; padding:.7rem 1.35rem; font-size:.9rem; box-shadow:0 4px 14px rgba(2,132,199,0.3); text-decoration:none; display:inline-flex; align-items:center; gap:.5rem;">
                <i class="fas fa-user-plus"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'إضافة أستاذ جديد' : 'Add New Faculty' }}</span>
            </a>
            <a href="{{ route('admin.faculty.index', ['locale' => app()->getLocale()]) }}" class="btn" style="border-radius:12px; padding:.7rem 1.35rem; font-weight:800; font-size:.9rem; border:1.5px solid #cbd5e1; background:#fff; color:#334155; text-decoration:none; display:inline-flex; align-items:center; gap:.5rem;">
                <i class="fas fa-users" style="color:#0284c7;"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'إدارة الأساتذة' : 'Faculty List' }}</span>
            </a>
        </div>
    </div>
    @else
    {{-- Super Admin Welcome Header --}}
    <div class="welcome-banner">
        <div style="display:flex; align-items:center; gap:1.15rem;">
            <div style="width:58px; height:58px; border-radius:16px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#fff; display:flex; align-items:center; justify-content:center; font-size:1.75rem; flex-shrink:0; box-shadow:0 6px 18px rgba(2,132,199,0.3);">
                <i class="fas fa-university"></i>
            </div>
            <div>
                <div class="welcome-badge">
                    <i class="fas fa-shield-alt"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'مدير النظام الكامل' : 'System Administrator' }}</span>
                </div>
                <h2 style="font-size:1.4rem; font-weight:900; color:#0f172a; margin:0 0 .25rem 0;">
                    {{ app()->getLocale() === 'ar' ? ('مرحباً، ' . auth()->user()->name) : ('Welcome, ' . auth()->user()->name) }}
                </h2>
                <p style="margin:0; font-size:.88rem; color:#475569; font-weight:600;">
                    {{ app()->getLocale() === 'ar' ? 'لوحة القيادة والمتابعة الشاملة لأعضاء هيئة التدريس والبرامج الأكاديمية' : 'Comprehensive portal for academic faculty and programs management' }}
                </p>
            </div>
        </div>
        <div style="display:flex; align-items:center; gap:.75rem; flex-wrap:wrap;">
            <a href="{{ route('admin.faculty.index', ['locale' => app()->getLocale(), 'open_modal' => 1]) }}" class="btn" style="background:#0284c7; color:#fff; font-weight:800; border-radius:12px; padding:.7rem 1.35rem; font-size:.9rem; box-shadow:0 4px 14px rgba(2,132,199,0.3); text-decoration:none; display:inline-flex; align-items:center; gap:.5rem;">
                <i class="fas fa-user-plus"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'إضافة أستاذ جديد' : 'Add Faculty Member' }}</span>
            </a>
            <a href="{{ route('admin.coordinators.index', ['locale' => app()->getLocale()]) }}" class="btn" style="border-radius:12px; padding:.7rem 1.35rem; font-weight:800; font-size:.9rem; border:1.5px solid #cbd5e1; background:#fff; color:#334155; text-decoration:none; display:inline-flex; align-items:center; gap:.5rem;">
                <i class="fas fa-user-tie" style="color:#0284c7;"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'إدارة المنسقين' : 'Coordinators' }}</span>
            </a>
        </div>
    </div>
    @endif

    {{-- ── 2. Prominent Stat Cards ── --}}
    <div class="stat-grid">
        {{-- Stat 1: Total Faculty --}}
        <div class="elevated-stat stat-blue">
            <div class="stat-top-row">
                <div class="stat-icon-box icon-blue">
                    <i class="fas fa-users"></i>
                </div>
                <span class="stat-tag tag-blue">
                    {{ !empty($isCoordinator) ? (app()->getLocale() === 'ar' ? 'نشطون في برامجك' : 'In Your Programs') : (app()->getLocale() === 'ar' ? 'كافة الكلية' : 'Total Faculty') }}
                </span>
            </div>
            <div>
                <div class="stat-number">{{ $stats['total_faculty'] ?? 0 }}</div>
                <div class="stat-title">{{ !empty($isCoordinator) ? (app()->getLocale() === 'ar' ? 'أساتذة البرامج التابعة لك' : 'Program Faculty Members') : (app()->getLocale() === 'ar' ? 'إجمالي أعضاء هيئة التدريس' : 'Total Faculty Members') }}</div>
            </div>
        </div>

        {{-- Stat 2: Academic Programs --}}
        <div class="elevated-stat stat-amber">
            <div class="stat-top-row">
                <div class="stat-icon-box icon-amber">
                    <i class="fas fa-sitemap"></i>
                </div>
                <span class="stat-tag tag-amber">
                    <i class="fas fa-graduation-cap"></i> {{ app()->getLocale() === 'ar' ? 'الهيكل الأكاديمي' : 'Structure' }}
                </span>
            </div>
            <div>
                <div class="stat-number">{{ $stats['total_programs'] ?? 0 }}</div>
                <div class="stat-title">{{ !empty($isCoordinator) ? (app()->getLocale() === 'ar' ? 'البرامج التابعة لك' : 'Managed Programs') : (app()->getLocale() === 'ar' ? 'البرامج الأكاديمية بالكلية' : 'Academic Programs') }}</div>
            </div>
        </div>

        {{-- Stat 3: Published Profiles --}}
        <div class="elevated-stat stat-green">
            <div class="stat-top-row">
                <div class="stat-icon-box icon-green">
                    <i class="fas fa-check-circle"></i>
                </div>
                <span class="stat-tag tag-green">
                    {{ $stats['completion_rate'] ?? 0 }}% {{ app()->getLocale() === 'ar' ? 'نسبة الاعتماد' : 'Published' }}
                </span>
            </div>
            <div>
                <div class="stat-number">{{ $stats['published_profiles'] ?? 0 }}</div>
                <div class="stat-title">{{ app()->getLocale() === 'ar' ? 'ملفات معتمدة ومنشورة' : 'Published Active Profiles' }}</div>
                <div class="progress-track" title="{{ $stats['completion_rate'] ?? 0 }}% مكتمل">
                    <div class="progress-fill" style="width: {{ $stats['completion_rate'] ?? 0 }}%;"></div>
                </div>
            </div>
        </div>

        {{-- Stat 4: Publications --}}
        <div class="elevated-stat stat-purple">
            <div class="stat-top-row">
                <div class="stat-icon-box icon-purple">
                    <i class="fas fa-book-open"></i>
                </div>
                <span class="stat-tag tag-purple">
                    <i class="fas fa-award"></i> {{ app()->getLocale() === 'ar' ? 'إنتاج علمي' : 'Research' }}
                </span>
            </div>
            <div>
                <div class="stat-number">{{ $stats['total_publications'] ?? 0 }}</div>
                <div class="stat-title">{{ !empty($isCoordinator) ? (app()->getLocale() === 'ar' ? 'أبحاث أساتذة برامجك' : 'Program Publications') : (app()->getLocale() === 'ar' ? 'منشورات وأبحاث علمية' : 'Total Publications') }}</div>
            </div>
        </div>
    </div>

    {{-- ── 3. Prominent Charts & Graphics Section ── --}}
    <div class="charts-grid">
        {{-- Chart Card 1: Academic Ranks Breakdown --}}
        <div class="prominent-card">
            <div class="chart-card-header">
                <h3>
                    <i class="fas fa-chart-pie" style="color:#0284c7;"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'توزيع الرتب الأكاديمية' : 'Academic Rank Distribution' }}</span>
                </h3>
                <span style="font-size:.76rem; font-weight:800; background:#f0f9ff; color:#0284c7; padding:.25rem .65rem; border-radius:999px; border:1px solid #bae6fd;">
                    {{ array_sum($ranksCounts ?? [0]) }} {{ app()->getLocale() === 'ar' ? 'أستاذ' : 'Faculty' }}
                </span>
            </div>
            <div class="chart-card-body">
                @if(array_sum($ranksCounts ?? [0]) > 0)
                <div style="display:grid; grid-template-columns: 190px 1fr; gap:1.5rem; align-items:center;">
                    {{-- Canvas Chart --}}
                    <div style="position:relative; width:190px; height:190px; margin:0 auto;">
                        <canvas id="ranksDoughnutChart"></canvas>
                        <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); text-align:center; pointer-events:none;">
                            <div style="font-size:1.6rem; font-weight:900; color:#0f172a; line-height:1;">{{ array_sum($ranksCounts ?? [0]) }}</div>
                            <div style="font-size:.7rem; font-weight:700; color:#64748b;">{{ app()->getLocale() === 'ar' ? 'عضو' : 'Total' }}</div>
                        </div>
                    </div>

                    {{-- Custom Legend with Percentages --}}
                    <div>
                        @php
                            $rankColors = ['#0284c7', '#38bdf8', '#818cf8', '#a78bfa', '#cbd5e1'];
                            $totalR = max(array_sum($ranksCounts ?? [0]), 1);
                        @endphp
                        @foreach($ranksLabels ?? [] as $idx => $label)
                            @php
                                $cnt = $ranksCounts[$idx] ?? 0;
                                $pct = round(($cnt / $totalR) * 100);
                                $color = $rankColors[$idx % count($rankColors)];
                            @endphp
                            <div class="rank-legend-item">
                                <div style="display:flex; align-items:center;">
                                    <span class="rank-legend-dot" style="background: {{ $color }};"></span>
                                    <span style="color:#334155;">{{ $label }}</span>
                                </div>
                                <div style="display:flex; align-items:center; gap:.5rem;">
                                    <span style="font-weight:900; color:#0f172a;">{{ $cnt }}</span>
                                    <span style="font-size:.72rem; color:#64748b; background:#fff; padding:.1rem .4rem; border-radius:6px; border:1px solid #e2e8f0;">{{ $pct }}%</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @else
                <div style="text-align:center; padding:2.5rem 1rem; color:#94a3b8;">
                    <i class="fas fa-chart-pie" style="font-size:2.5rem; color:#cbd5e1; margin-bottom:.75rem; display:block;"></i>
                    <p style="font-size:.88rem; font-weight:700; margin:0;">{{ app()->getLocale() === 'ar' ? 'لا توجد بيانات رتب أكاديمية مسجلة حالياً' : 'No academic rank data available yet' }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Chart Card 2: Programs Breakdown / Profile Readiness --}}
        <div class="prominent-card">
            <div class="chart-card-header">
                <h3>
                    <i class="fas fa-chart-bar" style="color:#10b981;"></i>
                    <span>
                        @if(!empty($isCoordinator) && !empty($managedDepts) && $managedDepts->count() > 1)
                            {{ app()->getLocale() === 'ar' ? 'مقارنة البرامج التابعة لك' : 'Managed Programs Overview' }}
                        @else
                            {{ app()->getLocale() === 'ar' ? 'مؤشرات جاهزية واعتماد الملفات' : 'Profile Readiness & Verification' }}
                        @endif
                    </span>
                </h3>
                <span style="font-size:.76rem; font-weight:800; background:#ecfdf5; color:#059669; padding:.25rem .65rem; border-radius:999px; border:1px solid #a7f3d0;">
                    <i class="fas fa-check-double"></i> {{ app()->getLocale() === 'ar' ? 'محدث وموثق' : 'Verified' }}
                </span>
            </div>
            <div class="chart-card-body">
                @if(!empty($isCoordinator) && !empty($managedDepts) && $managedDepts->count() > 1)
                    {{-- Multi-Program Coordinator Bar Chart --}}
                    <div style="height:210px; width:100%;">
                        <canvas id="programsBarChart"></canvas>
                    </div>
                @else
                    {{-- Readiness & Status Distribution Graphic --}}
                    <div style="display:flex; flex-direction:column; gap:1.1rem; padding-top:.35rem;">
                        {{-- Status Progress 1: Published --}}
                        <div>
                            <div style="display:flex; align-items:center; justify-content:space-between; font-size:.85rem; font-weight:800; margin-bottom:.35rem;">
                                <div style="display:flex; align-items:center; gap:.45rem; color:#059669;">
                                    <i class="fas fa-check-circle"></i>
                                    <span>{{ app()->getLocale() === 'ar' ? 'ملفات منشورة ومعتمدة' : 'Published & Verified Profiles' }}</span>
                                </div>
                                <span style="font-weight:900; color:#0f172a;">{{ $statusBreakdown['published'] ?? 0 }} ({{ $stats['completion_rate'] ?? 0 }}%)</span>
                            </div>
                            <div class="progress-track" style="height:10px;">
                                <div class="progress-fill" style="width: {{ $stats['completion_rate'] ?? 0 }}%; background: linear-gradient(90deg, #10b981, #059669);"></div>
                            </div>
                        </div>

                        @php
                            $totalF = max($stats['total_faculty'] ?? 1, 1);
                            $draftPct = round((($statusBreakdown['draft'] ?? 0) / $totalF) * 100);
                        @endphp

                        {{-- Status Progress 3: Draft --}}
                        <div>
                            <div style="display:flex; align-items:center; justify-content:space-between; font-size:.85rem; font-weight:800; margin-bottom:.35rem;">
                                <div style="display:flex; align-items:center; gap:.45rem; color:#64748b;">
                                    <i class="fas fa-file-edit"></i>
                                    <span>{{ app()->getLocale() === 'ar' ? 'مسودات بحاجة للاستكمال' : 'Draft / Incomplete' }}</span>
                                </div>
                                <span style="font-weight:900; color:#0f172a;">{{ $statusBreakdown['draft'] ?? 0 }} ({{ $draftPct }}%)</span>
                            </div>
                            <div class="progress-track" style="height:10px;">
                                <div class="progress-fill" style="width: {{ $draftPct }}%; background: linear-gradient(90deg, #94a3b8, #64748b);"></div>
                            </div>
                        </div>

                        {{-- Micro summary banner --}}
                        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:.75rem 1rem; display:flex; align-items:center; justify-content:space-between; font-size:.82rem;">
                            <span style="color:#475569; font-weight:700;">
                                <i class="fas fa-info-circle" style="color:#0284c7;"></i>
                                {{ app()->getLocale() === 'ar' ? 'جاهزية البروفايلات تعكس حضور الكلية الرقمي والاعتماد الأكاديمي.' : 'Profile readiness directly powers institutional visibility.' }}
                            </span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ── 4. Prominent Data Tables Section ── --}}
    <div class="tables-grid">
        {{-- Card A: Recent Faculty Members --}}
        <div class="prominent-card">
            <div class="chart-card-header">
                <h3>
                    <i class="fas fa-users" style="color:#0284c7;"></i>
                    <span>{{ !empty($isCoordinator) ? (app()->getLocale() === 'ar' ? 'أساتذة برامجك' : 'Program Faculty') : (app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس المحدثون' : 'Recent Faculty') }}</span>
                </h3>
                <a href="{{ route('admin.faculty.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm" style="border-radius:8px; font-weight:800; font-size:.8rem;">
                    {{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View All' }}
                    <i class="fas {{ app()->getLocale() === 'ar' ? 'fa-arrow-left' : 'fa-arrow-right' }}"></i>
                </a>
            </div>
            <div class="desktop-table-wrap" style="overflow-x:auto;">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>{{ app()->getLocale() === 'ar' ? 'عضو التدريس' : 'Faculty' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'البرنامج' : 'Program' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الرتبة' : 'Rank' }}</th>
                            <th style="text-align:center;">{{ app()->getLocale() === 'ar' ? 'إجراء' : 'Action' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentFaculty ?? [] as $fac)
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:.75rem;">
                                    <div class="member-avatar">
                                        {{ Str::upper(Str::substr($fac->display_name ?? 'F', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:800; font-size:.88rem; color:#0f172a;">{{ $fac->display_name }}</div>
                                        <div style="font-size:.76rem; color:#64748b;" dir="ltr">{{ $fac->institutional_email ?? $fac->user?->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="font-size:.75rem; font-weight:800; background:#f0f9ff; color:#0369a1; padding:.22rem .55rem; border-radius:8px; border:1px solid #bae6fd; display:inline-block;">
                                    {{ app()->getLocale() === 'ar' ? $fac->department?->name_ar : ($fac->department?->name_en ?? $fac->department?->name_ar) }}
                                </span>
                            </td>
                            <td style="font-size:.82rem; font-weight:700; color:#334155;">
                                {{ (app()->getLocale() === 'ar' ? $fac->academicRank?->name_ar : ($fac->academicRank?->name_en ?? $fac->academicRank?->name_ar)) ?? '—' }}
                            </td>
                            <td style="text-align:center;">
                                <a href="{{ route('admin.faculty.show', ['locale' => app()->getLocale(), 'member' => $fac->id]) }}" class="btn btn-navy btn-sm" style="border-radius:8px; font-weight:800; padding:.35rem .75rem;">
                                    {{ app()->getLocale() === 'ar' ? 'الملف' : 'Profile' }}
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align:center; padding:2.5rem 1.5rem; color:#64748b;">
                                <div style="font-weight:800; font-size:.92rem; color:#0f172a;">
                                    {{ app()->getLocale() === 'ar' ? 'لم تتم إضافة أعضاء تدريس بعد' : 'No faculty members added yet' }}
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards: Recent Faculty --}}
            <div class="mobile-cards-list">
                @forelse($recentFaculty ?? [] as $fac)
                <div class="m-card">
                    <div class="m-card-header">
                        <div style="display:flex; align-items:center; gap:.7rem;">
                            <div class="member-avatar">{{ Str::upper(Str::substr($fac->display_name ?? 'F', 0, 1)) }}</div>
                            <div>
                                <div class="m-card-title">{{ $fac->display_name }}</div>
                                <div class="m-card-sub" dir="ltr">{{ $fac->institutional_email ?? $fac->user?->email }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="m-card-body">
                        <div class="m-card-row">
                            <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'البرنامج:' : 'Program:' }}</span>
                            <span class="m-card-val">{{ app()->getLocale() === 'ar' ? $fac->department?->name_ar : ($fac->department?->name_en ?? $fac->department?->name_ar) }}</span>
                        </div>
                        <div class="m-card-row">
                            <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'الرتبة:' : 'Rank:' }}</span>
                            <span class="m-card-val">{{ (app()->getLocale() === 'ar' ? $fac->academicRank?->name_ar : ($fac->academicRank?->name_en ?? $fac->academicRank?->name_ar)) ?? '—' }}</span>
                        </div>
                    </div>
                    <div class="m-card-footer">
                        <a href="{{ route('admin.faculty.show', ['locale' => app()->getLocale(), 'member' => $fac->id]) }}" class="btn btn-navy btn-sm" style="border-radius:8px; font-weight:800;">
                            {{ app()->getLocale() === 'ar' ? 'عرض الملف' : 'Profile' }}
                        </a>
                    </div>
                </div>
                @empty
                <div style="text-align:center; padding:2rem; color:#64748b;">
                    {{ app()->getLocale() === 'ar' ? 'لم تتم إضافة أعضاء تدريس بعد' : 'No faculty members added yet' }}
                </div>
                @endforelse
            </div>
        </div>

        {{-- Card B: Program Faculty / Departments Overview --}}
        @if(!empty($isCoordinator))
        <div class="prominent-card">
            <div class="chart-card-header">
                <h3>
                    <i class="fas fa-users" style="color:#0284c7;"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'أساتذة البرامج التابعة لك' : 'Program Faculty' }}</span>
                </h3>
                <div style="display:flex; align-items:center; gap:.5rem;">
                    <a href="{{ route('admin.faculty.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm" style="border-radius:8px; font-weight:800; font-size:.8rem;">
                        {{ app()->getLocale() === 'ar' ? 'إدارة الجميع' : 'Manage All' }}
                        <i class="fas {{ app()->getLocale() === 'ar' ? 'fa-arrow-left' : 'fa-arrow-right' }}"></i>
                    </a>
                </div>
            </div>
            <div class="desktop-table-wrap" style="overflow-x:auto;">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>{{ app()->getLocale() === 'ar' ? 'الأستاذ' : 'Faculty Member' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'البرنامج' : 'Program' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية' : 'Rank' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                            <th style="text-align:center;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($programFaculty ?? [] as $fac)
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:.75rem;">
                                    <div class="member-avatar">
                                        {{ Str::upper(Str::substr($fac->display_name ?? 'A', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:800; font-size:.88rem; color:#0f172a;">{{ $fac->display_name }}</div>
                                        <div style="font-size:.76rem; color:#64748b;" dir="ltr">{{ $fac->institutional_email ?? $fac->user?->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="font-size:.75rem; font-weight:800; background:#f0f9ff; color:#0369a1; padding:.22rem .55rem; border-radius:8px; border:1px solid #bae6fd; display:inline-block;">
                                    {{ app()->getLocale() === 'ar' ? $fac->department?->name_ar : ($fac->department?->name_en ?? $fac->department?->name_ar) }}
                                </span>
                            </td>
                            <td style="font-size:.82rem; font-weight:700; color:#334155;">{{ (app()->getLocale() === 'ar' ? $fac->academicRank?->name_ar : ($fac->academicRank?->name_en ?? $fac->academicRank?->name_ar)) ?? '—' }}</td>
                            <td>
                                @if($fac->profile_status === 'published')
                                    <span class="badge badge-approved"><i class="fas fa-check"></i> {{ app()->getLocale() === 'ar' ? 'منشور' : 'Published' }}</span>
                                @elseif($fac->profile_status === 'under_review')
                                    <span class="badge badge-under_review"><i class="fas fa-clock"></i> {{ app()->getLocale() === 'ar' ? 'قيد المراجعة' : 'Review' }}</span>
                                @else
                                    <span class="badge badge-draft"><i class="fas fa-pencil-alt"></i> {{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</span>
                                @endif
                            </td>
                            <td style="text-align:center;">
                                <a href="{{ route('admin.faculty.show', ['locale' => app()->getLocale(), 'member' => $fac->id]) }}" class="btn btn-outline btn-sm" style="border-radius:8px;" title="{{ app()->getLocale() === 'ar' ? 'عرض الملف' : 'View Profile' }}">
                                    <i class="fas fa-eye" style="color:#0284c7;"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:2.5rem; color:#64748b;">
                                <div style="font-weight:700; font-size:.9rem; margin-bottom:.5rem;">
                                    {{ app()->getLocale() === 'ar' ? 'لم تتم إضافة أساتذة في برامجك بعد' : 'No faculty added yet in your programs' }}
                                </div>
                                <a href="{{ route('admin.faculty.index', ['locale' => app()->getLocale(), 'open_modal' => 1]) }}" class="btn btn-gold btn-sm">
                                    <i class="fas fa-user-plus"></i>
                                    <span>{{ app()->getLocale() === 'ar' ? 'إضافة أستاذ الآن' : 'Add Faculty Now' }}</span>
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards: Program Faculty --}}
            <div class="mobile-cards-list">
                @forelse($programFaculty ?? [] as $fac)
                <div class="m-card">
                    <div class="m-card-header">
                        <div style="display:flex; align-items:center; gap:.7rem;">
                            <div class="member-avatar">{{ Str::upper(Str::substr($fac->display_name ?? 'A', 0, 1)) }}</div>
                            <div>
                                <div class="m-card-title">{{ $fac->display_name }}</div>
                                <div class="m-card-sub" dir="ltr">{{ $fac->institutional_email ?? $fac->user?->email }}</div>
                            </div>
                        </div>
                        @if($fac->profile_status === 'published')
                            <span class="badge badge-approved"><i class="fas fa-check"></i> {{ app()->getLocale() === 'ar' ? 'منشور' : 'Published' }}</span>
                        @elseif($fac->profile_status === 'under_review')
                            <span class="badge badge-under_review"><i class="fas fa-clock"></i> {{ app()->getLocale() === 'ar' ? 'قيد المراجعة' : 'Review' }}</span>
                        @else
                            <span class="badge badge-draft"><i class="fas fa-pencil-alt"></i> {{ app()->getLocale() === 'ar' ? 'مسودة' : 'Draft' }}</span>
                        @endif
                    </div>
                    <div class="m-card-body">
                        <div class="m-card-row">
                            <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'البرنامج:' : 'Program:' }}</span>
                            <span class="m-card-val">{{ app()->getLocale() === 'ar' ? $fac->department?->name_ar : ($fac->department?->name_en ?? $fac->department?->name_ar) }}</span>
                        </div>
                        <div class="m-card-row">
                            <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'الرتبة:' : 'Rank:' }}</span>
                            <span class="m-card-val">{{ (app()->getLocale() === 'ar' ? $fac->academicRank?->name_ar : ($fac->academicRank?->name_en ?? $fac->academicRank?->name_ar)) ?? '—' }}</span>
                        </div>
                    </div>
                    <div class="m-card-footer">
                        <a href="{{ route('admin.faculty.show', ['locale' => app()->getLocale(), 'member' => $fac->id]) }}" class="btn btn-outline btn-sm" style="border-radius:8px;">
                            <i class="fas fa-eye" style="color:#0284c7;"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'عرض الملف' : 'View Profile' }}</span>
                        </a>
                    </div>
                </div>
                @empty
                <div style="text-align:center; padding:2rem; color:#64748b;">
                    <div style="font-weight:700; font-size:.9rem; margin-bottom:.5rem;">
                        {{ app()->getLocale() === 'ar' ? 'لم تتم إضافة أساتذة في برامجك بعد' : 'No faculty added yet in your programs' }}
                    </div>
                    <a href="{{ route('admin.faculty.index', ['locale' => app()->getLocale(), 'open_modal' => 1]) }}" class="btn btn-gold btn-sm">
                        <i class="fas fa-user-plus"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'إضافة أستاذ الآن' : 'Add Faculty Now' }}</span>
                    </a>
                </div>
                @endforelse
            </div>
        </div>
        @else
        {{-- Super Admin: Programs Overview --}}
        <div class="prominent-card">
            <div class="chart-card-header">
                <h3>
                    <i class="fas fa-sitemap" style="color:#0284c7;"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'البرامج الأكاديمية بالكلية' : 'Academic Programs' }}</span>
                </h3>
                <a href="{{ route('admin.structure.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm" style="border-radius:8px; font-weight:800; font-size:.8rem;">
                    {{ app()->getLocale() === 'ar' ? 'الهيكل الأكاديمي' : 'Structure' }}
                    <i class="fas {{ app()->getLocale() === 'ar' ? 'fa-arrow-left' : 'fa-arrow-right' }}"></i>
                </a>
            </div>
            <div class="chart-card-body" style="padding:1rem 1.6rem;">
                @forelse($departmentStats ?? [] as $dept)
                <div style="display:flex; align-items:center; justify-content:space-between; padding:.75rem 0; border-bottom:1px solid #f1f5f9;">
                    <div style="display:flex; align-items:center; gap:.75rem;">
                        <div style="width:34px; height:34px; border-radius:8px; background:#f0f9ff; color:#0284c7; display:flex; align-items:center; justify-content:center; font-size:.9rem; font-weight:800;">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div>
                            <div style="font-weight:800; font-size:.88rem; color:#0f172a;">{{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }}</div>
                            <div style="font-size:.76rem; color:#64748b;">{{ app()->getLocale() === 'ar' ? ($dept->college?->name_ar ?? 'كلية الفجر') : ($dept->college?->name_en ?? 'Al Fajr College') }}</div>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:.5rem;">
                        <span class="badge badge-submitted" style="font-weight:800; padding:.3rem .75rem;">
                            {{ $dept->faculty_members_count }} {{ app()->getLocale() === 'ar' ? 'عضو هيئة تدريس' : 'faculty' }}
                        </span>
                    </div>
                </div>
                @empty
                <div style="color:#94a3b8; text-align:center; padding:2rem; font-size:.88rem;">
                    {{ app()->getLocale() === 'ar' ? 'لم تُضف برامج بعد' : 'No programs added yet' }}
                </div>
                @endforelse
            </div>
        </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Doughnut Chart: Academic Ranks Breakdown
    const ranksCtx = document.getElementById('ranksDoughnutChart');
    if (ranksCtx) {
        const ranksLabels = @json($ranksLabels ?? []);
        const ranksCounts = @json($ranksCounts ?? []);

        new Chart(ranksCtx, {
            type: 'doughnut',
            data: {
                labels: ranksLabels,
                datasets: [{
                    data: ranksCounts,
                    backgroundColor: [
                        '#0284c7', // Primary Blue (Professor)
                        '#38bdf8', // Sky Blue (Associate)
                        '#818cf8', // Indigo (Assistant)
                        '#a78bfa', // Purple (Lecturer)
                        '#cbd5e1'  // Slate (TA)
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        display: false // Using custom accessible HTML legend beside chart
                    },
                    tooltip: {
                        rtl: {{ app()->getLocale() === 'ar' ? 'true' : 'false' }},
                        titleFont: { family: 'Tajawal, sans-serif', weight: 'bold' },
                        bodyFont: { family: 'Tajawal, sans-serif' },
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const val = context.raw || 0;
                                const pct = total > 0 ? Math.round((val / total) * 100) : 0;
                                return ' ' + context.label + ': ' + val + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // 2. Bar Chart: Multi-Program Coordinator Comparison
    const programsCtx = document.getElementById('programsBarChart');
    if (programsCtx) {
        const progLabels = @json($programsLabels ?? []);
        const progFaculty = @json($programsFacultyCounts ?? []);
        const progPubs = @json($programsPubCounts ?? []);

        new Chart(programsCtx, {
            type: 'bar',
            data: {
                labels: progLabels,
                datasets: [
                    {
                        label: '{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس' : 'Faculty Members' }}',
                        data: progFaculty,
                        backgroundColor: '#0284c7',
                        borderRadius: 8,
                        barPercentage: 0.5,
                        categoryPercentage: 0.6
                    },
                    {
                        label: '{{ app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Publications' }}',
                        data: progPubs,
                        backgroundColor: '#10b981',
                        borderRadius: 8,
                        barPercentage: 0.5,
                        categoryPercentage: 0.6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: { family: 'Tajawal, sans-serif' }
                        },
                        grid: {
                            color: '#f1f5f9'
                        }
                    },
                    x: {
                        ticks: {
                            font: { family: 'Tajawal, sans-serif', weight: 'bold' }
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                        rtl: {{ app()->getLocale() === 'ar' ? 'true' : 'false' }},
                        labels: {
                            font: { family: 'Tajawal, sans-serif', weight: 'bold' },
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        rtl: {{ app()->getLocale() === 'ar' ? 'true' : 'false' }},
                        titleFont: { family: 'Tajawal, sans-serif', weight: 'bold' },
                        bodyFont: { family: 'Tajawal, sans-serif' }
                    }
                }
            }
        });
    }
});
</script>
@endpush
