<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>" dir="<?php echo e(app()->getLocale() === 'ar' ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology'); ?></title>

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800;900&family=Fira+Code:wght@500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <link rel="stylesheet" href="<?php echo e(asset('css/layout-faculty.css')); ?>?v=<?php echo e(filemtime(public_path('css/layout-faculty.css'))); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/footer.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

    <?php
        $faculty = auth()->user()?->facultyMember;
        $pct = $faculty ? $faculty->calculateCompletionPercentage() : 0;
    ?>

    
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

    
    <header class="fajr-topbar">
        <div class="fajr-topbar-inner">
            
            <a href="<?php echo e(route('faculty.dashboard', ['locale' => app()->getLocale()])); ?>" class="portal-brand-block">
                <img src="<?php echo e(asset('images/fajr-logo.png')); ?>" alt="<?php echo e(app()->getLocale() === 'ar' ? 'شعار كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College Logo'); ?>" class="brand-logo-img">
                <div class="brand-text-col">
                    <span class="brand-portal-title"><?php echo e(app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين' : 'Faculty & Researchers Portal'); ?></span>
                    <span class="brand-college-sub"><?php echo e(app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College of Science and Technology'); ?></span>
                </div>
            </a>

            
            <button class="faculty-nav-toggle" id="facultyNavToggle" aria-label="Toggle Navigation"
                onclick="(function(){var d=document.getElementById('facultyNavMobile');var o=d.classList.toggle('open');document.getElementById('facultyNavToggle').setAttribute('aria-expanded',o?'true':'false');})()">
                <i class="fas fa-bars"></i>
            </button>

            
            <ul class="portal-nav-pills">
                <li class="portal-nav-item <?php echo e(request()->routeIs('faculty.dashboard') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('faculty.dashboard', ['locale' => app()->getLocale()])); ?>">
                        <i class="fas fa-home"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'الرئيسية' : 'Dashboard'); ?></span>
                    </a>
                </li>
                <li class="portal-nav-item <?php echo e(request()->routeIs('faculty.profile*') || request()->routeIs('faculty.qualifications*') || request()->routeIs('faculty.employment*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('faculty.profile.show', ['locale' => app()->getLocale()])); ?>">
                        <i class="fas fa-id-card"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'البيانات الأكاديمية' : 'Academic Profile'); ?></span>
                    </a>
                </li>
                <li class="portal-nav-item <?php echo e(request()->routeIs('faculty.publications*') || request()->routeIs('faculty.interests*') || request()->routeIs('faculty.identifiers*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('faculty.publications.index', ['locale' => app()->getLocale()])); ?>">
                        <i class="fas fa-microscope"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'البحث العلمي' : 'Research'); ?></span>
                    </a>
                </li>
                <?php if(auth()->check() && (auth()->user()->isProgramCoordinator() || auth()->user()->isSuperAdmin())): ?>
                <li class="portal-nav-item <?php echo e(request()->routeIs('admin*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('admin.dashboard', ['locale' => app()->getLocale()])); ?>">
                        <i class="fas fa-gauge-high" style="color:#0284c7;"></i>
                        <span><?php echo e(auth()->user()->isSuperAdmin() ? (app()->getLocale() === 'ar' ? 'لوحة إدارة النظام' : 'Admin Portal') : (app()->getLocale() === 'ar' ? 'لوحة إدارة البرنامج' : 'Program Portal')); ?></span>
                    </a>
                </li>
                <?php endif; ?>
                <li class="portal-nav-item">
                    <a href="https://fajr.edu.sd/<?php echo e(app()->getLocale()); ?>" target="_blank">
                        <i class="fas fa-external-link-alt"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'الموقع الرئيسي' : 'Main Website'); ?></span>
                    </a>
                </li>
            </ul>

            
            <ul class="portal-nav-mobile" id="facultyNavMobile">
                <li class="portal-nav-item <?php echo e(request()->routeIs('faculty.dashboard') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('faculty.dashboard', ['locale' => app()->getLocale()])); ?>">
                        <i class="fas fa-home"></i><span><?php echo e(app()->getLocale() === 'ar' ? 'الرئيسية' : 'Dashboard'); ?></span>
                    </a>
                </li>
                <li class="portal-nav-item <?php echo e(request()->routeIs('faculty.profile*','faculty.qualifications*','faculty.employment*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('faculty.profile.show', ['locale' => app()->getLocale()])); ?>">
                        <i class="fas fa-id-card"></i><span><?php echo e(app()->getLocale() === 'ar' ? 'البيانات الأكاديمية' : 'Academic Profile'); ?></span>
                    </a>
                </li>
                <li class="portal-nav-item <?php echo e(request()->routeIs('faculty.publications*','faculty.interests*','faculty.identifiers*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('faculty.publications.index', ['locale' => app()->getLocale()])); ?>">
                        <i class="fas fa-microscope"></i><span><?php echo e(app()->getLocale() === 'ar' ? 'البحث العلمي' : 'Research'); ?></span>
                    </a>
                </li>
                <?php if(auth()->check() && (auth()->user()->isProgramCoordinator() || auth()->user()->isSuperAdmin())): ?>
                <li class="portal-nav-item <?php echo e(request()->routeIs('admin*') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('admin.dashboard', ['locale' => app()->getLocale()])); ?>">
                        <i class="fas fa-gauge-high"></i><span><?php echo e(auth()->user()->isSuperAdmin() ? (app()->getLocale() === 'ar' ? 'لوحة الإدارة' : 'Admin') : (app()->getLocale() === 'ar' ? 'لوحة البرنامج' : 'Program')); ?></span>
                    </a>
                </li>
                <?php endif; ?>
                <li class="portal-nav-item">
                    <a href="https://fajr.edu.sd/<?php echo e(app()->getLocale()); ?>" target="_blank">
                        <i class="fas fa-external-link-alt"></i><span><?php echo e(app()->getLocale() === 'ar' ? 'الموقع الرئيسي' : 'Main Website'); ?></span>
                    </a>
                </li>
            </ul>

            
            <div class="portal-user-actions">
                
                <div style="display:flex; align-items:center; gap:.65rem;">
                    <a href="<?php echo e(route('faculty.profile.show', ['locale' => app()->getLocale()])); ?>" class="user-profile-pill">
                        <?php if($faculty?->photo_path): ?>
                            <img src="<?php echo e(Storage::url($faculty->photo_path)); ?>" alt="" class="user-pill-avatar">
                        <?php else: ?>
                            <div class="user-pill-avatar">
                                <?php echo e(Str::upper(Str::substr(auth()->user()->name ?? 'ف', 0, 1))); ?>

                            </div>
                        <?php endif; ?>
                        <div class="user-pill-info">
                            <span class="user-pill-name"><?php echo e($faculty?->display_name ?? auth()->user()->name); ?></span>
                            <span class="user-pill-role">
                                <?php if(auth()->user()->isSuperAdmin()): ?>
                                    <?php echo e(app()->getLocale() === 'ar' ? 'مدير النظام' : 'System Administrator'); ?>

                                <?php elseif(auth()->user()->hasRole('program_coordinator')): ?>
                                    <?php $uDepts = auth()->user()->getManagedDepartmentsList(); ?>
                                    <?php if($uDepts->count() > 1): ?>
                                        <?php echo e(app()->getLocale() === 'ar' ? ('منسق: ' . $uDepts->pluck('name_ar')->implode(' + ')) : ('Coordinator: ' . $uDepts->pluck('name_en')->implode(' + '))); ?>

                                    <?php elseif($uDepts->isNotEmpty()): ?>
                                        <?php echo e(app()->getLocale() === 'ar' ? ('منسق ' . $uDepts->first()->name_ar) : ('Coordinator - ' . $uDepts->first()->name_en)); ?>

                                    <?php else: ?>
                                        <?php echo e(app()->getLocale() === 'ar' ? 'منسق البرنامج' : 'Program Coordinator'); ?>

                                    <?php endif; ?>
                                <?php else: ?>
                                    <?php echo e(app()->getLocale() === 'ar' ? ($faculty?->academicRank?->name_ar ?? 'عضو هيئة تدريس') : ($faculty?->academicRank?->name_en ?? 'Faculty Member')); ?>

                                <?php endif; ?>
                            </span>
                        </div>
                    </a>

                    <form method="POST" action="<?php echo e(route('logout', ['locale' => app()->getLocale()])); ?>" style="margin:0;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn-nav-logout" title="<?php echo e(app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Logout'); ?>">
                            <i class="fas fa-sign-out-alt" style="<?php echo e(app()->getLocale() === 'ar' ? 'transform:scaleX(-1);' : ''); ?>"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'خروج' : 'Logout'); ?></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    
    <?php if(!request()->routeIs('faculty.dashboard')): ?>
    <nav class="portal-subnav-bar">
        <div class="portal-subnav-container">
            <?php if(request()->routeIs('faculty.profile*') || request()->routeIs('faculty.qualifications*') || request()->routeIs('faculty.employment*')): ?>
                
                <div class="subnav-tabs-group">
                    <a href="<?php echo e(route('faculty.profile.show', ['locale' => app()->getLocale()])); ?>" class="subnav-tab-btn <?php echo e(request()->routeIs('faculty.profile.show') ? 'active' : ''); ?>">
                        <i class="fas fa-eye"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'نظرة عامة' : 'Overview'); ?></span>
                    </a>
                    <a href="<?php echo e(route('faculty.profile.personal', ['locale' => app()->getLocale()])); ?>" class="subnav-tab-btn <?php echo e(request()->routeIs('faculty.profile.personal') ? 'active' : ''); ?>">
                        <i class="fas fa-id-badge"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'البيانات الشخصية' : 'Personal Info'); ?></span>
                    </a>
                    <a href="<?php echo e(route('faculty.profile.bio', ['locale' => app()->getLocale()])); ?>" class="subnav-tab-btn <?php echo e(request()->routeIs('faculty.profile.bio') ? 'active' : ''); ?>">
                        <i class="fas fa-align-left"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'السيرة الذاتية' : 'Biography'); ?></span>
                    </a>
                    <a href="<?php echo e(route('faculty.qualifications.index', ['locale' => app()->getLocale()])); ?>" class="subnav-tab-btn <?php echo e(request()->routeIs('faculty.qualifications*') ? 'active' : ''); ?>">
                        <i class="fas fa-graduation-cap"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'المؤهلات العلمية' : 'Qualifications'); ?></span>
                    </a>
                    <a href="<?php echo e(route('faculty.employment.index', ['locale' => app()->getLocale()])); ?>" class="subnav-tab-btn <?php echo e(request()->routeIs('faculty.employment*') ? 'active' : ''); ?>">
                        <i class="fas fa-briefcase"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'الخبرات المهنية' : 'Employment'); ?></span>
                    </a>
                </div>
                <div class="subnav-actions-group">
                    <a href="<?php echo e(route('faculty.profile.preview', ['locale' => app()->getLocale()])); ?>" target="_blank" class="subnav-action-btn">
                        <i class="fas fa-external-link-alt"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة الملف العام' : 'Public Profile'); ?></span>
                    </a>
                </div>

            <?php elseif(request()->routeIs('faculty.publications*') || request()->routeIs('faculty.interests*') || request()->routeIs('faculty.identifiers*')): ?>
                
                <div class="subnav-tabs-group">
                    <a href="<?php echo e(route('faculty.publications.index', ['locale' => app()->getLocale()])); ?>" class="subnav-tab-btn <?php echo e(request()->routeIs('faculty.publications*') ? 'active' : ''); ?>">
                        <i class="fas fa-book-open"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'الإنتاج والمنشورات' : 'Publications'); ?></span>
                    </a>
                    <a href="<?php echo e(route('faculty.interests', ['locale' => app()->getLocale()])); ?>" class="subnav-tab-btn <?php echo e(request()->routeIs('faculty.interests*') ? 'active' : ''); ?>">
                        <i class="fas fa-lightbulb"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'الاهتمامات البحثية' : 'Interests'); ?></span>
                    </a>
                    <a href="<?php echo e(route('faculty.identifiers', ['locale' => app()->getLocale()])); ?>" class="subnav-tab-btn <?php echo e(request()->routeIs('faculty.identifiers*') ? 'active' : ''); ?>">
                        <i class="fab fa-orcid"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'المعرّفات العلمية' : 'Academic IDs'); ?></span>
                    </a>
                </div>
                <div class="subnav-actions-group">
                    <a href="<?php echo e(route('faculty.publications.create', ['locale' => app()->getLocale()])); ?>" class="subnav-action-btn">
                        <i class="fas fa-plus"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'إضافة بحث جديد' : 'Add Publication'); ?></span>
                    </a>
                </div>

            <?php else: ?>
                
                <div class="subnav-tabs-group">
                    <a href="<?php echo e(route('faculty.dashboard', ['locale' => app()->getLocale()])); ?>" class="subnav-tab-btn">
                        <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'العودة للوحة التحكم' : 'Back to Dashboard'); ?></span>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </nav>
    <?php endif; ?>

    
    <main class="portal-container">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle" style="margin-top:.15rem;"></i> <span><?php echo e(session('success')); ?></span></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle" style="margin-top:.15rem;"></i> <span><?php echo e(session('error')); ?></span></div>
        <?php endif; ?>
        <?php if(session('warning')): ?>
            <div class="alert alert-warning"><i class="fas fa-exclamation-triangle" style="margin-top:.15rem;"></i> <span><?php echo e(session('warning')); ?></span></div>
        <?php endif; ?>
        <?php if(isset($errors) && $errors->any()): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle" style="margin-top:.15rem;"></i>
                <div>
                    <strong><?php echo e(app()->getLocale() === 'ar' ? 'يرجى مراجعة وتصحيح الحقول التالية:' : 'Please review and fix the following errors:'); ?></strong>
                    <ul style="margin:.5rem 0 0 1rem; font-size:.85rem;">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>

<?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\layouts\faculty.blade.php ENDPATH**/ ?>