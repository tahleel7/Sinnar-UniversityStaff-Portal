<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() === 'ar' ? 'rtl' : 'ltr'); ?>" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('favicon-32.png')); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo e(asset('favicon-16.png')); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo e(asset('apple-touch-icon.png')); ?>">
    <meta name="theme-color" content="#071f3a">
    <meta name="msapplication-TileColor" content="#071f3a">

    <title><?php echo $__env->yieldContent('title', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين بكلية الفجر للعلوم والتكنولوجيا — منصة متكاملة لإدارة البيانات الأكاديمية والإنتاج البحثي والمشاريع العلمية.' : 'The official Faculty and Researchers Portal of Al Fajr College of Science and Technology.'); ?>">
    <meta name="keywords" content="<?php echo $__env->yieldContent('meta_keywords', app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا, دليل أعضاء هيئة التدريس, أبحاث علمية, باحثين, السودان, التعليم العالي, النشر العلمي, تصنيف الجامعات, Webometrics, QS' : 'Al Fajr College of Science and Technology, Faculty Directory, Researchers, Scientific Research, Academic Publications, Higher Education, Sudan, Webometrics, University Rankings'); ?>">
    <meta name="author" content="<?php echo $__env->yieldContent('meta_author', app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College of Science and Technology'); ?>">
    <meta name="robots" content="<?php echo $__env->yieldContent('meta_robots', 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1'); ?>">
    <link rel="canonical" href="<?php echo $__env->yieldContent('canonical', url()->current()); ?>">

    
    <?php
        $currentRouteName = Route::currentRouteName();
        $currentRouteParams = Route::current() ? Route::current()->parameters() : [];
        $arAltUrl = $currentRouteName ? route($currentRouteName, array_merge($currentRouteParams, ['locale' => 'ar'])) : url('/ar');
        $enAltUrl = $currentRouteName ? route($currentRouteName, array_merge($currentRouteParams, ['locale' => 'en'])) : url('/en');
    ?>
    <link rel="alternate" hreflang="ar" href="<?php echo e($arAltUrl); ?>">
    <link rel="alternate" hreflang="en" href="<?php echo e($enAltUrl); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo e($arAltUrl); ?>">

    
    <meta property="og:type" content="<?php echo $__env->yieldContent('og_type', 'website'); ?>">
    <meta property="og:site_name" content="<?php echo e(app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College of Science and Technology'); ?>">
    <meta property="og:title" content="<?php echo $__env->yieldContent('title', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology'); ?>">
    <meta property="og:description" content="<?php echo $__env->yieldContent('meta_description', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين بكلية الفجر للعلوم والتكنولوجيا — منصة متكاملة لإدارة البيانات الأكاديمية والإنتاج البحثي والمشاريع العلمية.' : 'The official Faculty and Researchers Portal of Al Fajr College of Science and Technology.'); ?>">
    <meta property="og:url" content="<?php echo $__env->yieldContent('canonical', url()->current()); ?>">
    <meta property="og:image" content="<?php echo $__env->yieldContent('og_image', asset('images/og-social-banner.jpg')); ?>">
    <meta property="og:image:alt" content="<?php echo e(app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا — بوابة أعضاء هيئة التدريس والباحثين' : 'Al Fajr College of Science and Technology — Faculty Portal'); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="<?php echo e(app()->getLocale() === 'ar' ? 'ar_SD' : 'en_US'); ?>">
    <meta property="og:locale:alternate" content="<?php echo e(app()->getLocale() === 'ar' ? 'en_US' : 'ar_SD'); ?>">

    
    <meta name="twitter:card" content="<?php echo $__env->yieldContent('twitter_card', 'summary_large_image'); ?>">
    <meta name="twitter:title" content="<?php echo $__env->yieldContent('title', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology'); ?>">
    <meta name="twitter:description" content="<?php echo $__env->yieldContent('meta_description', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين بكلية الفجر للعلوم والتكنولوجيا.' : 'The official Faculty and Researchers Portal of Al Fajr College of Science and Technology.'); ?>">
    <meta name="twitter:image" content="<?php echo $__env->yieldContent('og_image', asset('images/og-social-banner.jpg')); ?>">
    <meta name="twitter:image:alt" content="<?php echo e(app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College of Science and Technology'); ?>">

    
    <?php echo $__env->yieldPushContent('head_meta'); ?>

    
    <?php echo $__env->yieldPushContent('schema'); ?>

    
    
    <link rel="preload" as="image" href="<?php echo e(asset('images/fajr-logo.png')); ?>" fetchpriority="high">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800;900&family=Fira+Code:wght@500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <link rel="stylesheet" href="<?php echo e(asset('css/layout-app.css')); ?>?v=<?php echo e(filemtime(public_path('css/layout-app.css'))); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/footer.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

    
    <div class="neelain-topbar">
        <div class="neelain-topbar-container">
            
            <ul class="neelain-portals-links">
                <li>
                    <span class="active-portal"><?php echo e(app()->getLocale() === 'ar' ? 'بوابة التدريس والبحوث' : 'Faculty Portal'); ?></span>
                </li>
                <li>
                    <a href="http://sjhs.fajr.edu.sd/index.php/sjhs" target="_blank"><?php echo e(app()->getLocale() === 'ar' ? 'المجلات العلمية' : 'Scientific Journals'); ?></a>
                </li>
                <li>
                    <a href="https://c97.lon.cloudhosting.net:2096/webmaillogout.cgi" target="_blank"><?php echo e(app()->getLocale() === 'ar' ? 'البريد الجامعي' : 'Webmail'); ?></a>
                </li>
                <li>
                    <a href="https://el.fajr.edu.sd/" target="_blank"><?php echo e(app()->getLocale() === 'ar' ? 'التعليم الإلكتروني' : 'E-Learning'); ?></a>
                </li>
                <li>
                    <a href="https://fajr.edu.sd/<?php echo e(app()->getLocale()); ?>" target="_blank"><?php echo e(app()->getLocale() === 'ar' ? 'الموقع الرئيسي' : 'Main Site'); ?></a>
                </li>
            </ul>

            
            <div class="neelain-topbar-right">
                <div class="neelain-social-group">
                    <a href="https://www.facebook.com/fajrcollege?mibextid=LQQJ4d" target="_blank" class="neelain-social-circle" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://wa.me/249122009545" target="_blank" class="neelain-social-circle" title="WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>

                
                <a href="<?php echo e(route('language.switch', ['locale' => app()->getLocale() === 'ar' ? 'en' : 'ar'])); ?>" class="neelain-lang-btn">
                    <i class="fas fa-globe"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'English' : 'العربية'); ?></span>
                    <i class="fas fa-chevron-down" style="font-size:0.7rem; opacity:0.8;"></i>
                </a>
            </div>
        </div>
    </div>

    
    <nav class="fajr-navbar">
        <div class="fajr-nav-container">
            
            <a href="<?php echo e(route('public.home', ['locale' => app()->getLocale()])); ?>" class="fajr-brand">
                <img src="<?php echo e(asset('images/fajr-logo.png')); ?>" alt="Al Fajr College of Science & Technology" class="fajr-logo-img">
                <div class="fajr-brand-text">
                    <span class="fajr-brand-title"><?php echo e(app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين' : 'Faculty & Researchers Portal'); ?></span>
                    <span class="fajr-brand-subtitle"><?php echo e(app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al-Fajr College of Science & Technology'); ?></span>
                </div>
            </a>

            
            <ul class="fajr-nav-menu" id="fajrNavMenu">
                <li>
                    <a href="<?php echo e(route('public.home', ['locale' => app()->getLocale()])); ?>" class="fajr-nav-link <?php echo e(request()->routeIs('public.home') ? 'active' : ''); ?>">
                        <i class="fas fa-home"></i>
                        <?php echo e(app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home'); ?>

                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('public.faculty.index', ['locale' => app()->getLocale()])); ?>" class="fajr-nav-link <?php echo e(request()->routeIs('public.faculty*') ? 'active' : ''); ?>">
                        <?php echo e(app()->getLocale() === 'ar' ? 'دليل أعضاء التدريس' : 'Faculty Directory'); ?>

                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('public.departments.index', ['locale' => app()->getLocale()])); ?>" class="fajr-nav-link <?php echo e(request()->routeIs('public.departments*') ? 'active' : ''); ?>">
                        <?php echo e(app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs'); ?>

                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('public.publications.index', ['locale' => app()->getLocale()])); ?>" class="fajr-nav-link <?php echo e(request()->routeIs('public.publications*') ? 'active' : ''); ?>">
                        <?php echo e(app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Research & Publications'); ?>

                    </a>
                </li>
            </ul>

            
            <div class="fajr-nav-actions">

            
            <button class="fajr-nav-toggle" id="navToggleBtn" aria-label="Toggle Navigation" aria-expanded="false" onclick="(function(){var m=document.getElementById('fajrNavMenu');var o=m.classList.toggle('open');document.getElementById('navToggleBtn').setAttribute('aria-expanded',o?'true':'false');})()">
                <i class="fas fa-bars"></i>
            </button>
                <a href="<?php echo e(route('language.switch', ['locale' => app()->getLocale() === 'ar' ? 'en' : 'ar'])); ?>" class="btn-lang-pill">
                    <i class="fas fa-globe"></i>
                    <?php echo e(app()->getLocale() === 'ar' ? 'EN' : 'العربية'); ?>

                </a>

                <?php if(auth()->guard()->check()): ?>
                    <div style="display:inline-flex; align-items:center; gap:.5rem;">
                        <a href="<?php echo e(auth()->user()->isSuperAdmin() ? route('admin.dashboard', ['locale' => app()->getLocale()]) : route('faculty.dashboard', ['locale' => app()->getLocale()])); ?>" class="btn-fajr-gold">
                            <i class="fas fa-user-circle"></i>
                            <?php echo e(app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard'); ?>

                        </a>
                        <form method="POST" action="<?php echo e(route('logout', ['locale' => app()->getLocale()])); ?>" style="margin:0; display:inline;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-outline btn-sm" title="<?php echo e(app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Logout'); ?>" style="padding:.55rem .85rem; border-radius:var(--radius-pill); color:var(--primary-navy); border:1.5px solid var(--card-border); background:var(--white); cursor:pointer;">
                                <i class="fas fa-sign-out-alt"></i>
                                <span style="font-size:.82rem; font-weight:700;"><?php echo e(app()->getLocale() === 'ar' ? 'خروج' : 'Logout'); ?></span>
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e(route('login', ['locale' => app()->getLocale()])); ?>" class="btn-fajr-gold">
                        <i class="fas fa-sign-in-alt"></i>
                        <?php echo e(app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Sign In'); ?>

                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    
    <main style="flex: 1;">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>

    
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
<?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\layouts\app.blade.php ENDPATH**/ ?>