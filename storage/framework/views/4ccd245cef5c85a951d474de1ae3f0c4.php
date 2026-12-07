
<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'البرامج الأكاديمية والأقسام — كلية الفجر للعلوم والتكنولوجيا' : 'Academic Programs & Departments — Al Fajr College of Science and Technology'); ?>
<?php $__env->startSection('meta_description', app()->getLocale() === 'ar' ? 'استعرض البرامج الأكاديمية والأقسام العلمية في كلية الفجر للعلوم والتكنولوجيا وكوادرها التدريسية والبحثية.' : 'Explore academic programs, faculties, and departments at Al Fajr College of Science and Technology and their teaching faculty.'); ?>
<?php $__env->startSection('meta_keywords', 'البرامج الأكاديمية, أقسام كلية الفجر, هندسة, حاسوب, طب بشري, تمريض, علوم وتكنولوجيا, السودان'); ?>
<?php $__env->startSection('canonical', route('public.departments.index', ['locale' => 'ar'])); ?>

<?php
    $departmentsIndexSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => app()->getLocale() === 'ar' ? 'البرامج الأكاديمية والأقسام — كلية الفجر للعلوم والتكنولوجيا' : 'Academic Programs & Departments — Al Fajr College of Science and Technology',
        'url' => route('public.departments.index', ['locale' => app()->getLocale()]),
        'mainEntity' => [
            '@type' => 'ItemList',
            'itemListElement' => $departments->values()->map(fn($dept, $idx) => [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'url' => route('public.departments.show', ['locale' => app()->getLocale(), 'slug' => $dept->slug]),
                'name' => app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en,
            ])->all(),
        ],
    ];
?>

<?php $__env->startPush('schema'); ?>
<script type="application/ld+json">
<?php echo json_encode($departmentsIndexSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>

</script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="page-hero-banner">
    <?php echo $__env->make('partials.hero-shapes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="container" style="max-width: 1560px; padding: 0 2.5rem; position: relative; z-index: 3;">
        <div class="breadcrumbs">
            <a href="<?php echo e(route('public.home', ['locale' => app()->getLocale()])); ?>"><i class="fas fa-home"></i> <?php echo e(app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home'); ?></a>
            <i class="fas fa-chevron-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>" style="font-size:.65rem; opacity:.7;"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs'); ?></span>
        </div>
        <h1><?php echo e(app()->getLocale() === 'ar' ? 'البرامج الأكاديمية والمراكز العلمية' : 'Academic Programs & Scientific Centers'); ?></h1>
    </div>
    <?php echo $__env->make('partials.hero-curve', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>

<section class="section-sm">
    <div class="container">
        <div class="grid-3">
            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $icons = [
                    'CSIT' => 'fa-laptop-code',
                    'EEE'  => 'fa-bolt',
                    'MLS'  => 'fa-microscope',
                    'AFS'  => 'fa-chart-pie',
                    'BSC'  => 'fa-atom',
                ];
                $icon = $icons[$dept->code] ?? 'fa-graduation-cap';
            ?>
            <a href="<?php echo e(route('public.departments.show', ['locale' => app()->getLocale(), 'slug' => $dept->slug])); ?>" class="dept-card-box">
                <div class="dept-card-box-header">
                    <div class="dept-card-icon">
                        <i class="fas <?php echo e($icon); ?>"></i>
                    </div>
                    <?php if($dept->code): ?>
                    <span class="dept-card-badge"><?php echo e($dept->code); ?></span>
                    <?php endif; ?>
                </div>

                <div class="dept-card-box-body">
                    <h2 class="dept-card-box-title">
                        <?php echo e(app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en); ?>

                    </h2>
                    <?php if($dept->description_ar || $dept->description_en): ?>
                    <p class="dept-card-box-desc">
                        <?php echo e(app()->getLocale() === 'ar' ? ($dept->description_ar ?: $dept->description_en) : ($dept->description_en ?: $dept->description_ar)); ?>

                    </p>
                    <?php endif; ?>
                </div>

                <div class="dept-card-box-footer">
                    <div class="dept-card-faculty-pill">
                        <i class="fas fa-user-graduate"></i>
                        <span><?php echo e($dept->faculty_members_count); ?> <?php echo e(app()->getLocale() === 'ar' ? ($dept->faculty_members_count == 1 ? 'عضو هيئة تدريس' : ($dept->faculty_members_count == 2 ? 'عضوان بهيئة التدريس' : ($dept->faculty_members_count >= 3 && $dept->faculty_members_count <= 10 ? 'أعضاء هيئة تدريس' : 'عضو هيئة تدريس'))) : 'Faculty Members'); ?></span>
                    </div>
                    <div class="btn-circle dept-card-arrow" title="<?php echo e(app()->getLocale() === 'ar' ? 'عرض تفاصيل البرنامج' : 'View Program'); ?>">
                        <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>"></i>
                    </div>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views/public/departments/index.blade.php ENDPATH**/ ?>