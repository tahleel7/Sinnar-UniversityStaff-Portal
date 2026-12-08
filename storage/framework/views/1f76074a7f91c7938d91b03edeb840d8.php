<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'لوحة تحكم عضو هيئة التدريس — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty Dashboard — Al Fajr College'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/faculty-dashboard.css')); ?>?v=<?php echo e(time()); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<?php
    $pct = $completionPercentage ?? ($faculty ? $faculty->calculateCompletionPercentage() : 0);
    $cleanName = preg_replace('/^(د\.|أ\.د\.|دكتور|دكتورة|بروفيسور|أستاذ|م\.)\s+/u', '', $faculty?->full_name_ar ?: ($faculty?->display_name ?: auth()->user()->name));
    $initialChar = mb_substr(trim($cleanName), 0, 1, 'UTF-8');
    $hasPhoto = $faculty?->photo_path && (Storage::disk('public')->exists($faculty->photo_path) || file_exists(public_path('storage/' . $faculty->photo_path)) || file_exists(public_path($faculty->photo_path)));
?>

<div class="faculty-dashboard-container">
    
    
    <section class="dashboard-hero-banner">
        
        <div class="hero-blueprint-grid"></div>

        <div class="hero-banner-inner">
            
            <div class="hero-title-group">
                
                <div class="hero-welcome-badge">
                    <i class="fas fa-sparkles"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'مرحباً بعودتك إلى بوابتك الأكاديمية' : 'Welcome to your Academic Portal'); ?></span>
                </div>

                
                <h1 class="hero-faculty-name">
                    <?php echo e($faculty?->display_name ?? auth()->user()->name); ?>

                </h1>

                
                <div class="hero-academic-meta">
                    
                    <span class="rank-pill">
                        <i class="fas fa-award"></i>
                        <span><?php echo e($faculty?->academicRank ? (app()->getLocale() === 'ar' ? $faculty->academicRank->name_ar : $faculty->academicRank->name_en) : (app()->getLocale() === 'ar' ? 'عضو هيئة تدريس' : 'Faculty Member')); ?></span>
                    </span>

                    
                    <?php if($faculty?->department): ?>
                        <span class="dept-pill">
                            <i class="fas fa-graduation-cap"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? $faculty->department->name_ar : $faculty->department->name_en); ?></span>
                        </span>
                    <?php endif; ?>
                </div>

                
                <p class="hero-faculty-desc">
                    <?php echo e(app()->getLocale() === 'ar'
                        ? 'كلية الفجر للعلوم والتكنولوجيا — منصة متكاملة لإدارة ملفك الأكاديمي، متابعة أبحاثك العلمية المحكمة، وتوثيق مساهماتك العلمية والمؤسسية.'
                        : 'Al Fajr College of Science & Technology — Integrated platform for managing your academic profile, scholarly publications, and institutional contributions.'); ?>

                </p>

                
                <div class="hero-action-buttons">
                    <a href="<?php echo e(route('faculty.profile.show', ['locale' => app()->getLocale()])); ?>" class="hero-btn-solid">
                        <i class="fas fa-user-edit"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'إدارة الملف الأكاديمي' : 'Manage Profile'); ?></span>
                    </a>

                    <a href="<?php echo e(route('faculty.profile.preview', ['locale' => app()->getLocale()])); ?>" target="_blank" class="hero-btn-outline">
                        <i class="fas fa-external-link-alt"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة الملف العام' : 'Public Profile'); ?></span>
                    </a>
                </div>
            </div>

            
            <div class="hero-avatar-wrapper">
                <div class="hero-avatar-circle" title="<?php echo e($faculty?->display_name ?? auth()->user()->name); ?>">
                    <?php if($hasPhoto): ?>
                        <img src="<?php echo e($faculty->photo_url); ?>" alt="<?php echo e($faculty?->display_name ?? auth()->user()->name); ?>" class="hero-avatar-img">
                    <?php else: ?>
                        <div class="hero-avatar-initial">
                            <?php echo e($initialChar ?: 'ف'); ?>

                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="hero-banner-wave">
            <svg viewBox="0 0 1440 80" preserveAspectRatio="none" style="width:100%; height:36px;">
                <path fill="white" d="M0,32 C320,80 720,0 1440,48 L1440,80 L0,80 Z"></path>
            </svg>
        </div>
    </section>

    
    <div class="dashboard-cards-container">
        <section class="gateway-metrics-grid">
            
            
            <a href="<?php echo e(route('faculty.profile.show', ['locale' => app()->getLocale()])); ?>" class="quick-gateway-card card-blue">
                <div class="card-accent-bar"></div>
                <div>
                    <div class="gateway-card-header">
                        <div class="gateway-icon-box">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <div class="gateway-stat-num"><?php echo e($pct); ?>%</div>
                    </div>
                    <div class="gateway-card-body">
                        <h3 class="gateway-title"><?php echo e(app()->getLocale() === 'ar' ? 'ملفي الأكاديمي' : 'Academic Profile'); ?></h3>
                    </div>
                </div>
                <div class="gateway-card-footer">
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة وتعديل الملف' : 'View & Edit Profile'); ?></span>
                    <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>"></i>
                </div>
            </a>

            
            <a href="<?php echo e(route('faculty.qualifications.index', ['locale' => app()->getLocale()])); ?>" class="quick-gateway-card card-indigo">
                <div class="card-accent-bar"></div>
                <div>
                    <div class="gateway-card-header">
                        <div class="gateway-icon-box">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="gateway-stat-num"><?php echo e($qualificationCount ?? 0); ?></div>
                    </div>
                    <div class="gateway-card-body">
                        <h3 class="gateway-title"><?php echo e(app()->getLocale() === 'ar' ? 'المؤهلات والدرجات' : 'Qualifications'); ?></h3>
                    </div>
                </div>
                <div class="gateway-card-footer">
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'إدارة المؤهلات' : 'Manage Degrees'); ?></span>
                    <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>"></i>
                </div>
            </a>

            
            <a href="<?php echo e(route('faculty.publications.index', ['locale' => app()->getLocale()])); ?>" class="quick-gateway-card card-amber">
                <div class="card-accent-bar"></div>
                <div>
                    <div class="gateway-card-header">
                        <div class="gateway-icon-box">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="gateway-stat-num"><?php echo e($publicationCount ?? 0); ?></div>
                    </div>
                    <div class="gateway-card-body">
                        <h3 class="gateway-title"><?php echo e(app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Publications'); ?></h3>
                    </div>
                </div>
                <div class="gateway-card-footer">
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'استعراض الأبحاث' : 'View Research'); ?></span>
                    <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>"></i>
                </div>
            </a>

            
            <a href="<?php echo e(route('faculty.employment.index', ['locale' => app()->getLocale()])); ?>" class="quick-gateway-card card-emerald">
                <div class="card-accent-bar"></div>
                <div>
                    <div class="gateway-card-header">
                        <div class="gateway-icon-box">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="gateway-stat-num"><?php echo e($employmentCount ?? 0); ?></div>
                    </div>
                    <div class="gateway-card-body">
                        <h3 class="gateway-title"><?php echo e(app()->getLocale() === 'ar' ? 'الخبرات والمسيرة المهنية' : 'Career & Experience'); ?></h3>
                    </div>
                </div>
                <div class="gateway-card-footer">
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'إدارة السيرة المهنية' : 'Manage Experience'); ?></span>
                    <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>"></i>
                </div>
            </a>

        </section>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.faculty', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\faculty\dashboard.blade.php ENDPATH**/ ?>