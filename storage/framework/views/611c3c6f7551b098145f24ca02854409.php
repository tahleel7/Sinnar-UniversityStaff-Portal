<aside class="sidebar">
    <div class="sidebar-header">
        <img src="<?php echo e($faculty->photo_url); ?>" alt="" class="sidebar-avatar">
        <div class="sidebar-name"><?php echo e(app()->getLocale() === 'ar' ? $faculty->full_name_ar : $faculty->full_name_en); ?></div>
        <div class="sidebar-rank"><?php echo e(app()->getLocale() === 'ar' ? $faculty->academicRank->name_ar : $faculty->academicRank->name_en); ?></div>
    </div>
    <nav class="sidebar-nav" aria-label="Portal navigation">
        <a href="<?php echo e(route('faculty.dashboard', ['locale' => app()->getLocale()])); ?>"
           class="<?php echo e(request()->routeIs('faculty.dashboard') ? 'active' : ''); ?>">
            <i class="fas fa-tachometer-alt"></i>
            <?php echo e(app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard'); ?>

        </a>

        <div class="sidebar-divider"></div>
        <div style="padding:.25rem 1rem; font-size:.7rem; font-weight:700; color:var(--gray-400); text-transform:uppercase; letter-spacing:.06em;">
            <?php echo e(app()->getLocale() === 'ar' ? 'الملف الشخصي' : 'Profile'); ?>

        </div>

        <a href="<?php echo e(route('faculty.profile.personal', ['locale' => app()->getLocale()])); ?>"
           class="<?php echo e(request()->routeIs('faculty.profile.personal') ? 'active' : ''); ?>">
            <i class="fas fa-user"></i> <?php echo e(app()->getLocale() === 'ar' ? 'المعلومات الشخصية' : 'Personal Info'); ?>

        </a>
        <a href="<?php echo e(route('faculty.profile.bio', ['locale' => app()->getLocale()])); ?>"
           class="<?php echo e(request()->routeIs('faculty.profile.bio') ? 'active' : ''); ?>">
            <i class="fas fa-align-left"></i> <?php echo e(app()->getLocale() === 'ar' ? 'السيرة الذاتية' : 'Biography'); ?>

        </a>
        <a href="<?php echo e(route('faculty.profile.academic', ['locale' => app()->getLocale()])); ?>"
           class="<?php echo e(request()->routeIs('faculty.profile.academic') ? 'active' : ''); ?>">
            <i class="fas fa-id-badge"></i> <?php echo e(app()->getLocale() === 'ar' ? 'البيانات الأكاديمية' : 'Academic Data'); ?>

        </a>

        <div class="sidebar-divider"></div>
        <div style="padding:.25rem 1rem; font-size:.7rem; font-weight:700; color:var(--gray-400); text-transform:uppercase; letter-spacing:.06em;">
            <?php echo e(app()->getLocale() === 'ar' ? 'السجل الأكاديمي' : 'Academic Record'); ?>

        </div>

        <a href="<?php echo e(route('faculty.qualifications.index', ['locale' => app()->getLocale()])); ?>"
           class="<?php echo e(request()->routeIs('faculty.qualifications.*') ? 'active' : ''); ?>">
            <i class="fas fa-graduation-cap"></i> <?php echo e(app()->getLocale() === 'ar' ? 'المؤهلات العلمية' : 'Qualifications'); ?>

        </a>
        <a href="<?php echo e(route('faculty.employment.index', ['locale' => app()->getLocale()])); ?>"
           class="<?php echo e(request()->routeIs('faculty.employment.*') ? 'active' : ''); ?>">
            <i class="fas fa-briefcase"></i> <?php echo e(app()->getLocale() === 'ar' ? 'السيرة الوظيفية' : 'Employment History'); ?>

        </a>
        <a href="<?php echo e(route('faculty.interests', ['locale' => app()->getLocale()])); ?>"
           class="<?php echo e(request()->routeIs('faculty.interests') ? 'active' : ''); ?>">
            <i class="fas fa-flask"></i> <?php echo e(app()->getLocale() === 'ar' ? 'الاهتمامات البحثية' : 'Research Interests'); ?>

        </a>
        <a href="<?php echo e(route('faculty.identifiers', ['locale' => app()->getLocale()])); ?>"
           class="<?php echo e(request()->routeIs('faculty.identifiers') ? 'active' : ''); ?>">
            <i class="fas fa-id-card"></i> <?php echo e(app()->getLocale() === 'ar' ? 'المعرّفات الأكاديمية' : 'Academic Identifiers'); ?>

        </a>

        <div class="sidebar-divider"></div>
        <div style="padding:.25rem 1rem; font-size:.7rem; font-weight:700; color:var(--gray-400); text-transform:uppercase; letter-spacing:.06em;">
            <?php echo e(app()->getLocale() === 'ar' ? 'البحث العلمي' : 'Research'); ?>

        </div>

        <a href="<?php echo e(route('faculty.publications.index', ['locale' => app()->getLocale()])); ?>"
           class="<?php echo e(request()->routeIs('faculty.publications.*') ? 'active' : ''); ?>">
            <i class="fas fa-book-open"></i> <?php echo e(app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Publications'); ?>

        </a>

        <div class="sidebar-divider"></div>

        <a href="<?php echo e(route('faculty.profile.preview', ['locale' => app()->getLocale()])); ?>" style="color:var(--gold) !important;">
            <i class="fas fa-eye"></i> <?php echo e(app()->getLocale() === 'ar' ? 'معاينة الملف' : 'Preview Profile'); ?>

        </a>
    </nav>
</aside>
<?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\faculty\partials\sidebar.blade.php ENDPATH**/ ?>