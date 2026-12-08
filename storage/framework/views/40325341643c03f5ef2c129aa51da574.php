<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'مراجعة الطلبات' : 'Review Requests'); ?>
<?php $__env->startSection('page-title', app()->getLocale() === 'ar' ? 'مراجعة طلبات تحديث الملفات' : 'Profile Update Review Queue'); ?>

<?php $__env->startSection('content'); ?>

<?php if(session('success')): ?>
<div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:1rem 1.25rem; border-radius:12px; margin-bottom:1.5rem; display:flex; align-items:center; gap:.75rem; box-shadow:0 2px 6px rgba(16,185,129,0.08);">
    <i class="fas fa-check-circle" style="font-size:1.2rem;"></i>
    <span style="font-weight:700; font-size:.92rem;"><?php echo e(session('success')); ?></span>
</div>
<?php endif; ?>


<div style="display:flex; gap:.5rem; margin-bottom:1.5rem; flex-wrap:wrap;">
    <?php $statuses = [''=>app()->getLocale()==='ar'?'الكل':'All','submitted'=>app()->getLocale()==='ar'?'مُقدَّمة':'Submitted','under_review'=>app()->getLocale()==='ar'?'قيد المراجعة':'Under Review','approved'=>app()->getLocale()==='ar'?'موافق عليها':'Approved','rejected'=>app()->getLocale()==='ar'?'مرفوضة':'Rejected']; ?>
    <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e(route('admin.reviews.index', ['locale' => app()->getLocale(), 'status' => $key])); ?>"
       class="btn <?php echo e(request('status', '') === $key ? 'btn-navy' : 'btn-outline'); ?> btn-sm">
        <?php echo e($label); ?>

    </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="card">
    <div class="card-header">
        <div>
            <h2 style="margin:0 0 .2rem 0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'طلبات التحديث والاعتماد' : 'Requests Queue'); ?>

                <span style="font-weight:400; color:var(--gray-500); font-size:.85rem;">(<?php echo e($requests->total()); ?>)</span>
            </h2>
            <?php if(!empty($isCoordinator) && !empty($managedDepts)): ?>
            <p style="margin:0; font-size:.8rem; color:#0284c7; font-weight:700;">
                <i class="fas fa-sitemap"></i>
                <?php echo e(app()->getLocale() === 'ar' ? ('البرامج التابعة لك: ' . $managedDepts->pluck('name_ar')->implode(' + ')) : ('Your Programs: ' . $managedDepts->pluck('name_en')->implode(' + '))); ?>

            </p>
            <?php endif; ?>
        </div>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th><?php echo e(app()->getLocale() === 'ar' ? 'عضو التدريس' : 'Faculty Member'); ?></th>
                    <th><?php echo e(app()->getLocale() === 'ar' ? 'القسم' : 'Department'); ?></th>
                    <th><?php echo e(app()->getLocale() === 'ar' ? 'النوع' : 'Type'); ?></th>
                    <th><?php echo e(app()->getLocale() === 'ar' ? 'الحالة' : 'Status'); ?></th>
                    <th><?php echo e(app()->getLocale() === 'ar' ? 'تاريخ الإرسال' : 'Submitted'); ?></th>
                    <th><?php echo e(app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td style="color:var(--gray-400); font-size:.78rem;"><?php echo e($req->id); ?></td>
                    <td>
                        <div style="font-weight:600;"><?php echo e($req->facultyMember?->display_name); ?></div>
                        <div style="font-size:.75rem; color:var(--gray-500);"><?php echo e($req->submittedBy?->name); ?></div>
                    </td>
                    <td style="font-size:.84rem;"><?php echo e(app()->getLocale() === 'ar' ? $req->facultyMember?->department?->name_ar : $req->facultyMember?->department?->name_en); ?></td>
                    <td style="font-size:.82rem;"><?php echo e($req->request_type_label ?? ucfirst(str_replace('_',' ',$req->request_type))); ?></td>
                    <td><span class="badge badge-<?php echo e($req->status); ?>"><?php echo e(ucfirst(str_replace('_',' ',$req->status))); ?></span></td>
                    <td style="font-size:.8rem; color:var(--gray-500);">
                        <?php echo e($req->submitted_at?->format('d M Y')); ?><br>
                        <span style="font-size:.72rem;"><?php echo e($req->submitted_at?->diffForHumans()); ?></span>
                    </td>
                    <td>
                        <div style="display:flex; gap:.4rem;">
                            <a href="<?php echo e(route('admin.reviews.show', ['locale' => app()->getLocale(), 'request' => $req->id])); ?>"
                               class="btn btn-navy btn-sm">
                                <i class="fas fa-eye"></i>
                                <?php echo e(app()->getLocale() === 'ar' ? 'مراجعة' : 'Review'); ?>

                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" style="text-align:center; padding:3rem; color:var(--gray-400);">
                        <div style="font-size:2.5rem; margin-bottom:.75rem;">📋</div>
                        <?php echo e(app()->getLocale() === 'ar' ? 'لا توجد طلبات بهذه الحالة' : 'No requests with this status'); ?>

                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($requests->hasPages()): ?>
    <div style="padding:1rem 1.5rem; border-top:1px solid var(--gray-100);">
        <?php echo e($requests->withQueryString()->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\admin\reviews\index.blade.php ENDPATH**/ ?>