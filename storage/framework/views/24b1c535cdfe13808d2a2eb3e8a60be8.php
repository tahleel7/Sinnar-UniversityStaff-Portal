<?php $__env->startSection('title', (app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en) . ' — ' . (app()->getLocale() === 'ar' ? 'ملف عضو التدريس' : 'Faculty Dossier')); ?>
<?php $__env->startSection('page-title', app()->getLocale() === 'ar' ? 'ملف عضو هيئة التدريس الإداري' : 'Faculty Administrative Dossier'); ?>

<?php $__env->startSection('content'); ?>
<div style="margin-bottom:1.5rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
    <a href="<?php echo e(route('admin.faculty.index', ['locale' => app()->getLocale()])); ?>" class="btn btn-outline btn-sm">
        <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>"></i>
        <span><?php echo e(app()->getLocale() === 'ar' ? 'الرجوع لقائمة الأساتذة' : 'Back to Faculty List'); ?></span>
    </a>

    <div style="display:flex; align-items:center; gap:.5rem;">
        <a href="<?php echo e(route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug])); ?>" target="_blank" class="btn btn-outline btn-sm">
            <i class="fas fa-external-link-alt"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة الملف العام' : 'Public Profile'); ?></span>
        </a>
    </div>
</div>


<div class="card" style="margin-bottom:1.5rem;">
    <div class="card-body" style="display:flex; align-items:center; justify-content:space-between; gap:1.5rem; flex-wrap:wrap;">
        <div style="display:flex; align-items:center; gap:1.5rem;">
            <div style="width:84px; height:84px; border-radius:50%; background:var(--navy); border:3px solid var(--gold); overflow:hidden; display:flex; align-items:center; justify-content:center; color:var(--gold); font-size:2rem; font-weight:800; flex-shrink:0;">
                <?php if($member->photo_path): ?>
                    <img src="<?php echo e(Storage::url($member->photo_path)); ?>" alt="" style="width:100%; height:100%; object-fit:cover;">
                <?php else: ?>
                    <?php echo e(Str::upper(Str::substr($member->display_name ?? 'ف', 0, 1))); ?>

                <?php endif; ?>
            </div>
            <div>
                <div style="display:flex; align-items:center; gap:.5rem; margin-bottom:.3rem;">
                    <span class="badge badge-<?php echo e($member->profile_status); ?>"><?php echo e(ucfirst(str_replace('_',' ',$member->profile_status))); ?></span>
                    <?php if($member->verification_status === 'verified'): ?>
                        <span class="badge badge-approved"><i class="fas fa-check-circle"></i> <?php echo e(app()->getLocale() === 'ar' ? 'معتمد' : 'Verified'); ?></span>
                    <?php endif; ?>
                </div>
                <h2 style="font-size:1.4rem; font-weight:800; color:var(--navy); margin-bottom:.2rem;"><?php echo e($member->display_name); ?></h2>
                <div style="font-size:.88rem; color:var(--gray-600); display:flex; align-items:center; gap:.5rem;">
                    <i class="fas fa-award" style="color:var(--gold);"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? $member->academicRank?->name_ar : $member->academicRank?->name_en); ?></span>
                    <span>·</span>
                    <span><?php echo e(app()->getLocale() === 'ar' ? $member->department?->name_ar : $member->department?->name_en); ?></span>
                </div>
            </div>
        </div>

        <div style="text-align:center; padding:1rem 1.5rem; background:var(--gray-50); border-radius:12px; border:1px solid var(--gray-200);">
            <div style="font-size:1.8rem; font-weight:900; color:var(--navy);"><?php echo e($member->completion_percentage ?? 0); ?>%</div>
            <div style="font-size:.78rem; color:var(--gray-500); font-weight:700;"><?php echo e(app()->getLocale() === 'ar' ? 'اكتمال الملف' : 'Completion'); ?></div>
        </div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
    
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-graduation-cap"></i> <?php echo e(app()->getLocale() === 'ar' ? 'المؤهلات العلمية' : 'Qualifications'); ?> (<?php echo e($member->qualifications->count()); ?>)</h2>
        </div>
        <div class="card-body">
            <?php $__empty_1 = true; $__currentLoopData = $member->qualifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="padding:.65rem 0; border-bottom:1px solid var(--gray-100);">
                <div style="font-weight:700; color:var(--navy); font-size:.9rem;"><?php echo e($q->degree_title); ?> - <?php echo e($q->specialization_ar ?: $q->specialization_en); ?></div>
                <div style="font-size:.8rem; color:var(--gray-600); margin-top:.2rem;"><?php echo e($q->university_ar ?: $q->university_en); ?> (<?php echo e($q->graduation_year); ?>)</div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="color:var(--gray-400); text-align:center; padding:1.5rem;"><?php echo e(app()->getLocale() === 'ar' ? 'لا توجد مؤهلات مسجلة' : 'No qualifications'); ?></div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-book-open"></i> <?php echo e(app()->getLocale() === 'ar' ? 'المنشورات والأبحاث' : 'Publications'); ?> (<?php echo e($member->publications->count()); ?>)</h2>
        </div>
        <div class="card-body">
            <?php $__empty_1 = true; $__currentLoopData = $member->publications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="padding:.65rem 0; border-bottom:1px solid var(--gray-100);">
                <div style="font-weight:700; color:var(--navy); font-size:.9rem;"><?php echo e($p->publication_year); ?> - <?php echo e($p->title_ar ?: $p->title_en); ?></div>
                <div style="font-size:.78rem; color:var(--gray-500); margin-top:.2rem;"><?php echo e($p->journal_or_conference_name); ?></div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="color:var(--gray-400); text-align:center; padding:1.5rem;"><?php echo e(app()->getLocale() === 'ar' ? 'لا توجد أبحاث مسجلة' : 'No publications'); ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>


