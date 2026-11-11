<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', app()->getLocale() === 'ar' ? 'لوحة الإدارة' : 'Admin Panel') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --navy: #1a3a5c;
            --navy-light: #2d5986;
            --gold: #c9a84c;
            --gold-light: #e8c97a;
            --sidebar-width: 260px;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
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
            background: var(--navy);
            position: fixed;
            top:0; {{ app()->getLocale() === 'ar' ? 'right:0' : 'left:0' }};
            display: flex;
            flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
            display: flex;
            align-items: center;
            gap: .75rem;
        }
        .sidebar-brand .logo-icon {
            width: 42px; height: 42px;
            background: var(--gold);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; color: var(--navy); font-size: 1.1rem;
        }
        .sidebar-brand .brand-text { color: white; }
        .sidebar-brand .brand-name { font-weight: 700; font-size: .9rem; line-height: 1.2; }
        .sidebar-brand .brand-sub { font-size: .72rem; opacity: .6; }
        .sidebar-nav { flex: 1; padding: 1rem 0; }
        .nav-section-label {
            font-size: .65rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em;
            color: rgba(255,255,255,.4); padding: .9rem 1.25rem .3rem;
        }
        .nav-link {
            display: flex; align-items: center; gap: .75rem;
            padding: .65rem 1.25rem;
            color: rgba(255,255,255,.75);
            text-decoration: none;
            font-size: .88rem;
            transition: all .15s;
            border-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: 3px solid transparent;
        }
        .nav-link:hover { background: rgba(255,255,255,.07); color: white; }
        .nav-link.active { background: rgba(201,168,76,.12); color: var(--gold); border-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}-color: var(--gold); }
        .nav-link i { width: 18px; text-align: center; font-size: .9rem; }
        .nav-badge {
            margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: auto;
            background: var(--danger);
            color: white; font-size: .65rem; font-weight: 700;
            padding: .1rem .45rem; border-radius: 999px;
        }
        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,.1);
            font-size: .8rem; color: rgba(255,255,255,.5);
        }
        .sidebar-footer a { color: rgba(255,255,255,.6); text-decoration: none; }
        .sidebar-footer a:hover { color: white; }

        /* Main Content */
        .admin-main {
            flex: 1;
            margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}: var(--sidebar-width);
            display: flex; flex-direction: column; min-height: 100vh;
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
            background: var(--navy); color: var(--gold);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .9rem;
        }
        .topbar-user-info { font-size: .82rem; }
        .topbar-user-info strong { display: block; color: var(--navy); font-size: .88rem; }
        .topbar-user-info span { color: var(--gray-500); }
        .admin-content { flex: 1; padding: 2rem; }

        /* Cards & UI */
        .card { background: white; border-radius: 10px; border: 1px solid var(--gray-200); overflow: hidden; }
        .card-header { padding: 1rem 1.5rem; border-bottom: 1px solid var(--gray-200); display: flex; align-items: center; justify-content: space-between; }
        .card-header h2 { font-size: 1rem; font-weight: 600; color: var(--navy); }
        .card-body { padding: 1.5rem; }
        .btn { display: inline-flex; align-items: center; gap: .4rem; padding: .5rem 1rem; border-radius: 7px; font-size: .86rem; font-weight: 500; cursor: pointer; border: none; text-decoration: none; transition: all .15s; }
        .btn-navy { background: var(--navy); color: white; } .btn-navy:hover { background: var(--navy-light); }
        .btn-gold { background: var(--gold); color: var(--navy); } .btn-gold:hover { background: var(--gold-light); }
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
        .form-control { width: 100%; padding: .6rem .9rem; border: 1px solid var(--gray-300); border-radius: 7px; font-size: .88rem; font-family: inherit; transition: border-color .15s; }
        .form-control:focus { outline: none; border-color: var(--navy-light); box-shadow: 0 0 0 3px rgba(45,89,134,.1); }
        .alert { padding: .85rem 1.1rem; border-radius: 8px; margin-bottom: 1.25rem; font-size: .88rem; display: flex; align-items: center; gap: .6rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger  { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert-warning { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .stat-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px,1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: white; border-radius: 10px; padding: 1.25rem; border: 1px solid var(--gray-200); display: flex; align-items: center; gap: 1rem; }
        .stat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
        .stat-icon-blue { background: #dbeafe; color: #2563eb; }
        .stat-icon-gold { background: #fef3c7; color: #d97706; }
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
            <div class="logo-icon" style="background:linear-gradient(135deg, var(--gold) 0%, var(--gold-light) 100%);">
                <svg viewBox="0 0 24 24" style="width:24px; height:24px; stroke:var(--navy); fill:none; stroke-width:2.2;">
                    <path d="M12 4.5V20M12 4.5C10 3 6 3 2 4.5V19C6 17.5 10 17.5 12 19M12 4.5C14 3 18 3 22 4.5V19C18 17.5 14 17.5 12 19" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 1V3M8 2L9 4M16 2L15 4" stroke-linecap="round"/>
                </svg>
            </div>
            <div class="brand-text">
                <div class="brand-name">{{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College' }}</div>
                <div class="brand-sub">{{ app()->getLocale() === 'ar' ? 'لوحة إدارة شؤون الأساتذة' : 'Faculty Affairs Portal' }}</div>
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
                @php $pendingCount = \App\Models\ProfileUpdateRequest::whereIn('status',['submitted','under_review'])->count(); @endphp
                @if($pendingCount > 0)<span class="nav-badge">{{ $pendingCount }}</span>@endif
            </a>

            <div class="nav-section-label">{{ app()->getLocale() === 'ar' ? 'إدارة' : 'Management' }}</div>
            <a href="{{ route('admin.faculty.index', ['locale' => app()->getLocale()]) }}" class="nav-link {{ request()->routeIs('admin.faculty*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                {{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس' : 'Faculty Members' }}
            </a>
            <a href="{{ route('admin.structure.index', ['locale' => app()->getLocale()]) }}" class="nav-link {{ request()->routeIs('admin.structure*') ? 'active' : '' }}">
                <i class="fas fa-sitemap"></i>
                {{ app()->getLocale() === 'ar' ? 'الهيكل الأكاديمي' : 'Academic Structure' }}
            </a>

            <div class="nav-section-label">{{ app()->getLocale() === 'ar' ? 'عام' : 'General' }}</div>
            <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}" class="nav-link" target="_blank">
                <i class="fas fa-external-link-alt"></i>
                {{ app()->getLocale() === 'ar' ? 'عرض الموقع' : 'View Site' }}
            </a>
            <a href="{{ route('logout', ['locale' => app()->getLocale()]) }}" class="nav-link"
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
                {{-- Language switch --}}
                <a href="{{ route('language.switch', ['locale' => app()->getLocale() === 'ar' ? 'en' : 'ar']) }}" class="btn btn-outline btn-sm">
                    {{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}
                </a>
                <div class="topbar-user">
                    <div class="topbar-avatar">{{ Str::upper(Str::substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                    <div class="topbar-user-info">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->primaryRole?->name_ar ?? (app()->getLocale() === 'ar' ? 'مدير' : 'Admin') }}</span>
                    </div>
                </div>
            </div>
        </header>

        <main class="admin-content">
            @if(session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>

