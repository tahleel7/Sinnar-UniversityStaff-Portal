
<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'إدارة الهيكل الأكاديمي' : 'Academic Structure Management'); ?>
<?php $__env->startSection('page-title', app()->getLocale() === 'ar' ? 'الهيكل الأكاديمي والبرامج' : 'Academic Structure & Programs'); ?>

<?php $__env->startPush('styles'); ?>
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        corePlugins: {
            preflight: false,
        }
    }
</script>
<link rel="stylesheet" href="<?php echo e(asset('css/admin-structure.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<?php
    $currentTab = request('tab', 'programs');
?>


<?php if(session('success')): ?>
<div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:1.15rem 1.5rem; border-radius:14px; margin-bottom:1.75rem; display:flex; align-items:center; gap:.85rem; box-shadow:0 3px 10px rgba(16,185,129,0.08);">
    <i class="fas fa-check-circle" style="font-size:1.35rem; color:#059669;"></i>
    <span style="font-weight:800; font-size:.98rem;"><?php echo e(session('success')); ?></span>
</div>
<?php endif; ?>

<?php if(session('error')): ?>
<div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:1.15rem 1.5rem; border-radius:14px; margin-bottom:1.75rem; display:flex; align-items:center; gap:.85rem; box-shadow:0 3px 10px rgba(239,68,68,0.08);">
    <i class="fas fa-exclamation-circle" style="font-size:1.35rem; color:#dc2626;"></i>
    <span style="font-weight:800; font-size:.98rem;"><?php echo e(session('error')); ?></span>
</div>
<?php endif; ?>

<?php if($errors->any()): ?>
<div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:1.15rem 1.5rem; border-radius:14px; margin-bottom:1.75rem;">
    <div style="font-weight:800; font-size:1rem; margin-bottom:.5rem; display:flex; align-items:center; gap:.5rem;">
        <i class="fas fa-exclamation-triangle"></i>
        <span><?php echo e(app()->getLocale() === 'ar' ? 'يرجى مراجعة وتصحيح الحقول التالية:' : 'Please correct the following errors:'); ?></span>
    </div>
    <ul style="margin:0; padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>:1.25rem; font-size:.92rem;">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($err); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<?php endif; ?>


