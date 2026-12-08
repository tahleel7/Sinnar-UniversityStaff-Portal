
<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'مراجعة طلب التحديث والاعتماد' : 'Review Profile Update Request'); ?>
<?php $__env->startSection('page-title', app()->getLocale() === 'ar' ? 'مركز تدقيق ومراجعة طلبات التحديث' : 'Profile Review & Verification Center'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $faculty = $request->facultyMember;
    $revision = $request->revisions->first();
    $proposed = is_array($revision?->proposed_data) ? $revision->proposed_data : [];
    $original = is_array($revision?->original_data) ? $revision->original_data : [];

    // Friendly labels dictionary
    $fieldLabels = [
        'photo_path'            => ['ar' => 'الصورة الشخصية الرسمية', 'en' => 'Official Profile Photo', 'icon' => 'fa-camera'],
        'cv_path'               => ['ar' => 'ملف السيرة الذاتية (CV)', 'en' => 'Curriculum Vitae (CV) File', 'icon' => 'fa-file-pdf'],
        'first_name_ar'         => ['ar' => 'الاسم الأول (بالعربية)', 'en' => 'First Name (Arabic)', 'icon' => 'fa-user'],
        'last_name_ar'          => ['ar' => 'اسم العائلة / اللقب (عربي)', 'en' => 'Last Name (Arabic)', 'icon' => 'fa-user'],
        'first_name_en'         => ['ar' => 'الاسم الأول (إنجليزي)', 'en' => 'First Name (English)', 'icon' => 'fa-user'],
        'last_name_en'          => ['ar' => 'اسم العائلة (إنجليزي)', 'en' => 'Last Name (English)', 'icon' => 'fa-user'],
        'title_ar'              => ['ar' => 'اللقب الأكاديمي (عربي)', 'en' => 'Academic Title (Arabic)', 'icon' => 'fa-id-badge'],
        'title_en'              => ['ar' => 'اللقب الأكاديمي (إنجليزي)', 'en' => 'Academic Title (English)', 'icon' => 'fa-id-badge'],
        'gender'                => ['ar' => 'النوع / الجنس', 'en' => 'Gender', 'icon' => 'fa-venus-mars'],
        'phone_office'          => ['ar' => 'هاتف المكتب / التحويلة', 'en' => 'Office Phone', 'icon' => 'fa-phone'],
        'office_location'       => ['ar' => 'مقر المكتب في الحرم الجامعي', 'en' => 'Campus Office Location', 'icon' => 'fa-location-dot'],
        'sub_specialization_ar' => ['ar' => 'التخصص الدقيق (عربي)', 'en' => 'Sub-Specialization (Arabic)', 'icon' => 'fa-microscope'],
        'sub_specialization_en' => ['ar' => 'التخصص الدقيق (إنجليزي)', 'en' => 'Sub-Specialization (English)', 'icon' => 'fa-microscope'],
        'biography_ar'          => ['ar' => 'السيرة الذاتية (باللغة العربية)', 'en' => 'Biography (Arabic)', 'icon' => 'fa-paragraph'],
        'biography_en'          => ['ar' => 'السيرة الذاتية (باللغة الإنجليزية)', 'en' => 'Biography (English)', 'icon' => 'fa-globe'],
        'institutional_email'   => ['ar' => 'البريد الجامعي المعتمد', 'en' => 'Institutional Email', 'icon' => 'fa-envelope'],
        'department_id'         => ['ar' => 'البرنامج الأكاديمي', 'en' => 'Academic Program', 'icon' => 'fa-graduation-cap'],
        'academic_rank_id'      => ['ar' => 'الرتبة الأكاديمية', 'en' => 'Academic Rank', 'icon' => 'fa-award'],
        'specialization_id'     => ['ar' => 'التخصص العام المسجل', 'en' => 'General Specialization', 'icon' => 'fa-layer-group'],
    ];

    // Detect actual changed fields by comparing proposed vs original baseline
    $changedFields = [];
    $unchangedFields = [];
    foreach ($proposed as $key => $newVal) {
        $hasOld = array_key_exists($key, $original);
        $oldVal = $hasOld ? $original[$key] : null;

        $normOld = is_string($oldVal) ? trim(str_replace("\r", "", $oldVal)) : $oldVal;
        $normNew = is_string($newVal) ? trim(str_replace("\r", "", $newVal)) : $newVal;

        $emptyOld = ($normOld === null || $normOld === '');
        $emptyNew = ($normNew === null || $normNew === '');

        if ($emptyOld && $emptyNew) {
            $unchangedFields[$key] = $normNew;
        } elseif ($normOld !== $normNew) {
            $changedFields[$key] = [
                'old' => $normOld,
                'new' => $normNew,
            ];
        } else {
            $unchangedFields[$key] = $normNew;
        }
    }

    // Pending Publications & Qualifications submitted by this faculty member
    $pendingPublications = $faculty?->publications()->where('verification_status', 'pending')->get() ?? collect();
    $verifiedPublications = $faculty?->publications()->where('verification_status', '!=', 'pending')->get() ?? collect();

    $pendingQualifications = $faculty?->qualifications()->where('is_verified', false)->get() ?? collect();
    $verifiedQualifications = $faculty?->qualifications()->where('is_verified', true)->get() ?? collect();

    // Academic Identifiers & Research Interests
    $academicIdentifiers = $faculty?->academicIdentifiers ?? collect();
    $pendingIdentifiers = $academicIdentifiers->where('is_verified', false);
    $verifiedIdentifiers = $academicIdentifiers->where('is_verified', true);
    $isIdentifiersModified = $pendingIdentifiers->count() > 0;

    $researchInterests = $faculty?->researchInterests ?? collect();
    $pendingInterests = $researchInterests->filter(fn($i) => !($i->pivot->is_verified ?? true));
    $verifiedInterests = $researchInterests->filter(fn($i) => (bool)($i->pivot->is_verified ?? false));
    $isInterestsModified = $pendingInterests->count() > 0;

    // Section modification flags for applying red borders
    $personalKeys = [
        'photo_path', 'cv_path', 'first_name_ar', 'last_name_ar', 'first_name_en', 'last_name_en',
        'title_ar', 'title_en', 'gender', 'phone_office', 'office_location',
        'department_id', 'academic_rank_id', 'specialization_id', 'sub_specialization_ar', 'sub_specialization_en'
    ];
    $isPersonalModified = false;
    foreach ($personalKeys as $pk) {
        if (array_key_exists($pk, $changedFields)) {
            $isPersonalModified = true;
            break;
        }
    }

    $isBioModified = array_key_exists('biography_ar', $changedFields) || array_key_exists('biography_en', $changedFields);
    $isPubsModified = $pendingPublications->count() > 0;
    $isQualsModified = $pendingQualifications->count() > 0;

    $totalChangesCount = count($changedFields) + $pendingPublications->count() + $pendingQualifications->count() + $pendingIdentifiers->count() + $pendingInterests->count();
?>


<link rel="stylesheet" href="<?php echo e(asset('css/admin-reviews.css')); ?>">


<div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
    <div style="display:flex; align-items:center; gap:.75rem;">
        <a href="<?php echo e(route('admin.reviews.index', ['locale' => app()->getLocale()])); ?>" class="btn btn-outline btn-sm" style="border-radius:10px; font-weight:700;">
            <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'العودة لقائمة الطلبات' : 'Back to Queue'); ?></span>
        </a>
        <span class="badge" style="background:#fef3c7; color:#92400e; border:1px solid #fde68a; font-weight:800; font-size:.82rem; padding:.35rem .85rem; border-radius:20px; display:inline-flex; align-items:center; gap:.4rem;">
            <i class="fas fa-clock-rotate-left"></i>
            <span><?php echo e(ucfirst(str_replace('_',' ',$request->status))); ?></span>
        </span>
    </div>

    
    <div style="display:flex; align-items:center; gap:.65rem; flex-wrap:wrap;">
        <?php if($faculty): ?>
        <a href="<?php echo e(route('admin.faculty.show', ['locale' => app()->getLocale(), 'member' => $faculty->id])); ?>" target="_blank" class="btn btn-outline btn-sm" style="border-radius:10px; font-weight:800; display:inline-flex; align-items:center; gap:.4rem;">
            <i class="fas fa-id-card" style="color:#0284c7;"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'عرض السجل الأكاديمي الإداري' : 'Administrative Dossier'); ?></span>
            <i class="fas fa-external-link-alt" style="font-size:.7rem; opacity:.7;"></i>
        </a>
        <a href="<?php echo e(route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $faculty->slug])); ?>" target="_blank" class="btn btn-outline btn-sm" style="border-radius:10px; font-weight:800; display:inline-flex; align-items:center; gap:.4rem;">
            <i class="fas fa-globe" style="color:#0284c7;"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة الملف العام للزوار' : 'Public Profile Preview'); ?></span>
            <i class="fas fa-external-link-alt" style="font-size:.7rem; opacity:.7;"></i>
        </a>
        <?php endif; ?>
    </div>
</div>


<div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:1.5px solid #bae6fd; background:#ffffff; box-shadow:0 6px 20px rgba(2,132,199,0.06); overflow:hidden;">
    <div class="card-body" style="padding:1.5rem 1.75rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1.5rem;">
        
        <div style="display:flex; align-items:center; gap:1.25rem;">
            
            <div style="width:78px; height:78px; border-radius:50%; border:3px solid <?php echo e(array_key_exists('photo_path', $changedFields) ? '#ef4444' : '#0284c7'); ?>; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; font-size:1.9rem; font-weight:900; display:flex; align-items:center; justify-content:center; overflow:hidden; flex-shrink:0; box-shadow:0 6px 18px <?php echo e(array_key_exists('photo_path', $changedFields) ? 'rgba(239,68,68,0.3)' : 'rgba(2,132,199,0.25)'); ?>;">
                <?php
                    $displayPhoto = $changedFields['photo_path']['new'] ?? $faculty?->photo_path;
                ?>
                <?php if($displayPhoto): ?>
                    <img src="<?php echo e(Storage::url($displayPhoto)); ?>" alt="<?php echo e($faculty->display_name); ?>" style="width:100%; height:100%; object-fit:cover;">
                <?php else: ?>
                    <?php echo e(Str::upper(Str::substr($faculty?->first_name_ar ?? 'ف', 0, 1))); ?>

                <?php endif; ?>
            </div>

            <div>
                <div style="display:flex; align-items:center; gap:.5rem; margin-bottom:.25rem; flex-wrap:wrap;">
                    <h1 style="font-size:1.35rem; font-weight:900; color:#071527; margin:0;">
                        <?php echo e($faculty?->display_name); ?>

                    </h1>
                    <span class="badge" style="background:#e0f2fe; color:#0369a1; border:1px solid #bae6fd; font-weight:800; font-size:.78rem; border-radius:12px; padding:.2rem .6rem;">
                        <?php echo e(app()->getLocale() === 'ar' ? ($faculty?->academicRank?->name_ar ?? 'عضو تدريس') : ($faculty?->academicRank?->name_en ?? 'Faculty')); ?>

                    </span>
                    <?php if($totalChangesCount > 0): ?>
                        <span class="badge" style="background:#fee2e2; color:#dc2626; border:1px solid #fca5a5; font-weight:900; font-size:.78rem; border-radius:12px; padding:.2rem .65rem;">
                            <i class="fas fa-bell"></i> <?php echo e($totalChangesCount); ?> <?php echo e(app()->getLocale() === 'ar' ? 'تعديلات جديدة بانتظار الاعتماد' : 'Pending Updates'); ?>

                        </span>
                    <?php endif; ?>
                </div>

                <div style="font-size:.88rem; color:#475569; display:flex; align-items:center; gap:1rem; flex-wrap:wrap;">
                    <span style="display:inline-flex; align-items:center; gap:.35rem;">
                        <i class="fas fa-graduation-cap" style="color:#0284c7;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? ($faculty?->department?->name_ar ?? 'غير محدد') : ($faculty?->department?->name_en ?? 'Unassigned')); ?></span>
                    </span>
                    <span style="display:inline-flex; align-items:center; gap:.35rem;">
                        <i class="fas fa-envelope" style="color:#0284c7;"></i>
                        <span style="font-family:'Fira Code', monospace; font-size:.82rem;"><?php echo e($faculty?->institutional_email ?: $faculty?->user?->email); ?></span>
                    </span>
                </div>
            </div>
        </div>

        
        <div style="display:flex; align-items:center; gap:1.25rem;">
            <div style="text-align:<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>; font-size:.82rem; color:#64748b;">
                <div style="font-weight:700; color:#071527;">
                    <?php echo e(app()->getLocale() === 'ar' ? 'تاريخ التقديم:' : 'Submitted:'); ?> <?php echo e($request->submitted_at?->format('d M Y · H:i')); ?>

                </div>
                <div style="font-size:.78rem; margin-top:.2rem;">
                    <?php echo e(app()->getLocale() === 'ar' ? 'بواسطة:' : 'By:'); ?> <span style="font-weight:700; color:#0284c7;"><?php echo e($request->submittedBy?->name ?? $faculty?->display_name); ?></span> (<?php echo e($request->submitted_at?->diffForHumans()); ?>)
                </div>
            </div>

            
            <div style="background:<?php echo e($totalChangesCount > 0 ? '#fef2f2' : '#f0fdf4'); ?>; border:1.5px solid <?php echo e($totalChangesCount > 0 ? '#fca5a5' : '#bbf7d0'); ?>; border-radius:14px; padding:.65rem 1.15rem; text-align:center;">
                <div style="font-size:1.45rem; font-weight:900; color:<?php echo e($totalChangesCount > 0 ? '#dc2626' : '#16a34a'); ?>;"><?php echo e($totalChangesCount); ?></div>
                <div style="font-size:.74rem; font-weight:800; color:<?php echo e($totalChangesCount > 0 ? '#991b1b' : '#15803d'); ?>;"><?php echo e(app()->getLocale() === 'ar' ? 'تعديلات مطلوب اعتمادها' : 'Updates to Review'); ?></div>
            </div>
        </div>

    </div>

    
    <?php if($request->submission_notes): ?>
    <div style="background:#fefce8; border-top:1px solid #fef08a; padding:.9rem 1.75rem; display:flex; align-items:flex-start; gap:.75rem;">
        <i class="fas fa-comment-dots" style="color:#ca8a04; font-size:1.1rem; margin-top:.15rem; flex-shrink:0;"></i>
        <div style="font-size:.88rem; color:#854d0e; line-height:1.5;">
            <strong style="font-weight:900;"><?php echo e(app()->getLocale() === 'ar' ? 'ملاحظات وتوضيحات عضو هيئة التدريس المرفقة بالطلب:' : 'Faculty Member Submission Note:'); ?></strong>
            <span style="display:block; margin-top:.2rem;"><?php echo e($request->submission_notes); ?></span>
        </div>
    </div>
    <?php endif; ?>
