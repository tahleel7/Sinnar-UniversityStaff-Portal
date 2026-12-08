
<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'إدارة أعضاء هيئة التدريس' : 'Manage Faculty'); ?>
<?php $__env->startSection('page-title', app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس' : 'Faculty Members'); ?>

<?php $__env->startPush('styles'); ?>
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        corePlugins: {
            preflight: false,
        }
    }
</script>
<link rel="stylesheet" href="<?php echo e(asset('css/admin-faculty.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<?php
    $currentUser = auth()->user();
    $isCoordinator = $currentUser->isProgramCoordinator() && !$currentUser->isSuperAdmin();
    $managedDepts = $isCoordinator ? $currentUser->getManagedDepartmentsList() : collect();
    $managedDeptIds = $managedDepts->pluck('id')->all();

    if ($isCoordinator && !empty($managedDeptIds)) {
        $totalMembers = \App\Models\FacultyMember::whereIn('department_id', $managedDeptIds)->count();
        $publishedMembers = \App\Models\FacultyMember::whereIn('department_id', $managedDeptIds)->where('profile_status', 'published')->count();
        $totalPubs = \App\Models\Publication::whereHas('facultyMembers', fn($q) => $q->whereIn('department_id', $managedDeptIds))->count();
        $totalPrograms = $managedDepts->count();
    } else {
        $totalMembers = \App\Models\FacultyMember::count();
        $publishedMembers = \App\Models\FacultyMember::where('profile_status', 'published')->count();
        $totalPubs = \App\Models\Publication::count();
        $totalPrograms = \App\Models\Department::count();
    }
?>