<div style="background:#ffffff; border:1px solid var(--gray-200); border-radius:18px; padding:.6rem; margin-bottom:2rem; display:flex; gap:.65rem; flex-wrap:wrap; box-shadow:0 3px 12px rgba(0,0,0,0.03);">
    <a href="<?php echo e(route('admin.structure.index', ['locale' => app()->getLocale(), 'tab' => 'programs'])); ?>"
       class="tab-btn <?php echo e($currentTab === 'programs' ? 'active' : ''); ?>"
       style="flex:1; min-width:200px; display:flex; align-items:center; justify-content:center; gap:.75rem; padding:.85rem 1.5rem; border-radius:14px; font-weight:800; font-size:.98rem; text-decoration:none; color:var(--gray-600); background:<?php echo e($currentTab === 'programs' ? 'var(--navy)' : 'transparent'); ?>; transition:all .2s ease;">
        <i class="fas fa-graduation-cap" style="color:<?php echo e($currentTab === 'programs' ? '#ffffff' : '#0284c7'); ?>; font-size:1.2rem;"></i>
        <span><?php echo e(app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs'); ?></span>
        <span style="background:<?php echo e($currentTab === 'programs' ? 'rgba(255,255,255,0.25)' : '#e0f2fe'); ?>; color:<?php echo e($currentTab === 'programs' ? '#ffffff' : '#0369a1'); ?>; font-size:.82rem; padding:.2rem .65rem; border-radius:20px; font-weight:800;">
            <?php echo e($departments->count()); ?>

        </span>
    </a>

    <a href="<?php echo e(route('admin.structure.index', ['locale' => app()->getLocale(), 'tab' => 'ranks'])); ?>"
       class="tab-btn <?php echo e($currentTab === 'ranks' ? 'active' : ''); ?>"
       style="flex:1; min-width:200px; display:flex; align-items:center; justify-content:center; gap:.75rem; padding:.85rem 1.5rem; border-radius:14px; font-weight:800; font-size:.98rem; text-decoration:none; color:var(--gray-600); background:<?php echo e($currentTab === 'ranks' ? 'var(--navy)' : 'transparent'); ?>; transition:all .2s ease;">
        <i class="fas fa-award" style="color:<?php echo e($currentTab === 'ranks' ? '#ffffff' : '#0284c7'); ?>; font-size:1.2rem;"></i>
        <span><?php echo e(app()->getLocale() === 'ar' ? 'الرتب الأكاديمية' : 'Academic Ranks'); ?></span>
        <span style="background:<?php echo e($currentTab === 'ranks' ? 'rgba(255,255,255,0.25)' : '#e0f2fe'); ?>; color:<?php echo e($currentTab === 'ranks' ? '#ffffff' : '#0369a1'); ?>; font-size:.82rem; padding:.2rem .65rem; border-radius:20px; font-weight:800;">
            <?php echo e($academicRanks->count()); ?>

        </span>
    </a>

    <a href="<?php echo e(route('admin.structure.index', ['locale' => app()->getLocale(), 'tab' => 'specializations'])); ?>"
       class="tab-btn <?php echo e($currentTab === 'specializations' ? 'active' : ''); ?>"
       style="flex:1; min-width:200px; display:flex; align-items:center; justify-content:center; gap:.75rem; padding:.85rem 1.5rem; border-radius:14px; font-weight:800; font-size:.98rem; text-decoration:none; color:var(--gray-600); background:<?php echo e($currentTab === 'specializations' ? 'var(--navy)' : 'transparent'); ?>; transition:all .2s ease;">
        <i class="fas fa-microscope" style="color:<?php echo e($currentTab === 'specializations' ? '#ffffff' : '#0284c7'); ?>; font-size:1.2rem;"></i>
        <span><?php echo e(app()->getLocale() === 'ar' ? 'التخصصات الدقيقة' : 'Specializations'); ?></span>
        <span style="background:<?php echo e($currentTab === 'specializations' ? 'rgba(255,255,255,0.25)' : '#e0f2fe'); ?>; color:<?php echo e($currentTab === 'specializations' ? '#ffffff' : '#0369a1'); ?>; font-size:.82rem; padding:.2rem .65rem; border-radius:20px; font-weight:800;">
            <?php echo e($specializations->count()); ?>

        </span>
    </a>
</div>




<?php if($currentTab === 'programs'): ?>
<div class="card" style="border-radius:18px; border:1px solid var(--gray-200); background:#fff; box-shadow:0 4px 20px rgba(15,23,42,0.05);">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1.25rem; padding:1.5rem 2rem; border-bottom:1px solid var(--gray-200);">
        <div>
            <h2 style="font-size:1.25rem; font-weight:900; color:var(--navy); margin:0 0 .3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-graduation-cap" style="color:var(--gold);"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'قائمة البرامج الأكاديمية' : 'Academic Programs'); ?></span>
            </h2>
            <p style="font-size:.88rem; color:var(--gray-500); margin:0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'إدارة وتعديل وحذف البرامج والتخصصات المعتمدة في الكلية' : 'Manage academic programs, departments, and course curricula'); ?>

            </p>
        </div>
        <button type="button" onclick="openAddProgramModal()" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#fff; font-weight:800; padding:.75rem 1.6rem; border-radius:12px; font-size:.95rem; display:inline-flex; align-items:center; gap:.6rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); transition:all .2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-plus-circle" style="color:#ffffff; font-size:1.1rem;"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'إضافة برنامج أكاديمي جديد' : 'Add New Program'); ?></span>
        </button>
    </div>

    <div class="desktop-table-wrap" style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1.5px solid var(--gray-200);">
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;"><?php echo e(app()->getLocale() === 'ar' ? 'اسم البرنامج الأكاديمي' : 'Program Name'); ?></th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;"><?php echo e(app()->getLocale() === 'ar' ? 'الكود التعريفي' : 'Code'); ?></th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;"><?php echo e(app()->getLocale() === 'ar' ? 'التخصصات التابعة' : 'Specializations'); ?></th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem; text-align:center;"><?php echo e(app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس' : 'Faculty Count'); ?></th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem; text-align:center;"><?php echo e(app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr style="border-bottom:1px solid var(--gray-100); transition:background .15s ease;">
                    <td style="padding:1.15rem 1.5rem;">
                        <div style="font-weight:900; color:var(--navy); font-size:1rem;"><?php echo e($dept->name_ar); ?></div>
                        <div style="font-size:.84rem; color:var(--gray-500); margin-top:.2rem;"><?php echo e($dept->name_en); ?></div>
                    </td>
                    <td style="padding:1.15rem 1.5rem;">
                        <span style="background:#eff6ff; color:#1d4ed8; font-weight:800; font-size:.86rem; padding:.35rem .85rem; border-radius:8px; border:1.5px solid #bfdbfe; display:inline-block;">
                            <?php echo e($dept->code); ?>

                        </span>
                    </td>
                    <td style="padding:1.15rem 1.5rem; font-size:.92rem; color:var(--gray-700);">
                        <span style="font-weight:800; color:var(--navy);"><?php echo e($dept->specializations_count ?? 0); ?></span> <?php echo e(app()->getLocale() === 'ar' ? 'تخصص' : 'specs'); ?>

                    </td>
                    <td style="padding:1.15rem 1.5rem; text-align:center;">
                        <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:.45rem .95rem; font-weight:800; font-size:.86rem;">
                            <?php echo e($dept->faculty_members_count ?? 0); ?> <?php echo e(app()->getLocale() === 'ar' ? 'عضو' : 'members'); ?>

                        </span>
                    </td>
                    <td style="padding:1.15rem 1.5rem; text-align:center;">
                        <div style="display:flex; justify-content:center; gap:.6rem;">
                            <button type="button"
                                onclick="openEditProgramModal(<?php echo e($dept->id); ?>, '<?php echo e(addslashes($dept->name_ar)); ?>', '<?php echo e(addslashes($dept->name_en)); ?>', '<?php echo e(addslashes($dept->code)); ?>', '<?php echo e(addslashes($dept->description_ar ?? '')); ?>', '<?php echo e(addslashes($dept->description_en ?? '')); ?>')"
                                class="btn" style="background:#eff6ff; color:#1d4ed8; border:1.5px solid #bfdbfe; padding:.45rem .95rem; border-radius:10px; font-weight:800; font-size:.85rem;">
                                <i class="fas fa-edit"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'تعديل' : 'Edit'); ?></span>
                            </button>
                            <button type="button"
                                onclick="openDeleteModal('<?php echo e(route('admin.structure.department.destroy', ['locale' => app()->getLocale(), 'id' => $dept->id])); ?>', '<?php echo e(addslashes($dept->name_ar)); ?>')"
                                class="btn" style="background:#fef2f2; color:#dc2626; border:1.5px solid #fecaca; padding:.45rem .95rem; border-radius:10px; font-weight:800; font-size:.85rem;">
                                <i class="fas fa-trash-alt"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'حذف' : 'Delete'); ?></span>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding:3.5rem; color:var(--gray-400);">
                        <?php echo e(app()->getLocale() === 'ar' ? 'لا توجد برامج أكاديمية مسجلة' : 'No academic programs found'); ?>

                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="mobile-cards-list">
        <?php $__empty_1 = true; $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="m-card">
            <div class="m-card-header">
                <div>
                    <div class="m-card-title"><?php echo e($dept->name_ar); ?></div>
                    <div class="m-card-sub" dir="ltr"><?php echo e($dept->name_en); ?></div>
                </div>
                <span style="background:#eff6ff; color:#1d4ed8; font-weight:800; font-size:.78rem; padding:.25rem .65rem; border-radius:8px; border:1px solid #bfdbfe; flex-shrink:0;">
                    <?php echo e($dept->code); ?>

                </span>
            </div>
            <div class="m-card-body">
                <div class="m-card-row">
                    <span class="m-card-label"><?php echo e(app()->getLocale() === 'ar' ? 'التخصصات:' : 'Specializations:'); ?></span>
                    <span class="m-card-val"><?php echo e($dept->specializations_count ?? 0); ?> <?php echo e(app()->getLocale() === 'ar' ? 'تخصص' : 'specs'); ?></span>
                </div>
                <div class="m-card-row">
                    <span class="m-card-label"><?php echo e(app()->getLocale() === 'ar' ? 'أعضاء التدريس:' : 'Faculty:'); ?></span>
                    <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:.25rem .65rem; font-weight:800; font-size:.78rem;">
                        <?php echo e($dept->faculty_members_count ?? 0); ?> <?php echo e(app()->getLocale() === 'ar' ? 'عضو' : 'members'); ?>

                    </span>
                </div>
            </div>
            <div class="m-card-footer">
                <button type="button" onclick="openEditProgramModal(<?php echo e($dept->id); ?>, '<?php echo e(addslashes($dept->name_ar)); ?>', '<?php echo e(addslashes($dept->name_en)); ?>', '<?php echo e(addslashes($dept->code)); ?>', '<?php echo e(addslashes($dept->description_ar ?? '')); ?>', '<?php echo e(addslashes($dept->description_en ?? '')); ?>')" class="btn" style="background:#eff6ff; color:#1d4ed8; border:1.5px solid #bfdbfe; padding:.45rem .9rem; border-radius:10px; font-weight:800; font-size:.82rem;">
                    <i class="fas fa-edit"></i> <span><?php echo e(app()->getLocale() === 'ar' ? 'تعديل' : 'Edit'); ?></span>
                </button>
                <button type="button" onclick="openDeleteModal('<?php echo e(route('admin.structure.department.destroy', ['locale' => app()->getLocale(), 'id' => $dept->id])); ?>', '<?php echo e(addslashes($dept->name_ar)); ?>')" class="btn" style="background:#fef2f2; color:#dc2626; border:1.5px solid #fecaca; padding:.45rem .9rem; border-radius:10px; font-weight:800; font-size:.82rem;">
                    <i class="fas fa-trash-alt"></i> <span><?php echo e(app()->getLocale() === 'ar' ? 'حذف' : 'Delete'); ?></span>
                </button>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div style="text-align:center; padding:2.5rem; color:var(--gray-400);">
            <?php echo e(app()->getLocale() === 'ar' ? 'لا توجد برامج أكاديمية مسجلة' : 'No academic programs found'); ?>

        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>




