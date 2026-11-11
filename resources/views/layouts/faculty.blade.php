<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology')</title>

    {{-- Fonts: Tajawal & Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary-navy:       #0d2b4d;
            --primary-navy-dark:  #081c33;
            --primary-blue:       #0056b3;
            --primary-blue-mid:   #09488a;
            --primary-blue-light: #1877f2;
            --primary-gold:       #e5a823;
            --primary-gold-hover: #d49712;
            --bg-light:           #edf3f9;
            --white:              #ffffff;
            --card-border:        #d9e5f0;
            --text-dark:          #1a2a3a;
            --text-muted:         #5f738a;
            --text-light:         #8c9ba5;
            --radius-card:        20px;
            --radius-pill:        30px;
            --shadow-subtle:      0 8px 24px rgba(13, 43, 77, 0.06);
            --shadow-hover:       0 14px 34px rgba(13, 43, 77, 0.12);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: {{ app()->getLocale() === 'ar' ? "'Tajawal', sans-serif" : "'Plus Jakarta Sans', sans-serif" }};
            background-color: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* ── Top Bar matching Mockup Images 1 & 3 ── */
        .fajr-topbar {
            background: var(--white);
            border-bottom: 1.5px solid var(--card-border);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(13, 43, 77, 0.05);
        }
        .fajr-topbar-inner {
            max-width: 1400px;
            margin: auto;
            padding: 0.75rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
        }

        /* Brand Block */
        .portal-brand-block {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            text-decoration: none;
        }
        .brand-logo-badge {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--primary-blue-mid) 100%);
            border: 2px solid var(--primary-gold);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(13, 43, 77, 0.15);
        }
        .brand-logo-badge svg {
            width: 26px;
            height: 26px;
            stroke: var(--primary-gold);
            fill: none;
            stroke-width: 2;
        }
        .brand-text-col {
            display: flex;
            flex-direction: column;
        }
        .brand-college-name {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--primary-navy);
            line-height: 1.2;
        }
        .brand-college-sub {
            font-size: 0.75rem;
            color: var(--primary-blue-mid);
            font-weight: 600;
        }

        /* Center Nav Menu */
        .portal-nav-pills {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            list-style: none;
        }
        .portal-nav-item a {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.55rem 1.15rem;
            border-radius: var(--radius-pill);
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--primary-navy);
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .portal-nav-item a:hover {
            color: var(--primary-blue);
            background: rgba(0, 86, 179, 0.06);
        }
        .portal-nav-item.active a {
            background: var(--primary-blue-mid);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(9, 72, 138, 0.25);
        }

        /* User & Actions Block */
        .portal-user-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .bell-notify-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f0f5fa;
            border: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-navy);
            position: relative;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .bell-notify-btn:hover {
            background: #e2eefb;
            color: var(--primary-blue);
        }
        .notify-badge-count {
            position: absolute;
            top: -2px;
            {{ app()->getLocale() === 'ar' ? 'left: -2px' : 'right: -2px' }};
            background: #ef4444;
            color: white;
            font-size: 0.68rem;
            font-weight: 900;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
        }
        .btn-lang-switch {
            background: var(--white);
            border: 1.5px solid var(--card-border);
            padding: 0.4rem 0.85rem;
            border-radius: var(--radius-pill);
            font-size: 0.82rem;
            font-weight: 800;
            color: var(--primary-navy);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: all 0.2s ease;
        }
        .btn-lang-switch:hover {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }
        .user-profile-pill {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.35rem 0.85rem 0.35rem 0.5rem;
            border-radius: var(--radius-pill);
            background: #f4f8fc;
            border: 1.5px solid var(--card-border);
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .user-profile-pill:hover {
            border-color: var(--primary-gold);
            background: #edf5fe;
        }
        .user-pill-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary-gold);
            background: var(--primary-navy);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.95rem;
        }
        .user-pill-info {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
            text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        }
        .user-pill-name {
            font-size: 0.86rem;
            font-weight: 800;
            color: var(--primary-navy);
        }
        .user-pill-role {
            font-size: 0.72rem;
            color: var(--text-muted);
            font-weight: 600;
        }

        /* ── Secondary Sub-Navigation for Inner Pages ── */
        .portal-subnav-bar {
            background: var(--white);
            border-bottom: 1px solid var(--card-border);
            padding: 0.5rem 0;
            overflow-x: auto;
            white-space: nowrap;
        }
        .portal-subnav-container {
            max-width: 1400px;
            margin: auto;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .subnav-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 12px;
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .subnav-tab-btn:hover {
            color: var(--primary-navy);
            background: #f0f5fa;
        }
        .subnav-tab-btn.active {
            background: #e8f1fd;
            color: var(--primary-blue-mid);
            font-weight: 800;
        }
        .subnav-tab-btn i {
            font-size: 0.85rem;
        }

        /* ── Global Container & Main ── */
        .portal-container {
            max-width: 1400px;
            margin: auto;
            padding: 2rem;
            width: 100%;
            flex: 1;
        }

        /* Cards, Buttons & Inputs */
        .fajr-card {
            background: var(--white);
            border: 1.5px solid var(--card-border);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-subtle);
            overflow: hidden;
            transition: all 0.25s ease;
        }
        .fajr-card-header {
            padding: 1.25rem 1.75rem;
            background: #fafcff;
            border-bottom: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .fajr-card-header h2, .fajr-card-header h3 {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--primary-navy);
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin: 0;
        }
        .fajr-card-body {
            padding: 1.75rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.65rem 1.35rem;
            border-radius: 12px;
            font-size: 0.92rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all 0.2s ease;
            font-family: inherit;
        }
        .btn-navy { background: var(--primary-navy); color: var(--white); }
        .btn-navy:hover { background: var(--primary-blue-mid); color: var(--white); transform: translateY(-2px); }
        .btn-gold { background: linear-gradient(135deg, var(--primary-gold) 0%, #f7c03d 100%); color: var(--primary-navy-dark); font-weight: 800; }
        .btn-gold:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(229,168,35,0.4); }
        .btn-outline { background: var(--white); border: 1.5px solid var(--card-border); color: var(--text-dark); }
        .btn-outline:hover { background: var(--bg-light); border-color: var(--primary-blue); color: var(--primary-blue); }
        .btn-sm { padding: 0.4rem 0.85rem; font-size: 0.82rem; border-radius: 8px; }
        .btn-danger { background: #ef4444; color: white; }
        .btn-danger:hover { background: #dc2626; }

        .form-group { margin-bottom: 1.35rem; }
        .form-label { display: block; font-size: 0.88rem; font-weight: 700; color: var(--primary-navy); margin-bottom: 0.45rem; }
        .form-label .required { color: var(--primary-gold); }
        .form-control {
            width: 100%;
            padding: 0.7rem 1rem;
            background: var(--white);
            border: 1.5px solid var(--card-border);
            border-radius: 12px;
            font-size: 0.92rem;
            font-family: inherit;
            color: var(--text-dark);
            transition: all 0.2s ease;
        }
        .form-control:focus { outline: none; border-color: var(--primary-blue); box-shadow: 0 0 0 3px rgba(0,86,179,0.12); }
        .form-hint { font-size: 0.78rem; color: var(--text-muted); margin-top: 0.35rem; }
        .form-error { font-size: 0.8rem; color: #dc2626; margin-top: 0.35rem; font-weight: 600; }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }

        .badge { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.3rem 0.75rem; border-radius: var(--radius-pill); font-size: 0.78rem; font-weight: 800; }
        .badge-verified, .badge-approved, .badge-published { background: #d1fae5; color: #065f46; }
        .badge-pending, .badge-under_review { background: #fef3c7; color: #92400e; }
        .badge-draft { background: #f1f5f9; color: #475569; }
        .badge-rejected { background: #fee2e2; color: #991b1b; }

        .alert { padding: 1rem 1.25rem; border-radius: 12px; margin-bottom: 1.5rem; font-size: 0.92rem; display: flex; align-items: flex-start; gap: 0.75rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1.5px solid #a7f3d0; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1.5px solid #fecaca; }
        .alert-warning { background: #fef3c7; color: #92400e; border: 1.5px solid #fde68a; }
        .alert-info { background: #dbeafe; color: #1e40af; border: 1.5px solid #bfdbfe; }

        /* Footer */
        .portal-footer {
            background: var(--white);
            border-top: 1px solid var(--card-border);
            padding: 1.5rem 2rem;
            text-align: center;
            color: var(--primary-navy);
            font-weight: 700;
            font-size: 0.92rem;
            margin-top: auto;
        }

        @media (max-width: 992px) {
            .portal-nav-pills { display: none; }
            .form-grid-2 { grid-template-columns: 1fr; }
            .fajr-topbar-inner { padding: 0.75rem 1rem; }
            .portal-container { padding: 1.25rem 1rem; }
        }
    </style>
    @stack('styles')
</head>
<body>

    @php
        $faculty = auth()->user()?->facultyMember;
        $pct = $faculty?->completion_percentage ?? 0;
        $pendingReqCount = \App\Models\ProfileUpdateRequest::where('faculty_member_id', $faculty?->id)->where('status', 'pending')->count();
    @endphp

    {{-- ── Top Navigation Bar (matching Mockup Image 3) ── --}}
    <header class="fajr-topbar">
        <div class="fajr-topbar-inner">
            {{-- Brand Logo --}}
            <a href="{{ route('faculty.dashboard', ['locale' => app()->getLocale()]) }}" class="portal-brand-block">
                <div class="brand-logo-badge">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 4.5V20M12 4.5C10 3 6 3 2 4.5V19C6 17.5 10 17.5 12 19M12 4.5C14 3 18 3 22 4.5V19C18 17.5 14 17.5 12 19" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 1V3M8 2L9 4M16 2L15 4" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="brand-text-col">
                    <span class="brand-college-name">{{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College' }}</span>
                    <span class="brand-college-sub">{{ app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين' : 'Faculty & Researchers Portal' }}</span>
                </div>
            </a>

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
                <li class="portal-nav-item {{ request()->routeIs('faculty.requests*') ? 'active' : '' }}">
                    <a href="{{ route('faculty.requests.index', ['locale' => app()->getLocale()]) }}">
                        <i class="fas fa-clipboard-check"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الخدمات الإلكترونية' : 'E-Services' }}</span>
                    </a>
                </li>
                <li class="portal-nav-item">
                    <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}" target="_blank">
                        <i class="fas fa-globe"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'البوابة العامة' : 'Public Site' }}</span>
                    </a>
                </li>
            </ul>

            {{-- User, Notification & Language --}}
            <div class="portal-user-actions">
                {{-- Notifications Bell --}}
                <a href="{{ route('faculty.requests.index', ['locale' => app()->getLocale()]) }}" class="bell-notify-btn" title="{{ app()->getLocale() === 'ar' ? 'الإشعارات وطلبات التحديث' : 'Notifications' }}">
                    <i class="fas fa-bell"></i>
                    @if($pendingReqCount > 0)
                        <span class="notify-badge-count">{{ $pendingReqCount }}</span>
                    @endif
                </a>

                {{-- Language Switcher --}}
                <a href="{{ route('language.switch', ['locale' => app()->getLocale() === 'ar' ? 'en' : 'ar']) }}" class="btn-lang-switch">
                    <i class="fas fa-globe"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'EN' : 'العربية' }}</span>
                </a>

                {{-- User Profile Pill with Logout --}}
                <div style="display:flex; align-items:center; gap:.5rem;">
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
                            <span class="user-pill-role">{{ app()->getLocale() === 'ar' ? ($faculty?->academicRank?->name_ar ?? 'عضو هيئة تدريس') : ($faculty?->academicRank?->name_en ?? 'Faculty Member') }}</span>
                        </div>
                    </a>

                    <form method="POST" action="{{ route('logout', ['locale' => app()->getLocale()]) }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm" title="{{ app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Logout' }}" style="padding:.5rem .75rem; border-radius:10px;">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    {{-- ── Secondary Sub-Navigation for Inner Pages ── --}}
    @if(!request()->routeIs('faculty.dashboard'))
    <nav class="portal-subnav-bar">
        <div class="portal-subnav-container">
            <a href="{{ route('faculty.dashboard', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn">
                <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Dashboard' }}</span>
            </a>
            <span style="color:var(--card-border);">|</span>
            <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.profile.show') ? 'active' : '' }}">
                <i class="fas fa-eye"></i> {{ app()->getLocale() === 'ar' ? 'نظرة عامة' : 'Overview' }}
            </a>
            <a href="{{ route('faculty.profile.personal', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.profile.personal') ? 'active' : '' }}">
                <i class="fas fa-id-badge"></i> {{ app()->getLocale() === 'ar' ? 'البيانات الشخصية' : 'Personal Info' }}
            </a>
            <a href="{{ route('faculty.profile.bio', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.profile.bio') ? 'active' : '' }}">
                <i class="fas fa-align-left"></i> {{ app()->getLocale() === 'ar' ? 'السيرة الذاتية' : 'Biography' }}
            </a>
            <a href="{{ route('faculty.qualifications.index', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.qualifications*') ? 'active' : '' }}">
                <i class="fas fa-graduation-cap"></i> {{ app()->getLocale() === 'ar' ? 'المؤهلات العلمية' : 'Qualifications' }}
            </a>
            <a href="{{ route('faculty.employment.index', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.employment*') ? 'active' : '' }}">
                <i class="fas fa-briefcase"></i> {{ app()->getLocale() === 'ar' ? 'الخبرات المهنية' : 'Employment' }}
            </a>
            <a href="{{ route('faculty.interests', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.interests') ? 'active' : '' }}">
                <i class="fas fa-lightbulb"></i> {{ app()->getLocale() === 'ar' ? 'الاهتمامات البحثية' : 'Interests' }}
            </a>
            <a href="{{ route('faculty.identifiers', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.identifiers') ? 'active' : '' }}">
                <i class="fab fa-orcid"></i> {{ app()->getLocale() === 'ar' ? 'المعرّفات العلمية' : 'Academic IDs' }}
            </a>
            <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.publications*') ? 'active' : '' }}">
                <i class="fas fa-book-open"></i> {{ app()->getLocale() === 'ar' ? 'المنشورات' : 'Publications' }}
            </a>
            <a href="{{ route('faculty.requests.index', ['locale' => app()->getLocale()]) }}" class="subnav-tab-btn {{ request()->routeIs('faculty.requests*') ? 'active' : '' }}">
                <i class="fas fa-paper-plane"></i> {{ app()->getLocale() === 'ar' ? 'طلبات التحديث' : 'Update Requests' }}
            </a>
            <a href="{{ route('faculty.profile.preview', ['locale' => app()->getLocale()]) }}" target="_blank" class="subnav-tab-btn" style="color:var(--primary-gold-hover);">
                <i class="fas fa-external-link-alt"></i> {{ app()->getLocale() === 'ar' ? 'معاينة الملف العام' : 'Preview Public' }}
            </a>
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
        @if($errors->any())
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

    {{-- Footer --}}
    <footer class="portal-footer">
        <div style="display:flex; align-items:center; justify-content:center; gap:.5rem;">
            <i class="fas fa-graduation-cap" style="color:var(--primary-gold); font-size:1.1rem;"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا .. نحو مستقبل أفضل' : 'Al Fajr College of Science and Technology .. Towards a Better Future' }}</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