</div>


<div class="review-layout-grid">

    
    <div class="review-main-col">
        
        
        <div style="display:flex; gap:.65rem; margin-bottom:1.25rem; border-bottom:2px solid #e2e8f0; padding-bottom:.75rem;">
            <button type="button" id="tabBtnDiff" onclick="switchReviewTab('diff')" style="background:#0284c7; color:#ffffff; border:none; padding:.65rem 1.4rem; border-radius:12px; font-weight:900; font-size:.9rem; cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; box-shadow:0 4px 12px rgba(2,132,199,0.25); transition:all .2s;">
                <i class="fas fa-code-compare"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? '1. فحص ومقارنة التعديلات المطلوبة' : '1. Proposed Changes Diff'); ?></span>
                <span style="background:<?php echo e($totalChangesCount > 0 ? '#ef4444' : '#ffffff'); ?>; color:#ffffff; padding:.1rem .55rem; border-radius:20px; font-size:.76rem; font-weight:900;"><?php echo e($totalChangesCount); ?></span>
            </button>

            <button type="button" id="tabBtnFull" onclick="switchReviewTab('full')" style="background:#ffffff; color:#475569; border:1.5px solid #cbd5e1; padding:.65rem 1.4rem; border-radius:12px; font-weight:800; font-size:.9rem; cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; transition:all .2s;">
                <i class="fas fa-id-card-clip"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? '2. استعراض ملف العضو الأكاديمي كاملاً' : '2. View Full Faculty Dossier'); ?></span>
                <?php if($totalChangesCount > 0): ?>
                    <span style="background:#fee2e2; color:#dc2626; border:1px solid #fca5a5; padding:.1rem .5rem; border-radius:20px; font-size:.72rem; font-weight:900;">مُحدّث</span>
                <?php endif; ?>
            </button>
        </div>

        
        <div id="tabContentDiff">

            
            <?php if(count($changedFields) > 0): ?>
            <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:2.5px solid #ef4444; background:#ffffff; box-shadow:0 8px 24px rgba(239,68,68,0.12); overflow:hidden;">
                <div class="card-header" style="background:linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%); border-bottom:2px solid #fca5a5; padding:1.15rem 1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;">
                    <h2 style="font-size:1.05rem; font-weight:900; color:#991b1b; margin:0; display:flex; align-items:center; gap:.55rem;">
                        <i class="fas fa-pen-to-square" style="color:#dc2626;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'بيانات الملف الشخصي المعدلة (مطلوب فحصها واعتمادها)' : 'Changed Profile Fields Requiring Approval'); ?></span>
                    </h2>
                    <span class="badge" style="background:#dc2626; color:#ffffff; font-weight:900; font-size:.78rem; border-radius:20px; padding:.3rem .8rem; box-shadow:0 2px 8px rgba(220,38,38,0.25);">
                        <?php echo e(count($changedFields)); ?> <?php echo e(app()->getLocale() === 'ar' ? 'حقول معدلة' : 'Fields Changed'); ?>

                    </span>
                </div>

                <div class="card-body" style="padding:1.5rem; display:flex; flex-direction:column; gap:1.25rem;">
                    <?php $__currentLoopData = $changedFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $vals): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $cfg = $fieldLabels[$field] ?? ['ar' => str_replace('_', ' ', $field), 'en' => str_replace('_', ' ', $field), 'icon' => 'fa-pen'];
                        $label = app()->getLocale() === 'ar' ? $cfg['ar'] : $cfg['en'];
                    ?>

                    <div style="background:#fffafa; border:2px solid #ef4444; border-radius:14px; padding:1.25rem; box-shadow:0 2px 10px rgba(239,68,68,0.06); transition:all .2s;">
                        
                        
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.85rem; padding-bottom:.55rem; border-bottom:1px solid #fee2e2;">
                            <span style="font-weight:900; color:#991b1b; font-size:.95rem; display:flex; align-items:center; gap:.5rem;">
                                <i class="fas <?php echo e($cfg['icon']); ?>" style="color:#dc2626;"></i>
                                <span><?php echo e($label); ?></span>
                            </span>
                            <span style="background:#fee2e2; color:#dc2626; font-weight:900; font-size:.74rem; padding:.2rem .65rem; border-radius:6px; border:1px solid #fca5a5;">
                                <i class="fas fa-triangle-exclamation"></i> <?php echo e(app()->getLocale() === 'ar' ? 'تعديل جديد مطلوب تحديثه' : 'Proposed Change'); ?>

                            </span>
                        </div>

                        
                        <?php if($field === 'photo_path'): ?>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem; align-items:center;">
                            
                            <div style="text-align:center; padding:1rem; background:#ffffff; border:1.5px dashed #cbd5e1; border-radius:12px;">
                                <div style="font-size:.78rem; font-weight:800; color:#64748b; margin-bottom:.65rem;"><?php echo e(app()->getLocale() === 'ar' ? 'الصورة السابقة الحالية' : 'Current Photo'); ?></div>
                                <div style="width:90px; height:90px; border-radius:50%; margin:0 auto; overflow:hidden; border:2px solid #cbd5e1;">
                                    <?php if($vals['old']): ?>
                                        <img src="<?php echo e(Storage::url($vals['old'])); ?>" style="width:100%; height:100%; object-fit:cover;">
                                    <?php else: ?>
                                        <div style="width:100%; height:100%; background:#f1f5f9; display:flex; align-items:center; justify-content:center; color:#94a3b8; font-size:1.8rem;"><i class="fas fa-user"></i></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            
                            <div style="text-align:center; padding:1rem; background:#ecfdf5; border:2px solid #10b981; border-radius:12px;">
                                <div style="font-size:.78rem; font-weight:900; color:#047857; margin-bottom:.65rem;"><?php echo e(app()->getLocale() === 'ar' ? 'الصورة الجديدة المقترحة' : 'New Proposed Photo'); ?></div>
                                <div style="width:90px; height:90px; border-radius:50%; margin:0 auto; overflow:hidden; border:3px solid #10b981; box-shadow:0 4px 12px rgba(16,185,129,0.3);">
                                    <?php if($vals['new']): ?>
                                        <img src="<?php echo e(Storage::url($vals['new'])); ?>" style="width:100%; height:100%; object-fit:cover;">
                                    <?php else: ?>
                                        <div style="width:100%; height:100%; background:#f1f5f9; display:flex; align-items:center; justify-content:center; color:#94a3b8;"><i class="fas fa-user"></i></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        
                        <?php elseif($field === 'cv_path'): ?>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
                            <div style="padding:1rem; background:#ffffff; border:1px solid #e2e8f0; border-radius:10px;">
                                <div style="font-size:.78rem; font-weight:800; color:#64748b; margin-bottom:.35rem;"><?php echo e(app()->getLocale() === 'ar' ? 'الملف السابق:' : 'Previous CV:'); ?></div>
                                <div style="font-size:.85rem; color:#64748b;"><?php echo e($vals['old'] ? basename($vals['old']) : (app()->getLocale() === 'ar' ? 'لم يكن مرفوعاً' : 'None')); ?></div>
                            </div>
                            <div style="padding:1rem; background:#ecfdf5; border:2px solid #10b981; border-radius:10px;">
                                <div style="font-size:.78rem; font-weight:900; color:#047857; margin-bottom:.35rem;"><?php echo e(app()->getLocale() === 'ar' ? 'الملف الجديد المقترح:' : 'New CV Document:'); ?></div>
                                <?php if($vals['new']): ?>
                                    <a href="<?php echo e(Storage::url($vals['new'])); ?>" target="_blank" download class="btn btn-sm" style="background:#0284c7; color:#ffffff !important; padding:.45rem 1rem; border-radius:16px; font-weight:800; text-decoration:none; display:inline-flex; align-items:center; gap:.4rem; font-size:.82rem;">
                                        <i class="fas fa-download"></i>
                                        <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة وتحميل ملف الـ CV الجديد' : 'Download New CV'); ?></span>
                                    </a>
                                <?php else: ?>
                                    <span style="color:#dc2626; font-weight:700;"><?php echo e(app()->getLocale() === 'ar' ? 'تم طلب حذف الملف' : 'File Removed'); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        
                        <?php elseif($field === 'biography_ar' || $field === 'biography_en'): ?>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
                            <div style="padding:1rem; background:#ffffff; border:1px solid #e2e8f0; border-radius:10px;">
                                <div style="font-size:.78rem; font-weight:800; color:#64748b; margin-bottom:.4rem;"><?php echo e(app()->getLocale() === 'ar' ? 'النص السابق:' : 'Previous:'); ?></div>
                                <div style="font-size:.86rem; color:#64748b; line-height:1.6; max-height:160px; overflow-y:auto; white-space:pre-wrap;"><?php echo e($vals['old'] ?: '—'); ?></div>
                            </div>
                            <div style="padding:1rem; background:#ecfdf5; border:2px solid #10b981; border-radius:10px;">
                                <div style="font-size:.78rem; font-weight:900; color:#047857; margin-bottom:.4rem;"><?php echo e(app()->getLocale() === 'ar' ? 'النص الجديد المقترح:' : 'Proposed:'); ?></div>
                                <div style="font-size:.88rem; color:#065f46; font-weight:700; line-height:1.6; max-height:160px; overflow-y:auto; white-space:pre-wrap;"><?php echo e($vals['new'] ?: '—'); ?></div>
                            </div>
                        </div>

                        
                        <?php else: ?>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem;">
                            <div style="padding:.85rem 1rem; background:#ffffff; border:1px solid #e2e8f0; border-radius:10px;">
                                <div style="font-size:.76rem; font-weight:800; color:#64748b; margin-bottom:.25rem;"><?php echo e(app()->getLocale() === 'ar' ? 'القيمة السابقة:' : 'Previous Value:'); ?></div>
                                <div style="font-size:.9rem; color:#dc2626; text-decoration:line-through; font-weight:700;"><?php echo e($vals['old'] ?: '—'); ?></div>
                            </div>
                            <div style="padding:.85rem 1rem; background:#ecfdf5; border:2px solid #10b981; border-radius:10px;">
                                <div style="font-size:.76rem; font-weight:900; color:#047857; margin-bottom:.25rem;"><?php echo e(app()->getLocale() === 'ar' ? 'القيمة الجديدة المقترحة:' : 'Proposed Value:'); ?></div>
                                <div style="font-size:.95rem; color:#065f46; font-weight:900;"><?php echo e($vals['new'] ?: '—'); ?></div>
                            </div>
                        </div>
                        <?php endif; ?>

                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

            
            <?php if($pendingPublications->count() > 0): ?>
            <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:2.5px solid #ef4444; background:#ffffff; box-shadow:0 8px 24px rgba(239,68,68,0.12); overflow:hidden;">
                <div class="card-header" style="background:linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%); border-bottom:2px solid #fca5a5; padding:1.15rem 1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;">
                    <h2 style="font-size:1.05rem; font-weight:900; color:#991b1b; margin:0; display:flex; align-items:center; gap:.55rem;">
                        <i class="fas fa-book-open" style="color:#dc2626;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'أبحاث ومنشورات علمية جديدة مضافة (مطلوب اعتمادها)' : 'New Publications Requiring Approval'); ?></span>
                    </h2>
                    <span class="badge" style="background:#dc2626; color:#ffffff; font-weight:900; font-size:.78rem; border-radius:20px; padding:.3rem .8rem; box-shadow:0 2px 8px rgba(220,38,38,0.25);">
                        <?php echo e($pendingPublications->count()); ?> <?php echo e(app()->getLocale() === 'ar' ? 'أبحاث جديدة' : 'New Publications'); ?>

                    </span>
                </div>

                <div class="card-body" style="padding:1.5rem; display:flex; flex-direction:column; gap:1rem;">
                    <?php $__currentLoopData = $pendingPublications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="background:#fffafa; border:2px solid #ef4444; border-radius:14px; padding:1.25rem; box-shadow:0 2px 10px rgba(239,68,68,0.06);">
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.5rem; flex-wrap:wrap; gap:.5rem;">
                            <span class="badge" style="background:#fee2e2; color:#dc2626; border:1px solid #fca5a5; font-weight:900; font-size:.76rem; border-radius:8px; padding:.25rem .65rem;">
                                <i class="fas fa-triangle-exclamation"></i> <?php echo e(app()->getLocale() === 'ar' ? 'بحث مضاف / معدل قيد التدقيق والاعتماد' : 'Pending Verification'); ?>

                            </span>
                            <span style="font-weight:900; color:#0284c7; font-size:.9rem;"><?php echo e($pub->publication_year); ?> · <?php echo e($pub->type_label); ?></span>
                        </div>
                        <div style="font-weight:900; font-size:1.05rem; color:#071527; line-height:1.45; margin-bottom:.35rem;">
                            <?php echo e($pub->title_ar ?: $pub->title_en); ?>

                        </div>
                        <div style="font-size:.86rem; color:#0284c7; font-weight:800; display:flex; align-items:center; gap:.4rem; margin-bottom:.35rem;">
                            <i class="fas fa-user-graduate"></i>
                            <span><?php echo e($faculty->display_name); ?></span>
                            <span style="color:#94a3b8;">—</span>
                            <span style="color:#475569; font-weight:700;"><?php echo e($faculty->academicRank?->name_ar); ?></span>
                        </div>
                        <?php if($pub->journal_or_conference_name): ?>
                        <div style="font-size:.84rem; color:#64748b; margin-bottom:.35rem;">
                            <i class="fas fa-newspaper"></i> <?php echo e($pub->journal_or_conference_name); ?>

                        </div>
                        <?php endif; ?>
                        <div style="display:flex; align-items:center; gap:.5rem; margin-top:.4rem; flex-wrap:wrap;">
                            <?php if($pub->doi): ?>
                                <a href="https://doi.org/<?php echo e($pub->doi); ?>" target="_blank" style="font-size:.78rem; color:#0284c7; font-weight:700; text-decoration:none;">
                                    <i class="fas fa-external-link-alt"></i> DOI: <?php echo e($pub->doi); ?>

                                </a>
                            <?php endif; ?>
                            <?php if($pub->publisher_url): ?>
                                <a href="<?php echo e($pub->publisher_url); ?>" target="_blank" style="font-size:.78rem; color:#0284c7; font-weight:700; text-decoration:none;">
                                    <i class="fas fa-link"></i> <?php echo e(app()->getLocale() === 'ar' ? 'رابط البحث' : 'Paper Link'); ?>

                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

            
            <?php if($pendingQualifications->count() > 0): ?>
            <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:2.5px solid #ef4444; background:#ffffff; box-shadow:0 8px 24px rgba(239,68,68,0.12); overflow:hidden;">
                <div class="card-header" style="background:linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%); border-bottom:2px solid #fca5a5; padding:1.15rem 1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;">
                    <h2 style="font-size:1.05rem; font-weight:900; color:#991b1b; margin:0; display:flex; align-items:center; gap:.55rem;">
                        <i class="fas fa-graduation-cap" style="color:#dc2626;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'مؤهلات وشهادات علمية جديدة مضافة (مطلوب اعتمادها)' : 'New Qualifications Requiring Approval'); ?></span>
                    </h2>
                    <span class="badge" style="background:#dc2626; color:#ffffff; font-weight:900; font-size:.78rem; border-radius:20px; padding:.3rem .8rem; box-shadow:0 2px 8px rgba(220,38,38,0.25);">
                        <?php echo e($pendingQualifications->count()); ?> <?php echo e(app()->getLocale() === 'ar' ? 'مؤهلات جديدة' : 'New Qualifications'); ?>

                    </span>
                </div>

                <div class="card-body" style="padding:1.5rem; display:flex; flex-direction:column; gap:1rem;">
                    <?php $__currentLoopData = $pendingQualifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $qual): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="background:#fffafa; border:2px solid #ef4444; border-radius:14px; padding:1.25rem; box-shadow:0 2px 10px rgba(239,68,68,0.06); display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                        <div>
                            <div style="font-weight:900; font-size:1.05rem; color:#071527;"><?php echo e($qual->degree_title); ?></div>
                            <div style="font-size:.88rem; color:#0284c7; font-weight:700; margin-top:.2rem;">
                                <?php echo e(app()->getLocale() === 'ar' ? $qual->specialization_ar : ($qual->specialization_en ?: $qual->specialization_ar)); ?>

                            </div>
                            <div style="font-size:.84rem; color:#64748b; margin-top:.3rem;">
                                <i class="fas fa-university"></i> <?php echo e(app()->getLocale() === 'ar' ? $qual->university_ar : $qual->university_en); ?> · <?php echo e($qual->graduation_year); ?>

                            </div>
                        </div>
                        <span class="badge" style="background:#fee2e2; color:#dc2626; border:1px solid #fca5a5; font-weight:900; font-size:.76rem; border-radius:8px; padding:.3rem .75rem;">
                            <i class="fas fa-triangle-exclamation"></i> <?php echo e(app()->getLocale() === 'ar' ? 'مؤهل جديد غير معتمد بعد' : 'Unverified Qualification'); ?>

                        </span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

            
            <?php if($pendingIdentifiers->count() > 0): ?>
            <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:2.5px solid #ef4444; background:#ffffff; box-shadow:0 8px 24px rgba(239,68,68,0.12); overflow:hidden;">
                <div class="card-header" style="background:linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%); border-bottom:2px solid #fca5a5; padding:1.15rem 1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;">
                    <h2 style="font-size:1.05rem; font-weight:900; color:#991b1b; margin:0; display:flex; align-items:center; gap:.55rem;">
                        <i class="fas fa-id-badge" style="color:#dc2626;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'معرّفات وروابط أكاديمية دولية جديدة (مطلوب اعتمادها)' : 'New Academic Identifiers Requiring Approval'); ?></span>
                    </h2>
                    <span class="badge" style="background:#dc2626; color:#ffffff; font-weight:900; font-size:.78rem; border-radius:20px; padding:.3rem .8rem; box-shadow:0 2px 8px rgba(220,38,38,0.25);">
                        <?php echo e($pendingIdentifiers->count()); ?> <?php echo e(app()->getLocale() === 'ar' ? 'معرّفات جديدة' : 'New Identifiers'); ?>

                    </span>
                </div>

                <div class="card-body" style="padding:1.5rem; display:flex; flex-direction:column; gap:1rem;">
                    <?php $__currentLoopData = $pendingIdentifiers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="background:#fffafa; border:2px solid #ef4444; border-radius:14px; padding:1.25rem; box-shadow:0 2px 10px rgba(239,68,68,0.06); display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                        <div style="display:flex; align-items:center; gap:1rem;">
                            <div style="width:44px; height:44px; border-radius:10px; background:#ffffff; border:1px solid #fecaca; display:flex; align-items:center; justify-content:center; font-size:1.3rem;">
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
                                <div style="font-weight:900; font-size:.95rem; color:#071527;"><?php echo e($id->type_label); ?></div>
                                <div style="font-size:.85rem; color:#475569; font-family:'Fira Code', monospace; margin-top:.2rem;"><?php echo e($id->identifier_value); ?></div>
                            </div>
                        </div>
                        <span class="badge" style="background:#fee2e2; color:#dc2626; border:1px solid #fca5a5; font-weight:900; font-size:.76rem; border-radius:8px; padding:.3rem .75rem;">
                            <i class="fas fa-triangle-exclamation"></i> <?php echo e(app()->getLocale() === 'ar' ? 'معرّف جديد قيد الاعتماد' : 'Pending Verification'); ?>

                        </span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

            
            <?php if($pendingInterests->count() > 0): ?>
            <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:2.5px solid #ef4444; background:#ffffff; box-shadow:0 8px 24px rgba(239,68,68,0.12); overflow:hidden;">
                <div class="card-header" style="background:linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%); border-bottom:2px solid #fca5a5; padding:1.15rem 1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;">
                    <h2 style="font-size:1.05rem; font-weight:900; color:#991b1b; margin:0; display:flex; align-items:center; gap:.55rem;">
                        <i class="fas fa-microscope" style="color:#dc2626;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'الاهتمامات والمجالات البحثية الجديدة المضافة (مطلوب اعتمادها)' : 'New Research Interests Requiring Approval'); ?></span>
                    </h2>
                    <span class="badge" style="background:#dc2626; color:#ffffff; font-weight:900; font-size:.78rem; border-radius:20px; padding:.3rem .8rem; box-shadow:0 2px 8px rgba(220,38,38,0.25);">
                        <?php echo e($pendingInterests->count()); ?> <?php echo e(app()->getLocale() === 'ar' ? 'اهتمامات جديدة' : 'New Interests'); ?>

                    </span>
                </div>

                <div class="card-body" style="padding:1.5rem;">
                    <div style="background:#fffafa; border:2px solid #ef4444; border-radius:14px; padding:1.25rem; box-shadow:0 2px 10px rgba(239,68,68,0.06);">
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.85rem; flex-wrap:wrap; gap:.5rem;">
                            <span class="badge" style="background:#fee2e2; color:#dc2626; border:1px solid #fca5a5; font-weight:900; font-size:.76rem; border-radius:8px; padding:.25rem .65rem;">
                                <i class="fas fa-triangle-exclamation"></i> <?php echo e(app()->getLocale() === 'ar' ? 'اهتمامات بحثية أضافها العضو حديثاً وبانتظار اعتمادك للنشر' : 'Newly added research topics pending approval'); ?>

                            </span>
                            <span style="font-weight:900; color:#0284c7; font-size:.85rem;">
                                <i class="fas fa-tags"></i> <?php echo e($pendingInterests->count()); ?> <?php echo e(app()->getLocale() === 'ar' ? 'مجال بحثي' : 'Topics'); ?>

                            </span>
                        </div>
                        <div style="display:flex; flex-wrap:wrap; gap:.65rem;">
                            <?php $__currentLoopData = $pendingInterests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div style="background:#ffffff; border:1.5px solid #ef4444; color:#991b1b; padding:.55rem 1.1rem; border-radius:12px; font-weight:800; font-size:.88rem; display:inline-flex; align-items:center; gap:.45rem; box-shadow:0 2px 8px rgba(239,68,68,0.08);">
                                <i class="fas fa-tag" style="color:#ef4444; font-size:.78rem;"></i>
                                <span><?php echo e($interest->name); ?></span>
                                <span style="font-size:.7rem; background:#fee2e2; color:#b91c1c; padding:.15rem .45rem; border-radius:6px; margin-right:.25rem; font-weight:800;">
                                    <?php echo e(app()->getLocale() === 'ar' ? 'جديد قيد الاعتماد' : 'New'); ?>

                                </span>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            
            <?php if($totalChangesCount === 0): ?>
            <div style="background:#ecfdf5; border:1.5px solid #a7f3d0; border-radius:16px; padding:1.5rem; margin-bottom:1.5rem; display:flex; align-items:center; gap:1rem;">
                <i class="fas fa-clipboard-check" style="color:#059669; font-size:2rem; flex-shrink:0;"></i>
                <div>
                    <h3 style="font-size:1.05rem; font-weight:900; color:#065f46; margin:0 0 .25rem 0;"><?php echo e(app()->getLocale() === 'ar' ? 'طلب اعتماد شامل للملف الأكاديمي' : 'Full Profile Verification Request'); ?></h3>
                    <p style="font-size:.88rem; color:#047857; margin:0;">
                        <?php echo e(app()->getLocale() === 'ar' 
                            ? 'قام عضو هيئة التدريس بتقديم ملفه للمراجعة والاعتماد الشامل. يمكنك التحقق من كامل بياناته وأبحاثه وشهاداته عبر تبويب «استعراض ملف العضو كاملاً» أدناه ثم اتخاذ القرار.' 
                            : 'The faculty member has submitted their complete dossier for formal approval. Review their full qualifications, publications and profile tabs below to make a decision.'); ?>

                    </p>
                </div>
            </div>
            <?php endif; ?>

            
            <?php if(count($unchangedFields) > 0): ?>
            <details style="background:#ffffff; border:1.5px solid #e2e8f0; border-radius:16px; margin-bottom:1.5rem; overflow:hidden;">
                <summary style="padding:1rem 1.4rem; font-weight:800; font-size:.9rem; color:#475569; cursor:pointer; background:#f8fafc; display:flex; align-items:center; justify-content:space-between;">
                    <span style="display:inline-flex; align-items:center; gap:.5rem;">
                        <i class="fas fa-list-check" style="color:#64748b;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'استعراض بقية البيانات المطابقة (غير المعدلة)' : 'View Unchanged Records'); ?></span>
                    </span>
                    <span style="font-size:.78rem; background:#e2e8f0; color:#334155; padding:.15rem .55rem; border-radius:20px; font-weight:800;"><?php echo e(count($unchangedFields)); ?></span>
                </summary>
                <div style="padding:1.25rem 1.5rem; display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1rem; background:#ffffff;">
                    <?php $__currentLoopData = $unchangedFields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fKey => $fVal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $cfg = $fieldLabels[$fKey] ?? ['ar' => str_replace('_', ' ', $fKey), 'en' => str_replace('_', ' ', $fKey), 'icon' => 'fa-check'];
                    ?>
                    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:.75rem 1rem;">
                        <div style="font-size:.74rem; font-weight:700; color:#64748b; margin-bottom:.2rem;">
                            <?php echo e(app()->getLocale() === 'ar' ? $cfg['ar'] : $cfg['en']); ?>

                        </div>
                        <div style="font-size:.88rem; font-weight:800; color:#0f172a;">
                            <?php echo e($fVal ?: '—'); ?>

                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </details>
            <?php endif; ?>

        </div>

        
        <div id="tabContentFull" style="display:none;">

            
            <div style="background:#ffffff; border:1.5px solid #e2e8f0; border-radius:14px; padding:.85rem 1.25rem; margin-bottom:1.5rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:.75rem;">
                <div style="font-size:.85rem; font-weight:800; color:#0f172a; display:flex; align-items:center; gap:.5rem;">
                    <i class="fas fa-layer-group" style="color:#0284c7;"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'دليل مراجعة بطاقات الملف الأكاديمي:' : 'Dossier Review Legend:'); ?></span>
                </div>
                <div style="display:flex; align-items:center; gap:1rem; flex-wrap:wrap; font-size:.8rem;">
                    <span style="display:inline-flex; align-items:center; gap:.4rem; font-weight:800; color:#dc2626;">
                        <span style="width:14px; height:14px; border-radius:4px; border:2px solid #ef4444; background:#fee2e2; display:inline-block;"></span>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'إطار أحمر: يحتوي على بيانات معدلة أو مضافة جديدة' : 'Red Border: Modified / Pending Item'); ?></span>
                    </span>
                    <span style="display:inline-flex; align-items:center; gap:.4rem; font-weight:800; color:#059669;">
                        <span style="width:14px; height:14px; border-radius:4px; border:1.5px solid #a7f3d0; background:#ecfdf5; display:inline-block;"></span>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'إطار هادئ: بيانات معتمدة ومطابقة' : 'Calm Border: Verified & Clean'); ?></span>
                    </span>
                </div>
            </div>
            
            
            <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:<?php echo e($isPersonalModified ? '2.5px solid #ef4444' : '1.5px solid #bae6fd'); ?>; box-shadow:<?php echo e($isPersonalModified ? '0 6px 24px rgba(239,68,68,0.12)' : '0 4px 16px rgba(2,132,199,0.05)'); ?>; overflow:hidden;">
                
                <div class="card-header" style="background:<?php echo e($isPersonalModified ? 'linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%)' : '#f0f9ff'); ?>; border-bottom:<?php echo e($isPersonalModified ? '2px solid #fca5a5' : '1.5px solid #bae6fd'); ?>; padding:1.15rem 1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;">
                    <h2 style="font-size:1.05rem; font-weight:900; color:<?php echo e($isPersonalModified ? '#991b1b' : '#0369a1'); ?>; margin:0; display:flex; align-items:center; gap:.5rem;">
                        <i class="fas fa-university" style="color:<?php echo e($isPersonalModified ? '#dc2626' : '#0284c7'); ?>;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? '1. البيانات الشخصية والمؤسسية والصورة والـ CV' : '1. Personal & Institutional Records'); ?></span>
                    </h2>

                    <?php if($isPersonalModified): ?>
                        <span class="badge" style="background:#fee2e2; color:#dc2626; border:1.5px solid #fca5a5; font-weight:900; font-size:.78rem; padding:.3rem .8rem; border-radius:20px; display:inline-flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-triangle-exclamation"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'تعديلات مطلوب اعتمادها' : 'Updates Pending'); ?></span>
                        </span>
                    <?php else: ?>
                        <span class="badge" style="background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-weight:800; font-size:.78rem; padding:.25rem .75rem; border-radius:20px; display:inline-flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'معتمد ومطابق' : 'Verified'); ?></span>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="card-body" style="padding:1.4rem;">
                    
                    
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; margin-bottom:1.25rem; flex-wrap:wrap;">
                        
                        
                        <?php
                            $isPhotoChanged = array_key_exists('photo_path', $changedFields);
                            $activePhoto = $changedFields['photo_path']['new'] ?? $faculty?->photo_path;
                        ?>
                        <div style="background:<?php echo e($isPhotoChanged ? '#fff5f5' : '#f8fafc'); ?>; border:<?php echo e($isPhotoChanged ? '2px solid #ef4444' : '1px solid #e2e8f0'); ?>; border-radius:14px; padding:1rem; display:flex; align-items:center; gap:1rem;">
                            <div style="width:68px; height:68px; border-radius:50%; border:2px solid <?php echo e($isPhotoChanged ? '#ef4444' : '#0284c7'); ?>; overflow:hidden; flex-shrink:0;">
                                <?php if($activePhoto): ?>
                                    <img src="<?php echo e(Storage::url($activePhoto)); ?>" style="width:100%; height:100%; object-fit:cover;">
                                <?php else: ?>
                                    <div style="width:100%; height:100%; background:#e2e8f0; display:flex; align-items:center; justify-content:center; color:#64748b; font-size:1.5rem;"><i class="fas fa-user"></i></div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <div style="font-size:.76rem; font-weight:800; color:<?php echo e($isPhotoChanged ? '#dc2626' : '#0284c7'); ?>; margin-bottom:.2rem;">
                                    <?php echo e(app()->getLocale() === 'ar' ? 'الصورة الشخصية الرسمية:' : 'Official Photo:'); ?>

                                </div>
                                <?php if($isPhotoChanged): ?>
                                    <span class="badge" style="background:#fee2e2; color:#dc2626; border:1px solid #fca5a5; font-weight:900; font-size:.72rem;">
                                        <i class="fas fa-triangle-exclamation"></i> <?php echo e(app()->getLocale() === 'ar' ? 'صورة جديدة بانتظار الاعتماد' : 'New Photo Submitted'); ?>

                                    </span>
                                <?php else: ?>
                                    <span style="font-size:.84rem; color:#475569; font-weight:700;"><?php echo e(app()->getLocale() === 'ar' ? 'صورة معتمدة' : 'Verified Photo'); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        
                        <?php
                            $isCvChanged = array_key_exists('cv_path', $changedFields);
                            $activeCv = $changedFields['cv_path']['new'] ?? $faculty?->cv_path;
                        ?>
                        <div style="background:<?php echo e($isCvChanged ? '#fff5f5' : '#f8fafc'); ?>; border:<?php echo e($isCvChanged ? '2px solid #ef4444' : '1px solid #e2e8f0'); ?>; border-radius:14px; padding:1rem; display:flex; align-items:center; gap:1rem;">
                            <div style="width:48px; height:48px; border-radius:12px; background:<?php echo e($activeCv ? '#fee2e2' : '#f1f5f9'); ?>; border:1.5px solid <?php echo e($activeCv ? '#fca5a5' : '#cbd5e1'); ?>; color:#dc2626; font-size:1.4rem; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div style="flex:1;">
                                <div style="font-size:.76rem; font-weight:800; color:<?php echo e($isCvChanged ? '#dc2626' : '#0284c7'); ?>; margin-bottom:.2rem;">
                                    <?php echo e(app()->getLocale() === 'ar' ? 'ملف السيرة الذاتية (CV):' : 'Curriculum Vitae (CV):'); ?>

                                </div>
                                <?php if($activeCv): ?>
                                    <div style="display:flex; align-items:center; gap:.5rem; flex-wrap:wrap;">
                                        <a href="<?php echo e(Storage::url($activeCv)); ?>" target="_blank" download class="btn btn-sm" style="background:#0284c7; color:#ffffff !important; padding:.35rem .85rem; border-radius:14px; font-weight:800; text-decoration:none; display:inline-flex; align-items:center; gap:.35rem; font-size:.78rem;">
                                            <i class="fas fa-download"></i>
                                            <span><?php echo e(app()->getLocale() === 'ar' ? 'تحميل ومعاينة الـ CV' : 'Download CV'); ?></span>
                                        </a>
                                        <?php if($isCvChanged): ?>
                                            <span class="badge" style="background:#fee2e2; color:#dc2626; border:1px solid #fca5a5; font-weight:900; font-size:.72rem;">
                                                <i class="fas fa-triangle-exclamation"></i> جديد
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span style="color:#64748b; font-size:.84rem;"><?php echo e(app()->getLocale() === 'ar' ? 'غير مرفوع' : 'Not uploaded'); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>

                    
                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1rem;">
                        
                        
                        <?php $isNameArCh = array_key_exists('first_name_ar', $changedFields) || array_key_exists('last_name_ar', $changedFields); ?>
                        <div style="background:<?php echo e($isNameArCh ? '#fff5f5' : '#f8fafc'); ?>; border:<?php echo e($isNameArCh ? '2px solid #ef4444' : '1px solid #e2e8f0'); ?>; border-radius:10px; padding:.75rem 1rem;">
                            <div style="font-size:.74rem; font-weight:800; color:<?php echo e($isNameArCh ? '#dc2626' : '#0284c7'); ?>; margin-bottom:.2rem;">
                                <?php echo e(app()->getLocale() === 'ar' ? 'الاسم الرسمي بالعربية:' : 'Name (Arabic):'); ?>

                                <?php if($isNameArCh): ?> <span style="color:#dc2626;">[تعديل جديد]</span> <?php endif; ?>
                            </div>
                            <div style="font-weight:900; font-size:.95rem; color:#0f172a;"><?php echo e($faculty?->full_name_ar); ?></div>
                        </div>

                        
                        <?php $isNameEnCh = array_key_exists('first_name_en', $changedFields) || array_key_exists('last_name_en', $changedFields); ?>
                        <div style="background:<?php echo e($isNameEnCh ? '#fff5f5' : '#f8fafc'); ?>; border:<?php echo e($isNameEnCh ? '2px solid #ef4444' : '1px solid #e2e8f0'); ?>; border-radius:10px; padding:.75rem 1rem;">
                            <div style="font-size:.74rem; font-weight:800; color:<?php echo e($isNameEnCh ? '#dc2626' : '#0284c7'); ?>; margin-bottom:.2rem;">
                                <?php echo e(app()->getLocale() === 'ar' ? 'الاسم الرسمي بالإنجليزية:' : 'Name (English):'); ?>

                                <?php if($isNameEnCh): ?> <span style="color:#dc2626;">[تعديل جديد]</span> <?php endif; ?>
                            </div>
                            <div style="font-weight:900; font-size:.95rem; color:#0f172a;"><?php echo e($faculty?->full_name_en); ?></div>
                        </div>

                        
                        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:.75rem 1rem;">
                            <div style="font-size:.74rem; font-weight:800; color:#0284c7; margin-bottom:.2rem;"><?php echo e(app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي:' : 'Department:'); ?></div>
                            <div style="font-weight:800; font-size:.92rem; color:#0f172a;"><?php echo e(app()->getLocale() === 'ar' ? $faculty?->department?->name_ar : $faculty?->department?->name_en); ?></div>
                        </div>

                        
                        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:.75rem 1rem;">
                            <div style="font-size:.74rem; font-weight:800; color:#0284c7; margin-bottom:.2rem;"><?php echo e(app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية:' : 'Academic Rank:'); ?></div>
                            <div style="font-weight:800; font-size:.92rem; color:#0f172a;"><?php echo e(app()->getLocale() === 'ar' ? $faculty?->academicRank?->name_ar : $faculty?->academicRank?->name_en); ?></div>
                        </div>

                        
                        <?php $isSpecCh = array_key_exists('sub_specialization_ar', $changedFields) || array_key_exists('sub_specialization_en', $changedFields); ?>
                        <div style="background:<?php echo e($isSpecCh ? '#fff5f5' : '#f8fafc'); ?>; border:<?php echo e($isSpecCh ? '2px solid #ef4444' : '1px solid #e2e8f0'); ?>; border-radius:10px; padding:.75rem 1rem;">
                            <div style="font-size:.74rem; font-weight:800; color:<?php echo e($isSpecCh ? '#dc2626' : '#0284c7'); ?>; margin-bottom:.2rem;">
                                <?php echo e(app()->getLocale() === 'ar' ? 'التخصص المسجل:' : 'Specialization:'); ?>

                                <?php if($isSpecCh): ?> <span style="color:#dc2626;">[تعديل جديد]</span> <?php endif; ?>
                            </div>
                            <div style="font-weight:800; font-size:.92rem; color:#0f172a;"><?php echo e($faculty?->specialization?->name ?? ($faculty?->sub_specialization ?: '—')); ?></div>
                        </div>

                        
                        <?php $isGenderCh = array_key_exists('gender', $changedFields); ?>
                        <div style="background:<?php echo e($isGenderCh ? '#fff5f5' : '#f8fafc'); ?>; border:<?php echo e($isGenderCh ? '2px solid #ef4444' : '1px solid #e2e8f0'); ?>; border-radius:10px; padding:.75rem 1rem;">
                            <div style="font-size:.74rem; font-weight:800; color:<?php echo e($isGenderCh ? '#dc2626' : '#0284c7'); ?>; margin-bottom:.2rem;">
                                <?php echo e(app()->getLocale() === 'ar' ? 'النوع / الجنس:' : 'Gender:'); ?>

                                <?php if($isGenderCh): ?> <span style="color:#dc2626;">[تعديل جديد]</span> <?php endif; ?>
                            </div>
                            <div style="font-weight:800; font-size:.92rem; color:#0f172a;">
                                <?php echo e($faculty?->gender === 'female' ? (app()->getLocale() === 'ar' ? 'أنثى' : 'Female') : ($faculty?->gender === 'male' ? (app()->getLocale() === 'ar' ? 'ذكر' : 'Male') : '—')); ?>

                            </div>
                        </div>

                    </div>

                </div>
            </div>

            
            <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:<?php echo e($isBioModified ? '2.5px solid #ef4444' : '1.5px solid #e2e8f0'); ?>; box-shadow:<?php echo e($isBioModified ? '0 6px 24px rgba(239,68,68,0.12)' : '0 4px 16px rgba(0,0,0,0.03)'); ?>; overflow:hidden;">
                
                <div class="card-header" style="background:<?php echo e($isBioModified ? 'linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%)' : '#f8fafc'); ?>; border-bottom:<?php echo e($isBioModified ? '2px solid #fca5a5' : '1px solid #e2e8f0'); ?>; padding:1.15rem 1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;">
                    <h2 style="font-size:1.05rem; font-weight:900; color:<?php echo e($isBioModified ? '#991b1b' : '#071527'); ?>; margin:0; display:flex; align-items:center; gap:.5rem;">
                        <i class="fas fa-align-left" style="color:<?php echo e($isBioModified ? '#dc2626' : '#0284c7'); ?>;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? '2. السيرة الذاتية والنبذة التعريفية' : '2. Biography & Overview'); ?></span>
                    </h2>

                    <?php if($isBioModified): ?>
                        <span class="badge" style="background:#fee2e2; color:#dc2626; border:1.5px solid #fca5a5; font-weight:900; font-size:.78rem; padding:.3rem .8rem; border-radius:20px; display:inline-flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-triangle-exclamation"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'نص السيرة الذاتية معدل ومطلوب اعتماده' : 'Biography Modified'); ?></span>
                        </span>
                    <?php else: ?>
                        <span class="badge" style="background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-weight:800; font-size:.78rem; padding:.25rem .75rem; border-radius:20px; display:inline-flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'معتمد ومطابق' : 'Verified'); ?></span>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="card-body" style="padding:1.4rem;">
                    <div style="margin-bottom:1.25rem;">
                        <strong style="display:block; font-size:.82rem; font-weight:800; color:<?php echo e(array_key_exists('biography_ar', $changedFields) ? '#dc2626' : '#0284c7'); ?>; margin-bottom:.35rem;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'النبذة بالعربية:' : 'Arabic Biography:'); ?>

                            <?php if(array_key_exists('biography_ar', $changedFields)): ?> <span style="font-size:.75rem; color:#dc2626;">[تعديل جديد]</span> <?php endif; ?>
                        </strong>
                        <div style="background:<?php echo e(array_key_exists('biography_ar', $changedFields) ? '#fff5f5' : '#f8fafc'); ?>; border:<?php echo e(array_key_exists('biography_ar', $changedFields) ? '2px solid #ef4444' : '1px solid #e2e8f0'); ?>; border-radius:12px; padding:1rem; font-size:.9rem; color:#1e293b; line-height:1.7; white-space:pre-wrap;"><?php echo e($faculty?->biography_ar ?: (app()->getLocale() === 'ar' ? 'لم تُكتب بعد' : 'Not provided')); ?></div>
                    </div>

                    <div>
                        <strong style="display:block; font-size:.82rem; font-weight:800; color:<?php echo e(array_key_exists('biography_en', $changedFields) ? '#dc2626' : '#0284c7'); ?>; margin-bottom:.35rem;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'النبذة بالإنجليزية:' : 'English Biography:'); ?>

                            <?php if(array_key_exists('biography_en', $changedFields)): ?> <span style="font-size:.75rem; color:#dc2626;">[تعديل جديد]</span> <?php endif; ?>
                        </strong>
                        <div style="background:<?php echo e(array_key_exists('biography_en', $changedFields) ? '#fff5f5' : '#f8fafc'); ?>; border:<?php echo e(array_key_exists('biography_en', $changedFields) ? '2px solid #ef4444' : '1px solid #e2e8f0'); ?>; border-radius:12px; padding:1rem; font-size:.9rem; color:#1e293b; line-height:1.7; white-space:pre-wrap;" dir="ltr"><?php echo e($faculty?->biography_en ?: 'Not provided'); ?></div>
                    </div>
                </div>
            </div>

            
            <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:<?php echo e($isPubsModified ? '2.5px solid #ef4444' : '1.5px solid #e2e8f0'); ?>; box-shadow:<?php echo e($isPubsModified ? '0 6px 24px rgba(239,68,68,0.12)' : '0 4px 16px rgba(0,0,0,0.03)'); ?>; overflow:hidden;">
                
                <div class="card-header" style="background:<?php echo e($isPubsModified ? 'linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%)' : '#f8fafc'); ?>; border-bottom:<?php echo e($isPubsModified ? '2px solid #fca5a5' : '1px solid #e2e8f0'); ?>; padding:1.15rem 1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;">
                    <h2 style="font-size:1.05rem; font-weight:900; color:<?php echo e($isPubsModified ? '#991b1b' : '#071527'); ?>; margin:0; display:flex; align-items:center; gap:.5rem;">
                        <i class="fas fa-book-open" style="color:<?php echo e($isPubsModified ? '#dc2626' : '#0284c7'); ?>;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? '3. الإنتاج العلمي والأبحاث المنشورة' : '3. Publications & Research'); ?> (<?php echo e($faculty?->publications->count() ?? 0); ?>)</span>
                    </h2>

                    <?php if($isPubsModified): ?>
                        <span class="badge" style="background:#fee2e2; color:#dc2626; border:1.5px solid #fca5a5; font-weight:900; font-size:.78rem; padding:.3rem .8rem; border-radius:20px; display:inline-flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-triangle-exclamation"></i>
                            <span><?php echo e($pendingPublications->count()); ?> <?php echo e(app()->getLocale() === 'ar' ? 'أبحاث جديدة بانتظار الاعتماد' : 'Pending Publications'); ?></span>
                        </span>
                    <?php else: ?>
                        <span class="badge" style="background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-weight:800; font-size:.78rem; padding:.25rem .75rem; border-radius:20px; display:inline-flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'جميع الأبحاث معتمدة' : 'All Verified'); ?></span>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="card-body" style="padding:1.4rem;">
                    
                    
                    <?php if($pendingPublications->count() > 0): ?>
                        <div style="margin-bottom:1.5rem;">
                            <div style="font-size:.86rem; font-weight:900; color:#dc2626; margin-bottom:.75rem; display:flex; align-items:center; gap:.45rem;">
                                <i class="fas fa-hourglass-half"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'أبحاث جديدة أضافها الأستاذ وبانتظار اعتمادك للنشر:' : 'New publications pending your approval:'); ?> (<?php echo e($pendingPublications->count()); ?>)</span>
                            </div>

                            <?php $__currentLoopData = $pendingPublications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div style="padding:1.15rem; border:2px solid #ef4444; border-radius:14px; margin-bottom:1rem; background:#fffafa; box-shadow:0 3px 12px rgba(239,68,68,0.08);">
                                <div style="display:flex; align-items:center; justify-content:space-between; gap:.5rem; margin-bottom:.45rem; flex-wrap:wrap;">
                                    <span class="badge" style="background:#fee2e2; color:#dc2626; border:1px solid #fca5a5; font-weight:900; font-size:.76rem; border-radius:8px; padding:.25rem .65rem;">
                                        <i class="fas fa-triangle-exclamation"></i> <?php echo e(app()->getLocale() === 'ar' ? 'بحث مضاف / معدل قيد التدقيق والاعتماد' : 'Pending Verification'); ?>

                                    </span>
                                    <span style="font-weight:900; color:#0284c7; font-size:.9rem;"><?php echo e($pub->publication_year); ?> · <?php echo e($pub->type_label); ?></span>
                                </div>
                                <div style="font-weight:900; font-size:1.05rem; color:#071527; line-height:1.45; margin-bottom:.35rem;">
                                    <?php echo e(app()->getLocale() === 'ar' && $pub->title_ar ? $pub->title_ar : ($pub->title_en ?: $pub->title_ar)); ?>

                                </div>
                                <div style="font-size:.86rem; color:#0284c7; font-weight:800; display:flex; align-items:center; gap:.4rem; margin-bottom:.35rem;">
                                    <i class="fas fa-user-graduate"></i>
                                    <span><?php echo e($faculty->display_name); ?></span>
                                    <span style="color:#94a3b8;">—</span>
                                    <span style="color:#475569; font-weight:700;"><?php echo e($faculty->academicRank?->name_ar); ?></span>
                                </div>
                                <?php if($pub->journal_or_conference_name): ?>
                                <div style="font-size:.84rem; color:#64748b; margin-bottom:.35rem;">
                                    <i class="fas fa-newspaper"></i> <?php echo e($pub->journal_or_conference_name); ?>

                                </div>
                                <?php endif; ?>
                                <div style="display:flex; align-items:center; gap:.5rem; margin-top:.4rem; flex-wrap:wrap;">
                                    <?php if($pub->doi): ?>
                                        <a href="https://doi.org/<?php echo e($pub->doi); ?>" target="_blank" style="font-size:.78rem; color:#0284c7; font-weight:700; text-decoration:none;">
                                            <i class="fas fa-external-link-alt"></i> DOI: <?php echo e($pub->doi); ?>

                                        </a>
                                    <?php endif; ?>
                                    <?php if($pub->publisher_url): ?>
                                        <a href="<?php echo e($pub->publisher_url); ?>" target="_blank" style="font-size:.78rem; color:#0284c7; font-weight:700; text-decoration:none;">
                                            <i class="fas fa-link"></i> <?php echo e(app()->getLocale() === 'ar' ? 'رابط البحث' : 'Paper Link'); ?>

                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($verifiedPublications->count() > 0): ?>
                        <div>
                            <?php if($pendingPublications->count() > 0): ?>
                            <div style="font-size:.84rem; font-weight:800; color:#475569; margin-bottom:.75rem; border-top:1px solid #e2e8f0; padding-top:1rem; display:flex; align-items:center; gap:.4rem;">
                                <i class="fas fa-check-circle" style="color:#059669;"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات المعتمدة مسبقاً:' : 'Previously Verified Publications:'); ?></span>
                            </div>
                            <?php endif; ?>

                            <?php $__currentLoopData = $verifiedPublications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div style="padding:1rem; border:1px solid #e2e8f0; border-radius:12px; margin-bottom:.85rem; background:#f8fafc;">
                                <div style="display:flex; align-items:center; justify-content:space-between; gap:.5rem; margin-bottom:.35rem;">
                                    <span class="badge" style="background:#ecfdf5; color:#059669; border:1px solid #a7f3d0; font-weight:800; font-size:.74rem;">
                                        <i class="fas fa-check"></i> <?php echo e(app()->getLocale() === 'ar' ? 'معتمد' : 'Verified'); ?>

                                    </span>
                                    <span style="font-weight:900; color:#0284c7; font-size:.9rem;"><?php echo e($pub->publication_year); ?> · <?php echo e($pub->type_label); ?></span>
                                </div>
                                <div style="font-weight:900; font-size:.98rem; color:#071527; line-height:1.4;">
                                    <?php echo e(app()->getLocale() === 'ar' && $pub->title_ar ? $pub->title_ar : ($pub->title_en ?: $pub->title_ar)); ?>

                                </div>
                                <?php if($pub->journal_or_conference_name): ?>
                                <div style="font-size:.84rem; color:#64748b; margin-top:.25rem; font-style:italic;">
                                    <?php echo e($pub->journal_or_conference_name); ?>

                                </div>
                                <?php endif; ?>
                                <?php if($pub->doi): ?>
                                <div style="margin-top:.4rem;">
                                    <a href="https://doi.org/<?php echo e($pub->doi); ?>" target="_blank" style="font-size:.78rem; color:#0284c7; font-weight:700; text-decoration:none;">
                                        <i class="fas fa-external-link-alt"></i> DOI: <?php echo e($pub->doi); ?>

                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    <?php if($faculty?->publications->count() === 0): ?>
                        <p style="color:#64748b; font-size:.88rem; text-align:center; padding:1rem 0; margin:0;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'لا توجد أبحاث منشورة مسجلة' : 'No publications recorded'); ?>

                        </p>
                    <?php endif; ?>

                </div>
            </div>

            
            <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:<?php echo e($isQualsModified ? '2.5px solid #ef4444' : '1.5px solid #e2e8f0'); ?>; box-shadow:<?php echo e($isQualsModified ? '0 6px 24px rgba(239,68,68,0.12)' : '0 4px 16px rgba(0,0,0,0.03)'); ?>; overflow:hidden;">
                
                <div class="card-header" style="background:<?php echo e($isQualsModified ? 'linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%)' : '#f8fafc'); ?>; border-bottom:<?php echo e($isQualsModified ? '2px solid #fca5a5' : '1px solid #e2e8f0'); ?>; padding:1.15rem 1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;">
                    <h2 style="font-size:1.05rem; font-weight:900; color:<?php echo e($isQualsModified ? '#991b1b' : '#071527'); ?>; margin:0; display:flex; align-items:center; gap:.5rem;">
                        <i class="fas fa-graduation-cap" style="color:<?php echo e($isQualsModified ? '#dc2626' : '#0284c7'); ?>;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? '4. المؤهلات العلمية والشهادات' : '4. Academic Qualifications'); ?> (<?php echo e($faculty?->qualifications->count() ?? 0); ?>)</span>
                    </h2>

                    <?php if($isQualsModified): ?>
                        <span class="badge" style="background:#fee2e2; color:#dc2626; border:1.5px solid #fca5a5; font-weight:900; font-size:.78rem; padding:.3rem .8rem; border-radius:20px; display:inline-flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-triangle-exclamation"></i>
                            <span><?php echo e($pendingQualifications->count()); ?> <?php echo e(app()->getLocale() === 'ar' ? 'مؤهل جديد بانتظار الاعتماد' : 'Pending Qualifications'); ?></span>
                        </span>
                    <?php else: ?>
                        <span class="badge" style="background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-weight:800; font-size:.78rem; padding:.25rem .75rem; border-radius:20px; display:inline-flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'جميع المؤهلات معتمدة' : 'All Verified'); ?></span>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="card-body" style="padding:1.4rem;">
                    
                    
                    <?php if($pendingQualifications->count() > 0): ?>
                        <div style="margin-bottom:1.5rem;">
                            <div style="font-size:.86rem; font-weight:900; color:#dc2626; margin-bottom:.75rem; display:flex; align-items:center; gap:.45rem;">
                                <i class="fas fa-hourglass-half"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'مؤهلات وشهادات جديدة أضافها الأستاذ وبانتظار اعتمادك:' : 'New qualifications pending your approval:'); ?> (<?php echo e($pendingQualifications->count()); ?>)</span>
                            </div>

                            <?php $__currentLoopData = $pendingQualifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $qual): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div style="padding:1.15rem; border:2px solid #ef4444; border-radius:14px; margin-bottom:1rem; background:#fffafa; box-shadow:0 3px 12px rgba(239,68,68,0.08); display:flex; align-items:flex-start; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                                <div>
                                    <div style="font-weight:900; font-size:1.05rem; color:#071527;"><?php echo e($qual->degree_title); ?></div>
                                    <div style="font-size:.88rem; color:#0284c7; font-weight:700; margin-top:.2rem;">
                                        <?php echo e(app()->getLocale() === 'ar' ? $qual->specialization_ar : ($qual->specialization_en ?: $qual->specialization_ar)); ?>

                                    </div>
                                    <div style="font-size:.84rem; color:#64748b; margin-top:.3rem;">
                                        <i class="fas fa-university"></i> <?php echo e(app()->getLocale() === 'ar' ? $qual->university_ar : $qual->university_en); ?> · <?php echo e($qual->graduation_year); ?>

                                    </div>
                                </div>
                                <span class="badge" style="background:#fee2e2; color:#dc2626; border:1px solid #fca5a5; font-weight:900; font-size:.76rem; border-radius:8px; padding:.3rem .75rem;">
                                    <i class="fas fa-triangle-exclamation"></i> <?php echo e(app()->getLocale() === 'ar' ? 'مؤهل جديد غير معتمد بعد' : 'Unverified Qualification'); ?>

                                </span>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    
                    <?php if($verifiedQualifications->count() > 0): ?>
                        <div>
                            <?php if($pendingQualifications->count() > 0): ?>
                            <div style="font-size:.84rem; font-weight:800; color:#475569; margin-bottom:.75rem; border-top:1px solid #e2e8f0; padding-top:1rem; display:flex; align-items:center; gap:.4rem;">
                                <i class="fas fa-check-circle" style="color:#059669;"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'المؤهلات والشهادات المعتمدة مسبقاً:' : 'Previously Verified Qualifications:'); ?></span>
                            </div>
                            <?php endif; ?>

                            <?php $__currentLoopData = $verifiedQualifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $qual): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div style="padding:1rem; border:1px solid #e2e8f0; border-radius:12px; margin-bottom:.85rem; background:#f8fafc; display:flex; align-items:flex-start; justify-content:space-between; gap:1rem;">
                                <div>
                                    <div style="font-weight:900; font-size:1rem; color:#071527;"><?php echo e($qual->degree_title); ?></div>
                                    <div style="font-size:.88rem; color:#0284c7; font-weight:700; margin-top:.2rem;">
                                        <?php echo e(app()->getLocale() === 'ar' ? $qual->specialization_ar : ($qual->specialization_en ?: $qual->specialization_ar)); ?>

                                    </div>
                                    <div style="font-size:.82rem; color:#64748b; margin-top:.3rem;">
                                        <i class="fas fa-university"></i> <?php echo e(app()->getLocale() === 'ar' ? $qual->university_ar : $qual->university_en); ?> · <?php echo e($qual->graduation_year); ?>

                                    </div>
                                </div>
                                <span class="badge" style="background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-weight:800; font-size:.76rem;">
                                    <i class="fas fa-check-circle"></i> <?php echo e(app()->getLocale() === 'ar' ? 'معتمد' : 'Verified'); ?>

                                </span>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    <?php if($faculty?->qualifications->count() === 0): ?>
                        <p style="color:#64748b; font-size:.88rem; text-align:center; padding:1rem 0; margin:0;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'لا توجد مؤهلات مسجلة بعد' : 'No qualifications recorded'); ?>

                        </p>
                    <?php endif; ?>

                </div>
            </div>

            
            <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:<?php echo e($isIdentifiersModified ? '2.5px solid #ef4444' : '1.5px solid #e2e8f0'); ?>; box-shadow:<?php echo e($isIdentifiersModified ? '0 6px 24px rgba(239,68,68,0.12)' : '0 4px 16px rgba(0,0,0,0.03)'); ?>; overflow:hidden;">
                
                <div class="card-header" style="background:<?php echo e($isIdentifiersModified ? 'linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%)' : '#f8fafc'); ?>; border-bottom:<?php echo e($isIdentifiersModified ? '2px solid #fca5a5' : '1px solid #e2e8f0'); ?>; padding:1.15rem 1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;">
                    <h2 style="font-size:1.05rem; font-weight:900; color:<?php echo e($isIdentifiersModified ? '#991b1b' : '#071527'); ?>; margin:0; display:flex; align-items:center; gap:.5rem;">
                        <i class="fas fa-id-badge" style="color:<?php echo e($isIdentifiersModified ? '#dc2626' : '#0284c7'); ?>;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? '5. المعرّفات والروابط الأكاديمية الدولية' : '5. Academic Identifiers & Profiles'); ?> (<?php echo e($academicIdentifiers->count()); ?>)</span>
                    </h2>

                    <?php if($isIdentifiersModified): ?>
                        <span class="badge" style="background:#fee2e2; color:#dc2626; border:1.5px solid #fca5a5; font-weight:900; font-size:.78rem; padding:.3rem .8rem; border-radius:20px; display:inline-flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-triangle-exclamation"></i>
                            <span><?php echo e($pendingIdentifiers->count()); ?> <?php echo e(app()->getLocale() === 'ar' ? 'معرّفات جديدة بانتظار الاعتماد' : 'Pending Identifiers'); ?></span>
                        </span>
                    <?php else: ?>
                        <span class="badge" style="background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-weight:800; font-size:.78rem; padding:.25rem .75rem; border-radius:20px; display:inline-flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-check-circle"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'جميع المعرّفات معتمدة ومطابقة' : 'All Verified'); ?></span>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="card-body" style="padding:1.4rem;">
                    <?php if($academicIdentifiers->isNotEmpty()): ?>
                        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:1rem;">
                            <?php $__currentLoopData = $academicIdentifiers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $isUnverified = !$id->is_verified;
                            ?>
                            <div style="background:<?php echo e($isUnverified ? '#fffafa' : '#f8fafc'); ?>; border:<?php echo e($isUnverified ? '2px solid #ef4444' : '1px solid #e2e8f0'); ?>; border-radius:14px; padding:1.1rem; display:flex; align-items:center; justify-content:space-between; gap:1rem; box-shadow:<?php echo e($isUnverified ? '0 2px 10px rgba(239,68,68,0.08)' : 'none'); ?>;">
                                <div style="display:flex; align-items:center; gap:.85rem; min-width:0;">
                                    <div style="width:44px; height:44px; border-radius:10px; background:#ffffff; border:1px solid <?php echo e($isUnverified ? '#fca5a5' : '#cbd5e1'); ?>; display:flex; align-items:center; justify-content:center; font-size:1.35rem; flex-shrink:0;">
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
                                    <div style="min-width:0;">
                                        <div style="font-weight:900; font-size:.95rem; color:#071527; margin-bottom:.2rem;">
                                            <?php echo e($id->type_label); ?>

                                        </div>
                                        <div style="font-size:.82rem; color:#475569; font-family:'Fira Code', monospace; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:180px;">
                                            <?php echo e($id->identifier_value); ?>

                                        </div>
                                    </div>
                                </div>

                                <div style="text-align:<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>; flex-shrink:0;">
                                    <?php if($isUnverified): ?>
                                        <span class="badge" style="background:#fee2e2; color:#dc2626; border:1px solid #fca5a5; font-weight:900; font-size:.72rem; border-radius:6px; padding:.2rem .6rem;">
                                            <i class="fas fa-triangle-exclamation"></i> جديد قيد الاعتماد
                                        </span>
                                    <?php else: ?>
                                        <span class="badge" style="background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-weight:800; font-size:.72rem; border-radius:6px; padding:.2rem .6rem;">
                                            <i class="fas fa-check"></i> معتمد
                                        </span>
                                    <?php endif; ?>

                                    <?php if($id->url): ?>
                                        <div style="margin-top:.4rem;">
                                            <a href="<?php echo e($id->url); ?>" target="_blank" rel="noopener noreferrer" style="font-size:.75rem; color:#0284c7; font-weight:800; text-decoration:none; display:inline-flex; align-items:center; gap:.25rem;">
                                                <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة الرابط' : 'Open Link'); ?></span>
                                                <i class="fas fa-external-link-alt" style="font-size:.65rem;"></i>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <p style="color:#64748b; font-size:.88rem; text-align:center; padding:1rem 0; margin:0;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'لم يقم الأستاذ بإضافة أي معرفات أو روابط أكاديمية حتى الآن.' : 'No academic identifiers or profile links added yet.'); ?>

                        </p>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:<?php echo e($isInterestsModified ? '2.5px solid #ef4444' : '1.5px solid #e2e8f0'); ?>; box-shadow:<?php echo e($isInterestsModified ? '0 8px 24px rgba(239,68,68,0.12)' : '0 4px 16px rgba(0,0,0,0.03)'); ?>; overflow:hidden;">
                
                <div class="card-header" style="background:<?php echo e($isInterestsModified ? 'linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%)' : '#f8fafc'); ?>; border-bottom:<?php echo e($isInterestsModified ? '2px solid #fca5a5' : '1px solid #e2e8f0'); ?>; padding:1.15rem 1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;">
                    <h2 style="font-size:1.05rem; font-weight:900; color:<?php echo e($isInterestsModified ? '#991b1b' : '#071527'); ?>; margin:0; display:flex; align-items:center; gap:.5rem;">
                        <i class="fas fa-microscope" style="color:<?php echo e($isInterestsModified ? '#dc2626' : '#0284c7'); ?>;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? '6. الاهتمامات والمجالات البحثية' : '6. Research Interests'); ?> (<?php echo e($researchInterests->count()); ?>)</span>
                    </h2>

                    <?php if($isInterestsModified): ?>
                    <span class="badge" style="background:#fee2e2; color:#dc2626; border:1px solid #fca5a5; font-weight:900; font-size:.78rem; padding:.3rem .8rem; border-radius:20px; display:inline-flex; align-items:center; gap:.4rem;">
                        <i class="fas fa-triangle-exclamation"></i>
                        <span><?php echo e($pendingInterests->count()); ?> <?php echo e(app()->getLocale() === 'ar' ? 'اهتمامات جديدة بانتظار الاعتماد' : 'Pending Interests'); ?></span>
                    </span>
                    <?php else: ?>
                    <span class="badge" style="background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; font-weight:800; font-size:.78rem; padding:.25rem .75rem; border-radius:20px; display:inline-flex; align-items:center; gap:.4rem;">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'مجالات بحثية موثقة' : 'Documented Interests'); ?></span>
                    </span>
                    <?php endif; ?>
                </div>

                <div class="card-body" style="padding:1.4rem;">
                    <?php if($researchInterests->isNotEmpty()): ?>
                        <div style="display:flex; flex-wrap:wrap; gap:.65rem;">
                            <?php $__currentLoopData = $researchInterests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $isThisPending = !($interest->pivot->is_verified ?? true);
                            ?>
                            <div style="background:<?php echo e($isThisPending ? '#fffafa' : '#f0f9ff'); ?>; border:<?php echo e($isThisPending ? '2px solid #ef4444' : '1.5px solid #bae6fd'); ?>; color:<?php echo e($isThisPending ? '#991b1b' : '#0369a1'); ?>; padding:.55rem 1.1rem; border-radius:12px; font-weight:800; font-size:.88rem; display:inline-flex; align-items:center; gap:.45rem; box-shadow:<?php echo e($isThisPending ? '0 2px 8px rgba(239,68,68,0.1)' : '0 2px 6px rgba(2,132,199,0.08)'); ?>;">
                                <i class="fas fa-tag" style="color:<?php echo e($isThisPending ? '#ef4444' : '#0284c7'); ?>; font-size:.78rem;"></i>
                                <span><?php echo e($interest->name); ?></span>
                                <?php if($isThisPending): ?>
                                <span style="font-size:.68rem; background:#fee2e2; color:#b91c1c; padding:.15rem .45rem; border-radius:6px; font-weight:800;">
                                    <?php echo e(app()->getLocale() === 'ar' ? 'جديد قيد الاعتماد' : 'Pending'); ?>

                                </span>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <p style="color:#64748b; font-size:.88rem; text-align:center; padding:1rem 0; margin:0;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'لم تُحدد أي اهتمامات بحثية مسجلة بعد.' : 'No research interests recorded yet.'); ?>

                        </p>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        
        <div class="card" style="border-radius:20px; border:1px solid #e2e8f0; margin-top:1.5rem;">
            <div class="card-header" style="padding:1.15rem 1.5rem;">
                <h2 style="font-size:1.05rem; font-weight:800; color:#071527; margin:0; display:flex; align-items:center; gap:.5rem;">
                    <i class="fas fa-comments" style="color:#0284c7;"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'سجل التعليقات والملاحظات الإدارية' : 'Comments & Review History'); ?></span>
                </h2>
            </div>
            <div class="card-body" style="padding:1.4rem;">
                <?php $__empty_1 = true; $__currentLoopData = $request->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div style="display:flex; gap:.85rem; margin-bottom:1.15rem; padding-bottom:1.15rem; border-bottom:1px solid #f1f5f9;">
                    <div style="width:38px; height:38px; border-radius:50%; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-weight:900; font-size:.9rem; flex-shrink:0;">
                        <?php echo e(Str::upper(Str::substr($comment->commenter?->name ?? 'A', 0, 1))); ?>

                    </div>
                    <div style="flex:1;">
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.3rem;">
                            <span style="font-weight:800; font-size:.88rem; color:#071527;"><?php echo e($comment->commenter?->name); ?></span>
                            <span style="font-size:.76rem; color:#64748b;"><?php echo e($comment->created_at?->diffForHumans()); ?></span>
                        </div>
                        <p style="font-size:.88rem; color:#334155; margin:0; line-height:1.5;"><?php echo e($comment->comment_text); ?></p>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p style="color:#94a3b8; font-size:.88rem; text-align:center; padding:1rem 0; margin:0;">
                    <i class="far fa-comment-dots" style="font-size:1.5rem; display:block; margin-bottom:.4rem; opacity:.6;"></i>
                    <?php echo e(app()->getLocale() === 'ar' ? 'لا توجد تعليقات إدارية سابقة على هذا الطلب' : 'No comments recorded on this request'); ?>

                </p>
                <?php endif; ?>
            </div>
        </div>

    </div>

    
    <div class="review-sidebar-col">
        
        
        <?php if(in_array($request->status, ['submitted', 'under_review'])): ?>
        <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:2px solid #0284c7; box-shadow:0 8px 24px rgba(2,132,199,0.12); overflow:hidden;">
            
            <div class="card-header" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; padding:1.25rem 1.5rem;">
                <h2 style="font-size:1.1rem; font-weight:900; color:#ffffff; margin:0; display:flex; align-items:center; gap:.5rem;">
                    <i class="fas fa-gavel"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'اتخاذ القرار والاعتماد' : 'Review Decision'); ?></span>
                </h2>
                <div style="font-size:.78rem; opacity:.9; margin-top:.25rem;">
                    <?php echo e(app()->getLocale() === 'ar' ? 'اعتماد التحديثات ونشرها فوراً على البوابة العامة أو رفضها' : 'Publish updates to public portal or reject with feedback'); ?>

                </div>
            </div>

            <div class="card-body" style="padding:1.5rem;">
                
                
                <form id="approveForm" action="<?php echo e(route('admin.reviews.approve', ['locale' => app()->getLocale(), 'request' => $request->id])); ?>" method="POST" style="margin-bottom:1.5rem;">
                    <?php echo csrf_field(); ?>
                    <div class="form-group" style="margin-bottom:1rem;">
                        <label class="form-label" style="font-weight:800; color:#1e293b; font-size:.85rem; margin-bottom:.35rem;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'ملاحظات الموافقة (اختياري للعضو):' : 'Approval notes (optional):'); ?>

                        </label>
                        <textarea id="approveNotesInput" name="notes" rows="2" class="form-control" style="border-radius:10px; font-family:inherit; font-size:.86rem; padding:.65rem;" placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'مثال: تم تدقيق وتحديث الملف واعتماده للنشر.' : 'e.g. Verified and approved.'); ?>"></textarea>
                    </div>

                    <button type="button" onclick="openApproveModal()" class="btn" style="width:100%; background:linear-gradient(135deg, #059669 0%, #047857 100%); color:#ffffff; font-weight:900; font-size:.95rem; padding:.8rem; border-radius:12px; border:none; box-shadow:0 4px 14px rgba(5,150,105,0.35); cursor:pointer; display:flex; align-items:center; justify-content:center; gap:.5rem; transition:all .2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        <i class="fas fa-check-circle" style="font-size:1.1rem;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'موافقة واعتماد ونشر الملف' : 'Approve & Publish Profile'); ?></span>
                    </button>
                </form>

                <div style="display:flex; align-items:center; gap:1rem; margin:1.25rem 0; color:#94a3b8; font-size:.8rem; font-weight:700;">
                    <div style="flex:1; height:1px; background:#e2e8f0;"></div>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'أو في حال وجود ملاحظات' : 'OR IF REJECTED'); ?></span>
                    <div style="flex:1; height:1px; background:#e2e8f0;"></div>
                </div>

                
                <form id="rejectForm" action="<?php echo e(route('admin.reviews.reject', ['locale' => app()->getLocale(), 'request' => $request->id])); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="form-group" style="margin-bottom:1rem;">
                        <label class="form-label" style="font-weight:800; color:#dc2626; font-size:.85rem; margin-bottom:.35rem;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'سبب الرفض والتوجيهات (مطلوب) *' : 'Rejection Reason (Required) *'); ?>

                        </label>
                        <textarea id="rejectNotesInput" name="notes" rows="3" required minlength="10" class="form-control" style="border-radius:10px; font-family:inherit; font-size:.86rem; padding:.65rem; border-color:#fecaca;" placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'اشرح بالتفصيل سبب الرفض والبيانات المطلوب تعديلها من قبل الأستاذ...' : 'Explain the adjustments required by the faculty member...'); ?>"></textarea>
                        <div id="rejectErrorMsg" style="display:none; color:#dc2626; font-size:.8rem; margin-top:.35rem; font-weight:800;">
                            <i class="fas fa-exclamation-circle"></i> <?php echo e(app()->getLocale() === 'ar' ? 'يرجى كتابة سبب الرفض والتوجيهات (10 أحرف على الأقل) قبل التأكيد.' : 'Please provide a valid rejection reason (min 10 chars).'); ?>

                        </div>
                    </div>

                    <button type="button" onclick="openRejectModal()" class="btn" style="width:100%; background:#dc2626; color:#ffffff; font-weight:800; font-size:.9rem; padding:.75rem; border-radius:12px; border:none; box-shadow:0 4px 12px rgba(220,38,38,0.25); cursor:pointer; display:flex; align-items:center; justify-content:center; gap:.5rem; transition:all .2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                        <i class="fas fa-times-circle"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'رفض الطلب مع إرسال الأسباب' : 'Reject Request'); ?></span>
                    </button>
                </form>

            </div>
        </div>
        <?php else: ?>
        
        <div class="card" style="margin-bottom:1.5rem; border-radius:20px; border:1.5px solid #e2e8f0;">
            <div class="card-body" style="padding:1.5rem; text-align:center;">
                <div style="font-size:2.2rem; margin-bottom:.5rem;">
                    <?php if($request->status === 'approved'): ?>
                        <i class="fas fa-circle-check" style="color:#059669;"></i>
                    <?php else: ?>
                        <i class="fas fa-circle-xmark" style="color:#dc2626;"></i>
                    <?php endif; ?>
                </div>

                <h3 style="font-size:1.15rem; font-weight:900; color:#071527; margin-bottom:.35rem;">
                    <?php echo e($request->status === 'approved' ? (app()->getLocale() === 'ar' ? 'تمت الموافقة ونشر الملف' : 'Approved & Published') : (app()->getLocale() === 'ar' ? 'تم رفض هذا الطلب' : 'Request Rejected')); ?>

                </h3>

                <?php if($request->review_decision_notes): ?>
                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:1rem; margin-top:1rem; text-align:<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>; font-size:.85rem; color:#334155; line-height:1.5;">
                    <strong style="font-weight:800; display:block; color:#071527; margin-bottom:.2rem;"><?php echo e(app()->getLocale() === 'ar' ? 'الملاحظات الإدارية المسجلة:' : 'Decision Notes:'); ?></strong>
                    <?php echo e($request->review_decision_notes); ?>

                </div>
                <?php endif; ?>

                <div style="font-size:.78rem; color:#64748b; margin-top:.85rem;">
                    <?php echo e(app()->getLocale() === 'ar' ? 'تم اتخاذ القرار بواسطة:' : 'Reviewed by:'); ?> <strong style="color:#0f172a;"><?php echo e($request->reviewedBy?->name ?? 'Admin'); ?></strong><br>
                    <span><?php echo e($request->reviewed_at?->format('d M Y · H:i')); ?></span>
                </div>
            </div>
        </div>
        <?php endif; ?>

        
        <div class="card" style="border-radius:20px; background:#f0f9ff; border:1.5px solid #bae6fd;">
            <div class="card-body" style="padding:1.25rem;">
                <div style="font-weight:900; font-size:.88rem; color:#0369a1; margin-bottom:.4rem; display:flex; align-items:center; gap:.4rem;">
                    <i class="fas fa-shield-halved"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'سياسة تدقيق واعتماد الملفات' : 'Approval Guidelines'); ?></span>
                </div>
                <p style="font-size:.8rem; color:#0369a1; line-height:1.6; margin:0;">
                    <?php echo e(app()->getLocale() === 'ar'
                        ? 'عند الضغط على «موافقة ونشر الملف»، سيتم دمج كافة التعديلات المقترحة فوراً واعتماد الأبحاث والمؤهلات والمعرفات المعلقة وتحديث الملف العام للأستاذ ونشره لزوار موقع كلية الفجر للعلوم والتكنولوجيا.'
                        : 'Approving this request merges all verified changes into the live faculty record, verifies pending publications, qualifications, and identifiers, and updates their public profile on the college portal.'); ?>

                </p>
            </div>
        </div>

    </div>