<?php if($currentTab === 'ranks'): ?>
<div class="card" style="border-radius:18px; border:1px solid var(--gray-200); background:#fff; box-shadow:0 4px 20px rgba(15,23,42,0.05);">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1.25rem; padding:1.5rem 2rem; border-bottom:1px solid var(--gray-200);">
        <div>
            <h2 style="font-size:1.25rem; font-weight:900; color:var(--navy); margin:0 0 .3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-award" style="color:var(--gold);"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'قائمة الرتب الأكاديمية' : 'Academic Ranks'); ?></span>
            </h2>
            <p style="font-size:.88rem; color:var(--gray-500); margin:0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'إدارة الترتيب والمسميات الرسمية لأعضاء هيئة التدريس (بروفيسور، مشارك، مساعد...)' : 'Manage academic titles, ranks, and hierarchy order'); ?>

            </p>
        </div>
        <button type="button" onclick="openAddRankModal()" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#fff; font-weight:800; padding:.75rem 1.6rem; border-radius:12px; font-size:.95rem; display:inline-flex; align-items:center; gap:.6rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); transition:all .2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-plus-circle" style="color:#ffffff; font-size:1.1rem;"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'إضافة رتبة أكاديمية جديدة' : 'Add New Rank'); ?></span>
        </button>
    </div>

    <div class="desktop-table-wrap" style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1.5px solid var(--gray-200);">
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;"><?php echo e(app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية (عربي)' : 'Rank (Arabic)'); ?></th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;"><?php echo e(app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية (إنجليزي)' : 'Rank (English)'); ?></th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem; text-align:center;"><?php echo e(app()->getLocale() === 'ar' ? 'المستوى الترتيبي' : 'Order Level'); ?></th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem; text-align:center;"><?php echo e(app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس' : 'Faculty Count'); ?></th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem; text-align:center;"><?php echo e(app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $academicRanks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr style="border-bottom:1px solid var(--gray-100); transition:background .15s ease;">
                    <td style="padding:1.15rem 1.5rem; font-weight:900; color:var(--navy); font-size:1rem;">
                        <?php echo e($rank->name_ar); ?>

                    </td>
                    <td style="padding:1.15rem 1.5rem; font-size:.92rem; color:var(--gray-600); font-weight:700;">
                        <?php echo e($rank->name_en); ?>

                    </td>
                    <td style="padding:1.15rem 1.5rem; text-align:center;">
                        <span style="background:#f1f5f9; color:var(--navy); font-weight:900; font-size:.88rem; padding:.35rem .85rem; border-radius:8px; border:1.5px solid #cbd5e1;">
                            <?php echo e($rank->order_level); ?>

                        </span>
                    </td>
                    <td style="padding:1.15rem 1.5rem; text-align:center;">
                        <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:.45rem .95rem; font-weight:800; font-size:.86rem;">
                            <?php echo e($rank->faculty_members_count ?? 0); ?> <?php echo e(app()->getLocale() === 'ar' ? 'عضو' : 'members'); ?>

                        </span>
                    </td>
                    <td style="padding:1.15rem 1.5rem; text-align:center;">
                        <div style="display:flex; justify-content:center; gap:.6rem;">
                            <button type="button"
                                onclick="openEditRankModal(<?php echo e($rank->id); ?>, '<?php echo e(addslashes($rank->name_ar)); ?>', '<?php echo e(addslashes($rank->name_en)); ?>', <?php echo e($rank->order_level); ?>)"
                                class="btn" style="background:#eff6ff; color:#1d4ed8; border:1.5px solid #bfdbfe; padding:.45rem .95rem; border-radius:10px; font-weight:800; font-size:.85rem;">
                                <i class="fas fa-edit"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'تعديل' : 'Edit'); ?></span>
                            </button>
                            <button type="button"
                                onclick="openDeleteModal('<?php echo e(route('admin.structure.rank.destroy', ['locale' => app()->getLocale(), 'id' => $rank->id])); ?>', '<?php echo e(addslashes($rank->name_ar)); ?>')"
                                class="btn" style="background:#fef2f2; color:#dc2626; border:1.5px solid #fecaca; padding:.45rem .95rem; border-radius:10px; font-weight:800; font-size:.85rem;">
                                <i class="fas fa-trash-alt"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'حذف' : 'Delete'); ?></span>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding:3.5rem; color:var(--gray-400);">
                        <?php echo e(app()->getLocale() === 'ar' ? 'لا توجد رتب أكاديمية مسجلة' : 'No academic ranks found'); ?>

                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="mobile-cards-list">
        <?php $__empty_1 = true; $__currentLoopData = $academicRanks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="m-card">
            <div class="m-card-header">
                <div>
                    <div class="m-card-title"><?php echo e($rank->name_ar); ?></div>
                    <div class="m-card-sub" dir="ltr"><?php echo e($rank->name_en); ?></div>
                </div>
                <span style="background:#f1f5f9; color:var(--navy); font-weight:900; font-size:.78rem; padding:.25rem .65rem; border-radius:8px; border:1px solid #cbd5e1; flex-shrink:0;">
                    #<?php echo e($rank->order_level); ?>

                </span>
            </div>
            <div class="m-card-body">
                <div class="m-card-row">
                    <span class="m-card-label"><?php echo e(app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس:' : 'Faculty:'); ?></span>
                    <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:.25rem .65rem; font-weight:800; font-size:.78rem;">
                        <?php echo e($rank->faculty_members_count ?? 0); ?> <?php echo e(app()->getLocale() === 'ar' ? 'عضو' : 'members'); ?>

                    </span>
                </div>
            </div>
            <div class="m-card-footer">
                <button type="button" onclick="openEditRankModal(<?php echo e($rank->id); ?>, '<?php echo e(addslashes($rank->name_ar)); ?>', '<?php echo e(addslashes($rank->name_en)); ?>', <?php echo e($rank->order_level); ?>)" class="btn" style="background:#eff6ff; color:#1d4ed8; border:1.5px solid #bfdbfe; padding:.45rem .9rem; border-radius:10px; font-weight:800; font-size:.82rem;">
                    <i class="fas fa-edit"></i> <span><?php echo e(app()->getLocale() === 'ar' ? 'تعديل' : 'Edit'); ?></span>
                </button>
                <button type="button" onclick="openDeleteModal('<?php echo e(route('admin.structure.rank.destroy', ['locale' => app()->getLocale(), 'id' => $rank->id])); ?>', '<?php echo e(addslashes($rank->name_ar)); ?>')" class="btn" style="background:#fef2f2; color:#dc2626; border:1.5px solid #fecaca; padding:.45rem .9rem; border-radius:10px; font-weight:800; font-size:.82rem;">
                    <i class="fas fa-trash-alt"></i> <span><?php echo e(app()->getLocale() === 'ar' ? 'حذف' : 'Delete'); ?></span>
                </button>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div style="text-align:center; padding:2.5rem; color:var(--gray-400);">
            <?php echo e(app()->getLocale() === 'ar' ? 'لا توجد رتب أكاديمية مسجلة' : 'No academic ranks found'); ?>

        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>




<?php if($currentTab === 'specializations'): ?>
<div class="card" style="border-radius:18px; border:1px solid var(--gray-200); background:#fff; box-shadow:0 4px 20px rgba(15,23,42,0.05);">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1.25rem; padding:1.5rem 2rem; border-bottom:1px solid var(--gray-200);">
        <div>
            <h2 style="font-size:1.25rem; font-weight:900; color:var(--navy); margin:0 0 .3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-microscope" style="color:var(--gold);"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'قائمة التخصصات الدقيقة' : 'Specializations'); ?></span>
            </h2>
            <p style="font-size:.88rem; color:var(--gray-500); margin:0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'إدارة التخصصات الدقيقة وتوزيعها حسب البرامج الأكاديمية' : 'Manage academic fields and sub-specializations by program'); ?>

            </p>
        </div>
        <button type="button" onclick="openAddSpecModal()" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#fff; font-weight:800; padding:.75rem 1.6rem; border-radius:12px; font-size:.95rem; display:inline-flex; align-items:center; gap:.6rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); transition:all .2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-plus-circle" style="color:#ffffff; font-size:1.1rem;"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'إضافة تخصص جديد' : 'Add New Specialization'); ?></span>
        </button>
    </div>

    <div class="desktop-table-wrap" style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1.5px solid var(--gray-200);">
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;"><?php echo e(app()->getLocale() === 'ar' ? 'اسم التخصص (عربي)' : 'Specialization (Arabic)'); ?></th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;"><?php echo e(app()->getLocale() === 'ar' ? 'اسم التخصص (إنجليزي)' : 'Specialization (English)'); ?></th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;"><?php echo e(app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي التابع له' : 'Parent Academic Program'); ?></th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem; text-align:center;"><?php echo e(app()->getLocale() === 'ar' ? 'أعضاء التدريس' : 'Faculty Count'); ?></th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem; text-align:center;"><?php echo e(app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $specializations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr style="border-bottom:1px solid var(--gray-100); transition:background .15s ease;">
                    <td style="padding:1.15rem 1.5rem; font-weight:900; color:var(--navy); font-size:1rem;">
                        <?php echo e($spec->name_ar); ?>

                    </td>
                    <td style="padding:1.15rem 1.5rem; font-size:.92rem; color:var(--gray-600); font-weight:700;">
                        <?php echo e($spec->name_en); ?>

                    </td>
                    <td style="padding:1.15rem 1.5rem; font-size:.92rem; color:var(--navy); font-weight:800;">
                        <span style="background:#f1f5f9; padding:.4rem .95rem; border-radius:10px; border:1.5px solid #cbd5e1; display:inline-flex; align-items:center; gap:.5rem;">
                            <i class="fas fa-graduation-cap" style="color:var(--navy-light); font-size:.9rem;"></i>
                            <?php echo e(app()->getLocale() === 'ar' ? ($spec->department?->name_ar ?? 'غير محدد') : ($spec->department?->name_en ?? 'Unassigned')); ?>

                        </span>
                    </td>
                    <td style="padding:1.15rem 1.5rem; text-align:center;">
                        <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:.45rem .95rem; font-weight:800; font-size:.86rem;">
                            <?php echo e($spec->faculty_members_count ?? 0); ?> <?php echo e(app()->getLocale() === 'ar' ? 'عضو' : 'members'); ?>

                        </span>
                    </td>
                    <td style="padding:1.15rem 1.5rem; text-align:center;">
                        <div style="display:flex; justify-content:center; gap:.6rem;">
                            <button type="button"
                                onclick="openEditSpecModal(<?php echo e($spec->id); ?>, '<?php echo e(addslashes($spec->name_ar)); ?>', '<?php echo e(addslashes($spec->name_en)); ?>', <?php echo e($spec->department_id ?? 'null'); ?>)"
                                class="btn" style="background:#eff6ff; color:#1d4ed8; border:1.5px solid #bfdbfe; padding:.45rem .95rem; border-radius:10px; font-weight:800; font-size:.85rem;">
                                <i class="fas fa-edit"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'تعديل' : 'Edit'); ?></span>
                            </button>
                            <button type="button"
                                onclick="openDeleteModal('<?php echo e(route('admin.structure.specialization.destroy', ['locale' => app()->getLocale(), 'id' => $spec->id])); ?>', '<?php echo e(addslashes($spec->name_ar)); ?>')"
                                class="btn" style="background:#fef2f2; color:#dc2626; border:1.5px solid #fecaca; padding:.45rem .95rem; border-radius:10px; font-weight:800; font-size:.85rem;">
                                <i class="fas fa-trash-alt"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'حذف' : 'Delete'); ?></span>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding:3.5rem; color:var(--gray-400);">
                        <?php echo e(app()->getLocale() === 'ar' ? 'لا توجد تخصصات مسجلة' : 'No specializations found'); ?>

                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="mobile-cards-list">
        <?php $__empty_1 = true; $__currentLoopData = $specializations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="m-card">
            <div class="m-card-header">
                <div>
                    <div class="m-card-title"><?php echo e($spec->name_ar); ?></div>
                    <div class="m-card-sub" dir="ltr"><?php echo e($spec->name_en); ?></div>
                </div>
                <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:.25rem .65rem; font-weight:800; font-size:.76rem; flex-shrink:0;">
                    <?php echo e($spec->faculty_members_count ?? 0); ?> <?php echo e(app()->getLocale() === 'ar' ? 'عضو' : 'members'); ?>

                </span>
            </div>
            <div class="m-card-body">
                <div class="m-card-row">
                    <span class="m-card-label"><?php echo e(app()->getLocale() === 'ar' ? 'البرنامج:' : 'Program:'); ?></span>
                    <span class="m-card-val"><?php echo e(app()->getLocale() === 'ar' ? ($spec->department?->name_ar ?? 'غير محدد') : ($spec->department?->name_en ?? 'Unassigned')); ?></span>
                </div>
            </div>
            <div class="m-card-footer">
                <button type="button" onclick="openEditSpecModal(<?php echo e($spec->id); ?>, '<?php echo e(addslashes($spec->name_ar)); ?>', '<?php echo e(addslashes($spec->name_en)); ?>', <?php echo e($spec->department_id ?? 'null'); ?>)" class="btn" style="background:#eff6ff; color:#1d4ed8; border:1.5px solid #bfdbfe; padding:.45rem .9rem; border-radius:10px; font-weight:800; font-size:.82rem;">
                    <i class="fas fa-edit"></i> <span><?php echo e(app()->getLocale() === 'ar' ? 'تعديل' : 'Edit'); ?></span>
                </button>
                <button type="button" onclick="openDeleteModal('<?php echo e(route('admin.structure.specialization.destroy', ['locale' => app()->getLocale(), 'id' => $spec->id])); ?>', '<?php echo e(addslashes($spec->name_ar)); ?>')" class="btn" style="background:#fef2f2; color:#dc2626; border:1.5px solid #fecaca; padding:.45rem .9rem; border-radius:10px; font-weight:800; font-size:.82rem;">
                    <i class="fas fa-trash-alt"></i> <span><?php echo e(app()->getLocale() === 'ar' ? 'حذف' : 'Delete'); ?></span>
                </button>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div style="text-align:center; padding:2.5rem; color:var(--gray-400);">
            <?php echo e(app()->getLocale() === 'ar' ? 'لا توجد تخصصات مسجلة' : 'No specializations found'); ?>

        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>