<div class="stat-cards" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); margin-bottom: 1.75rem;">
    <div class="stat-card" style="border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid var(--gray-200);">
        <div class="stat-icon stat-icon-blue" style="background:#eff6ff; color:#1d4ed8; border-radius:12px;">
            <i class="fas fa-user-graduate"></i>
        </div>
        <div>
            <div class="stat-value" style="font-size: 1.75rem; font-weight: 800; color: var(--navy);"><?php echo e($totalMembers); ?></div>
            <div class="stat-label" style="font-size: .82rem; font-weight: 600; color: var(--gray-500);"><?php echo e($isCoordinator ? (app()->getLocale() === 'ar' ? 'أساتذة البرامج التابعة لك' : 'Program Faculty Members') : (app()->getLocale() === 'ar' ? 'إجمالي أعضاء التدريس' : 'Total Faculty Members')); ?></div>
        </div>
    </div>

    <div class="stat-card" style="border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid var(--gray-200);">
        <div class="stat-icon stat-icon-green" style="background:#ecfdf5; color:#047857; border-radius:12px;">
            <i class="fas fa-check-circle"></i>
        </div>
        <div>
            <div class="stat-value" style="font-size: 1.75rem; font-weight: 800; color: #047857;"><?php echo e($publishedMembers); ?></div>
            <div class="stat-label" style="font-size: .82rem; font-weight: 600; color: var(--gray-500);"><?php echo e(app()->getLocale() === 'ar' ? 'ملفات منشورة ومعتمدة' : 'Published Profiles'); ?></div>
        </div>
    </div>

    <div class="stat-card" style="border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid var(--gray-200);">
        <div class="stat-icon" style="background:#e0f2fe; color:#0284c7; border-radius:12px;">
            <i class="fas fa-book-open"></i>
        </div>
        <div>
            <div class="stat-value" style="font-size: 1.75rem; font-weight: 800; color: #0284c7;"><?php echo e($totalPubs); ?></div>
            <div class="stat-label" style="font-size: .82rem; font-weight: 600; color: var(--gray-500);"><?php echo e(app()->getLocale() === 'ar' ? 'الإنتاج والمنشورات العلمية' : 'Scientific Publications'); ?></div>
        </div>
    </div>

    <div class="stat-card" style="border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid var(--gray-200);">
        <div class="stat-icon" style="background:#f5f3ff; color:#6d28d9; border-radius:12px;">
            <i class="fas fa-sitemap"></i>
        </div>
        <div>
            <div class="stat-value" style="font-size: 1.75rem; font-weight: 800; color: #6d28d9;"><?php echo e($isCoordinator ? $totalPrograms : $totalPrograms); ?></div>
            <div class="stat-label" style="font-size: .82rem; font-weight: 600; color: var(--gray-500);"><?php echo e($isCoordinator ? (app()->getLocale() === 'ar' ? 'البرامج التابعة لك' : 'Assigned Programs') : (app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs')); ?></div>
        </div>
    </div>
</div>

<?php if(session('success')): ?>
<div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:1rem 1.25rem; border-radius:12px; margin-bottom:1.5rem; display:flex; align-items:center; gap:.75rem; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.08);">
    <i class="fas fa-check-circle" style="font-size:1.2rem;"></i>
    <span style="font-weight:600; font-size:.92rem;"><?php echo e(session('success')); ?></span>
</div>
<?php endif; ?>

<?php if(session('error')): ?>
<div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:1rem 1.25rem; border-radius:12px; margin-bottom:1.5rem; display:flex; align-items:center; gap:.75rem; box-shadow: 0 2px 6px rgba(239, 68, 68, 0.08);">
    <i class="fas fa-exclamation-circle" style="font-size:1.2rem;"></i>
    <span style="font-weight:600; font-size:.92rem;"><?php echo e(session('error')); ?></span>
</div>
<?php endif; ?>

<?php if(isset($errors) && $errors->any()): ?>
<div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:1rem 1.25rem; border-radius:12px; margin-bottom:1.5rem; box-shadow: 0 2px 6px rgba(239, 68, 68, 0.08);">
    <div style="display:flex; align-items:center; gap:.5rem; margin-bottom:.5rem; font-weight:700;">
        <i class="fas fa-exclamation-circle"></i>
        <span><?php echo e(app()->getLocale() === 'ar' ? 'يرجى مراجعة وتصحيح الحقول التالية:' : 'Please check and fix the following errors:'); ?></span>
    </div>
    <ul style="margin:0; padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>:1.25rem; font-size:.88rem;">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($err); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<?php endif; ?>


<div class="card" style="border-radius: 16px; box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05); border: 1px solid var(--gray-200); background:#ffffff;">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1.25rem; padding:1.25rem 1.75rem; background:#ffffff; border-bottom:1px solid var(--gray-200);">
        <div>
            <h2 style="font-size:1.15rem; font-weight:800; color:var(--navy); margin:0 0 .2rem; display:flex; align-items:center; gap:.5rem;">
                <i class="fas fa-users-cog" style="color:var(--gold);"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس' : 'Faculty Members'); ?></span>
                <span style="background:var(--gray-100); color:var(--navy); font-weight:700; font-size:.78rem; padding:.2rem .6rem; border-radius:20px; border:1px solid var(--gray-200);"><?php echo e($members->total()); ?></span>
            </h2>
            <p style="font-size:.82rem; color:var(--gray-500); margin:0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'إدارة وتفويض حسابات أعضاء التدريس واستعراض مسار اعتماد ملفاتهم' : 'Manage faculty member accounts and track profile verification status'); ?>

            </p>
        </div>

        <div style="display:flex; align-items:center; gap:.75rem; flex-wrap:wrap;">
            <form method="GET" style="display:flex; align-items:center; gap:.5rem;">
                <div style="position:relative;">
                    <i class="fas fa-search" style="position:absolute; top:50%; transform:translateY(-50%); <?php echo e(app()->getLocale() === 'ar' ? 'right:12px' : 'left:12px'); ?>; color:var(--gray-400); font-size:.85rem;"></i>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="form-control" style="padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>:2.25rem; max-width:210px; height:38px;" placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'بحث بالاسم أو البريد...' : 'Search name or email...'); ?>">
                </div>
                <?php if(empty($isCoordinator)): ?>
                <select name="department" class="form-control" style="max-width:180px; height:38px; cursor:pointer;" onchange="this.form.submit()">
                    <option value=""><?php echo e(app()->getLocale() === 'ar' ? 'كل البرامج الأكاديمية' : 'All Programs'); ?></option>
                    <?php $__currentLoopData = $departments ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($dept->id); ?>" <?php echo e(request('department') == $dept->id ? 'selected' : ''); ?>><?php echo e(app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php else: ?>
                <?php if(!empty($managedDepts) && $managedDepts->count() > 1): ?>
                <select name="department" class="form-control" style="max-width:230px; height:38px; cursor:pointer; font-weight:700; color:#0284c7; border:1.5px solid #bae6fd; background:#f0f9ff;" onchange="this.form.submit()">
                    <option value=""><?php echo e(app()->getLocale() === 'ar' ? 'كل البرامج التابعة لك (' . $managedDepts->count() . ')' : 'All Your Programs (' . $managedDepts->count() . ')'); ?></option>
                    <?php $__currentLoopData = $managedDepts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($dept->id); ?>" <?php echo e(request('department') == $dept->id ? 'selected' : ''); ?>><?php echo e(app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <?php endif; ?>
                <?php endif; ?>
                <button type="submit" class="btn btn-navy" style="height:38px; padding:0 1rem;" title="<?php echo e(app()->getLocale() === 'ar' ? 'تطبيق البحث' : 'Apply Search'); ?>">
                    <i class="fas fa-filter"></i>
                </button>
            </form>

            <button type="button" class="btn" onclick="openAddFacultyModal()" style="height:40px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; font-weight:800; padding:0 1.35rem; border-radius:10px; box-shadow:0 4px 14px rgba(2, 132, 199, 0.35); display:inline-flex; align-items:center; gap:.55rem; transition:all .2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                <i class="fas fa-user-plus" style="color:#ffffff;"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'إضافة عضو جديد' : 'Add Member'); ?></span>
            </button>
        </div>
    </div>

    <div class="desktop-table-wrap" style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1.5px solid var(--gray-200);">
                    <th style="padding:.9rem 1.25rem; font-weight:700; color:var(--navy); font-size:.82rem;"><?php echo e(app()->getLocale() === 'ar' ? 'عضو هيئة التدريس' : 'Faculty Member'); ?></th>
                    <th style="padding:.9rem 1.25rem; font-weight:700; color:var(--navy); font-size:.82rem;"><?php echo e(app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي' : 'Program'); ?></th>
                    <th style="padding:.9rem 1.25rem; font-weight:700; color:var(--navy); font-size:.82rem;"><?php echo e(app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية' : 'Rank'); ?></th>
                    <th style="padding:.9rem 1.25rem; font-weight:700; color:var(--navy); font-size:.82rem; text-align:center;"><?php echo e(app()->getLocale() === 'ar' ? 'حالة الملف' : 'Status'); ?></th>
                    <th style="padding:.9rem 1.25rem; font-weight:700; color:var(--navy); font-size:.82rem;"><?php echo e(app()->getLocale() === 'ar' ? 'نسبة الاكتمال' : 'Completion'); ?></th>
                    <th style="padding:.9rem 1.25rem; font-weight:700; color:var(--navy); font-size:.82rem; text-align:center; min-width:210px;"><?php echo e(app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr style="border-bottom:1px solid var(--gray-100); transition:background .15s ease;">
                    <td style="padding:1rem 1.25rem;">
                        <div style="display:flex; align-items:center; gap:.85rem;">
                            <div style="width:42px; height:42px; border-radius:50%; background:linear-gradient(135deg, #e0e7ff 0%, #dbeafe 100%); color:#1e40af; border:1.5px solid #bfdbfe; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:.95rem; flex-shrink:0;">
                                <?php echo e(Str::upper(Str::substr($member->first_name_ar ?? $member->first_name_en ?? 'U', 0, 1))); ?>

                            </div>
                            <div>
                                <div style="font-weight:800; color:var(--navy); font-size:.92rem; line-height:1.3;"><?php echo e($member->display_name); ?></div>
                                <div style="font-size:.78rem; color:var(--gray-500); display:flex; align-items:center; gap:.4rem; margin-top:.2rem;">
                                    <i class="fas fa-envelope" style="font-size:.72rem; color:var(--gray-400);"></i>
                                    <span><?php echo e($member->institutional_email); ?></span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td style="padding:1rem 1.25rem; font-size:.86rem; color:var(--gray-700); font-weight:600;">
                        <span style="display:inline-flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-graduation-cap" style="color:var(--navy-light); font-size:.8rem;"></i>
                            <?php echo e(app()->getLocale() === 'ar' ? ($member->department?->name_ar ?? 'غير محدد') : ($member->department?->name_en ?? 'Unassigned')); ?>

                        </span>
                        <?php if($member->sub_specialization): ?>
                            <div style="font-size:.76rem; color:#0284c7; font-weight:700; margin-top:.25rem; display:flex; align-items:center; gap:.3rem;">
                                <i class="fas fa-microscope" style="font-size:.7rem;"></i>
                                <span><?php echo e($member->sub_specialization); ?></span>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td style="padding:1rem 1.25rem; font-size:.85rem; color:var(--navy);">
                        <span style="background:#f1f5f9; padding:.3rem .75rem; border-radius:8px; font-weight:600; border:1px solid #e2e8f0; display:inline-block;">
                            <?php echo e(app()->getLocale() === 'ar' ? ($member->academicRank?->name_ar ?? 'عضو تدريس') : ($member->academicRank?->name_en ?? 'Faculty')); ?>

                        </span>
                    </td>
                    <td style="padding:1rem 1.25rem; text-align:center;">
                        <?php if($member->profile_status === 'published'): ?>
                            <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:.35rem .75rem; font-weight:700;">
                                <i class="fas fa-check-circle"></i> <?php echo e(app()->getLocale() === 'ar' ? 'منشور ومعتمد' : 'Published'); ?>

                            </span>
                        <?php else: ?>
                            <span class="badge" style="background:#f1f5f9; color:#475569; border:1px solid #e2e8f0; padding:.35rem .75rem; font-weight:700;">
                                <i class="fas fa-file-alt"></i> <?php echo e(app()->getLocale() === 'ar' ? 'مسودة' : 'Draft'); ?>

                            </span>
                        <?php endif; ?>
                    </td>
                    <td style="padding:1rem 1.25rem;">
                        <div style="display:flex; align-items:center; gap:.6rem;">
                            <div style="flex:1; height:8px; background:#e2e8f0; border-radius:4px; overflow:hidden; min-width:80px;">
                                <div style="height:100%; width:<?php echo e($member->completion_percentage ?? 0); ?>%; background:<?php echo e(($member->completion_percentage ?? 0) >= 80 ? 'linear-gradient(90deg, #10b981, #059669)' : (($member->completion_percentage ?? 0) >= 50 ? 'linear-gradient(90deg, #f59e0b, #d97706)' : 'linear-gradient(90deg, #ef4444, #dc2626)')); ?>; border-radius:4px;"></div>
                            </div>
                            <span style="font-size:.78rem; font-weight:800; color:var(--navy); min-width:32px;"><?php echo e($member->completion_percentage ?? 0); ?>%</span>
                        </div>
                    </td>
                    <td style="padding:1rem 1.25rem; text-align:center;">
                        <div style="display:flex; align-items:center; justify-content:center; gap:.45rem; flex-wrap:nowrap;">
                            
                            <a href="<?php echo e(route('admin.faculty.show', ['locale' => app()->getLocale(), 'member' => $member->id])); ?>" class="btn-action-view" title="<?php echo e(app()->getLocale() === 'ar' ? 'عرض وإدارة الملف' : 'View Profile'); ?>">
                                <i class="fas fa-eye"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'عرض' : 'View'); ?></span>
                            </a>

                            
                            <button type="button" class="btn-action-edit" onclick="openEditFacultyModal(<?php echo e(json_encode([
                                'id' => $member->id,
                                'first_name_ar' => $member->first_name_ar,
                                'last_name_ar' => $member->last_name_ar,
                                'first_name_en' => $member->first_name_en,
                                'last_name_en' => $member->last_name_en,
                                'title_ar' => $member->title_ar ?? 'د.',
                                'title_en' => $member->title_en ?? 'Dr.',
                                'gender' => $member->gender ?? 'male',
                                'department_id' => $member->department_id,
                                'academic_rank_id' => $member->academic_rank_id,
                                'specialization_id' => $member->specialization_id,
                                'email' => $member->institutional_email,
                                'profile_status' => $member->profile_status,
                                'sub_specialization_ar' => $member->sub_specialization_ar,
                                'sub_specialization_en' => $member->sub_specialization_en,
                            ])); ?>)" title="<?php echo e(app()->getLocale() === 'ar' ? 'تعديل بيانات العضو' : 'Edit Member'); ?>">
                                <i class="fas fa-pen-to-square"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'تعديل' : 'Edit'); ?></span>
                            </button>

                            
                            <button type="button" class="btn-action-delete" onclick="openDeleteFacultyModal(<?php echo e($member->id); ?>, '<?php echo e(addslashes($member->display_name)); ?>')" title="<?php echo e(app()->getLocale() === 'ar' ? 'حذف العضو' : 'Delete Member'); ?>">
                                <i class="fas fa-trash-alt"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'حذف' : 'Delete'); ?></span>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" style="text-align:center; padding:3.5rem; color:var(--gray-400);">
                        <div style="font-size:2.8rem; margin-bottom:.75rem; color:var(--gray-300);"><i class="fas fa-users-slash"></i></div>
                        <div style="font-size:1rem; font-weight:700; color:var(--navy);"><?php echo e(app()->getLocale() === 'ar' ? 'لا يوجد أعضاء هيئة تدريس مطابقين للبحث' : 'No faculty members found'); ?></div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    
    <div class="mobile-cards-list">
        <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="m-card">
            <div class="m-card-header">
                <div style="display:flex; align-items:center; gap:.75rem;">
                    <div style="width:42px; height:42px; border-radius:50%; background:linear-gradient(135deg, #e0e7ff 0%, #dbeafe 100%); color:#1e40af; border:1.5px solid #bfdbfe; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:.95rem; flex-shrink:0;">
                        <?php echo e(Str::upper(Str::substr($member->first_name_ar ?? $member->first_name_en ?? 'U', 0, 1))); ?>

                    </div>
                    <div>
                        <div class="m-card-title"><?php echo e($member->display_name); ?></div>
                        <div class="m-card-sub" dir="ltr"><?php echo e($member->institutional_email); ?></div>
                    </div>
                </div>
                <?php if($member->profile_status === 'published'): ?>
                    <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:.25rem .6rem; font-weight:700; flex-shrink:0;">
                        <i class="fas fa-check-circle"></i> <?php echo e(app()->getLocale() === 'ar' ? 'منشور' : 'Published'); ?>

                    </span>
                <?php else: ?>
                    <span class="badge" style="background:#f1f5f9; color:#475569; border:1px solid #e2e8f0; padding:.25rem .6rem; font-weight:700; flex-shrink:0;">
                        <i class="fas fa-file-alt"></i> <?php echo e(app()->getLocale() === 'ar' ? 'مسودة' : 'Draft'); ?>

                    </span>
                <?php endif; ?>
            </div>

            <div class="m-card-body">
                <div class="m-card-row">
                    <span class="m-card-label"><?php echo e(app()->getLocale() === 'ar' ? 'البرنامج:' : 'Program:'); ?></span>
                    <span class="m-card-val"><?php echo e(app()->getLocale() === 'ar' ? ($member->department?->name_ar ?? 'غير محدد') : ($member->department?->name_en ?? 'Unassigned')); ?></span>
                </div>
                <div class="m-card-row">
                    <span class="m-card-label"><?php echo e(app()->getLocale() === 'ar' ? 'الرتبة:' : 'Rank:'); ?></span>
                    <span class="m-card-val"><?php echo e(app()->getLocale() === 'ar' ? ($member->academicRank?->name_ar ?? 'عضو تدريس') : ($member->academicRank?->name_en ?? 'Faculty')); ?></span>
                </div>
                <div class="m-card-row">
                    <span class="m-card-label"><?php echo e(app()->getLocale() === 'ar' ? 'الاكتمال:' : 'Completion:'); ?></span>
                    <div style="display:flex; align-items:center; gap:.5rem; flex:1; max-width:160px;">
                        <div style="flex:1; height:7px; background:#e2e8f0; border-radius:4px; overflow:hidden;">
                            <div style="height:100%; width:<?php echo e($member->completion_percentage ?? 0); ?>%; background:<?php echo e(($member->completion_percentage ?? 0) >= 80 ? '#059669' : (($member->completion_percentage ?? 0) >= 50 ? '#d97706' : '#dc2626')); ?>; border-radius:4px;"></div>
                        </div>
                        <span style="font-size:.76rem; font-weight:800; color:var(--navy);"><?php echo e($member->completion_percentage ?? 0); ?>%</span>
                    </div>
                </div>
            </div>

            <div class="m-card-footer">
                <a href="<?php echo e(route('admin.faculty.show', ['locale' => app()->getLocale(), 'member' => $member->id])); ?>" class="btn-action-view" style="justify-content:center;">
                    <i class="fas fa-eye"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'عرض' : 'View'); ?></span>
                </a>
                <button type="button" class="btn-action-edit" style="justify-content:center;" onclick="openEditFacultyModal(<?php echo e(json_encode([
                    'id' => $member->id,
                    'first_name_ar' => $member->first_name_ar,
                    'last_name_ar' => $member->last_name_ar,
                    'first_name_en' => $member->first_name_en,
                    'last_name_en' => $member->last_name_en,
                    'title_ar' => $member->title_ar ?? 'د.',
                    'title_en' => $member->title_en ?? 'Dr.',
                    'gender' => $member->gender ?? 'male',
                    'department_id' => $member->department_id,
                    'academic_rank_id' => $member->academic_rank_id,
                    'specialization_id' => $member->specialization_id,
                    'email' => $member->institutional_email,
                    'profile_status' => $member->profile_status,
                    'sub_specialization_ar' => $member->sub_specialization_ar,
                    'sub_specialization_en' => $member->sub_specialization_en,
                ])); ?>)">
                    <i class="fas fa-pen-to-square"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'تعديل' : 'Edit'); ?></span>
                </button>
                <button type="button" class="btn-action-delete" style="justify-content:center;" onclick="openDeleteFacultyModal(<?php echo e($member->id); ?>, '<?php echo e(addslashes($member->display_name)); ?>')">
                    <i class="fas fa-trash-alt"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'حذف' : 'Delete'); ?></span>
                </button>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div style="text-align:center; padding:3rem; color:var(--gray-400);">
            <div style="font-size:2.5rem; margin-bottom:.5rem; color:var(--gray-300);"><i class="fas fa-users-slash"></i></div>
            <div style="font-size:.95rem; font-weight:700; color:var(--navy);"><?php echo e(app()->getLocale() === 'ar' ? 'لا يوجد أعضاء هيئة تدريس مطابقين للبحث' : 'No faculty members found'); ?></div>
        </div>
        <?php endif; ?>
    </div>

    <?php if($members->hasPages()): ?>
    <div style="padding:1.25rem 1.75rem; border-top:1px solid var(--gray-100); background:#ffffff;">
        <?php echo e($members->withQueryString()->links()); ?>

    </div>
    <?php endif; ?>
