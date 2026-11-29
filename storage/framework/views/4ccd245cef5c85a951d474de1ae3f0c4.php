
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
                <div style="display:flex; align-items:flex-start; gap:1.25rem; margin-bottom:1.25rem;">
                    <div style="width:52px; height:52px; background:#e0f2fe; border-radius:14px; border:1.5px solid #bae6fd; color:#0284c7; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:1.3rem; box-shadow:0 4px 12px rgba(2,132,199,0.15);">
                        <i class="fas <?php echo e($icon); ?>"></i>
                    </div>
                    <div style="flex:1;">
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:.5rem; margin-bottom:.35rem;">
                            <h2 style="font-size:1.15rem; font-weight:800; color:#071527; line-height:1.35; margin:0;">
                                <?php echo e(app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en); ?>

                            </h2>
                            <?php if($dept->code): ?>
                            <span style="font-family:'Fira Code', monospace; font-size:.76rem; font-weight:800; color:#0369a1; background:#f0f9ff; border:1px solid #bae6fd; padding:.2rem .6rem; border-radius:8px;"><?php echo e($dept->code); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if($dept->description_ar || $dept->description_en): ?>
                        <p style="font-size:.84rem; color:#64748b; line-height:1.55; margin-top:.4rem; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                            <?php echo e(app()->getLocale() === 'ar' ? ($dept->description_ar ?: $dept->description_en) : ($dept->description_en ?: $dept->description_ar)); ?>

                        </p>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="margin-top:auto; padding-top:1rem; border-top:1px solid #e2e8f0; display:flex; align-items:center; justify-content:space-between;">
                    <div style="display:inline-flex; align-items:center; gap:.45rem; background:#f0f9ff; color:#0369a1; border:1px solid #bae6fd; border-radius:20px; padding:.35rem .85rem; font-size:.82rem; font-weight:800;">
                        <i class="fas fa-user-graduate"></i>
                        <span><?php echo e($dept->faculty_members_count); ?> <?php echo e(app()->getLocale() === 'ar' ? ($dept->faculty_members_count == 1 ? 'عضو هيئة تدريس' : ($dept->faculty_members_count == 2 ? 'عضوان بهيئة التدريس' : ($dept->faculty_members_count >= 3 && $dept->faculty_members_count <= 10 ? 'أعضاء هيئة تدريس' : 'عضو هيئة تدريس'))) : 'Faculty Members'); ?></span>
                    </div>
                    <div class="btn-circle" title="<?php echo e(app()->getLocale() === 'ar' ? 'عرض تفاصيل البرنامج' : 'View Program'); ?>" style="background:#0284c7; color:#fff; border-color:#0284c7;">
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