</div>


<div id="approveModal" class="review-modal-backdrop" onclick="if(event.target === this) closeApproveModal()" style="display:none; position:fixed; inset:0; z-index:99999; background:rgba(7, 21, 39, 0.72); backdrop-filter:blur(10px); align-items:center; justify-content:center; padding:1.25rem;">
    <div class="review-modal-card" style="background:#ffffff; border-radius:24px; max-width:540px; width:100%; box-shadow:0 25px 60px rgba(0,0,0,0.35); border:1.5px solid #a7f3d0; overflow:hidden; position:relative;">
        
        
        <button type="button" onclick="closeApproveModal()" style="position:absolute; top:18px; <?php echo e(app()->getLocale() === 'ar' ? 'left:18px' : 'right:18px'); ?>; width:36px; height:36px; border-radius:50%; background:#f1f5f9; border:none; color:#64748b; font-size:1.25rem; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#e2e8f0'; this.style.color='#0f172a'" onmouseout="this.style.background='#f1f5f9'; this.style.color='#64748b'">&times;</button>

        
        <div style="height:6px; background:linear-gradient(90deg, #059669 0%, #10b981 50%, #34d399 100%);"></div>

        <div style="padding:2.2rem 2rem 1.75rem; text-align:center;">
            
            <div style="width:76px; height:76px; border-radius:50%; background:#ecfdf5; border:3px solid #a7f3d0; color:#059669; font-size:2.2rem; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; box-shadow:0 8px 24px rgba(5,150,105,0.2);">
                <i class="fas fa-check"></i>
            </div>

            <h3 style="font-size:1.35rem; font-weight:900; color:#071527; margin:0 0 .45rem 0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'تأكيد اعتماد ونشر الملف الأكاديمي' : 'Confirm Profile Approval & Publication'); ?>

            </h3>
            <p style="color:#64748b; font-size:.9rem; line-height:1.6; margin:0 0 1.25rem 0;">
                <?php echo e(app()->getLocale() === 'ar' 
                    ? 'أنت على وشك اعتماد كافة التحديثات المقترحة والأبحاث والمؤهلات والمعرفات المرفقة، وتطبيقها فوراً على السجل الحي لعضو هيئة التدريس ونشرها على البوابة العامة للزوار.' 
                    : 'You are about to approve all proposed updates, publications, qualifications, and identifiers and publish the updated profile to the public college portal.'); ?>

            </p>

            
            <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:14px; padding:1rem 1.25rem; display:flex; align-items:center; justify-content:center; gap:1rem; margin-bottom:1.25rem;">
                <div style="width:44px; height:44px; border-radius:50%; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; font-weight:900; font-size:1.1rem; display:flex; align-items:center; justify-content:center; overflow:hidden; flex-shrink:0;">
                    <?php if($activePhoto): ?>
                        <img src="<?php echo e(Storage::url($activePhoto)); ?>" style="width:100%; height:100%; object-fit:cover;">
                    <?php else: ?>
                        <?php echo e(Str::upper(Str::substr($faculty?->first_name_ar ?? 'ف', 0, 1))); ?>

                    <?php endif; ?>
                </div>
                <div style="text-align:<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>;">
                    <div style="font-weight:900; font-size:.95rem; color:#0f172a;"><?php echo e($faculty?->display_name); ?></div>
                    <div style="font-size:.78rem; color:#0284c7; font-weight:700;"><?php echo e($faculty?->academicRank?->name_ar); ?> · <?php echo e($faculty?->department?->name_ar); ?></div>
                </div>
            </div>

            
            <div id="approveNotePreviewBox" style="display:none; text-align:<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:12px; padding:.75rem 1rem; margin-bottom:1.25rem;">
                <div style="font-size:.75rem; font-weight:800; color:#15803d; margin-bottom:.2rem;">
                    <?php echo e(app()->getLocale() === 'ar' ? 'ملاحظة الموافقة المرفقة للعضو:' : 'Attached note for faculty:'); ?>

                </div>
                <div id="approveNotePreviewText" style="font-size:.85rem; color:#166534; font-weight:700;"></div>
            </div>

            
            <div style="display:flex; align-items:center; gap:1rem; justify-content:center; margin-top:1.5rem;">
                <button type="button" onclick="closeApproveModal()" class="btn btn-outline" style="border-radius:12px; padding:.75rem 1.6rem; font-weight:800; border-color:#cbd5e1; color:#475569;">
                    <?php echo e(app()->getLocale() === 'ar' ? 'تراجع / إلغاء' : 'Cancel'); ?>

                </button>
                <button id="confirmApproveBtn" type="button" onclick="confirmApproveSubmit()" class="btn" style="background:linear-gradient(135deg, #059669 0%, #047857 100%); color:#ffffff; font-weight:900; font-size:.95rem; padding:.8rem 2rem; border-radius:12px; border:none; box-shadow:0 6px 18px rgba(5,150,105,0.35); cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; transition:all .2s;">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'تأكيد الموافقة والنشر الفوري' : 'Confirm & Publish Now'); ?></span>
                </button>
            </div>
        </div>
    </div>