<div id="addProgramModal" class="modal-backdrop">
    <div class="modal-card" style="max-width:960px; width:95%;">
        
        <div style="background:linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); padding:1.35rem 1.85rem; border-bottom:1.5px solid #bae6fd; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:1rem;">
                <div style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.4rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); flex-shrink:0;">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div>
                    <h3 style="font-size:1.25rem; font-weight:900; color:#0b1f3a; margin:0 0 .15rem;"><?php echo e(app()->getLocale() === 'ar' ? 'إضافة برنامج أكاديمي جديد' : 'Add Academic Program'); ?></h3>
                    <p style="font-size:.82rem; color:#475569; margin:0;"><?php echo e(app()->getLocale() === 'ar' ? 'تسجيل برنامج أكاديمي جديد وتخصيص رمزه ورسالته للجمهور' : 'Register a new academic program with its official code and public overview'); ?></p>
                </div>
            </div>
            <button type="button" onclick="closeModal('addProgramModal')" style="width:38px; height:38px; border-radius:50%; background:#ffffff; border:1px solid #cbd5e1; cursor:pointer; font-size:1.3rem; color:#64748b; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#fee2e2'; this.style.color='#dc2626'" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'">&times;</button>
        </div>

        <form action="<?php echo e(route('admin.structure.department.store', ['locale' => app()->getLocale()])); ?>" method="POST" style="padding:1.65rem 1.85rem; background:#ffffff;">
            <?php echo csrf_field(); ?>
            <div class="modal-grid-2col">
                
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-id-card text-sky-600"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '1. الهوية والرموز المعتمدة' : '1. Identity & Codes'); ?></span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'إلزامي' : 'Required'); ?></span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-tag text-sky-600"></i> <?php echo e(app()->getLocale() === 'ar' ? 'اسم البرنامج (بالعربية) *' : 'Program Name (Arabic) *'); ?></label>
                        <input type="text" name="name_ar" required class="expert-input" placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'مثال: قسم علوم الحاسوب وتقنية المعلومات' : 'e.g. CS Department'); ?>">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-globe text-sky-600"></i> Program Name (English) *</label>
                        <input type="text" name="name_en" required class="expert-input" placeholder="e.g. Computer Science & IT">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-barcode text-sky-600"></i> <?php echo e(app()->getLocale() === 'ar' ? 'الكود التعريفي (رمز مختصر رسمي) *' : 'Code *'); ?></label>
                        <input type="text" name="code" required class="expert-input" placeholder="مثال: CSIT, SWE, EEE" style="text-transform:uppercase;">
                        <small style="color:#64748b; font-size:.75rem; margin-top:.3rem; display:block;"><?php echo e(app()->getLocale() === 'ar' ? 'رمز إنجليزي مختصر يظهر في الجداول والأقسام' : 'Short identifier used across systems'); ?></small>
                    </div>
                </div>

                
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-align-right text-sky-600"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '2. الرسالة والتعريف العام بالموقع' : '2. Public Overview & Mission'); ?></span>
                        </span>
                        <span style="font-size:.7rem; background:#dbeafe; color:#0284c7; padding:.15rem .5rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'اختياري' : 'Optional'); ?></span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-pen text-sky-600"></i> <?php echo e(app()->getLocale() === 'ar' ? 'نبذة مختصرة عن أهداف البرنامج' : 'Program Summary'); ?></label>
                        <textarea name="description_ar" rows="4" class="expert-input" style="height:auto; padding:.75rem 1rem; line-height:1.5;" placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'اكتب نبذة عن أهداف ورسالة البرنامج الأكاديمي...' : 'Brief summary of the program...'); ?>"></textarea>
                    </div>

                    <div style="background:#ffffff; border:1px solid #bae6fd; border-radius:12px; padding:.75rem .95rem; font-size:.76rem; color:#0369a1; line-height:1.6; display:flex; align-items:flex-start; gap:.55rem;">
                        <i class="fas fa-info-circle text-sky-600" style="font-size:.95rem; margin-top:.15rem;"></i>
                        <div>
                            <strong><?php echo e(app()->getLocale() === 'ar' ? 'أين يظهر هذا الحقل؟' : 'Where does this appear?'); ?></strong><br>
                            <?php echo e(app()->getLocale() === 'ar' ? 'يظهر هذا الوصف في واجهة الموقع العام للزوار والطلاب عند استعراض بطاقة وتفاصيل البرنامج، ويمكن تركه فارغاً وتعديله لاحقاً.' : 'Displayed in the public website header for this program. You can leave it empty.'); ?>

                        </div>
                    </div>
                </div>
            </div>

            
            <div style="display:flex; justify-content:flex-end; gap:.85rem; border-top:1.5px solid #e2e8f0; padding-top:1.25rem; margin-top:1.25rem;">
                <button type="button" onclick="closeModal('addProgramModal')" class="btn-expert-cancel"><?php echo e(app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel'); ?></button>
                <button type="submit" class="btn-expert-primary">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'حفظ وإضافة البرنامج' : 'Save Program'); ?></span>
                </button>
            </div>
        </form>
    </div>
