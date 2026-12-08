<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'تفاصيل طلب التحديث — بوابة أعضاء هيئة التدريس' : 'Request Details — Faculty Portal'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:850px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-file-signature" style="color:var(--primary-gold);"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'تفاصيل طلب الاعتماد الأكاديمي' : 'Verification Request Details'); ?></span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'بيانات المراجعة الإدارية والتعليقات الخاصة بطلب التحديث.' : 'Administrative review details and verification comments.'); ?>

            </p>
        </div>
        <a href="<?php echo e(route('faculty.requests.index', ['locale' => app()->getLocale()])); ?>" class="btn btn-outline">
            <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'الرجوع للقائمة' : 'Back to Requests'); ?></span>
        </a>
    </div>

    
    <div class="fajr-card" style="margin-bottom:2rem;">
        <div class="fajr-card-header">
            <h2><i class="fas fa-info-circle"></i> <?php echo e(app()->getLocale() === 'ar' ? 'حالة الطلب والقرار' : 'Request Status & Decision'); ?></h2>
            <span class="badge badge-<?php echo e($request->status); ?>" style="font-size:.85rem; padding:.4rem .9rem;">
                <?php echo e(ucfirst(str_replace('_',' ',$request->status))); ?>

            </span>
        </div>
        <div class="fajr-card-body">
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:1.5rem; margin-bottom:1.5rem;">
                <div>
                    <div class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'تاريخ تقديم الطلب' : 'Submission Date'); ?></div>
                    <?php if($request->submitted_at): ?>
                    <?php $subSudan = $request->submitted_at->timezone('Africa/Khartoum'); ?>
                    <div style="font-size:.95rem; font-weight:800; color:var(--primary-navy); display:flex; align-items:center; gap:.5rem; flex-wrap:wrap;">
                        <span><?php echo e($subSudan->translatedFormat('d F Y')); ?></span>
                        <span style="color:#cbd5e1;">|</span>
                        <span dir="ltr"><i class="far fa-clock" style="color:var(--primary-blue-mid); font-size:.85rem;"></i> <?php echo e($subSudan->translatedFormat('h:i A')); ?></span>
                    </div>
                    <?php else: ?>
                    <div style="color:var(--text-muted);">-</div>
                    <?php endif; ?>
                </div>
                <?php if($request->reviewed_at): ?>
                <div>
                    <div class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'تاريخ صدور القرار' : 'Decision Date'); ?></div>
                    <?php $revSudan = $request->reviewed_at->timezone('Africa/Khartoum'); ?>
                    <div style="font-size:.95rem; font-weight:800; color:var(--primary-navy); display:flex; align-items:center; gap:.5rem; flex-wrap:wrap;">
                        <span><?php echo e($revSudan->translatedFormat('d F Y')); ?></span>
                        <span style="color:#cbd5e1;">|</span>
                        <span dir="ltr"><i class="far fa-clock" style="color:var(--primary-blue-mid); font-size:.85rem;"></i> <?php echo e($revSudan->translatedFormat('h:i A')); ?></span>
                    </div>
                </div>
                <?php endif; ?>
                <?php if($request->reviewedBy): ?>
                <div>
                    <div class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'المسؤول المراجع' : 'Reviewed By'); ?></div>
                    <div style="font-size:.95rem; font-weight:800; color:var(--primary-navy);"><?php echo e($request->reviewedBy?->name); ?></div>
                </div>
                <?php endif; ?>
            </div>

            <?php if($request->review_decision_notes): ?>
            <div style="padding:1.25rem; background:<?php echo e($request->status === 'rejected' ? '#fee2e2' : ($request->status === 'approved' ? '#d1fae5' : '#fef3c7')); ?>; border-radius:12px; border:1px solid <?php echo e($request->status === 'rejected' ? '#fecaca' : ($request->status === 'approved' ? '#a7f3d0' : '#fde68a')); ?>;">
                <div style="font-weight:800; font-size:.9rem; color:<?php echo e($request->status === 'rejected' ? '#991b1b' : ($request->status === 'approved' ? '#065f46' : '#92400e')); ?>; margin-bottom:.35rem;">
                    <i class="fas fa-comment-alt"></i>
                    <?php echo e(app()->getLocale() === 'ar' ? 'ملاحظات وتوجيهات لجنة المراجعة:' : 'Review Committee Notes:'); ?>

                </div>
                <div style="font-size:.92rem; color:var(--text-dark); line-height:1.6;"><?php echo e($request->review_decision_notes); ?></div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    
    <?php if($request->comments->isNotEmpty()): ?>
    <div class="fajr-card">
        <div class="fajr-card-header">
            <h2><i class="fas fa-comments"></i> <?php echo e(app()->getLocale() === 'ar' ? 'سجل المحادثات والملاحظات' : 'Communication Log'); ?></h2>
        </div>
        <div class="fajr-card-body">
            <?php $__currentLoopData = $request->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display:flex; gap:1rem; margin-bottom:1.25rem; padding-bottom:1.25rem; border-bottom:1px solid #edf2f7;">
                <div style="width:42px; height:42px; border-radius:50%; background:var(--primary-navy); color:var(--primary-gold); display:flex; align-items:center; justify-content:center; font-weight:800; flex-shrink:0;">
                    <?php echo e(Str::upper(Str::substr($comment->commenter?->name ?? 'ف', 0, 1))); ?>

                </div>
                <div style="flex:1;">
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.25rem;">
                        <span style="font-weight:800; font-size:.95rem; color:var(--primary-navy);"><?php echo e($comment->commenter?->name); ?></span>
                        <span style="font-size:.78rem; color:var(--text-muted);"><?php echo e($comment->created_at?->diffForHumans()); ?></span>
                    </div>
                    <p style="margin:0; font-size:.92rem; color:var(--text-dark); line-height:1.6;"><?php echo e($comment->comment_text); ?></p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.faculty', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\faculty\requests\show.blade.php ENDPATH**/ ?>