</div>


<div id="addFacultyModal" class="modal-backdrop" onclick="handleAddFacultyBackdropClick(event)">
    <div class="modal-card" style="max-width:1040px; width:95%; max-height:95vh; display:flex; flex-direction:column; border-radius:24px;">
        
        
        <div style="background:linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%); padding:1.4rem 2rem; border-bottom:1.5px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; flex-shrink:0;">
            <div style="display:flex; align-items:center; gap:1.15rem;">
                <div style="width:52px; height:52px; border-radius:16px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.5rem; box-shadow:0 6px 18px rgba(2,132,199,0.3); flex-shrink:0;">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div>
                    <h3 style="font-size:1.35rem; font-weight:900; color:#0f172a; margin:0 0 .2rem; font-family:'Cairo', sans-serif;">
                        <?php echo e(app()->getLocale() === 'ar' ? 'إضافة عضو هيئة تدريس ومنحه الصلاحيات' : 'Add Faculty Member & Grant Access'); ?>

                    </h3>
                    <p style="font-size:.86rem; color:#64748b; margin:0;">
                        <?php echo e(app()->getLocale() === 'ar' ? 'إنشاء حساب رسمي موثق للعضو لتمكينه من الدخول للبوابة وتحديث ملفه الأكاديمي' : 'Create an institutional account allowing the member to log in and manage profile'); ?>

                    </p>
                </div>
            </div>
            <button type="button" onclick="closeAddFacultyModal()" style="width:40px; height:40px; border-radius:50%; background:#e2e8f0; border:none; font-size:1.35rem; cursor:pointer; color:#475569; display:flex; align-items:center; justify-content:center; transition:all .2s ease;" onmouseover="this.style.background='#cbd5e1'; this.style.color='#0f172a'" onmouseout="this.style.background='#e2e8f0'; this.style.color='#475569'">&times;</button>
        </div>

        
        <form action="<?php echo e(route('admin.faculty.store', ['locale' => app()->getLocale()])); ?>" method="POST" style="padding:1.75rem 2rem; background:#ffffff; display:flex; flex-direction:column; gap:1.25rem;">
            <?php echo csrf_field(); ?>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem; align-items:start;">
                
                
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:18px; padding:1.35rem; display:flex; flex-direction:column; gap:1rem;">
                    
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.65rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0f172a; font-size:.92rem; display:flex; align-items:center; gap:.5rem;">
                            <span style="width:26px; height:26px; border-radius:8px; background:#eff6ff; color:#0284c7; display:inline-flex; align-items:center; justify-content:center; font-size:.8rem;"><i class="fas fa-id-card"></i></span>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '1. بيانات الهوية والاسم (الشهادات والموقع)' : '1. Identity & Full Name'); ?></span>
                        </span>
                        <span style="font-size:.72rem; background:#e0f2fe; color:#0369a1; padding:.2rem .55rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'إلزامي' : 'Required'); ?></span>
                    </div>

                    
                    <div>
                        <div style="font-size:.78rem; font-weight:800; color:#0284c7; margin-bottom:.4rem; display:flex; align-items:center; gap:.35rem;">
                            <i class="fas fa-language"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'الاسم باللغة العربية' : 'Arabic Full Name'); ?></span>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:.85rem;">
                            <div>
                                <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'الاسم الأول *' : 'First Name *'); ?></label>
                                <input type="text" name="first_name_ar" required class="expert-input" placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'مثال: محمد' : 'e.g. Mohamed'); ?>">
                            </div>
                            <div>
                                <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'اسم العائلة / اللقب *' : 'Last Name *'); ?></label>
                                <input type="text" name="last_name_ar" required class="expert-input" placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'مثال: أحمد عبد الله' : 'e.g. Ahmed Abdallah'); ?>">
                            </div>
                        </div>
                    </div>

                    
                    <div>
                        <div style="font-size:.78rem; font-weight:800; color:#0d9488; margin-bottom:.4rem; display:flex; align-items:center; gap:.35rem;">
                            <i class="fas fa-globe"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'الاسم باللغة الإنجليزية' : 'English Full Name'); ?></span>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:.85rem;">
                            <div>
                                <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'الاسم الأول (إنجليزي) *' : 'First Name (English) *'); ?></label>
                                <input type="text" name="first_name_en" required class="expert-input" placeholder="e.g. Mohamed">
                            </div>
                            <div>
                                <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'اسم العائلة (إنجليزي) *' : 'Last Name (English) *'); ?></label>
                                <input type="text" name="last_name_en" required class="expert-input" placeholder="e.g. Ahmed">
                            </div>
                        </div>
                    </div>

                    
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:.85rem; padding-top:.4rem; border-top:1px dashed #e2e8f0;">
                        <div>
                            <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'اللقب الأكاديمي (د. / أ.د. / م.)' : 'Academic Title'); ?></label>
                            <input type="text" name="title_ar" class="expert-input" value="د." placeholder="د.">
                        </div>
                        <div>
                            <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'النوع *' : 'Gender *'); ?></label>
                            <select name="gender" required class="expert-input" style="cursor:pointer;">
                                <option value="male"><?php echo e(app()->getLocale() === 'ar' ? 'ذكر' : 'Male'); ?></option>
                                <option value="female"><?php echo e(app()->getLocale() === 'ar' ? 'أنثى' : 'Female'); ?></option>
                            </select>
                        </div>
                    </div>
                </div>

                
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:18px; padding:1.35rem; display:flex; flex-direction:column; gap:1rem;">
                    
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.65rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.92rem; display:flex; align-items:center; gap:.5rem;">
                            <span style="width:26px; height:26px; border-radius:8px; background:#dbeafe; color:#0284c7; display:inline-flex; align-items:center; justify-content:center; font-size:.8rem;"><i class="fas fa-key"></i></span>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '2. التعيين الأكاديمي وصلاحيات الدخول' : '2. Academic & Login Access'); ?></span>
                        </span>
                        <span style="font-size:.72rem; background:#0284c7; color:#ffffff; padding:.2rem .55rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'صلاحيات فورية' : 'System Role'); ?></span>
                    </div>

                    
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:.85rem;">
                        <div>
                            <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي (القسم) *' : 'Academic Program *'); ?></label>
                            <select id="add_department_id" name="department_id" required class="expert-input" style="cursor:pointer;" onchange="filterSpecializationsByDept('add_department_id', 'add_specialization_id')">
                                <?php $__currentLoopData = $departments ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($dept->id); ?>" <?php echo e((isset($managedDepts) && $managedDepts->count() === 1 && $managedDepts->first()->id === $dept->id) ? 'selected' : ''); ?>>
                                        <?php echo e(app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية *' : 'Academic Rank *'); ?></label>
                            <select name="academic_rank_id" required class="expert-input" style="cursor:pointer;">
                                <?php $__currentLoopData = $ranks ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($rank->id); ?>"><?php echo e(app()->getLocale() === 'ar' ? $rank->name_ar : $rank->name_en); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    
                    <div>
                        <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'التخصص الأكاديمي' : 'Academic Specialization'); ?></label>
                        <select id="add_specialization_id" name="specialization_id" class="expert-input" style="cursor:pointer;">
                            <option value=""><?php echo e(app()->getLocale() === 'ar' ? '— بدون تخصص —' : '— No Specialization —'); ?></option>
                            <?php $__currentLoopData = $specializations ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($spec->id); ?>" data-dept="<?php echo e($spec->department_id); ?>" data-name-ar="<?php echo e($spec->name_ar); ?>" data-name-en="<?php echo e($spec->name_en); ?>">
                                    <?php echo e(app()->getLocale() === 'ar' ? $spec->name_ar : $spec->name_en); ?>

                                    <?php if($spec->department): ?> (<?php echo e(app()->getLocale() === 'ar' ? $spec->department->name_ar : $spec->department->code); ?>) <?php endif; ?>
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    
                    <div>
                        <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'البريد الإلكتروني المؤسسي للدخول *' : 'Institutional Login Email *'); ?></label>
                        <div style="position:relative;">
                            <input type="email" name="email" required class="expert-input" placeholder="name@fajr.edu.sd" style="padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>:2.75rem;">
                            <span style="position:absolute; top:50%; transform:translateY(-50%); <?php echo e(app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px'); ?>; color:#0284c7; font-size:1.05rem;"><i class="fas fa-envelope"></i></span>
                        </div>
                    </div>

                    
                    <div>
                        <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'كلمة المرور الأولية للحساب *' : 'Initial Password *'); ?></label>
                        <div style="position:relative;">
                            <input type="password" id="facultyPasswordInput" name="password" required minlength="6" class="expert-input" value="password" style="padding-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>:2.75rem; font-family:monospace; font-size:1.05rem;">
                            <button type="button" onclick="togglePasswordVisibility()" style="position:absolute; top:50%; transform:translateY(-50%); <?php echo e(app()->getLocale() === 'ar' ? 'left:12px' : 'right:12px'); ?>; background:none; border:none; color:#64748b; cursor:pointer; padding:4px; font-size:1rem;">
                                <i class="fas fa-eye" id="passwordToggleIcon"></i>
                            </button>
                        </div>
                        <small style="color:#0369a1; font-size:.76rem; display:block; margin-top:.35rem; font-weight:600;">
                            <i class="fas fa-info-circle" style="color:#0284c7;"></i> <?php echo e(app()->getLocale() === 'ar' ? 'الافتراضية: password (يمكنه تغييرها بعد تسجيل الدخول)' : 'Default: password'); ?>

                        </small>
                    </div>

                </div>

            </div>

            
            <div style="display:flex; justify-content:flex-end; align-items:center; gap:1rem; border-top:1.5px solid #e2e8f0; padding-top:1.25rem;">
                <button type="button" class="btn-expert-cancel" onclick="closeAddFacultyModal()">
                    <?php echo e(app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel'); ?>

                </button>
                <button type="submit" class="btn-expert-primary">
                    <i class="fas fa-check-circle" style="color:#ffffff;"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'إنشاء الحساب ومنح الصلاحية' : 'Create & Grant Access'); ?></span>
                </button>
            </div>
        </form>
    </div>