</div>


<div id="editProgramModal" class="modal-backdrop">
    <div class="modal-card" style="max-width:960px; width:95%;">
        
        <div style="background:linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); padding:1.35rem 1.85rem; border-bottom:1.5px solid #bae6fd; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:1rem;">
                <div style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.4rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); flex-shrink:0;">
                    <i class="fas fa-edit"></i>
                </div>
                <div>
                    <h3 style="font-size:1.25rem; font-weight:900; color:#0b1f3a; margin:0 0 .15rem;"><?php echo e(app()->getLocale() === 'ar' ? 'تعديل البرنامج الأكاديمي' : 'Edit Academic Program'); ?></h3>
                    <p style="font-size:.82rem; color:#475569; margin:0;"><?php echo e(app()->getLocale() === 'ar' ? 'تحديث مسمى وبيانات البرنامج الأكاديمي والنبذة التعريفية' : 'Update department credentials'); ?></p>
                </div>
            </div>
            <button type="button" onclick="closeModal('editProgramModal')" style="width:38px; height:38px; border-radius:50%; background:#ffffff; border:1px solid #cbd5e1; cursor:pointer; font-size:1.3rem; color:#64748b; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#fee2e2'; this.style.color='#dc2626'" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'">&times;</button>
        </div>

        <form id="editProgramForm" method="POST" style="padding:1.65rem 1.85rem; background:#ffffff;">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="modal-grid-2col">
                
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-id-card text-sky-600"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '1. الهوية والرموز المعتمدة' : '1. Identity & Codes'); ?></span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'إلزامي' : 'Required'); ?></span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-tag text-sky-600"></i> <?php echo e(app()->getLocale() === 'ar' ? 'اسم البرنامج (بالعربية) *' : 'Program Name (Arabic) *'); ?></label>
                        <input type="text" id="edit_prog_name_ar" name="name_ar" required class="expert-input">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-globe text-sky-600"></i> Program Name (English) *</label>
                        <input type="text" id="edit_prog_name_en" name="name_en" required class="expert-input">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-barcode text-sky-600"></i> <?php echo e(app()->getLocale() === 'ar' ? 'الكود التعريفي *' : 'Code *'); ?></label>
                        <input type="text" id="edit_prog_code" name="code" required class="expert-input" style="text-transform:uppercase;">
                    </div>
                </div>

                
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-align-right text-sky-600"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '2. الرسالة والتعريف العام بالموقع' : '2. Public Overview & Mission'); ?></span>
                        </span>
                        <span style="font-size:.7rem; background:#dbeafe; color:#0284c7; padding:.15rem .5rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'اختياري' : 'Optional'); ?></span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-pen text-sky-600"></i> <?php echo e(app()->getLocale() === 'ar' ? 'نبذة مختصرة عن البرنامج الأكاديمي' : 'Description (Optional)'); ?></label>
                        <textarea id="edit_prog_desc_ar" name="description_ar" rows="4" class="expert-input" style="height:auto; padding:.75rem 1rem; line-height:1.5;"></textarea>
                    </div>

                    <div style="background:#ffffff; border:1px solid #bae6fd; border-radius:12px; padding:.75rem .95rem; font-size:.76rem; color:#0369a1; line-height:1.6; display:flex; align-items:flex-start; gap:.55rem;">
                        <i class="fas fa-info-circle text-sky-600" style="font-size:.95rem; margin-top:.15rem;"></i>
                        <div>
                            <?php echo e(app()->getLocale() === 'ar' ? 'تظهر هذه النبذة في ترويسة البرنامج بالموقع العام للمشاهدين والطلاب.' : 'Displayed on the public page banner.'); ?>

                        </div>
                    </div>
                </div>
            </div>

            
            <div style="display:flex; justify-content:flex-end; gap:.85rem; border-top:1.5px solid #e2e8f0; padding-top:1.25rem; margin-top:1.25rem;">
                <button type="button" onclick="closeModal('editProgramModal')" class="btn-expert-cancel"><?php echo e(app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel'); ?></button>
                <button type="submit" class="btn-expert-primary">
                    <i class="fas fa-save"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'تحديث وتثبيت التعديلات' : 'Update Program'); ?></span>
                </button>
            </div>
        </form>
    </div>
