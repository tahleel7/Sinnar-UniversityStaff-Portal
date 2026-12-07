<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Favicon & App Icons --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <meta name="theme-color" content="#071f3a">
    <meta name="msapplication-TileColor" content="#071f3a">

    <title>@yield('title', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology')</title>
    <meta name="description" content="@yield('meta_description', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين بكلية الفجر للعلوم والتكنولوجيا — منصة متكاملة لإدارة البيانات الأكاديمية والإنتاج البحثي والمشاريع العلمية.' : 'The official Faculty and Researchers Portal of Al Fajr College of Science and Technology.')">
    <meta name="keywords" content="@yield('meta_keywords', app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا, دليل أعضاء هيئة التدريس, أبحاث علمية, باحثين, السودان, التعليم العالي, النشر العلمي, تصنيف الجامعات, Webometrics, QS' : 'Al Fajr College of Science and Technology, Faculty Directory, Researchers, Scientific Research, Academic Publications, Higher Education, Sudan, Webometrics, University Rankings')">
    <meta name="author" content="@yield('meta_author', app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College of Science and Technology')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Multilingual Alternates for Google & Webometrics --}}
    @php
        $currentRouteName = Route::currentRouteName();
        $currentRouteParams = Route::current() ? Route::current()->parameters() : [];
        $arAltUrl = $currentRouteName ? route($currentRouteName, array_merge($currentRouteParams, ['locale' => 'ar'])) : url('/ar');
        $enAltUrl = $currentRouteName ? route($currentRouteName, array_merge($currentRouteParams, ['locale' => 'en'])) : url('/en');
    @endphp
    <link rel="alternate" hreflang="ar" href="{{ $arAltUrl }}">
    <link rel="alternate" hreflang="en" href="{{ $enAltUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $arAltUrl }}">

    {{-- Open Graph / Facebook (Social & Institutional Meta) --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College of Science and Technology' }}">
    <meta property="og:title" content="@yield('title', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology')">
    <meta property="og:description" content="@yield('meta_description', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين بكلية الفجر للعلوم والتكنولوجيا — منصة متكاملة لإدارة البيانات الأكاديمية والإنتاج البحثي والمشاريع العلمية.' : 'The official Faculty and Researchers Portal of Al Fajr College of Science and Technology.')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/og-social-banner.jpg'))">
    <meta property="og:image:alt" content="{{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا — بوابة أعضاء هيئة التدريس والباحثين' : 'Al Fajr College of Science and Technology — Faculty Portal' }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="{{ app()->getLocale() === 'ar' ? 'ar_SD' : 'en_US' }}">
    <meta property="og:locale:alternate" content="{{ app()->getLocale() === 'ar' ? 'en_US' : 'ar_SD' }}">

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="@yield('twitter_card', 'summary_large_image')">
    <meta name="twitter:title" content="@yield('title', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology')">
    <meta name="twitter:description" content="@yield('meta_description', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين بكلية الفجر للعلوم والتكنولوجيا.' : 'The official Faculty and Researchers Portal of Al Fajr College of Science and Technology.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-social-banner.jpg'))">
    <meta name="twitter:image:alt" content="{{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College of Science and Technology' }}">

    {{-- Academic Citation & Custom Metadata (Highwire Press / Google Scholar) --}}
    @stack('head_meta')

    {{-- Schema.org Structured Data (JSON-LD) --}}
    @stack('schema')

    {{-- Google Fonts: Exact match with fath-school.online (Cairo, Tajawal, Plus Jakarta Sans, Fira Code) --}}
    {{-- Preload logo for LCP optimization --}}
    <link rel="preload" as="image" href="{{ asset('images/fajr-logo.png') }}" fetchpriority="high">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800;900&family=Fira+Code:wght@500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/layout-app.css') }}?v={{ filemtime(public_path('css/layout-app.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    @stack('styles')
</head>
<body>

    {{-- ── Top Utility Bar: Neelain University Style ── --}}
    <div class="neelain-topbar">
        <div class="neelain-topbar-container">
            {{-- Left/Start: University Portals Links separated by vertical pipes --}}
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

            {{-- Right/End: Social Icons + Language Switcher --}}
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

    {{-- ── Top Navigation Bar (matching image 2) ── --}}
    <nav class="fajr-navbar">
        <div class="fajr-nav-container">
            {{-- Right: Official Logo and College Name --}}
            <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}" class="fajr-brand">
                <img src="{{ asset('images/fajr-logo.png') }}" alt="Al Fajr College of Science & Technology" class="fajr-logo-img">
                <div class="fajr-brand-text">
                    <span class="fajr-brand-title">{{ app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين' : 'Faculty & Researchers Portal' }}</span>
                    <span class="fajr-brand-subtitle">{{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al-Fajr College of Science & Technology' }}</span>
                </div>
            </a>

            {{-- Center: Links --}}
            <ul class="fajr-nav-menu" id="fajrNavMenu">
                <li>
                    <a href="{{ route('public.home', ['locale' => app()->getLocale()]) }}" class="fajr-nav-link {{ request()->routeIs('public.home') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        {{ app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home' }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('public.faculty.index', ['locale' => app()->getLocale()]) }}" class="fajr-nav-link {{ request()->routeIs('public.faculty*') ? 'active' : '' }}">
                        {{ app()->getLocale() === 'ar' ? 'دليل أعضاء التدريس' : 'Faculty Directory' }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('public.departments.index', ['locale' => app()->getLocale()]) }}" class="fajr-nav-link {{ request()->routeIs('public.departments*') ? 'active' : '' }}">
                        {{ app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs' }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('public.publications.index', ['locale' => app()->getLocale()]) }}" class="fajr-nav-link {{ request()->routeIs('public.publications*') ? 'active' : '' }}">
                        {{ app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Research & Publications' }}
                    </a>
                </li>
            </ul>

            {{-- Left: Language Switcher & Login Button --}}
            <div class="fajr-nav-actions">

            {{-- Mobile Hamburger Toggle --}}
            <button class="fajr-nav-toggle" id="navToggleBtn" aria-label="Toggle Navigation" aria-expanded="false" onclick="(function(){var m=document.getElementById('fajrNavMenu');var o=m.classList.toggle('open');document.getElementById('navToggleBtn').setAttribute('aria-expanded',o?'true':'false');})()">
                <i class="fas fa-bars"></i>
            </button>
                <a href="{{ route('language.switch', ['locale' => app()->getLocale() === 'ar' ? 'en' : 'ar']) }}" class="btn-lang-pill">
                    <i class="fas fa-globe"></i>
                    {{ app()->getLocale() === 'ar' ? 'EN' : 'العربية' }}
                </a>

                @auth
                    <div style="display:inline-flex; align-items:center; gap:.5rem;">
                        <a href="{{ auth()->user()->isSuperAdmin() ? route('admin.dashboard', ['locale' => app()->getLocale()]) : route('faculty.dashboard', ['locale' => app()->getLocale()]) }}" class="btn-fajr-gold">
                            <i class="fas fa-user-circle"></i>
                            {{ app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard' }}
                        </a>
                        <form method="POST" action="{{ route('logout', ['locale' => app()->getLocale()]) }}" style="margin:0; display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm" title="{{ app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Logout' }}" style="padding:.55rem .85rem; border-radius:var(--radius-pill); color:var(--primary-navy); border:1.5px solid var(--card-border); background:var(--white); cursor:pointer;">
                                <i class="fas fa-sign-out-alt"></i>
                                <span style="font-size:.82rem; font-weight:700;">{{ app()->getLocale() === 'ar' ? 'خروج' : 'Logout' }}</span>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login', ['locale' => app()->getLocale()]) }}" class="btn-fajr-gold">
                        <i class="fas fa-sign-in-alt"></i>
                        {{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Sign In' }}
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Main Content Slot --}}
    <main style="flex: 1;">
        @yield('content')
    </main>

    {{-- Global University Standard Footer --}}
    @include('partials.footer')

    @stack('scripts')

    {{-- Global Dynamic Scroll Reveal & Card Elevation (united.sd style) --}}
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const cards = Array.from(document.querySelectorAll(
            '.quick-gateway-card, .fajr-member-box, .faculty-member-card-luxury, .dept-card-item, .dept-card-box, .pub-clean-card, .pub-item-card, .faculty-card, .profile-content-card'
        ));
        const headers = Array.from(document.querySelectorAll('.portal-section-header'));

        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduced || !('IntersectionObserver' in window)) {
            cards.forEach((el) => el.classList.add('is-visible'));
            headers.forEach((el) => el.classList.add('is-visible'));
            return;
        }

        cards.forEach((card, i) => {
            card.classList.add('fajr-anim-card');
            card.style.transitionDelay = ((i % 3) * 85) + 'ms';
        });
        headers.forEach((h) => h.classList.add('fajr-anim-header'));

        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -25px 0px' });

        cards.forEach((c) => revealObserver.observe(c));
        headers.forEach((h) => revealObserver.observe(h));

        if (window.innerWidth <= 992) {
            const focusObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    entry.target.classList.toggle('is-in-focus', entry.isIntersecting);
                });
            }, { threshold: 0.55, rootMargin: '-12% 0px -12% 0px' });

            cards.forEach((c) => focusObserver.observe(c));
        }
    });
    </script>
</body>
</html>
