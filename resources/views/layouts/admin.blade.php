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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/layout-admin.css') }}?v={{ filemtime(public_path('css/layout-admin.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    @stack('styles')
</head>
<body>
    {{-- Sidebar overlay (mobile) --}}
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleAdminSidebar()"></div>

    {{-- Sidebar --}}
    <aside class="admin-sidebar" id="adminSidebar">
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
            <a href="{{ route('admin.site-settings.index', ['locale' => app()->getLocale()]) }}" class="nav-link {{ request()->routeIs('admin.site-settings*') ? 'active' : '' }}">
                <i class="fas fa-image"></i>
                {{ app()->getLocale() === 'ar' ? 'صورة الواجهة الرئيسية' : 'Homepage Hero Image' }}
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
            <div class="topbar-left" style="display:flex; align-items:center; gap:.6rem;">
                <button class="admin-menu-toggle" onclick="toggleAdminSidebar()" aria-label="Toggle Menu">
                    <i class="fas fa-bars"></i>
                </button>
                <h1>@yield('page-title', app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard')</h1>
            </div>
            <div class="topbar-right">
                <a href="{{ route('language.switch', ['locale' => app()->getLocale() === 'ar' ? 'en' : 'ar']) }}" style="display:inline-flex; align-items:center; gap:.4rem; padding:.38rem .85rem; border-radius:999px; background:#f0f9ff; border:1.5px solid #bae6fd; color:#0284c7; font-size:.82rem; font-weight:800; text-decoration:none; transition:all .2s ease;" title="{{ app()->getLocale() === 'ar' ? 'Switch to English' : 'التبديل إلى العربية' }}"><i class="fas fa-globe"></i><span>{{ app()->getLocale() === 'ar' ? 'EN' : 'عربي' }}</span></a>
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
    <script>
    function toggleAdminSidebar() {
        var sidebar = document.getElementById('adminSidebar');
        var overlay = document.getElementById('sidebarOverlay');
        if (sidebar) sidebar.classList.toggle('sidebar-open');
        if (overlay) overlay.classList.toggle('show');
        document.body.style.overflow = (sidebar && sidebar.classList.contains('sidebar-open')) ? 'hidden' : '';
    }
    // Close sidebar on nav-link click (mobile)
    document.addEventListener('DOMContentLoaded', function() {
        var links = document.querySelectorAll('#adminSidebar .nav-link');
        links.forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) toggleAdminSidebar();
            });
        });
    });
    </script>
</body>
</html>