</div>


<div id="addRankModal" class="modal-backdrop">
    <div class="modal-card" style="max-width:880px; width:95%;">
        
        <div style="background:linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); padding:1.35rem 1.85rem; border-bottom:1.5px solid #bae6fd; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:1rem;">
                <div style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.4rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); flex-shrink:0;">
                    <i class="fas fa-award"></i>
                </div>
                <div>
                    <h3 style="font-size:1.25rem; font-weight:900; color:#0b1f3a; margin:0 0 .15rem;"><?php echo e(app()->getLocale() === 'ar' ? 'إضافة رتبة أكاديمية جديدة' : 'Add Academic Rank'); ?></h3>
                    <p style="font-size:.82rem; color:#475569; margin:0;"><?php echo e(app()->getLocale() === 'ar' ? 'تعريف مسمى رتبة جديدة وتحديد أولويتها الهرمية في النظام' : 'Define new faculty academic rank and priority'); ?></p>
                </div>
            </div>
            <button type="button" onclick="closeModal('addRankModal')" style="width:38px; height:38px; border-radius:50%; background:#ffffff; border:1px solid #cbd5e1; cursor:pointer; font-size:1.3rem; color:#64748b; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#fee2e2'; this.style.color='#dc2626'" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'">&times;</button>
        </div>

        <form action="<?php echo e(route('admin.structure.rank.store', ['locale' => app()->getLocale()])); ?>" method="POST" style="padding:1.65rem 1.85rem; background:#ffffff;">
            <?php echo csrf_field(); ?>
            <div class="modal-grid-2col">
                
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-certificate text-sky-600"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '1. المسميات المعتمدة للرتبة' : '1. Rank Titles'); ?></span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'إلزامي' : 'Required'); ?></span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-tag text-sky-600"></i> <?php echo e(app()->getLocale() === 'ar' ? 'اسم الرتبة (بالعربية) *' : 'Rank Name (Arabic) *'); ?></label>
                        <input type="text" name="name_ar" required class="expert-input" placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'مثال: أستاذ كرسي / أستاذ متميز' : 'e.g. Distinguished Professor'); ?>">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-globe text-sky-600"></i> Rank Name (English) *</label>
                        <input type="text" name="name_en" required class="expert-input" placeholder="e.g. Distinguished Professor">
                    </div>
                </div>

                
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-sort-numeric-down text-sky-600"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '2. الترتيب الهرمي والأولوية' : '2. Hierarchy & Order'); ?></span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'الأقدمية' : 'Priority'); ?></span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-layer-group text-sky-600"></i> <?php echo e(app()->getLocale() === 'ar' ? 'المستوى الترتيبي (الأولوية 1 - 20) *' : 'Order Level (1 to 20) *'); ?></label>
                        <input type="number" name="order_level" min="1" max="20" required class="expert-input" value="6">
                    </div>

                    <div style="background:#ffffff; border:1px solid #bae6fd; border-radius:12px; padding:.75rem .95rem; font-size:.76rem; color:#0369a1; line-height:1.6; display:flex; align-items:flex-start; gap:.55rem;">
                        <i class="fas fa-info-circle text-sky-600" style="font-size:.95rem; margin-top:.15rem;"></i>
                        <div>
                            <strong><?php echo e(app()->getLocale() === 'ar' ? 'كيف يعمل الترتيب الهرمي؟' : 'How does priority work?'); ?></strong><br>
                            <?php echo e(app()->getLocale() === 'ar' ? 'الرقم 1 يمثل أعلى أولوية وأقدم رتبة (أستاذ بروفيسور)، تليه الرتب تصاعدياً لترتيب ظهور الأساتذة في الدليل الأكاديمي والموقع العام.' : 'Level 1 is highest rank (Professor), followed ascendingly.'); ?>

                        </div>
                    </div>
                </div>
            </div>

            
            <div style="display:flex; justify-content:flex-end; gap:.85rem; border-top:1.5px solid #e2e8f0; padding-top:1.25rem; margin-top:1.25rem;">
                <button type="button" onclick="closeModal('addRankModal')" class="btn-expert-cancel"><?php echo e(app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel'); ?></button>
                <button type="submit" class="btn-expert-primary">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'حفظ الرتبة' : 'Save Rank'); ?></span>
                </button>
            </div>
        </form>
    </div>
</div>


