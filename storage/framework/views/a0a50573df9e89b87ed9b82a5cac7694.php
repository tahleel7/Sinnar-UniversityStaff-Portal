<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'الخبرات والتجربة المهنية — بوابة أعضاء هيئة التدريس' : 'Employment History — Faculty Portal'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:1400px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-briefcase" style="color:var(--primary-gold);"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'الخبرات والتجربة المهنية' : 'Employment & Career History'); ?></span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'توثيق المناصب الأكاديمية والمهنية الحالية والسابقة في الجامعات والمؤسسات البحثية.' : 'Document your current and previous academic, administrative, and research appointments.'); ?>

            </p>
        </div>
        <a href="<?php echo e(route('faculty.employment.create', ['locale' => app()->getLocale()])); ?>" class="btn btn-navy">
            <i class="fas fa-plus"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'إضافة خبرة جديدة' : 'Add Experience'); ?></span>
        </a>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="fajr-card" style="margin-bottom:1.25rem;">
        <div class="fajr-card-body" style="display:flex; align-items:flex-start; justify-content:space-between; gap:1.25rem; flex-wrap:wrap;">
            <div style="display:flex; align-items:flex-start; gap:1.25rem; flex:1; min-width:260px;">
                <div style="width:52px; height:52px; border-radius:14px; background:#fef3c7; border:1px solid #fde68a; color:#b45309; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:1.35rem;">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div>
                    <div style="font-size:1.1rem; font-weight:800; color:var(--primary-navy); line-height:1.3;">
                        <?php echo e($job->position); ?>

                        <?php if($job->is_current): ?>
                            <span class="badge badge-verified" style="font-size:.74rem; margin-inline-start:.4rem;"><?php echo e(app()->getLocale() === 'ar' ? 'الوظيفة الحالية' : 'Current'); ?></span>
                        <?php endif; ?>
                    </div>
                    <div style="font-size:.9rem; color:var(--text-dark); margin-top:.35rem; display:flex; align-items:center; gap:.5rem;">
                        <i class="fas fa-building" style="color:var(--primary-blue); font-size:.8rem;"></i>
                        <span><?php echo e($job->institution); ?></span>
                        <?php if($job->department): ?>
                            <span style="color:var(--text-light);">·</span>
                            <span><?php echo e($job->department); ?></span>
                        <?php endif; ?>
                    </div>
                    <div style="font-size:.82rem; color:var(--text-muted); margin-top:.35rem; display:flex; align-items:center; gap:.4rem;">
                        <i class="far fa-calendar-alt"></i>
                        <span><?php echo e($job->start_date?->format('Y/m')); ?> – <?php echo e($job->is_current ? (app()->getLocale() === 'ar' ? 'حتى الآن' : 'Present') : ($job->end_date ? $job->end_date->format('Y/m') : 'Present')); ?></span>
                    </div>
                    <?php if($job->description): ?>
                        <p style="font-size:.86rem; color:var(--text-muted); margin-top:.5rem; line-height:1.6;"><?php echo e($job->description); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div style="display:flex; align-items:center; gap:.5rem;">
                <a href="<?php echo e(route('faculty.employment.edit', ['locale' => app()->getLocale(), 'employment' => $job->id])); ?>" class="btn btn-outline btn-sm" title="<?php echo e(app()->getLocale() === 'ar' ? 'تعديل' : 'Edit'); ?>">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="<?php echo e(route('faculty.employment.destroy', ['locale' => app()->getLocale(), 'employment' => $job->id])); ?>" method="POST" onsubmit="return confirm('<?php echo e(app()->getLocale() === 'ar' ? 'هل أنت متأكد من حذف هذا السجل؟' : 'Delete this record?'); ?>')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-outline btn-sm" style="color:#dc2626; border-color:#fecaca;" title="<?php echo e(app()->getLocale() === 'ar' ? 'حذف' : 'Delete'); ?>">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="fajr-card" style="text-align:center; padding:3.5rem 2rem;">
        <div style="font-size:3.5rem; margin-bottom:1rem; color:var(--primary-gold);"><i class="fas fa-briefcase"></i></div>
        <h3 style="font-size:1.25rem; font-weight:800; color:var(--primary-navy); margin-bottom:.5rem;"><?php echo e(app()->getLocale() === 'ar' ? 'لم تُضف أي خبرات مهنية بعد' : 'No employment history added yet'); ?></h3>
        <p style="color:var(--text-muted); margin-bottom:1.5rem;"><?php echo e(app()->getLocale() === 'ar' ? 'سجّل وظائفك وخبراتك الأكاديمية والمهنية السابقة والحالية.' : 'Document your current and prior faculty appointments and positions.'); ?></p>
        <a href="<?php echo e(route('faculty.employment.create', ['locale' => app()->getLocale()])); ?>" class="btn btn-navy">
            <i class="fas fa-plus"></i> <?php echo e(app()->getLocale() === 'ar' ? 'إضافة أول خبرة' : 'Add First Experience'); ?>

        </a>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.faculty', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\faculty\employment\index.blade.php ENDPATH**/ ?>