</div>


<div id="editFacultyModal" class="modal-backdrop" onclick="handleEditFacultyBackdropClick(event)">
    <div class="modal-card" style="max-width:1040px; width:95%; max-height:95vh; display:flex; flex-direction:column; border-radius:24px;">
        
        
        <div style="background:linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%); padding:1.4rem 2rem; border-bottom:1.5px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; flex-shrink:0;">
            <div style="display:flex; align-items:center; gap:1.15rem;">
                <div style="width:52px; height:52px; border-radius:16px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.4rem; box-shadow:0 6px 18px rgba(2,132,199,0.3); flex-shrink:0;">
                    <i class="fas fa-user-pen"></i>
                </div>
                <div>
                    <h3 style="font-size:1.35rem; font-weight:900; color:#0f172a; margin:0 0 .2rem; font-family:'Cairo', sans-serif;">
                        <?php echo e(app()->getLocale() === 'ar' ? 'تعديل بيانات عضو هيئة التدريس' : 'Edit Faculty Member Details'); ?>

                    </h3>
                    <p style="font-size:.86rem; color:#64748b; margin:0;">
                        <?php echo e(app()->getLocale() === 'ar' ? 'تحديث البيانات الشخصية والأكاديمية، الرتبة، القسم وصلاحيات الدخول وحالة الملف' : 'Update personal and academic records, program, rank, and access'); ?>

                    </p>
                </div>
            </div>
            <button type="button" onclick="closeEditFacultyModal()" style="width:40px; height:40px; border-radius:50%; background:#e2e8f0; border:none; font-size:1.35rem; cursor:pointer; color:#475569; display:flex; align-items:center; justify-content:center; transition:all .2s ease;" onmouseover="this.style.background='#cbd5e1'; this.style.color='#0f172a'" onmouseout="this.style.background='#e2e8f0'; this.style.color='#475569'">&times;</button>
        </div>

        
        <form id="editFacultyForm" action="" method="POST" style="padding:1.75rem 2rem; background:#ffffff; display:flex; flex-direction:column; gap:1.25rem; overflow-y:auto;">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem; align-items:start;">
                
                
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:18px; padding:1.35rem; display:flex; flex-direction:column; gap:1rem;">
                    
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.65rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0f172a; font-size:.92rem; display:flex; align-items:center; gap:.5rem;">
                            <span style="width:26px; height:26px; border-radius:8px; background:#eff6ff; color:#0284c7; display:inline-flex; align-items:center; justify-content:center; font-size:.8rem;"><i class="fas fa-id-card"></i></span>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '1. البيانات الشخصية والهوية' : '1. Personal & Identity'); ?></span>
                        </span>
                        <span style="font-size:.72rem; background:#e0f2fe; color:#0369a1; padding:.2rem .55rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'تعديل أساسي' : 'Core Data'); ?></span>
                    </div>

                    
                    <div>
                        <div style="font-size:.78rem; font-weight:800; color:#0284c7; margin-bottom:.4rem; display:flex; align-items:center; gap:.35rem;">
                            <i class="fas fa-language"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'الاسم باللغة العربية' : 'Arabic Full Name'); ?></span>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:.85rem;">
                            <div>
                                <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'الاسم الأول *' : 'First Name *'); ?></label>
                                <input type="text" id="edit_first_name_ar" name="first_name_ar" required class="expert-input">
                            </div>
                            <div>
                                <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'اسم العائلة / اللقب *' : 'Last Name *'); ?></label>
                                <input type="text" id="edit_last_name_ar" name="last_name_ar" required class="expert-input">
                            </div>
                        </div>
                    </div>

                    
                    <div>
                        <div style="font-size:.78rem; font-weight:800; color:#0d9488; margin-bottom:.4rem; display:flex; align-items:center; gap:.35rem;">
                            <i class="fas fa-globe"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'الاسم باللغة الإنجليزية' : 'English Full Name'); ?></span>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:.85rem;">
                            <div>
                                <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'الاسم الأول (إنجليزي) *' : 'First Name (English) *'); ?></label>
                                <input type="text" id="edit_first_name_en" name="first_name_en" required class="expert-input">
                            </div>
                            <div>
                                <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'اسم العائلة (إنجليزي) *' : 'Last Name (English) *'); ?></label>
                                <input type="text" id="edit_last_name_en" name="last_name_en" required class="expert-input">
                            </div>
                        </div>
                    </div>

                    
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:.85rem; padding-top:.4rem; border-top:1px dashed #e2e8f0;">
                        <div>
                            <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'اللقب الأكاديمي (د. / أ.د. / م.)' : 'Academic Title'); ?></label>
                            <input type="text" id="edit_title_ar" name="title_ar" class="expert-input">
                        </div>
                        <div>
                            <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'النوع *' : 'Gender *'); ?></label>
                            <select id="edit_gender" name="gender" required class="expert-input" style="cursor:pointer;">
                                <option value="male"><?php echo e(app()->getLocale() === 'ar' ? 'ذكر' : 'Male'); ?></option>
                                <option value="female"><?php echo e(app()->getLocale() === 'ar' ? 'أنثى' : 'Female'); ?></option>
                            </select>
                        </div>
                    </div>

                    
                    <div>
                        <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'التخصص الأكاديمي' : 'Academic Specialization'); ?></label>
                        <select id="edit_specialization_id" name="specialization_id" class="expert-input" style="cursor:pointer;">
                            <option value=""><?php echo e(app()->getLocale() === 'ar' ? '— بدون تخصص —' : '— No Specialization —'); ?></option>
                            <?php $__currentLoopData = $specializations ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $spec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($spec->id); ?>" data-dept="<?php echo e($spec->department_id); ?>" data-name-ar="<?php echo e($spec->name_ar); ?>" data-name-en="<?php echo e($spec->name_en); ?>">
                                    <?php echo e(app()->getLocale() === 'ar' ? $spec->name_ar : $spec->name_en); ?>

                                    <?php if($spec->department): ?> (<?php echo e(app()->getLocale() === 'ar' ? $spec->department->name_ar : $spec->department->code); ?>) <?php endif; ?>
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>

                
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:18px; padding:1.35rem; display:flex; flex-direction:column; gap:1rem;">
                    
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.65rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.92rem; display:flex; align-items:center; gap:.5rem;">
                            <span style="width:26px; height:26px; border-radius:8px; background:#dbeafe; color:#0284c7; display:inline-flex; align-items:center; justify-content:center; font-size:.8rem;"><i class="fas fa-briefcase"></i></span>
                            <span><?php echo e(app()->getLocale() === 'ar' ? '2. التعيين وحالة الحساب والملف' : '2. Assignment & Status'); ?></span>
                        </span>
                        <span style="font-size:.72rem; background:#0284c7; color:#ffffff; padding:.2rem .55rem; border-radius:6px; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'الصلاحيات' : 'Status'); ?></span>
                    </div>

                    
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:.85rem;">
                        <div>
                            <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي *' : 'Academic Program *'); ?></label>
                            <select id="edit_department_id" name="department_id" required class="expert-input" style="cursor:pointer;" onchange="filterSpecializationsByDept('edit_department_id', 'edit_specialization_id')">
                                <?php $__currentLoopData = $departments ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($dept->id); ?>"><?php echo e(app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div>
                            <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية *' : 'Academic Rank *'); ?></label>
                            <select id="edit_academic_rank_id" name="academic_rank_id" required class="expert-input" style="cursor:pointer;">
                                <?php $__currentLoopData = $ranks ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($rank->id); ?>"><?php echo e(app()->getLocale() === 'ar' ? $rank->name_ar : $rank->name_en); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    
                    <div>
                        <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'حالة الملف الأكاديمي *' : 'Profile Status *'); ?></label>
                        <select id="edit_profile_status" name="profile_status" required class="expert-input" style="cursor:pointer;">
                            <option value="published"><?php echo e(app()->getLocale() === 'ar' ? 'منشور ومعتمد (يظهر في الدليل والموقع العام)' : 'Published & Verified (Public)'); ?></option>
                            <option value="draft"><?php echo e(app()->getLocale() === 'ar' ? 'مسودة (مخفي عن الزوار)' : 'Draft (Hidden)'); ?></option>
                        </select>
                    </div>

                    
                    <div>
                        <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'البريد الإلكتروني المؤسسي للدخول *' : 'Institutional Login Email *'); ?></label>
                        <div style="position:relative;">
                            <input type="email" id="edit_email" name="email" required class="expert-input" style="padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>:2.75rem;">
                            <span style="position:absolute; top:50%; transform:translateY(-50%); <?php echo e(app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px'); ?>; color:#0284c7; font-size:1.05rem;"><i class="fas fa-envelope"></i></span>
                        </div>
                    </div>

                    
                    <div>
                        <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'تعيين كلمة مرور جديدة (اختياري)' : 'New Password (Optional)'); ?></label>
                        <div style="position:relative;">
                            <input type="password" id="editPasswordInput" name="password" minlength="6" class="expert-input" placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'اتركه فارغاً للإبقاء على كلمة المرور الحالية' : 'Leave blank to keep current'); ?>" style="padding-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>:2.75rem;">
                            <button type="button" onclick="toggleEditPasswordVisibility()" style="position:absolute; top:50%; transform:translateY(-50%); <?php echo e(app()->getLocale() === 'ar' ? 'left:12px' : 'right:12px'); ?>; background:none; border:none; color:#64748b; cursor:pointer; padding:4px; font-size:1rem;">
                                <i class="fas fa-eye" id="editPasswordToggleIcon"></i>
                            </button>
                        </div>
                    </div>

                </div>

            </div>

            
            <div style="display:flex; justify-content:flex-end; align-items:center; gap:1rem; border-top:1.5px solid #e2e8f0; padding-top:1.25rem;">
                <button type="button" class="btn-expert-cancel" onclick="closeEditFacultyModal()">
                    <?php echo e(app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel'); ?>

                </button>
                <button type="submit" class="btn-expert-primary">
                    <i class="fas fa-save" style="color:#ffffff;"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'حفظ التعديلات' : 'Save Changes'); ?></span>
                </button>
            </div>
        </form>
    </div>
