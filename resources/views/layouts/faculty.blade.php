<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology')</title>

    {{-- Google Fonts: Exact match with fath-school.online (Cairo, Tajawal, Plus Jakarta Sans, Fira Code) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800;900&family=Fira+Code:wght@500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/layout-faculty.css') }}?v={{ filemtime(public_path('css/layout-faculty.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    @stack('styles')
</head>
<body>

    @php
        $faculty = auth()->user()?->facultyMember;
        $pct = $faculty ? $faculty->calculateCompletionPercentage() : 0;
    @endphp

    {{-- ── Top Utility Bar: Neelain University Style (Unified with Public Portal) ── --}}
    <div class="neelain-topbar">
        <div class="neelain-topbar-container">
            {{-- University Portals Links separated by vertical pipes --}}
            <ul class="neelain-portals-links">
                <li>
                    <span class="active-portal">{{ app()->getLocale() === 'ar' ? 'بوابة التدريس والبحوث' : 'Faculty Portal' }}</span>
                </li>
                <li>
                    <a href="http://sjhs.fajr.edu.sd/index.php/sjhs" target="_blank">{{ app()->getLocale() === 'ar' ? 'المجلات العلمية' : 'Scientific Journals' }}</a>
                </li>
                <li>
                    <a href="https://c97.lon.cloudhosting.net:2096/webmaillogout.cgi" target="_blank">{{ app()->getLocale() === 'ar' ? 'البريد الجامعي' : 'Webmail' }}</a>
                </li>
                <li>
                    <a href="https://el.fajr.edu.sd/" target="_blank">{{ app()->getLocale() === 'ar' ? 'التعليم الإلكتروني' : 'E-Learning' }}</a>
                </li>
                <li>
                    <a href="https://fajr.edu.sd/{{ app()->getLocale() }}" target="_blank">{{ app()->getLocale() === 'ar' ? 'الموقع الرئيسي' : 'Main Site' }}</a>
                </li>
            </ul>

            {{-- Social Icons + Language Switcher --}}
            <div class="neelain-topbar-right">
                <div class="neelain-social-group">
                    <a href="https://www.facebook.com/fajrcollege?mibextid=LQQJ4d" target="_blank" class="neelain-social-circle" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://wa.me/249122009545" target="_blank" class="neelain-social-circle" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>

                {{-- Language Selector Pill --}}
                <a href="{{ route('language.switch', ['locale' => app()->getLocale() === 'ar' ? 'en' : 'ar']) }}" class="neelain-lang-btn">
                    <i class="fas fa-globe"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</span>
                    <i class="fas fa-chevron-down" style="font-size:0.7rem; opacity:0.8;"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- ── Top Navigation Bar (matching Mockup Image 3) ── --}}
    <header class="fajr-topbar">
        <div class="fajr-topbar-inner">
            {{-- Brand Logo & Official Titles --}}
            <a href="{{ route('faculty.dashboard', ['locale' => app()->getLocale()]) }}" class="portal-brand-block">
                <img src="{{ asset('images/fajr-logo.png') }}" alt="{{ app()->getLocale() === 'ar' ? 'شعار كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College Logo' }}" class="brand-logo-img">
                <div class="brand-text-col">
                    <span class="brand-portal-title">{{ app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين' : 'Faculty & Researchers Portal' }}</span>
                    <span class="brand-college-sub">{{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College of Science and Technology' }}</span>
                </div>
            </a>

            {{-- Mobile Hamburger Toggle --}}
            <button class="faculty-nav-toggle" id="facultyNavToggle" aria-label="Toggle Navigation"
                onclick="(function(){var d=document.getElementById('facultyNavMobile');var o=d.classList.toggle('open');document.getElementById('facultyNavToggle').setAttribute('aria-expanded',o?'true':'false');})()">
                <i class="fas fa-bars"></i>
            </button>

            {{-- Center Navigation Pills --}}
            <ul class="portal-nav-pills">
                <li class="portal-nav-item {{ request()->routeIs('faculty.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('faculty.dashboard', ['locale' => app()->getLocale()]) }}">
                        <i class="fas fa-home"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Dashboard' }}</span>
                    </a>
                </li>
                <li class="portal-nav-item {{ request()->routeIs('faculty.profile*') || request()->routeIs('faculty.qualifications*') || request()->routeIs('faculty.employment*') ? 'active' : '' }}">
                    <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}">
                        <i class="fas fa-id-card"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'البيانات الأكاديمية' : 'Academic Profile' }}</span>
                    </a>
                </li>
                <li class="portal-nav-item {{ request()->routeIs('faculty.publications*') || request()->routeIs('faculty.interests*') || request()->routeIs('faculty.identifiers*') ? 'active' : '' }}">
                    <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}">
                        <i class="fas fa-microscope"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'البحث العلمي' : 'Research' }}</span>
                    </a>
                </li>
                @if(auth()->check() && (auth()->user()->isProgramCoordinator() || auth()->user()->isSuperAdmin()))
                <li class="portal-nav-item {{ request()->routeIs('admin*') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard', ['locale' => app()->getLocale()]) }}">
                        <i class="fas fa-gauge-high" style="color:#0284c7;"></i>
                        <span>{{ auth()->user()->isSuperAdmin() ? (app()->getLocale() === 'ar' ? 'لوحة إدارة النظام' : 'Admin Portal') : (app()->getLocale() === 'ar' ? 'لوحة إدارة البرنامج' : 'Program Portal') }}</span>
                    </a>
                </li>
                @endif
                <li class="portal-nav-item">
                    <a href="https://fajr.edu.sd/{{ app()->getLocale() }}" target="_blank">
                        <i class="fas fa-external-link-alt"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الموقع الرئيسي' : 'Main Website' }}</span>
                    </a>
                </li>
            </ul>

            {{-- Mobile Nav Drawer (shown below topbar on small screens) --}}
            <ul class="portal-nav-mobile" id="facultyNavMobile">
                <li class="portal-nav-item {{ request()->routeIs('faculty.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('faculty.dashboard', ['locale' => app()->getLocale()]) }}">
                        <i class="fas fa-home"></i><span>{{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Dashboard' }}</span>
                    </a>
                </li>
                <li class="portal-nav-item {{ request()->routeIs('faculty.profile*','faculty.qualifications*','faculty.employment*') ? 'active' : '' }}">
                    <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}">
                        <i class="fas fa-id-card"></i><span>{{ app()->getLocale() === 'ar' ? 'البيانات الأكاديمية' : 'Academic Profile' }}</span>
                    </a>
                </li>
                <li class="portal-nav-item {{ request()->routeIs('faculty.publications*','faculty.interests*','faculty.identifiers*') ? 'active' : '' }}">
                    <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}">
                        <i class="fas fa-microscope"></i><span>{{ app()->getLocale() === 'ar' ? 'البحث العلمي' : 'Research' }}</span>
                    </a>
                </li>
                @if(auth()->check() && (auth()->user()->isProgramCoordinator() || auth()->user()->isSuperAdmin()))
                <li class="portal-nav-item {{ request()->routeIs('admin*') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard', ['locale' => app()->getLocale()]) }}">
                        <i class="fas fa-gauge-high"></i><span>{{ auth()->user()->isSuperAdmin() ? (app()->getLocale() === 'ar' ? 'لوحة الإدارة' : 'Admin') : (app()->getLocale() === 'ar' ? 'لوحة البرنامج' : 'Program') }}</span>
                    </a>
                </li>
                @endif
                <li class="portal-nav-item">
                    <a href="https://fajr.edu.sd/{{ app()->getLocale() }}" target="_blank">
                        <i class="fas fa-external-link-alt"></i><span>{{ app()->getLocale() === 'ar' ? 'الموقع الرئيسي' : 'Main Website' }}</span>
                    </a>
                </li>
            </ul>

            {{-- User & Language Actions --}}
            <div class="portal-user-actions">
                {{-- User Profile Pill with Logout --}}
                <div style="display:flex; align-items:center; gap:.65rem;">
                    <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}" class="user-profile-pill">
                        @if($faculty?->photo_path)
                            <img src="{{ Storage::url($faculty->photo_path) }}" alt="" class="user-pill-avatar">
                        @else
                            <div class="user-pill-avatar">
                                {{ Str::upper(Str::substr(auth()->user()->name ?? 'ف', 0, 1)) }}
                            </div>
                        @endif
                        <div class="user-pill-info">
                            <span class="user-pill-name">{{ $faculty?->display_name ?? auth()->user()->name }}</span>
                            <span class="user-pill-role">
                                @if(auth()->user()->isSuperAdmin())
                                    {{ app()->getLocale() === 'ar' ? 'مدير النظام' : 'System Administrator' }}
                                @elseif(auth()->user()->hasRole('program_coordinator'))
                                    @php $uDepts = auth()->user()->getManagedDepartmentsList(); @endphp
                                    @if($uDepts->count() > 1)
                                        {{ app()->getLocale() === 'ar' ? ('منسق: ' . $uDepts->pluck('name_ar')->implode(' + ')) : ('Coordinator: ' . $uDepts->pluck('name_en')->implode(' + ')) }}
                                    @elseif($uDepts->isNotEmpty())
                                        {{ app()->getLocale() === 'ar' ? ('منسق ' . $uDepts->first()->name_ar) : ('Coordinator - ' . $uDepts->first()->name_en) }}
                                    @else
                                        {{ app()->getLocale() === 'ar' ? 'منسق البرنامج' : 'Program Coordinator' }}
                                    @endif
                                @else
                                    {{ app()->getLocale() === 'ar' ? ($faculty?->academicRank?->name_ar ?? 'عضو هيئة تدريس') : ($faculty?->academicRank?->name_en ?? 'Faculty Member') }}
                                @endif
                            </span>
                        </div>
                    </a>

                    <form method="POST" action="{{ route('logout', ['locale' => app()->getLocale()]) }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn-nav-logout" title="{{ app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Logout' }}">
                            <i class="fas fa-sign-out-alt" style="{{ app()->getLocale() === 'ar' ? 'transform:scaleX(-1);' : '' }}"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'خروج' : 'Logout' }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    {{-- ── Secondary Sub-Navigation for Inner Pages (Contextual & Responsive - No Scroll) ── --}}
    @if(!request()->routeIs('faculty.dashboard'))
    <nav class="portal-subnav-bar">
        <div class="portal-subnav-container">
            @if(request()->routeIs('faculty.profile*') || request()->routeIs('faculty.qualifications*') || request()->routeIs('faculty.employment*'))
                {{-- 1. Academic Profile Section Tabs (Fits completely without horizontal scroll) --}}
                <div class="subnav-tabs-group">
                    <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.profile.show') ? 'active' : '' }}">
                        <i class="fas fa-eye"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'نظرة عامة' : 'Overview' }}</span>
                    </a>
                    <a href="{{ route('faculty.profile.personal', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.profile.personal') ? 'active' : '' }}">
                        <i class="fas fa-id-badge"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'البيانات الشخصية' : 'Personal Info' }}</span>
                    </a>
                    <a href="{{ route('faculty.profile.bio', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.profile.bio') ? 'active' : '' }}">
                        <i class="fas fa-align-left"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'السيرة الذاتية' : 'Biography' }}</span>
                    </a>
                    <a href="{{ route('faculty.qualifications.index', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.qualifications*') ? 'active' : '' }}">
                        <i class="fas fa-graduation-cap"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'المؤهلات العلمية' : 'Qualifications' }}</span>
                    </a>
                    <a href="{{ route('faculty.employment.index', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.employment*') ? 'active' : '' }}">
                        <i class="fas fa-briefcase"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الخبرات المهنية' : 'Employment' }}</span>
                    </a>
                </div>
                <div class="subnav-actions-group">
                    <a href="{{ route('faculty.profile.preview', ['locale' => app()->getLocale()]) }}" target="_blank" class="subnav-action-btn">
                        <i class="fas fa-external-link-alt"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'معاينة الملف العام' : 'Public Profile' }}</span>
                    </a>
                </div>

            @elseif(request()->routeIs('faculty.publications*') || request()->routeIs('faculty.interests*') || request()->routeIs('faculty.identifiers*'))
                {{-- 2. Research Section Tabs --}}
                <div class="subnav-tabs-group">
                    <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.publications*') ? 'active' : '' }}">
                        <i class="fas fa-book-open"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الإنتاج والمنشورات' : 'Publications' }}</span>
                    </a>
                    <a href="{{ route('faculty.interests', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.interests*') ? 'active' : '' }}">
                        <i class="fas fa-lightbulb"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الاهتمامات البحثية' : 'Interests' }}</span>
                    </a>
                    <a href="{{ route('faculty.identifiers', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.identifiers*') ? 'active' : '' }}">
                        <i class="fab fa-orcid"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'المعرّفات العلمية' : 'Academic IDs' }}</span>
                    </a>
                </div>
                <div class="subnav-actions-group">
                    <a href="{{ route('faculty.publications.create', ['locale' => app()->getLocale()]) }}" class="subnav-action-btn">
                        <i class="fas fa-plus"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'إضافة بحث جديد' : 'Add Publication' }}</span>
                    </a>
                </div>

            @else
                {{-- Fallback --}}
                <div class="subnav-tabs-group">
                    <a href="{{ route('faculty.dashboard', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn">
                        <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'العودة للوحة التحكم' : 'Back to Dashboard' }}</span>
                    </a>
                </div>
            @endif
        </div>
    </nav>
    @endif

    {{-- ── Main Content Area ── --}}
    <main class="portal-container">
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle" style="margin-top:.15rem;"></i> <span>{{ session('success') }}</span></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle" style="margin-top:.15rem;"></i> <span>{{ session('error') }}</span></div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning"><i class="fas fa-exclamation-triangle" style="margin-top:.15rem;"></i> <span>{{ session('warning') }}</span></div>
        @endif
        @if(isset($errors) && $errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle" style="margin-top:.15rem;"></i>
                <div>
                    <strong>{{ app()->getLocale() === 'ar' ? 'يرجى مراجعة وتصحيح الحقول التالية:' : 'Please review and fix the following errors:' }}</strong>
                    <ul style="margin:.5rem 0 0 1rem; font-size:.85rem;">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- ── Global University Standard Footer (Prestigious, Complete & Clean) ── --}}
    @include('partials.footer')

    @stack('scripts')
</body>
</html>