<div id="editRankModal" class="modal-backdrop">
    <div class="modal-card" style="max-width:880px; width:95%;">
        
        <div style="background:linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); padding:1.35rem 1.85rem; border-bottom:1.5px solid #bae6fd; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:1rem;">
                <div style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.4rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); flex-shrink:0;">
                    <i class="fas fa-edit"></i>
                </div>
                <div>
                    <h3 style="font-size:1.25rem; font-weight:900; color:#0b1f3a; margin:0 0 .15rem;"><?php echo e(app()->getLocale() === 'ar' ? 'تعديل الرتبة الأكاديمية' : 'Edit Academic Rank'); ?></h3>
                    <p style="font-size:.82rem; color:#475569; margin:0;"><?php echo e(app()->getLocale() === 'ar' ? 'تعديل مسمى ومستوى الرتبة الأكاديمية' : 'Update rank details'); ?></p>
                </div>
            </div>
            <button type="button" onclick="closeModal('editRankModal')" style="width:38px; height:38px; border-radius:50%; background:#ffffff; border:1px solid #cbd5e1; cursor:pointer; font-size:1.3rem; color:#64748b; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#fee2e2'; this.style.color='#dc2626'" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'">&times;</button>
        </div>

        <form id="editRankForm" method="POST" style="padding:1.65rem 1.85rem; background:#ffffff;">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="modal-grid-2col">
                
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-certificate text-sky-600"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '1. المسميات المعتمدة للرتبة' : '1. Rank Titles'); ?></span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'إلزامي' : 'Required'); ?></span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-tag text-sky-600"></i> <?php echo e(app()->getLocale() === 'ar' ? 'اسم الرتبة (بالعربية) *' : 'Rank Name (Arabic) *'); ?></label>
                        <input type="text" id="edit_rank_name_ar" name="name_ar" required class="expert-input">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-globe text-sky-600"></i> Rank Name (English) *</label>
                        <input type="text" id="edit_rank_name_en" name="name_en" required class="expert-input">
                    </div>
                </div>

                
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-sort-numeric-down text-sky-600"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '2. الترتيب الهرمي والأولوية' : '2. Hierarchy & Order'); ?></span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'الأقدمية' : 'Priority'); ?></span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-layer-group text-sky-600"></i> <?php echo e(app()->getLocale() === 'ar' ? 'المستوى الترتيبي *' : 'Order Level *'); ?></label>
                        <input type="number" id="edit_rank_order" name="order_level" min="1" max="20" required class="expert-input">
                    </div>

                    <div style="background:#ffffff; border:1px solid #bae6fd; border-radius:12px; padding:.75rem .95rem; font-size:.76rem; color:#0369a1; line-height:1.6; display:flex; align-items:flex-start; gap:.55rem;">
                        <i class="fas fa-info-circle text-sky-600" style="font-size:.95rem; margin-top:.15rem;"></i>
                        <div>
                            <?php echo e(app()->getLocale() === 'ar' ? 'الرقم 1 يمثل أعلى رتبة، تليها الرتب تصاعدياً.' : 'Level 1 is highest priority.'); ?>

                        </div>
                    </div>
                </div>
            </div>

            
            <div style="display:flex; justify-content:flex-end; gap:.85rem; border-top:1.5px solid #e2e8f0; padding-top:1.25rem; margin-top:1.25rem;">
                <button type="button" onclick="closeModal('editRankModal')" class="btn-expert-cancel"><?php echo e(app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel'); ?></button>
                <button type="submit" class="btn-expert-primary">
                    <i class="fas fa-save"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'تحديث الرتبة' : 'Update Rank'); ?></span>
                </button>
            </div>
        </form>
    </div>
</div>


<div id="addSpecModal" class="modal-backdrop">
    <div class="modal-card" style="max-width:960px; width:95%;">
        
        <div style="background:linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); padding:1.35rem 1.85rem; border-bottom:1.5px solid #bae6fd; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:1rem;">
                <div style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.4rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); flex-shrink:0;">
                    <i class="fas fa-microscope"></i>
                </div>
                <div>
                    <h3 style="font-size:1.25rem; font-weight:900; color:#0b1f3a; margin:0 0 .15rem;"><?php echo e(app()->getLocale() === 'ar' ? 'إضافة تخصص دقيق جديد' : 'Add Specialization'); ?></h3>
                    <p style="font-size:.82rem; color:#475569; margin:0;"><?php echo e(app()->getLocale() === 'ar' ? 'ربط التخصص الدقيق بالبرنامج الأكاديمي المعتمد وتوثيقه باللغتين' : 'Assign sub-specialization to department'); ?></p>
                </div>
            </div>
            <button type="button" onclick="closeModal('addSpecModal')" style="width:38px; height:38px; border-radius:50%; background:#ffffff; border:1px solid #cbd5e1; cursor:pointer; font-size:1.3rem; color:#64748b; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#fee2e2'; this.style.color='#dc2626'" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'">&times;</button>
        </div>

        <form action="<?php echo e(route('admin.structure.specialization.store', ['locale' => app()->getLocale()])); ?>" method="POST" style="padding:1.65rem 1.85rem; background:#ffffff;">
            <?php echo csrf_field(); ?>
            <div class="modal-grid-2col">
                
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-graduation-cap text-sky-600"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '1. التبعية للبرنامج الأكاديمي' : '1. Academic Affiliation'); ?></span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'إلزامي' : 'Required'); ?></span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-sitemap text-sky-600"></i> <?php echo e(app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي التابع له *' : 'Parent Academic Program *'); ?></label>
                        <select name="department_id" required class="expert-input" style="cursor:pointer;">
                            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($dept->id); ?>"><?php echo e(app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en); ?> (<?php echo e($dept->code); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div style="background:#ffffff; border:1px solid #bae6fd; border-radius:12px; padding:.75rem .95rem; font-size:.76rem; color:#0369a1; line-height:1.6; display:flex; align-items:flex-start; gap:.55rem;">
                        <i class="fas fa-link text-sky-600" style="font-size:.95rem; margin-top:.15rem;"></i>
                        <div>
                            <strong><?php echo e(app()->getLocale() === 'ar' ? 'الربط المؤسسي' : 'Structure Link'); ?></strong><br>
                            <?php echo e(app()->getLocale() === 'ar' ? 'سيتم ربط هذا التخصص تلقائياً بالبرنامج المختار، وسيظهر لأعضاء هيئة التدريس التابعين له عند تحديد اهتماماتهم وتخصصاتهم الدقيقة.' : 'Sub-specialization will be grouped under this program.'); ?>

                        </div>
                    </div>
                </div>

                
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-tag text-sky-600"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '2. مسمى التخصص باللغتين' : '2. Specialization Names'); ?></span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'إلزامي' : 'Required'); ?></span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-tag text-sky-600"></i> <?php echo e(app()->getLocale() === 'ar' ? 'اسم التخصص (بالعربية) *' : 'Specialization Name (Arabic) *'); ?></label>
                        <input type="text" name="name_ar" required class="expert-input" placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'مثال: الذكاء الاصطناعي وتعلم الآلة' : 'e.g. Artificial Intelligence'); ?>">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-globe text-sky-600"></i> Specialization Name (English) *</label>
                        <input type="text" name="name_en" required class="expert-input" placeholder="e.g. Artificial Intelligence & Machine Learning">
                    </div>
                </div>
            </div>

            
            <div style="display:flex; justify-content:flex-end; gap:.85rem; border-top:1.5px solid #e2e8f0; padding-top:1.25rem; margin-top:1.25rem;">
                <button type="button" onclick="closeModal('addSpecModal')" class="btn-expert-cancel"><?php echo e(app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel'); ?></button>
                <button type="submit" class="btn-expert-primary">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'حفظ وإضافة التخصص' : 'Save Specialization'); ?></span>
                </button>
            </div>
        </form>
    </div>
</div>