</div>


<div id="rejectModal" class="review-modal-backdrop" onclick="if(event.target === this) closeRejectModal()" style="display:none; position:fixed; inset:0; z-index:99999; background:rgba(7, 21, 39, 0.72); backdrop-filter:blur(10px); align-items:center; justify-content:center; padding:1.25rem;">
    <div class="review-modal-card" style="background:#ffffff; border-radius:24px; max-width:540px; width:100%; box-shadow:0 25px 60px rgba(0,0,0,0.35); border:1.5px solid #fecaca; overflow:hidden; position:relative;">
        
        
        <button type="button" onclick="closeRejectModal()" style="position:absolute; top:18px; <?php echo e(app()->getLocale() === 'ar' ? 'left:18px' : 'right:18px'); ?>; width:36px; height:36px; border-radius:50%; background:#f1f5f9; border:none; color:#64748b; font-size:1.25rem; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#e2e8f0'; this.style.color='#0f172a'" onmouseout="this.style.background='#f1f5f9'; this.style.color='#64748b'">&times;</button>

        
        <div style="height:6px; background:linear-gradient(90deg, #dc2626 0%, #ef4444 50%, #f87171 100%);"></div>

        <div style="padding:2.2rem 2rem 1.75rem; text-align:center;">
            
            <div style="width:76px; height:76px; border-radius:50%; background:#fef2f2; border:3px solid #fecaca; color:#dc2626; font-size:2.2rem; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; box-shadow:0 8px 24px rgba(220,38,38,0.2);">
                <i class="fas fa-triangle-exclamation"></i>
            </div>

            <h3 style="font-size:1.35rem; font-weight:900; color:#071527; margin:0 0 .45rem 0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'تأكيد رفض طلب التحديث' : 'Confirm Request Rejection'); ?>

            </h3>
            <p style="color:#64748b; font-size:.9rem; line-height:1.6; margin:0 0 1.25rem 0;">
                <?php echo e(app()->getLocale() === 'ar' 
                    ? 'سيتم إشعار عضو هيئة التدريس برفض التحديثات، وستظهر له ملاحظات وأسباب الرفض التالية في بوابته لمعالجتها وإعادة التقديم.' 
                    : 'The faculty member will be notified of the rejection and will see your instructions in their portal to correct their record.'); ?>

            </p>

            
            <div style="text-align:<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>; background:#fff1f2; border:1.5px solid #fecdd3; border-radius:14px; padding:1rem 1.25rem; margin-bottom:1.25rem;">
                <div style="font-size:.76rem; font-weight:800; color:#e11d48; margin-bottom:.35rem; display:flex; align-items:center; gap:.4rem;">
                    <i class="fas fa-message"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'سبب الرفض والتوجيهات المرسلة للعضو:' : 'Rejection Reason & Instructions:'); ?></span>
                </div>
                <div id="rejectNotePreviewText" style="font-size:.88rem; color:#9f1239; font-weight:700; line-height:1.6; max-height:140px; overflow-y:auto; white-space:pre-wrap;"></div>
            </div>

            
            <div style="display:flex; align-items:center; gap:1rem; justify-content:center; margin-top:1.5rem;">
                <button type="button" onclick="closeRejectModal()" class="btn btn-outline" style="border-radius:12px; padding:.75rem 1.6rem; font-weight:800; border-color:#cbd5e1; color:#475569;">
                    <?php echo e(app()->getLocale() === 'ar' ? 'تراجع / تعديل الملاحظات' : 'Cancel & Edit'); ?>

                </button>
                <button id="confirmRejectBtn" type="button" onclick="confirmRejectSubmit()" class="btn" style="background:linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color:#ffffff; font-weight:900; font-size:.95rem; padding:.8rem 2rem; border-radius:12px; border:none; box-shadow:0 6px 18px rgba(220,38,38,0.35); cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; transition:all .2s;">
                    <i class="fas fa-paper-plane"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'تأكيد الرفض وإرسال التوجيهات' : 'Confirm Rejection & Send'); ?></span>
                </button>
            </div>
        </div>
    </div>
