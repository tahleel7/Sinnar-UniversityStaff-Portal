
<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'الملف الأكاديمي — بوابة أعضاء هيئة التدريس' : 'Academic Profile Overview — Faculty Portal'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/faculty-profile.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $pct = $faculty->completion_percentage ?? 0;
?>

<div class="profile-overview-wrapper">
    
    <div class="profile-header-theme-card">
        <div class="profile-header-main">
            
            <div class="profile-header-avatar">
                <?php if($faculty->photo_path): ?>
                    <img src="<?php echo e(Storage::url($faculty->photo_path)); ?>" alt="<?php echo e($faculty->display_name); ?>">
                <?php else: ?>
                    <span><?php echo e(Str::upper(Str::substr($faculty->display_name ?? 'ف', 0, 1))); ?></span>
                <?php endif; ?>
            </div>

            
            <div class="profile-header-meta">
                <h1 class="profile-header-name"><?php echo e($faculty->display_name); ?></h1>
                <div class="profile-header-sub">
                    <span class="rank-pill">
                        <i class="fas fa-award"></i>
                        <?php echo e(app()->getLocale() === 'ar' ? ($faculty->academicRank?->name_ar ?? 'عضو هيئة تدريس') : ($faculty->academicRank?->name_en ?? 'Faculty Member')); ?>

                    </span>
                    <?php if($faculty->department): ?>
                        <span class="dept-sep">•</span>
                        <span><?php echo e(app()->getLocale() === 'ar' ? $faculty->department?->name_ar : $faculty->department?->name_en); ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        
        <div class="profile-header-actions">
            <span class="header-completion-pill" title="<?php echo e(app()->getLocale() === 'ar' ? 'نسبة اكتمال الملف' : 'Completion'); ?>">
                <i class="fas fa-check-circle"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'اكتمال الملف:' : 'Profile:'); ?> <?php echo e($pct); ?>%</span>
            </span>

            <a href="<?php echo e(route('faculty.profile.personal', ['locale' => app()->getLocale()])); ?>" class="btn-theme-edit">
                <i class="fas fa-user-edit"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'تعديل البيانات' : 'Edit Profile'); ?></span>
            </a>

            <a href="<?php echo e(route('faculty.profile.preview', ['locale' => app()->getLocale()])); ?>" target="_blank" class="btn-theme-preview">
                <i class="fas fa-external-link-alt"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة الملف العام' : 'Public Profile'); ?></span>
            </a>
        </div>
    </div>

    
    <div class="profile-grid-prominent">
        
        
        <div class="profile-col-primary">
            
            
            <div class="card-prominent">
                <div class="card-prominent-head">
                    <div class="head-left-group">
                        <div class="head-icon-box icon-blue"><i class="fas fa-align-right"></i></div>
                        <h3><?php echo e(app()->getLocale() === 'ar' ? 'السيرة الذاتية والتخصص' : 'Biography & Specialization'); ?></h3>
                    </div>
                    <a href="<?php echo e(route('faculty.profile.bio', ['locale' => app()->getLocale()])); ?>" class="head-action-btn">
                        <i class="fas fa-pen"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'تعديل' : 'Edit'); ?></span>
                    </a>
                </div>
                <div class="card-prominent-body">
                    <?php
                        $mainSpecName = $faculty->specialization ? (app()->getLocale() === 'ar' ? $faculty->specialization->name_ar : $faculty->specialization->name_en) : null;
                        $subSpecName = app()->getLocale() === 'ar' ? $faculty->sub_specialization_ar : ($faculty->sub_specialization_en ?: $faculty->sub_specialization_ar);
                        $isSameSpec = $mainSpecName && $subSpecName && (trim(mb_strtolower($mainSpecName)) === trim(mb_strtolower($subSpecName)));
                    ?>

                    <?php if($mainSpecName || $subSpecName): ?>
                        <div class="specialization-highlight-row">
                            <?php if($isSameSpec): ?>
                                
                                <span class="spec-tag spec-tag-main">
                                    <i class="fas fa-microscope"></i>
                                    <span><?php echo e(app()->getLocale() === 'ar' ? 'التخصص الأكاديمي:' : 'Academic Field:'); ?> <?php echo e($mainSpecName); ?></span>
                                </span>
                            <?php else: ?>
                                
                                <?php if($mainSpecName): ?>
                                    <span class="spec-tag spec-tag-main">
                                        <i class="fas fa-microscope"></i>
                                        <span><?php echo e(app()->getLocale() === 'ar' ? 'المجال العام:' : 'Field:'); ?> <?php echo e($mainSpecName); ?></span>
                                    </span>
                                <?php endif; ?>
                                <?php if($subSpecName): ?>
                                    <span class="spec-tag spec-tag-sub">
                                        <i class="fas fa-bullseye"></i>
                                        <span><?php echo e(app()->getLocale() === 'ar' ? 'التخصص الدقيق:' : 'Sub-Field:'); ?> <?php echo e($subSpecName); ?></span>
                                    </span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="bio-content-text">
                        <?php if($faculty->biography_ar || $faculty->biography_en): ?>
                            <p style="margin:0;"><?php echo e($faculty->biography_ar ?: $faculty->biography_en); ?></p>
                        <?php else: ?>
                            <p style="color:#64748b; margin:0;">
                                <?php echo e(app()->getLocale() === 'ar' ? 'لم تتم إضافة نص السيرة الذاتية بعد.' : 'No biography added yet.'); ?>

                                <a href="<?php echo e(route('faculty.profile.bio', ['locale' => app()->getLocale()])); ?>" style="color:#0284c7; font-weight:700; margin-inline-start:.4rem;">
                                    <?php echo e(app()->getLocale() === 'ar' ? 'إضافة سيرة ذاتية' : 'Add Bio'); ?> &larr;
                                </a>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            
            <div class="card-prominent">
                <div class="card-prominent-head">
                    <div class="head-left-group">
                        <div class="head-icon-box icon-indigo"><i class="fas fa-graduation-cap"></i></div>
                        <div>
                            <h3><?php echo e(app()->getLocale() === 'ar' ? 'المؤهلات الأكاديمية' : 'Academic Qualifications'); ?></h3>
                        </div>
                        <span class="head-pill-count"><?php echo e($faculty->qualifications->count()); ?> <?php echo e(app()->getLocale() === 'ar' ? 'مؤهلات' : 'Degrees'); ?></span>
                    </div>
                    <a href="<?php echo e(route('faculty.qualifications.index', ['locale' => app()->getLocale()])); ?>" class="head-action-btn">
                        <i class="fas fa-list-ul"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'إدارة المؤهلات' : 'Manage'); ?></span>
                    </a>
                </div>
                <div class="card-prominent-body">
                    <?php $__empty_1 = true; $__currentLoopData = $faculty->qualifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="qual-row">
                            <div class="qual-year"><?php echo e($q->graduation_year ?? '—'); ?></div>
                            <div class="qual-info">
                                <div class="qual-degree-name">
                                    <span><?php echo e($q->degree_title); ?></span>
                                    <?php if($q->is_verified): ?>
                                        <span class="qual-badge-verified"><i class="fas fa-check-circle"></i> <?php echo e(app()->getLocale() === 'ar' ? 'معتمد' : 'Verified'); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="qual-field"><?php echo e($q->specialization_ar ?: $q->specialization_en); ?></div>
                                <div class="qual-school">
                                    <i class="fas fa-university"></i>
                                    <span><?php echo e($q->institution_ar ?: $q->institution_en); ?></span>
                                    <?php if($q->country): ?>
                                        <span>•</span>
                                        <span><?php echo e($q->country); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p style="color:#64748b; margin:0;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'لا توجد مؤهلات مسجلة.' : 'No qualifications added yet.'); ?>

                            <a href="<?php echo e(route('faculty.qualifications.index', ['locale' => app()->getLocale()])); ?>" style="color:#0284c7; font-weight:700; margin-inline-start:.4rem;">
                                <?php echo e(app()->getLocale() === 'ar' ? 'إضافة مؤهل' : 'Add Degree'); ?> &larr;
                            </a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="card-prominent">
                <div class="card-prominent-head">
                    <div class="head-left-group">
                        <div class="head-icon-box icon-amber"><i class="fas fa-book-open"></i></div>
                        <div>
                            <h3><?php echo e(app()->getLocale() === 'ar' ? 'الإنتاج والمنشورات العلمية' : 'Scholarly Publications'); ?></h3>
                        </div>
                        <span class="head-pill-count"><?php echo e($faculty->publications->count()); ?> <?php echo e(app()->getLocale() === 'ar' ? 'أبحاث' : 'Papers'); ?></span>
                    </div>
                    <a href="<?php echo e(route('faculty.publications.index', ['locale' => app()->getLocale()])); ?>" class="head-action-btn">
                        <i class="fas fa-external-link-alt"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'عرض الكل' : 'View All'); ?></span>
                    </a>
                </div>
                <div class="card-prominent-body">
                    <?php $__empty_1 = true; $__currentLoopData = $faculty->publications->take(4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="pub-row">
                            <div class="pub-year"><?php echo e($p->publication_year ?? '—'); ?></div>
                            <div class="pub-info">
                                <h4 class="pub-paper-title"><?php echo e($p->title_ar ?: $p->title_en); ?></h4>
                                <div class="pub-meta-line">
                                    <?php if($p->journal_name): ?>
                                        <span class="pub-venue-name"><i class="fas fa-newspaper"></i> <?php echo e($p->journal_name); ?></span>
                                    <?php elseif($p->conference_name): ?>
                                        <span class="pub-venue-name"><i class="fas fa-users"></i> <?php echo e($p->conference_name); ?></span>
                                    <?php endif; ?>
                                    <?php if($p->doi): ?>
                                        <span><i class="fas fa-link"></i> DOI: <?php echo e($p->doi); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p style="color:#64748b; margin:0;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'لم تتم إضافة أبحاث علمية بعد.' : 'No publications listed yet.'); ?>

                            <a href="<?php echo e(route('faculty.publications.create', ['locale' => app()->getLocale()])); ?>" style="color:#0284c7; font-weight:700; margin-inline-start:.4rem;">
                                <?php echo e(app()->getLocale() === 'ar' ? 'إضافة بحث' : 'Add Paper'); ?> &larr;
                            </a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        
        <div class="profile-col-sidebar">
            
            
            <div class="card-prominent">
                <div class="card-prominent-head">
                    <div class="head-left-group">
                        <div class="head-icon-box icon-teal"><i class="fas fa-id-card"></i></div>
                        <h3><?php echo e(app()->getLocale() === 'ar' ? 'البيانات الشخصية' : 'Personal Data'); ?></h3>
                    </div>
                    <a href="<?php echo e(route('faculty.profile.personal', ['locale' => app()->getLocale()])); ?>" class="head-action-btn">
                        <i class="fas fa-pen"></i>
                    </a>
                </div>
                <div class="card-prominent-body p-compact">
                    <div class="data-keyval-list">
                        <div class="data-keyval-item">
                            <span class="data-k"><?php echo e(app()->getLocale() === 'ar' ? 'الاسم بالعربية' : 'Arabic Name'); ?></span>
                            <span class="data-v"><?php echo e($faculty->full_name_ar); ?></span>
                        </div>
                        <div class="data-keyval-item">
                            <span class="data-k"><?php echo e(app()->getLocale() === 'ar' ? 'الاسم بالإنجليزية' : 'English Name'); ?></span>
                            <span class="data-v" dir="ltr"><?php echo e($faculty->full_name_en); ?></span>
                        </div>
                        <div class="data-keyval-item">
                            <span class="data-k"><?php echo e(app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية' : 'Academic Rank'); ?></span>
                            <span class="data-v v-bold"><?php echo e(app()->getLocale() === 'ar' ? ($faculty->academicRank?->name_ar ?? '—') : ($faculty->academicRank?->name_en ?? '—')); ?></span>
                        </div>
                        <div class="data-keyval-item">
                            <span class="data-k"><?php echo e(app()->getLocale() === 'ar' ? 'القسم / البرنامج' : 'Department'); ?></span>
                            <span class="data-v"><?php echo e(app()->getLocale() === 'ar' ? ($faculty->department?->name_ar ?? '—') : ($faculty->department?->name_en ?? '—')); ?></span>
                        </div>
                        <div class="data-keyval-item">
                            <span class="data-k"><?php echo e(app()->getLocale() === 'ar' ? 'البريد المؤسسي' : 'Email'); ?></span>
                            <span class="data-v v-email" dir="ltr"><?php echo e($faculty->institutional_email ?: '—'); ?></span>
                        </div>
                        <?php if($faculty->phone): ?>
                            <div class="data-keyval-item">
                                <span class="data-k"><?php echo e(app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone'); ?></span>
                                <span class="data-v" dir="ltr"><?php echo e($faculty->phone); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            
            <div class="card-prominent">
                <div class="card-prominent-head">
                    <div class="head-left-group">
                        <div class="head-icon-box icon-emerald"><i class="fab fa-orcid"></i></div>
                        <div>
                            <h3><?php echo e(app()->getLocale() === 'ar' ? 'المعرّفات الدولية' : 'Scholarly IDs'); ?></h3>
                        </div>
                        <span class="head-pill-count"><?php echo e($faculty->academicIdentifiers->count()); ?></span>
                    </div>
                    <a href="<?php echo e(route('faculty.identifiers', ['locale' => app()->getLocale()])); ?>" class="head-action-btn">
                        <i class="fas fa-plus"></i>
                    </a>
                </div>
                <div class="card-prominent-body p-compact">
                    <?php $__empty_1 = true; $__currentLoopData = $faculty->academicIdentifiers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="scholar-id-item type-<?php echo e(strtolower($id->identifier_type)); ?>">
                            <div class="scholar-id-left">
                                <div class="scholar-id-icon">
                                    <?php if(stripos($id->identifier_type, 'orcid') !== false): ?>
                                        <i class="fab fa-orcid"></i>
                                    <?php elseif(stripos($id->identifier_type, 'scholar') !== false): ?>
                                        <i class="fas fa-graduation-cap"></i>
                                    <?php elseif(stripos($id->identifier_type, 'scopus') !== false): ?>
                                        <i class="fas fa-atom"></i>
                                    <?php else: ?>
                                        <i class="fas fa-id-badge"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="scholar-id-details">
                                    <span class="scholar-id-name"><?php echo e(ucfirst(str_replace('_',' ',$id->identifier_type))); ?></span>
                                    <span class="scholar-id-val" dir="ltr"><?php echo e(Str::limit($id->identifier_value, 22)); ?></span>
                                </div>
                            </div>
                            <?php if($id->url): ?>
                                <a href="<?php echo e($id->url); ?>" target="_blank" class="head-action-btn" title="<?php echo e(app()->getLocale() === 'ar' ? 'فتح الرابط' : 'Open'); ?>">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p style="color:#64748b; font-size:.85rem; margin:0;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'لم تقم بربط معرفات علمية (مثل ORCID).' : 'No scholarly IDs linked yet.'); ?>

                            <a href="<?php echo e(route('faculty.identifiers', ['locale' => app()->getLocale()])); ?>" style="color:#0284c7; font-weight:700; margin-inline-start:.4rem;">
                                <?php echo e(app()->getLocale() === 'ar' ? 'ربط معرّف' : 'Link'); ?> &larr;
                            </a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="card-prominent">
                <div class="card-prominent-head">
                    <div class="head-left-group">
                        <div class="head-icon-box icon-amber"><i class="fas fa-lightbulb"></i></div>
                        <div>
                            <h3><?php echo e(app()->getLocale() === 'ar' ? 'الاهتمامات البحثية' : 'Research Interests'); ?></h3>
                        </div>
                        <span class="head-pill-count"><?php echo e($faculty->researchInterests->count()); ?></span>
                    </div>
                    <a href="<?php echo e(route('faculty.interests', ['locale' => app()->getLocale()])); ?>" class="head-action-btn">
                        <i class="fas fa-plus"></i>
                    </a>
                </div>
                <div class="card-prominent-body p-compact">
                    <div class="interests-cloud">
                        <?php $__empty_1 = true; $__currentLoopData = $faculty->researchInterests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <span class="interest-tag-pill">
                                <i class="fas fa-tag"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? $interest->name_ar : $interest->name_en); ?></span>
                            </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <p style="color:#64748b; font-size:.85rem; margin:0;">
                                <?php echo e(app()->getLocale() === 'ar' ? 'لم تحدد اهتمامات بحثية بعد.' : 'No interests set.'); ?>

                                <a href="<?php echo e(route('faculty.interests', ['locale' => app()->getLocale()])); ?>" style="color:#0284c7; font-weight:700; margin-inline-start:.4rem;">
                                    <?php echo e(app()->getLocale() === 'ar' ? 'إضافة اهتمام' : 'Add'); ?> &larr;
                                </a>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            
            <div class="checklist-prominent-box">
                <div class="checklist-title">
                    <i class="fas fa-shield-alt"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'جاهزية الملف الأكاديمي' : 'Profile Readiness'); ?></span>
                </div>
                <div class="checklist-items">
                    <div class="check-row done">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'المعلومات الشخصية والاتصال' : 'Personal & Contact Info'); ?></span>
                    </div>
                    <div class="check-row done">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'السيرة الذاتية والمؤهلات الأكاديمية' : 'Bio & Qualifications'); ?></span>
                    </div>
                    <div class="check-row <?php echo e($faculty->publications->count() > 0 ? 'done' : 'pending'); ?>">
                        <i class="fas fa-<?php echo e($faculty->publications->count() > 0 ? 'check-circle' : 'circle'); ?>"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'الإنتاج والمنشورات العلمية' : 'Publications'); ?></span>
                    </div>
                    <div class="check-row <?php echo e($faculty->academicIdentifiers->count() > 0 ? 'done' : 'pending'); ?>">
                        <i class="fas fa-<?php echo e($faculty->academicIdentifiers->count() > 0 ? 'check-circle' : 'circle'); ?>"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'المعرفات الدولية (ORCID / Scopus)' : 'Scholarly IDs'); ?></span>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.faculty', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views/faculty/profile/show.blade.php ENDPATH**/ ?>