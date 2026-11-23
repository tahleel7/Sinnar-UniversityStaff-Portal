@extends('layouts.admin')
@section('title', !empty($isCoordinator) ? (app()->getLocale() === 'ar' ? 'لوحة تحكم منسق البرامج' : 'Coordinator Dashboard') : (app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Admin Dashboard'))
@section('page-title', !empty($isCoordinator) ? (app()->getLocale() === 'ar' ? 'لوحة تحكم منسق البرامج الأكاديمية' : 'Academic Coordinator Dashboard') : (app()->getLocale() === 'ar' ? 'لوحة التحكم الرئيسية' : 'Admin Dashboard'))

@push('styles')
<style>
    /* Prominent Dashboard Design Elements */
    .dashboard-container {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .prominent-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.05), 0 6px 10px -4px rgba(15, 23, 42, 0.03);
        transition: transform .2s ease, box-shadow .2s ease;
        overflow: hidden;
    }

    .prominent-card:hover {
        box-shadow: 0 14px 28px -5px rgba(15, 23, 42, 0.08), 0 8px 12px -4px rgba(15, 23, 42, 0.04);
    }

    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
        border: 1.5px solid #bae6fd;
        border-radius: 20px;
        padding: 1.6rem 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1.25rem;
        box-shadow: 0 10px 25px -5px rgba(2, 132, 199, 0.08);
    }

    .welcome-badge {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        background: #e0f2fe;
        color: #0284c7;
        font-size: .8rem;
        font-weight: 800;
        padding: .25rem .75rem;
        border-radius: 999px;
        margin-bottom: .4rem;
        border: 1px solid #bae6fd;
    }

    /* Elevated Stat Cards */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 1.25rem;
    }

    .elevated-stat {
        background: #ffffff;
        border-radius: 18px;
        padding: 1.35rem 1.4rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.05), 0 4px 6px -2px rgba(15, 23, 42, 0.02);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        transition: all .2s ease;
    }

    .elevated-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 28px -4px rgba(2, 132, 199, 0.12);
        border-color: #bae6fd;
    }

    .elevated-stat::before {
        content: '';
        position: absolute;
        top: 0;
        {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 0;
        width: 100%;
        height: 4px;
    }

    .stat-blue::before { background: linear-gradient(90deg, #0284c7, #38bdf8); }
    .stat-amber::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
    .stat-green::before { background: linear-gradient(90deg, #10b981, #34d399); }
    .stat-purple::before { background: linear-gradient(90deg, #8b5cf6, #a78bfa); }

    .stat-top-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
    }

    .stat-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    .icon-blue { background: #e0f2fe; color: #0284c7; }
    .icon-amber { background: #fef3c7; color: #d97706; }
    .icon-green { background: #d1fae5; color: #059669; }
    .icon-purple { background: #ede9fe; color: #7c3aed; }

    .stat-tag {
        font-size: .72rem;
        font-weight: 800;
        padding: .2rem .55rem;
        border-radius: 999px;
    }

    .tag-blue { background: #f0f9ff; color: #0369a1; border: 1px solid #bae6fd; }
    .tag-amber { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
    .tag-green { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .tag-purple { background: #faf5ff; color: #6d28d9; border: 1px solid #ddd6fe; }

    .stat-number {
        font-size: 2.2rem;
        font-weight: 900;
        color: #0f172a;
        line-height: 1;
        margin-bottom: .35rem;
        letter-spacing: -0.02em;
    }

    .stat-title {
        font-size: .84rem;
        font-weight: 700;
        color: #64748b;
    }

    /* Charts Section */
    .charts-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    @media (max-width: 992px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
    }

    .chart-card-header {
        padding: 1.25rem 1.6rem;
        border-bottom: 1.5px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
    }

    .chart-card-header h3 {
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: .55rem;
    }

    .chart-card-body {
        padding: 1.5rem 1.6rem;
        background: #ffffff;
    }

    /* Rank legend items */
    .rank-legend-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: .55rem .75rem;
        border-radius: 10px;
        background: #f8fafc;
        margin-bottom: .45rem;
        border: 1px solid #f1f5f9;
        font-size: .82rem;
        font-weight: 700;
    }

    .rank-legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: .45rem;
    }

    /* Progress bar */
    .progress-track {
        height: 8px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
        margin-top: .4rem;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #10b981, #059669);
        border-radius: 999px;
        transition: width .6s ease;
    }

    /* Tables layout */
    .tables-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    @media (max-width: 992px) {
        .tables-grid {
            grid-template-columns: 1fr;
        }
    }

    .table-modern {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table-modern thead th {
        background: #f8fafc;
        padding: .85rem 1.25rem;
        font-size: .78rem;
        font-weight: 800;
        color: #64748b;
        border-bottom: 1.5px solid #e2e8f0;
        text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
    }

    .table-modern tbody td {
        padding: .95rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        font-size: .86rem;
        color: #334155;
        vertical-align: middle;
    }

    .table-modern tbody tr:last-child td {
        border-bottom: none;
    }

    .table-modern tbody tr:hover td {
        background: #f8fafc;
    }

    .member-avatar {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: .88rem;
        flex-shrink: 0;
    }
</style>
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
            <a href="{{ route('admin.reviews.index', ['locale' => app()->getLocale()]) }}" class="btn" style="border-radius:12px; padding:.7rem 1.35rem; font-weight:800; font-size:.9rem; border:1.5px solid #cbd5e1; background:#fff; color:#334155; text-decoration:none; display:inline-flex; align-items:center; gap:.5rem;">
                <i class="fas fa-clipboard-check" style="color:#0284c7;"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'مراجعة الطلبات' : 'Review Queue' }}</span>
                @if(($stats['pending_reviews'] ?? 0) > 0)
                    <span style="background:#ef4444; color:#fff; font-size:.72rem; padding:.1rem .45rem; border-radius:999px;">{{ $stats['pending_reviews'] }}</span>
                @endif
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

        {{-- Stat 2: Pending Reviews --}}
        <div class="elevated-stat stat-amber">
            <div class="stat-top-row">
                <div class="stat-icon-box icon-amber">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                @if(($stats['pending_reviews'] ?? 0) > 0)
                    <span class="stat-tag tag-amber" style="animation: pulse 2s infinite;">
                        <i class="fas fa-exclamation-circle"></i> {{ app()->getLocale() === 'ar' ? 'تتطلب تدقيق' : 'Needs Action' }}
                    </span>
                @else
                    <span class="stat-tag tag-green">
                        <i class="fas fa-check"></i> {{ app()->getLocale() === 'ar' ? 'محدثة بالكامل' : 'All Clear' }}
                    </span>
                @endif
            </div>
            <div>
                <div class="stat-number">{{ $stats['pending_reviews'] ?? 0 }}</div>
                <div class="stat-title">{{ app()->getLocale() === 'ar' ? 'طلبات بانتظار المراجعة والاعتماد' : 'Pending Profile Reviews' }}</div>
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

                        {{-- Status Progress 2: Under Review --}}
                        @php
                            $totalF = max($stats['total_faculty'] ?? 1, 1);
                            $reviewPct = round((($statusBreakdown['under_review'] ?? 0) / $totalF) * 100);
                            $draftPct = round((($statusBreakdown['draft'] ?? 0) / $totalF) * 100);
                        @endphp
                        <div>
                            <div style="display:flex; align-items:center; justify-content:space-between; font-size:.85rem; font-weight:800; margin-bottom:.35rem;">
                                <div style="display:flex; align-items:center; gap:.45rem; color:#d97706;">
                                    <i class="fas fa-clock"></i>
                                    <span>{{ app()->getLocale() === 'ar' ? 'ملفات قيد المراجعة والتدقيق' : 'Under Review' }}</span>
                                </div>
                                <span style="font-weight:900; color:#0f172a;">{{ $statusBreakdown['under_review'] ?? 0 }} ({{ $reviewPct }}%)</span>
                            </div>
                            <div class="progress-track" style="height:10px;">
                                <div class="progress-fill" style="width: {{ $reviewPct }}%; background: linear-gradient(90deg, #f59e0b, #d97706);"></div>
                            </div>
                        </div>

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
        {{-- Card A: Recent Review Requests --}}
        <div class="prominent-card">
            <div class="chart-card-header">
                <h3>
                    <i class="fas fa-clipboard-check" style="color:#0284c7;"></i>
                    <span>{{ !empty($isCoordinator) ? (app()->getLocale() === 'ar' ? 'طلبات تحديث أساتذة برامجك' : 'Program Review Requests') : (app()->getLocale() === 'ar' ? 'الطلبات الحديثة' : 'Recent Requests') }}</span>
                </h3>
                <a href="{{ route('admin.reviews.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm" style="border-radius:8px; font-weight:800; font-size:.8rem;">
                    {{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View All' }}
                    <i class="fas {{ app()->getLocale() === 'ar' ? 'fa-arrow-left' : 'fa-arrow-right' }}"></i>
                </a>
            </div>
            <div style="overflow-x:auto;">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>{{ app()->getLocale() === 'ar' ? 'عضو التدريس' : 'Faculty' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                            <th>{{ app()->getLocale() === 'ar' ? 'بتاريخ' : 'Date' }}</th>
                            <th style="text-align:center;">{{ app()->getLocale() === 'ar' ? 'إجراء' : 'Action' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentRequests ?? [] as $req)
                        <tr>
                            <td>
                                <div style="display:flex; align-items:center; gap:.75rem;">
                                    <div class="member-avatar">
                                        {{ Str::upper(Str::substr($req->facultyMember?->display_name ?? 'F', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:800; font-size:.88rem; color:#0f172a;">{{ $req->facultyMember?->display_name }}</div>
                                        <div style="font-size:.76rem; color:#64748b;">{{ $req->facultyMember?->department?->name_ar }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($req->status === 'submitted')
                                    <span class="badge badge-submitted"><i class="fas fa-paper-plane"></i> {{ app()->getLocale() === 'ar' ? 'جديد' : 'Submitted' }}</span>
                                @elseif($req->status === 'under_review')
                                    <span class="badge badge-under_review"><i class="fas fa-clock"></i> {{ app()->getLocale() === 'ar' ? 'قيد المراجعة' : 'In Review' }}</span>
                                @else
                                    <span class="badge badge-draft">{{ ucfirst(str_replace('_',' ',$req->status)) }}</span>
                                @endif
                            </td>
                            <td style="font-size:.78rem; color:#64748b; font-weight:600;">
                                {{ $req->submitted_at?->diffForHumans() }}
                            </td>
                            <td style="text-align:center;">
                                <a href="{{ route('admin.reviews.show', ['locale' => app()->getLocale(), 'request' => $req->id]) }}" class="btn btn-navy btn-sm" style="border-radius:8px; font-weight:800; padding:.35rem .75rem;">
                                    {{ app()->getLocale() === 'ar' ? 'مراجعة' : 'Review' }}
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align:center; padding:2.5rem 1.5rem; color:#64748b;">
                                <div style="width:52px; height:52px; border-radius:50%; background:#ecfdf5; color:#10b981; display:flex; align-items:center; justify-content:center; font-size:1.5rem; margin:0 auto .75rem auto;">
                                    <i class="fas fa-check-double"></i>
                                </div>
                                <div style="font-weight:800; font-size:.92rem; color:#0f172a; margin-bottom:.25rem;">
                                    {{ app()->getLocale() === 'ar' ? 'جميع الملفات محدثة ومعتمدة' : 'All Profiles Are Up to Date' }}
                                </div>
                                <div style="font-size:.8rem; color:#64748b;">
                                    {{ app()->getLocale() === 'ar' ? 'لا توجد طلبات تعديل معلقة تتطلب التدقيق حالياً' : 'No pending review requests require action at this time.' }}
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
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
            <div style="overflow-x:auto;">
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
                                        {{ Str::upper(Str::substr($fac->full_name_ar ?? 'A', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight:800; font-size:.88rem; color:#0f172a;">{{ $fac->full_name_ar }}</div>
                                        <div style="font-size:.76rem; color:#64748b;" dir="ltr">{{ $fac->institutional_email ?? $fac->user?->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span style="font-size:.75rem; font-weight:800; background:#f0f9ff; color:#0369a1; padding:.22rem .55rem; border-radius:8px; border:1px solid #bae6fd; display:inline-block;">
                                    {{ $fac->department?->name_ar }}
                                </span>
                            </td>
                            <td style="font-size:.82rem; font-weight:700; color:#334155;">{{ $fac->academicRank?->name_ar ?? '—' }}</td>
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
                            <div style="font-size:.76rem; color:#64748b;">{{ $dept->college?->name_ar ?? 'كلية الفجر' }}</div>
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