</div>


<script>
    function switchReviewTab(tab) {
        const diffTab = document.getElementById('tabContentDiff');
        const fullTab = document.getElementById('tabContentFull');
        const btnDiff = document.getElementById('tabBtnDiff');
        const btnFull = document.getElementById('tabBtnFull');

        if (tab === 'diff') {
            diffTab.style.display = 'block';
            fullTab.style.display = 'none';

            btnDiff.style.background = '#0284c7';
            btnDiff.style.color = '#ffffff';
            btnDiff.style.border = 'none';
            btnDiff.style.boxShadow = '0 4px 12px rgba(2,132,199,0.25)';

            btnFull.style.background = '#ffffff';
            btnFull.style.color = '#475569';
            btnFull.style.border = '1.5px solid #cbd5e1';
            btnFull.style.boxShadow = 'none';
        } else {
            diffTab.style.display = 'none';
            fullTab.style.display = 'block';

            btnFull.style.background = '#0284c7';
            btnFull.style.color = '#ffffff';
            btnFull.style.border = 'none';
            btnFull.style.boxShadow = '0 4px 12px rgba(2,132,199,0.25)';

            btnDiff.style.background = '#ffffff';
            btnDiff.style.color = '#475569';
            btnDiff.style.border = '1.5px solid #cbd5e1';
            btnDiff.style.boxShadow = 'none';
        }
    }

    // ── Approve Confirmation Modal Controls ──
    function openApproveModal() {
        const modal = document.getElementById('approveModal');
        const notes = document.getElementById('approveNotesInput')?.value?.trim();
        const previewBox = document.getElementById('approveNotePreviewBox');
        const previewText = document.getElementById('approveNotePreviewText');

        if (notes && notes.length > 0) {
            previewText.textContent = notes;
            previewBox.style.display = 'block';
        } else {
            previewBox.style.display = 'none';
        }

        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }

    function closeApproveModal() {
        const modal = document.getElementById('approveModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    function confirmApproveSubmit() {
        const form = document.getElementById('approveForm');
        if (form) {
            const btn = document.getElementById('confirmApproveBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span><?php echo e(app()->getLocale() === "ar" ? "جاري الاعتماد والنشر..." : "Publishing..."); ?></span>';
            }
            form.submit();
        }
    }

    // ── Reject Confirmation Modal Controls ──
    function openRejectModal() {
        const notesInput = document.getElementById('rejectNotesInput');
        const errorMsg = document.getElementById('rejectErrorMsg');
        const notes = notesInput?.value?.trim();

        if (!notes || notes.length < 10) {
            if (errorMsg) errorMsg.style.display = 'block';
            if (notesInput) {
                notesInput.style.borderColor = '#dc2626';
                notesInput.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.2)';
                notesInput.focus();
            }
            return;
        }

        if (errorMsg) errorMsg.style.display = 'none';
        if (notesInput) {
            notesInput.style.borderColor = '#fecaca';
            notesInput.style.boxShadow = 'none';
        }

        const previewText = document.getElementById('rejectNotePreviewText');
        if (previewText) {
            previewText.textContent = notes;
        }

        const modal = document.getElementById('rejectModal');
        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }

    function closeRejectModal() {
        const modal = document.getElementById('rejectModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    function confirmRejectSubmit() {
        const form = document.getElementById('rejectForm');
        if (form) {
            const btn = document.getElementById('confirmRejectBtn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span><?php echo e(app()->getLocale() === "ar" ? "جاري إرسال الرفض والتوجيهات..." : "Submitting..."); ?></span>';
            }
            form.submit();
        }
    }

    // Escape Key Listener to dismiss modals
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeApproveModal();
            closeRejectModal();
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\admin\reviews\show.blade.php ENDPATH**/ ?>