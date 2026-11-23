<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', app()->getLocale() === 'ar' ? 'لوحة الإدارة' : 'Admin Panel') — {{ config('app.name') }}</title>
    {{-- Google Fonts: Exact match with fath-school.online (Cairo, Tajawal, Plus Jakarta Sans, Fira Code) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800;900&family=Fira+Code:wght@500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        [dir="rtl"], [dir="rtl"] body {
            font-family: 'Tajawal', sans-serif;
        }
        [dir="rtl"] h1, [dir="rtl"] h2, [dir="rtl"] h3, [dir="rtl"] h4, [dir="rtl"] h5, [dir="rtl"] h6, [dir="rtl"] .font-heading {
            font-family: 'Cairo', sans-serif;
        }
        [dir="ltr"], [dir="ltr"] body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        [dir="ltr"] h1, [dir="ltr"] h2, [dir="ltr"] h3, [dir="ltr"] h4, [dir="ltr"] h5, [dir="ltr"] h6, [dir="ltr"] .font-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-numeric {
            font-family: 'Fira Code', monospace;
        }

        :root {
            --white: #ffffff;
            --navy: #1a3a5c;
            --navy-light: #2d5986;
            --gold: #0284c7; /* Updated to Smart Blue */
            --gold-light: #38bdf8;
            --smart-blue: #0284c7;
            --smart-blue-light: #38bdf8;
            --primary-navy: #1a3a5c;
            --primary-gold: #0284c7;
            --sidebar-width: 285px;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-900: #0f172a;
            --success: #059669;
            --warning: #d97706;
            --danger: #dc2626;
            --info: #0284c7;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: {{ app()->getLocale() === 'ar' ? "'Tajawal'" : "'Inter'" }}, sans-serif; background:var(--gray-100); color:var(--gray-700); min-height:100vh; display:flex; }

        /* Sidebar */
        .admin-sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: #ffffff;
            border-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}: 1.5px solid #e2e8f0;
            box-shadow: 0 4px 24px rgba(15, 23, 42, 0.04);
            position: fixed;
            top:0; {{ app()->getLocale() === 'ar' ? 'right:0' : 'left:0' }};
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 1.35rem 1.25rem;
            background: #ffffff;
            border-bottom: 1.5px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: .85rem;
        }
        .sidebar-brand .brand-text { color: #0f172a; }
        .sidebar-brand .brand-name { font-weight: 800; font-size: .92rem; line-height: 1.3; color: #0b1f3a; }
        .sidebar-brand .brand-sub { font-size: .75rem; color: #0284c7; font-weight: 700; margin-top: 2px; }
        .sidebar-nav { flex: 1; padding: 0.85rem 0; }
        .nav-section-label {
            font-size: .68rem; font-weight: 800; text-transform: uppercase; letter-spacing: .08em;
            color: #94a3b8; padding: .9rem 1.35rem .35rem;
        }
        .nav-link {
            display: flex; align-items: center; gap: .8rem;
            padding: .7rem 1.35rem;
            color: #475569;
            text-decoration: none;
            font-size: .9rem;
            font-weight: 700;
            transition: all .15s;
            border-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 3px solid transparent;
        }
        .nav-link:hover { background: #f8fafc; color: #0284c7; }
        .nav-link.active {
            background: #e0f2fe !important;
            color: #0284c7 !important;
            font-weight: 900 !important;
            border-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 4px solid #0284c7 !important;
        }
        .nav-link.active i { color: #0284c7 !important; }
        .nav-logout-btn {
            color: #0284c7 !important;
            font-weight: 800 !important;
            margin: .35rem .85rem;
            padding: .65rem 1rem !important;
            border-radius: 10px;
            background: #f0f9ff;
            border: 1.5px solid #bae6fd !important;
            transition: all .2s ease;
        }
        .nav-logout-btn i {
            color: #0284c7 !important;
            transition: transform .2s ease;
        }
        .nav-logout-btn:hover {
            background: #0284c7 !important;
            color: #ffffff !important;
            border-color: #0284c7 !important;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
        }
        .nav-logout-btn:hover i {
            color: #ffffff !important;
            transform: translateX({{ app()->getLocale() === 'ar' ? '3px' : '-3px' }});
        }
        .nav-badge {
            margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: auto;
            background: var(--danger);
            color: white; font-size: .65rem; font-weight: 800;
            padding: .1rem .45rem; border-radius: 999px;
        }
        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1.5px solid #f1f5f9;
            font-size: .78rem; color: #94a3b8; font-weight: 700;
            background: #ffffff;
        }
        .sidebar-footer a { color: #64748b; text-decoration: none; }
        .sidebar-footer a:hover { color: #0284c7; }

        /* Main Content */
        .admin-main {
            flex: 1;
            margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: var(--sidebar-width);
            display: flex; flex-direction: column; min-height: 100vh;
        }
        .admin-content {
            padding: 1.25rem 2.25rem;
            flex: 1;
        }
        .admin-topbar {
            background: white;
            padding: 0 2rem;
            height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--gray-200);
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-left h1 { font-size: 1.1rem; font-weight: 600; color: var(--navy); }
        .topbar-right { display: flex; align-items: center; gap: 1rem; }
        .topbar-user { display: flex; align-items: center; gap: .6rem; }
        .topbar-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .9rem;
        }
        .topbar-user-info { font-size: .82rem; }
        .topbar-user-info strong { display: block; color: var(--navy); font-size: .88rem; }
        .topbar-user-info span { color: var(--gray-500); }


        /* Cards & UI */
        .card { background: white; border-radius: 10px; border: 1px solid var(--gray-200); overflow: hidden; }
        .card-header { padding: 1rem 1.5rem; border-bottom: 1px solid var(--gray-200); display: flex; align-items: center; justify-content: space-between; }
        .card-header h2 { font-size: 1rem; font-weight: 600; color: var(--navy); }
        .card-body { padding: 1.5rem; }
        .btn { display: inline-flex; align-items: center; gap: .4rem; padding: .5rem 1rem; border-radius: 7px; font-size: .86rem; font-weight: 500; cursor: pointer; border: none; text-decoration: none; transition: all .15s; }
        .btn-navy { background: var(--navy); color: white; } .btn-navy:hover { background: var(--navy-light); }
        .btn-gold { background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; border: none; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3); } 
        .btn-gold:hover { background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); color: #ffffff; box-shadow: 0 6px 18px rgba(2, 132, 199, 0.45); }
        .btn-success { background: var(--success); color: white; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-outline { background: transparent; border: 1px solid var(--gray-300); color: var(--gray-700); }
        .btn-outline:hover { background: var(--gray-100); }
        .btn-sm { padding: .35rem .7rem; font-size: .78rem; }
        .badge { display: inline-flex; align-items: center; gap: .25rem; padding: .2rem .6rem; border-radius: 999px; font-size: .74rem; font-weight: 600; }
        .badge-submitted { background: #dbeafe; color: #1e40af; }
        .badge-under_review { background: #fef3c7; color: #92400e; }
        .badge-approved { background: #d1fae5; color: #065f46; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }
        .badge-draft { background: var(--gray-100); color: var(--gray-600); }
        table { width: 100%; border-collapse: collapse; }
        thead th { background: var(--gray-50); padding: .75rem 1rem; font-size: .78rem; font-weight: 600; color: var(--gray-500); text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}; border-bottom: 1px solid var(--gray-200); }
        tbody td { padding: .85rem 1rem; border-bottom: 1px solid var(--gray-100); font-size: .86rem; color: var(--gray-700); }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: var(--gray-50); }
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; font-size: .84rem; font-weight: 500; color: var(--gray-700); margin-bottom: .4rem; }
        .form-control {
            width: 100%;
            padding: .65rem .95rem;
            background: #ffffff !important;
            border: 1.5px solid var(--gray-300);
            border-radius: 8px;
            font-size: .88rem;
            color: var(--gray-900);
            font-family: inherit;
            transition: all .15s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: #0284c7;
            background: #ffffff !important;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }
        .alert { padding: .85rem 1.1rem; border-radius: 12px; margin-bottom: 1.25rem; font-size: .88rem; display: flex; align-items: center; gap: .6rem; }
        .alert-success { background: #ecfdf5; color: #065f46; border: 1.5px solid #a7f3d0; }
        .alert-danger  { background: #fef2f2; color: #991b1b; border: 1.5px solid #fecaca; }
        .alert-warning { background: #fffbeb; color: #92400e; border: 1.5px solid #fde68a; }
        .stat-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px,1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: white; border-radius: 14px; padding: 1.25rem; border: 1px solid var(--gray-200); display: flex; align-items: center; gap: 1rem; box-shadow: 0 2px 10px rgba(15,23,42,0.04); }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
        .stat-icon-blue { background: #e0f2fe; color: #0284c7; }
        .stat-icon-gold { background: #e0f2fe; color: #0284c7; }
        .stat-icon-green { background: #d1fae5; color: #059669; }
        .stat-icon-red { background: #fee2e2; color: #dc2626; }
        .stat-value { font-size: 1.8rem; font-weight: 800; color: var(--navy); line-height: 1; }
        .stat-label { font-size: .78rem; color: var(--gray-500); margin-top: .2rem; }
        @media (max-width: 768px) {
            .admin-sidebar { transform: translateX({{ app()->getLocale() === 'ar' ? '100%' : '-100%' }}); }
            .admin-main { margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Sidebar --}}
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('images/fajr-logo.png') }}" alt="{{ app()->getLocale() === 'ar' ? 'شعار كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College Logo' }}" style="height:48px; width:auto; object-fit:contain; flex-shrink:0;">
            <div class="brand-text">
                <div class="brand-name">{{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College' }}</div>
                <div class="brand-sub">
                    @if(auth()->user()->isSuperAdmin())
                        {{ app()->getLocale() === 'ar' ? 'لوحة إدارة النظام' : 'System Administration Portal' }}
                    @else
                        @php $mDepts = auth()->user()->getManagedDepartmentsList(); @endphp
                        @if($mDepts->count() > 1)
                            {{ app()->getLocale() === 'ar' ? ('منسق برامج (' . $mDepts->count() . ' برامج)') : ('Coordinator (' . $mDepts->count() . ' Programs)') }}
                        @else
                            {{ app()->getLocale() === 'ar' ? ('بوابة منسق: ' . ($mDepts->first()?->name_ar ?? 'البرنامج')) : ('Coordinator: ' . ($mDepts->first()?->name_en ?? 'Program')) }}
                        @endif
                    @endif
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">{{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Overview' }}</div>
            <a href="{{ route('admin.dashboard', ['locale' => app()->getLocale()]) }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                {{ app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard' }}
            </a>

            <div class="nav-section-label">{{ app()->getLocale() === 'ar' ? 'سير العمل' : 'Workflow' }}</div>
            <a href="{{ route('admin.reviews.index', ['locale' => app()->getLocale()]) }}" class="nav-link {{ request()->routeIs('admin.reviews*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-check"></i>
                {{ app()->getLocale() === 'ar' ? 'مراجعة الطلبات' : 'Review Requests' }}
                @php
                    $pendingQuery = \App\Models\ProfileUpdateRequest::whereIn('status',['submitted','under_review']);
                    if (auth()->user()->isProgramCoordinator() && !auth()->user()->isSuperAdmin()) {
                        $managedDeptIds = auth()->user()->getManagedDepartmentIds();
                        $pendingQuery->whereHas('facultyMember', fn($q) => $q->whereIn('department_id', $managedDeptIds));
                    }
                    $pendingCount = $pendingQuery->count();
                @endphp
                @if($pendingCount > 0)<span class="nav-badge">{{ $pendingCount }}</span>@endif
            </a>

            <div class="nav-section-label">{{ app()->getLocale() === 'ar' ? 'إدارة' : 'Management' }}</div>
            @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('admin.coordinators.index', ['locale' => app()->getLocale()]) }}" class="nav-link {{ request()->routeIs('admin.coordinators*') ? 'active' : '' }}">
                <i class="fas fa-user-tie"></i>
                {{ app()->getLocale() === 'ar' ? 'منسقو البرامج' : 'Program Coordinators' }}
            </a>
            @endif

            <a href="{{ route('admin.faculty.index', ['locale' => app()->getLocale()]) }}" class="nav-link {{ request()->routeIs('admin.faculty*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                {{ auth()->user()->isSuperAdmin() ? (app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس' : 'Faculty Members') : (app()->getLocale() === 'ar' ? 'أساتذة البرنامج' : 'Program Faculty') }}
            </a>

            @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('admin.structure.index', ['locale' => app()->getLocale()]) }}" class="nav-link {{ request()->routeIs('admin.structure*') ? 'active' : '' }}">
                <i class="fas fa-sitemap"></i>
                {{ app()->getLocale() === 'ar' ? 'الهيكل الأكاديمي' : 'Academic Structure' }}
            </a>
            @endif

            <div class="nav-section-label">{{ app()->getLocale() === 'ar' ? 'عام' : 'General' }}</div>
            <a href="{{ route('admin.account.edit', ['locale' => app()->getLocale()]) }}" class="nav-link {{ request()->routeIs('admin.account*') ? 'active' : '' }}">
                <i class="fas fa-user-gear"></i>
                {{ app()->getLocale() === 'ar' ? 'بيانات الحساب والأمان' : 'Account & Security' }}
            </a>
            @if(auth()->user()->facultyMember)
            <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}" class="nav-link" target="_blank">
                <i class="fas fa-id-badge"></i>
                {{ app()->getLocale() === 'ar' ? 'ملفي الأكاديمي' : 'My Academic Profile' }}
            </a>
            @endif
            <a href="https://fajr.edu.sd/{{ app()->getLocale() }}" class="nav-link" target="_blank">
                <i class="fas fa-external-link-alt"></i>
                {{ app()->getLocale() === 'ar' ? 'الموقع الرئيسي' : 'Main Website' }}
            </a>
            <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}" class="nav-link" target="_blank">
                <i class="fas fa-globe"></i>
                {{ app()->getLocale() === 'ar' ? 'بوابة التدريس العامة' : 'Faculty Portal' }}
            </a>
            <a href="{{ route('logout', ['locale' => app()->getLocale()]) }}" class="nav-link nav-logout-btn"
               onclick="event.preventDefault(); document.getElementById('admin-logout').submit();">
                <i class="fas fa-sign-out-alt"></i>
                {{ app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Logout' }}
            </a>
            <form id="admin-logout" method="POST" action="{{ route('logout', ['locale' => app()->getLocale()]) }}" style="display:none;">@csrf</form>
        </nav>

        <div class="sidebar-footer">
            <div>{{ config('app.name') }}</div>
            <div style="margin-top:.2rem;">v1.0.0 · {{ date('Y') }}</div>
        </div>
    </aside>

    {{-- Main --}}
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left">
                <h1>@yield('page-title', app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard')</h1>
            </div>
            <div class="topbar-right">
                <a href="{{ route('admin.account.edit', ['locale' => app()->getLocale()]) }}" class="topbar-user" style="text-decoration:none; padding:.35rem .75rem; border-radius:12px; transition:all .15s ease;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'" title="{{ app()->getLocale() === 'ar' ? 'إعدادات الحساب وتغيير كلمة المرور' : 'Account & Security Settings' }}">
                    <div class="topbar-avatar">{{ Str::upper(Str::substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                    <div class="topbar-user-info">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>
                            @if(auth()->user()->isSuperAdmin())
                                {{ app()->getLocale() === 'ar' ? 'مدير النظام' : 'System Administrator' }}
                            @else
                                @php $uDepts = auth()->user()->getManagedDepartmentsList(); @endphp
                                @if($uDepts->count() > 1)
                                    {{ app()->getLocale() === 'ar' ? ('منسق: ' . $uDepts->pluck('name_ar')->implode(' + ')) : ('Coordinator: ' . $uDepts->pluck('name_en')->implode(' + ')) }}
                                @else
                                    {{ app()->getLocale() === 'ar' ? ('منسق ' . ($uDepts->first()?->name_ar ?? 'البرنامج')) : ('Coordinator - ' . ($uDepts->first()?->name_en ?? 'Program')) }}
                                @endif
                            @endif
                        </span>
                    </div>
                    <i class="fas fa-gear" style="color:#94a3b8; font-size:.85rem; margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:.35rem;"></i>
                </a>
            </div>
        </header>

        <main class="admin-content">
            @yield('content')
        </main>

        @include('partials.footer')
    </div>
    @stack('scripts')
</body>
</html>