<div id="editSpecModal" class="modal-backdrop">
    <div class="modal-card" style="max-width:960px; width:95%;">
        
        <div style="background:linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); padding:1.35rem 1.85rem; border-bottom:1.5px solid #bae6fd; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:1rem;">
                <div style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.4rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); flex-shrink:0;">
                    <i class="fas fa-edit"></i>
                </div>
                <div>
                    <h3 style="font-size:1.25rem; font-weight:900; color:#0b1f3a; margin:0 0 .15rem;"><?php echo e(app()->getLocale() === 'ar' ? 'تعديل التخصص الدقيق' : 'Edit Specialization'); ?></h3>
                    <p style="font-size:.82rem; color:#475569; margin:0;"><?php echo e(app()->getLocale() === 'ar' ? 'تحديث مسمى وبيانات التخصص والبرنامج التابع له' : 'Update specialization details'); ?></p>
                </div>
            </div>
            <button type="button" onclick="closeModal('editSpecModal')" style="width:38px; height:38px; border-radius:50%; background:#ffffff; border:1px solid #cbd5e1; cursor:pointer; font-size:1.3rem; color:#64748b; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#fee2e2'; this.style.color='#dc2626'" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'">&times;</button>
        </div>

        <form id="editSpecForm" method="POST" style="padding:1.65rem 1.85rem; background:#ffffff;">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="modal-grid-2col">
                
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-graduation-cap text-sky-600"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '1. التبعية للبرنامج الأكاديمي' : '1. Academic Affiliation'); ?></span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'إلزامي' : 'Required'); ?></span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-sitemap text-sky-600"></i> <?php echo e(app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي التابع له *' : 'Parent Academic Program *'); ?></label>
                        <select id="edit_spec_dept_id" name="department_id" required class="expert-input" style="cursor:pointer;">
                            <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($dept->id); ?>"><?php echo e(app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en); ?> (<?php echo e($dept->code); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>

                
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-tag text-sky-600"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '2. مسمى التخصص باللغتين' : '2. Specialization Names'); ?></span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'إلزامي' : 'Required'); ?></span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-tag text-sky-600"></i> <?php echo e(app()->getLocale() === 'ar' ? 'اسم التخصص (بالعربية) *' : 'Specialization Name (Arabic) *'); ?></label>
                        <input type="text" id="edit_spec_name_ar" name="name_ar" required class="expert-input">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-globe text-sky-600"></i> Specialization Name (English) *</label>
                        <input type="text" id="edit_spec_name_en" name="name_en" required class="expert-input">
                    </div>
                </div>
            </div>

            
            <div style="display:flex; justify-content:flex-end; gap:.85rem; border-top:1.5px solid #e2e8f0; padding-top:1.25rem; margin-top:1.25rem;">
                <button type="button" onclick="closeModal('editSpecModal')" class="btn-expert-cancel"><?php echo e(app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel'); ?></button>
                <button type="submit" class="btn-expert-primary">
                    <i class="fas fa-save"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'تحديث التخصص' : 'Update Specialization'); ?></span>
                </button>
            </div>
        </form>
    </div>
</div>


<div id="deleteConfirmModal" class="modal-backdrop">
    <div class="modal-card" style="max-width:520px; width:100%; border:2px solid #fecaca; text-align:center;">
        <div style="padding:2.5rem 2rem 1.75rem;">
            <div style="width:72px; height:72px; border-radius:50%; background:#fee2e2; color:#dc2626; display:flex; align-items:center; justify-content:center; font-size:2rem; margin:0 auto 1.5rem; border:3px solid #fca5a5; box-shadow:0 8px 24px rgba(220,38,38,0.2);">
                <i class="fas fa-trash-alt"></i>
            </div>
            <h3 style="font-size:1.45rem; font-weight:900; color:var(--navy); margin:0 0 .6rem;">
                <?php echo e(app()->getLocale() === 'ar' ? 'تأكيد عملية الحذف' : 'Confirm Deletion'); ?>

            </h3>
            <p style="font-size:.95rem; color:var(--gray-600); margin:0 0 1.25rem; line-height:1.6;">
                <?php echo e(app()->getLocale() === 'ar' ? 'هل أنت متأكد من رغبتك في حذف هذا العنصر نهائياً من النظام؟ لا يمكن التراجع عن هذا الإجراء.' : 'Are you sure you want to permanently delete this item?'); ?>

            </p>
            <div id="deleteItemName" style="background:#f8fafc; padding:1rem 1.25rem; border-radius:12px; border:1.5px solid #e2e8f0; font-weight:900; color:#dc2626; font-size:1.05rem; margin-bottom:1.75rem;"></div>
            
            <form id="deleteForm" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <div style="display:flex; justify-content:center; gap:1rem;">
                    <button type="button" onclick="closeModal('deleteConfirmModal')" class="btn-expert-cancel" style="min-width:120px;">
                        <?php echo e(app()->getLocale() === 'ar' ? 'تراجع' : 'Cancel'); ?>

                    </button>
                    <button type="submit" style="height:52px; padding:0 2.25rem; background:#dc2626; color:#ffffff; font-size:1.05rem; font-weight:800; border-radius:12px; border:none; cursor:pointer; box-shadow:0 6px 18px rgba(220,38,38,0.35); transition:all .2s;" onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">
                        <i class="fas fa-trash-alt"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'نعم، احذف نهائياً' : 'Yes, Delete'); ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Program Modals
    function openAddProgramModal() {
        openModal('addProgramModal');
    }

    function openEditProgramModal(id, nameAr, nameEn, code, descAr, descEn) {
        document.getElementById('edit_prog_name_ar').value = nameAr;
        document.getElementById('edit_prog_name_en').value = nameEn;
        document.getElementById('edit_prog_code').value = code;
        document.getElementById('edit_prog_desc_ar').value = descAr;
        
        const actionUrl = "<?php echo e(url(app()->getLocale() . '/admin/structure/department')); ?>/" + id;
        document.getElementById('editProgramForm').action = actionUrl;

        openModal('editProgramModal');
    }

    // Rank Modals
    function openAddRankModal() {
        openModal('addRankModal');
    }

    function openEditRankModal(id, nameAr, nameEn, order) {
        document.getElementById('edit_rank_name_ar').value = nameAr;
        document.getElementById('edit_rank_name_en').value = nameEn;
        document.getElementById('edit_rank_order').value = order;

        const actionUrl = "<?php echo e(url(app()->getLocale() . '/admin/structure/rank')); ?>/" + id;
        document.getElementById('editRankForm').action = actionUrl;

        openModal('editRankModal');
    }

    // Specialization Modals
    function openAddSpecModal() {
        openModal('addSpecModal');
    }

    function openEditSpecModal(id, nameAr, nameEn, deptId) {
        document.getElementById('edit_spec_name_ar').value = nameAr;
        document.getElementById('edit_spec_name_en').value = nameEn;
        if (deptId) {
            document.getElementById('edit_spec_dept_id').value = deptId;
        }

        const actionUrl = "<?php echo e(url(app()->getLocale() . '/admin/structure/specialization')); ?>/" + id;
        document.getElementById('editSpecForm').action = actionUrl;

        openModal('editSpecModal');
    }

    // Delete Modal
    function openDeleteModal(actionUrl, itemName) {
        document.getElementById('deleteItemName').innerText = itemName;
        document.getElementById('deleteForm').action = actionUrl;
        openModal('deleteConfirmModal');
    }

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-backdrop').forEach(el => el.style.display = 'none');
            document.body.style.overflow = 'auto';
        }
    });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views/admin/structure/index.blade.php ENDPATH**/ ?>