</div>


<div id="deleteFacultyModal" class="modal-backdrop" onclick="handleDeleteFacultyBackdropClick(event)">
    <div class="modal-card" style="max-width:520px; width:92%; border-radius:24px; padding:2rem; text-align:center;">
        
        <div style="width:68px; height:68px; border-radius:50%; background:#fee2e2; color:#dc2626; display:flex; align-items:center; justify-content:center; font-size:1.8rem; margin:0 auto 1.25rem; box-shadow:0 6px 18px rgba(220, 38, 38, 0.2);">
            <i class="fas fa-triangle-exclamation"></i>
        </div>

        <h3 style="font-size:1.35rem; font-weight:900; color:#0f172a; margin:0 0 .5rem; font-family:'Cairo', sans-serif;">
            <?php echo e(app()->getLocale() === 'ar' ? 'تأكيد حذف عضو هيئة التدريس' : 'Confirm Faculty Member Deletion'); ?>

        </h3>

        <p style="font-size:.92rem; color:#475569; line-height:1.6; margin:0 0 1.5rem;">
            <?php echo e(app()->getLocale() === 'ar' ? 'هل أنت متأكد من رغبتك في حذف عضو هيئة التدريس:' : 'Are you sure you want to delete member:'); ?>

            <br>
            <strong id="deleteMemberNameText" style="color:#0f172a; font-size:1.05rem; display:inline-block; margin-top:.35rem;"></strong>
            <br>
            <span style="font-size:.82rem; color:#dc2626; font-weight:700; margin-top:.4rem; display:inline-block;">
                <?php echo e(app()->getLocale() === 'ar' ? 'سيتم إلغاء تفعيل حساب الدخول وحذف ملفه الأكاديمي.' : 'Their account will be deactivated and removed.'); ?>

            </span>
        </p>

        <form id="deleteFacultyForm" action="" method="POST" style="display:flex; justify-content:center; gap:1rem;">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>

            <button type="button" class="btn-expert-cancel" onclick="closeDeleteFacultyModal()">
                <?php echo e(app()->getLocale() === 'ar' ? 'تراجع وإلغاء' : 'Cancel'); ?>

            </button>
            <button type="submit" class="btn-expert-danger">
                <i class="fas fa-trash-alt"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'تأكيد الحذف' : 'Confirm Delete'); ?></span>
            </button>
        </form>
    </div>