<div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem; margin-top:1.5rem;">
    
    <div class="card">
        <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
            <h2><i class="fas fa-id-badge" style="color:#0284c7;"></i> <?php echo e(app()->getLocale() === 'ar' ? 'المعرّفات والروابط الأكاديمية الدولية' : 'Academic Identifiers'); ?> (<?php echo e($member->academicIdentifiers->count()); ?>)</h2>
        </div>
        <div class="card-body">
            <?php $__empty_1 = true; $__currentLoopData = $member->academicIdentifiers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="padding:.75rem 0; border-bottom:1px solid var(--gray-100); display:flex; align-items:center; justify-content:space-between; gap:1rem;">
                <div style="display:flex; align-items:center; gap:.75rem;">
                    <div style="width:36px; height:36px; border-radius:8px; background:#f8fafc; border:1px solid #e2e8f0; display:flex; align-items:center; justify-content:center; font-size:1.2rem;">
                        <?php if($id->identifier_type === 'orcid'): ?>
                            <i class="fab fa-orcid" style="color:#a6ce39;"></i>
                        <?php elseif($id->identifier_type === 'google_scholar'): ?>
                            <i class="fas fa-graduation-cap" style="color:#4285f4;"></i>
                        <?php elseif($id->identifier_type === 'linkedin'): ?>
                            <i class="fab fa-linkedin" style="color:#0a66c2;"></i>
                        <?php elseif($id->identifier_type === 'researchgate'): ?>
                            <i class="fab fa-researchgate" style="color:#00ccbb;"></i>
                        <?php else: ?>
                            <i class="fas fa-link" style="color:#64748b;"></i>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div style="font-weight:800; font-size:.88rem; color:var(--navy);"><?php echo e($id->type_label); ?></div>
                        <div style="font-size:.8rem; color:#475569; font-family:'Fira Code', monospace;"><?php echo e($id->identifier_value); ?></div>
                    </div>
                </div>

                <div>
                    <span class="badge" style="background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-size:.72rem; font-weight:800;"><i class="fas fa-check"></i> <?php echo e(app()->getLocale() === 'ar' ? 'معتمد وموثق' : 'Verified'); ?></span>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="color:var(--gray-400); text-align:center; padding:1.5rem;"><?php echo e(app()->getLocale() === 'ar' ? 'لا توجد معرفات أكاديمية مسجلة' : 'No identifiers registered'); ?></div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-microscope" style="color:#0284c7;"></i> <?php echo e(app()->getLocale() === 'ar' ? 'الاهتمامات والمجالات البحثية' : 'Research Interests'); ?> (<?php echo e($member->researchInterests->count()); ?>)</h2>
        </div>
        <div class="card-body">
            <?php if($member->researchInterests->isNotEmpty()): ?>
            <div style="display:flex; flex-wrap:wrap; gap:.6rem;">
                <?php $__currentLoopData = $member->researchInterests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div style="background:#f0f9ff; border:1.5px solid #bae6fd; color:#0369a1; padding:.45rem .95rem; border-radius:10px; font-weight:800; font-size:.85rem; display:inline-flex; align-items:center; gap:.4rem;">
                    <i class="fas fa-tag" style="color:#0284c7; font-size:.75rem;"></i>
                    <span><?php echo e($interest->name); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php else: ?>
            <div style="color:var(--gray-400); text-align:center; padding:1.5rem;"><?php echo e(app()->getLocale() === 'ar' ? 'لا توجد اهتمامات بحثية مسجلة' : 'No research interests'); ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views/admin/faculty/show.blade.php ENDPATH**/ ?>