</div>

<script>
    // ── Specialization Selector (All DB Specializations Visible) ──
    function filterSpecializationsByDept(deptSelectId, specSelectId, selectedSpecId, fallbackAr, fallbackEn) {
        const specEl = document.getElementById(specSelectId);
        if (!specEl) return;
        Array.from(specEl.options).forEach(opt => {
            opt.hidden = false;
            opt.disabled = false;
        });

        if (selectedSpecId) {
            specEl.value = String(selectedSpecId);
        } else if (fallbackAr || fallbackEn) {
            const match = Array.from(specEl.options).find(opt => {
                const ar = (opt.getAttribute('data-name-ar') || '').trim();
                const en = (opt.getAttribute('data-name-en') || '').trim();
                return (fallbackAr && ar === fallbackAr.trim()) || (fallbackEn && en === fallbackEn.trim());
            });
            specEl.value = match ? match.value : '';
        } else if (selectedSpecId !== undefined) {
            specEl.value = '';
        }
    }

    // ── Add Modal Controls ──
    function openAddFacultyModal() {
        const modal = document.getElementById('addFacultyModal');
        if (modal) {
            filterSpecializationsByDept('add_department_id', 'add_specialization_id');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }
    function closeAddFacultyModal() {
        const modal = document.getElementById('addFacultyModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }
    function handleAddFacultyBackdropClick(e) {
        if (e.target.id === 'addFacultyModal') {
            closeAddFacultyModal();
        }
    }
    function togglePasswordVisibility() {
        const input = document.getElementById('facultyPasswordInput');
        const icon = document.getElementById('passwordToggleIcon');
        if (input && icon) {
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    }

    // ── Edit Modal Controls ──
    function openEditFacultyModal(member) {
        const modal = document.getElementById('editFacultyModal');
        const form = document.getElementById('editFacultyForm');
        if (!modal || !form) return;

        const updateUrl = "<?php echo e(route('admin.faculty.update', ['locale' => app()->getLocale(), 'member' => '__ID__'])); ?>".replace('__ID__', member.id);
        form.action = updateUrl;

        document.getElementById('edit_first_name_ar').value = member.first_name_ar || '';
        document.getElementById('edit_last_name_ar').value = member.last_name_ar || '';
        document.getElementById('edit_first_name_en').value = member.first_name_en || '';
        document.getElementById('edit_last_name_en').value = member.last_name_en || '';
        document.getElementById('edit_title_ar').value = member.title_ar || 'د.';
        document.getElementById('edit_gender').value = member.gender || 'male';
        document.getElementById('edit_department_id').value = member.department_id || '';
        document.getElementById('edit_academic_rank_id').value = member.academic_rank_id || '';
        document.getElementById('edit_profile_status').value = member.profile_status || 'published';
        document.getElementById('edit_email').value = member.email || '';
        filterSpecializationsByDept('edit_department_id', 'edit_specialization_id', member.specialization_id || '', member.sub_specialization_ar || '', member.sub_specialization_en || '');
        document.getElementById('editPasswordInput').value = '';

        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    function closeEditFacultyModal() {
        const modal = document.getElementById('editFacultyModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }
    function handleEditFacultyBackdropClick(e) {
        if (e.target.id === 'editFacultyModal') {
            closeEditFacultyModal();
        }
    }
    function toggleEditPasswordVisibility() {
        const input = document.getElementById('editPasswordInput');
        const icon = document.getElementById('editPasswordToggleIcon');
        if (input && icon) {
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    }

    // ── Delete Modal Controls ──
    function openDeleteFacultyModal(id, name) {
        const modal = document.getElementById('deleteFacultyModal');
        const form = document.getElementById('deleteFacultyForm');
        const nameText = document.getElementById('deleteMemberNameText');
        if (!modal || !form) return;

        const deleteUrl = "<?php echo e(route('admin.faculty.destroy', ['locale' => app()->getLocale(), 'member' => '__ID__'])); ?>".replace('__ID__', id);
        form.action = deleteUrl;
        if (nameText) nameText.textContent = name;

        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
    function closeDeleteFacultyModal() {
        const modal = document.getElementById('deleteFacultyModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }
    function handleDeleteFacultyBackdropClick(e) {
        if (e.target.id === 'deleteFacultyModal') {
            closeDeleteFacultyModal();
        }
    }

    // ── Global Keyboard Shortcuts ──
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAddFacultyModal();
            closeEditFacultyModal();
            closeDeleteFacultyModal();
        }
    });

    <?php if(request('open_modal')): ?>
    window.addEventListener('DOMContentLoaded', function() {
        openAddFacultyModal();
    });
    <?php endif; ?>
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\admin\faculty\index.blade.php ENDPATH**/ ?>