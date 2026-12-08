<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'السيرة الذاتية وملف الـ CV — بوابة أعضاء هيئة التدريس' : 'Biography & CV — Faculty Portal'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:960px; margin: 0 auto; padding-bottom: 3rem;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-file-lines" style="color:#0284c7;"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'السيرة الذاتية وملف الـ CV المرفق' : 'Biography & Curriculum Vitae (CV)'); ?></span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                <?php echo e(app()->getLocale() === 'ar' 
                    ? 'اكتب نبذة أكاديمية متكاملة وارفع ملف سيرتك الذاتية (CV) ليتمكن الزوار والباحثون من تحميله مباشرة من صفحتك الشخصية.' 
                    : 'Write your academic biography and upload your downloadable CV document for visitors and researchers.'); ?>

            </p>
        </div>
        <a href="<?php echo e(route('faculty.profile.show', ['locale' => app()->getLocale()])); ?>" class="btn btn-outline">
            <i class="fas fa-eye"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة الملف' : 'View Profile'); ?></span>
        </a>
    </div>

    <form action="<?php echo e(route('faculty.profile.bio.update', ['locale' => app()->getLocale()])); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        
        <div class="fajr-card" style="margin-bottom:1.75rem; border-radius:20px;">
            <div class="fajr-card-header" style="padding:1.15rem 1.5rem;">
                <h2 style="font-size:1.05rem; font-weight:800; color:#071527; display:flex; align-items:center; gap:.5rem;">
                    <i class="fas fa-paragraph" style="color:#0284c7;"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'السيرة الذاتية (باللغة العربية)' : 'Biography (Arabic)'); ?></span>
                </h2>
            </div>
            <div class="fajr-card-body" style="padding:1.5rem;">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" style="font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        <?php echo e(app()->getLocale() === 'ar' ? 'النبذة الأكاديمية والمهنية' : 'Academic & Professional Biography'); ?>

                    </label>
                    <textarea name="biography_ar" rows="6" class="form-control" dir="rtl" style="border-radius:12px; font-family:inherit; font-size:.92rem; line-height:1.7;"
                        placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'اكتب هنا نبذة شاملة عن اهتماماتك الأكاديمية، خلفيتك التدريسية، وأبرز إنجازاتك العلمية...' : 'Write your academic biography in Arabic...'); ?>"><?php echo e(old('biography_ar', $faculty->biography_ar)); ?></textarea>
                    <div class="form-hint" style="color:#64748b; font-size:.8rem; margin-top:.4rem;">
                        <i class="fas fa-circle-info" style="color:#0284c7;"></i>
                        <?php echo e(app()->getLocale() === 'ar' ? 'ستظهر هذه النبذة في صدارة ملفك الأكاديمي العام أمام الزوار والطلاب.' : 'This text will be prominently featured on your public page.'); ?>

                    </div>
                    <?php $__errorArgs = ['biography_ar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="form-error" style="color:#dc2626; font-size:.82rem; margin-top:.3rem;"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        
        <div class="fajr-card" style="margin-bottom:1.75rem; border-radius:20px;">
            <div class="fajr-card-header" style="padding:1.15rem 1.5rem;">
                <h2 style="font-size:1.05rem; font-weight:800; color:#071527; display:flex; align-items:center; gap:.5rem;">
                    <i class="fas fa-globe" style="color:#0284c7;"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'السيرة الذاتية (باللغة الإنجليزية)' : 'Biography (English)'); ?></span>
                </h2>
            </div>
            <div class="fajr-card-body" style="padding:1.5rem;">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" style="font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        Biography & Overview (English)
                    </label>
                    <textarea name="biography_en" rows="6" class="form-control" dir="ltr" style="border-radius:12px; font-family:inherit; font-size:.92rem; line-height:1.7;"
                        placeholder="Provide an overview of your academic background, teaching experience, and research contributions in English..."><?php echo e(old('biography_en', $faculty->biography_en)); ?></textarea>
                    <div class="form-hint" style="color:#64748b; font-size:.8rem; margin-top:.4rem;">
                        <i class="fas fa-circle-info" style="color:#0284c7;"></i>
                        Displayed to international visitors and researchers when viewing your profile in English.
                    </div>
                    <?php $__errorArgs = ['biography_en'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="form-error" style="color:#dc2626; font-size:.82rem; margin-top:.3rem;"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        
        <div class="fajr-card" style="margin-bottom:1.75rem; border-radius:20px; border:1.5px solid #bae6fd;">
            <div class="fajr-card-header" style="padding:1.15rem 1.5rem; background:linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);">
                <h2 style="font-size:1.05rem; font-weight:900; color:#071527; display:flex; align-items:center; gap:.55rem;">
                    <i class="fas fa-file-pdf" style="color:#0284c7; font-size:1.15rem;"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'ملف السيرة الذاتية المرفق (CV Document)' : 'Curriculum Vitae (CV) File'); ?></span>
                </h2>
                <span class="badge" style="background:#0284c7; color:#ffffff; font-weight:800; padding:.3rem .75rem; border-radius:20px; font-size:.78rem;">
                    <?php echo e(app()->getLocale() === 'ar' ? 'متاح للتحميل للزوار' : 'Downloadable for Public'); ?>

                </span>
            </div>
            <div class="fajr-card-body" style="padding:1.5rem;">
                
                <?php if($faculty->cv_path): ?>
                
                <div style="background:#f8fafc; border:1.5px solid #cbd5e1; border-radius:14px; padding:1.15rem 1.35rem; margin-bottom:1.25rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
                    <div style="display:flex; align-items:center; gap:1rem;">
                        <div style="width:48px; height:48px; border-radius:12px; background:#fee2e2; color:#dc2626; display:flex; align-items:center; justify-content:center; font-size:1.4rem; box-shadow:0 3px 8px rgba(220,38,38,0.15);">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <div>
                            <div style="font-weight:900; color:#0f172a; font-size:.95rem;">
                                <?php echo e(app()->getLocale() === 'ar' ? 'ملف السيرة الذاتية الحالي' : 'Active CV Document'); ?>

                            </div>
                            <div style="font-size:.8rem; color:#64748b; margin-top:.2rem;">
                                <?php echo e(app()->getLocale() === 'ar' ? 'الملف متاح حالياً للزوار والباحثين للتنزيل مباشرة من صفحتك' : 'Currently downloadable by visitors on your public page'); ?>

                            </div>
                        </div>
                    </div>

                    <div style="display:flex; align-items:center; gap:.75rem; flex-wrap:wrap;">
                        <a href="<?php echo e(route('faculty.profile.cv.download', ['locale' => app()->getLocale()])); ?>" class="btn btn-sm" style="background:#0284c7; color:#ffffff !important; padding:.55rem 1.15rem; border-radius:20px; font-weight:800; text-decoration:none; display:inline-flex; align-items:center; gap:.45rem; box-shadow:0 3px 10px rgba(2,132,199,0.3);">
                            <i class="fas fa-download"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'تحميل السيرة الذاتية' : 'Download CV'); ?></span>
                        </a>
                        <a href="<?php echo e(route('faculty.profile.cv.view', ['locale' => app()->getLocale()])); ?>" target="_blank" class="btn btn-sm" style="background:#f0f9ff; color:#0284c7 !important; border:1.5px solid #bae6fd; padding:.55rem 1.15rem; border-radius:20px; font-weight:800; text-decoration:none; display:inline-flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-eye"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة في المتصفح' : 'View in Browser'); ?></span>
                        </a>
                        <label style="margin:0; font-size:.82rem; font-weight:700; color:#dc2626; cursor:pointer; display:inline-flex; align-items:center; gap:.35rem; background:#fff1f2; padding:.5rem .85rem; border-radius:20px; border:1px solid #fecdd3;">
                            <input type="checkbox" name="remove_cv" value="1">
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'حذف الملف' : 'Delete CV'); ?></span>
                        </label>
                    </div>
                </div>
                <?php endif; ?>

                
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" style="font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        <?php echo e($faculty->cv_path 
                            ? (app()->getLocale() === 'ar' ? 'رفع ملف سيرة ذاتية جديد للاستبدال:' : 'Upload New CV Document (Replace):') 
                            : (app()->getLocale() === 'ar' ? 'اختر ملف السيرة الذاتية (CV):' : 'Select CV Document:')); ?>

                    </label>
                    <input type="file" name="cv_file" accept=".pdf,.doc,.docx" class="form-control" style="border-radius:12px; padding:.55rem 1rem;">
                    <div class="form-hint" style="color:#64748b; font-size:.8rem; margin-top:.4rem;">
                        <i class="fas fa-circle-info" style="color:#0284c7;"></i>
                        <?php echo e(app()->getLocale() === 'ar' 
                            ? 'الصيغ المدعومة: PDF, DOC, DOCX (الحد الأقصى: 10 ميجابايت). يظهر زر التحميل في صفحة ملفك للزوار والباحثين.' 
                            : 'Supported formats: PDF, DOC, DOCX (Max: 10MB). Download button will be displayed on your public page.'); ?>

                    </div>
                    <?php $__errorArgs = ['cv_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="form-error" style="color:#dc2626; font-size:.82rem; margin-top:.3rem;"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        
        <div class="fajr-card" style="margin-bottom:2rem; border-radius:20px; border:1.5px solid #e2e8f0; background:#f8fafc;">
            <div class="fajr-card-header" style="padding:1.15rem 1.5rem; background:#ffffff; border-bottom:1.5px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
                <h2 style="font-size:1.05rem; font-weight:800; color:#071527; display:flex; align-items:center; gap:.5rem;">
                    <i class="fas fa-microscope" style="color:#0284c7;"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'التخصص الأكاديمي المعتمد' : 'Verified Academic Specialization'); ?></span>
                </h2>
                <span class="badge" style="background:#ecfdf5; color:#047857; border:1.5px solid #a7f3d0; font-weight:800; padding:.35rem .85rem; border-radius:20px; font-size:.8rem; display:inline-flex; align-items:center; gap:.35rem;">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'معتمد من إدارة الكلية' : 'Admin Assigned'); ?></span>
                </span>
            </div>
            <div class="fajr-card-body" style="padding:1.5rem;">
                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:1.25rem;">
                    <div style="background:#ffffff; border:1.5px solid #e2e8f0; border-radius:14px; padding:1.1rem 1.25rem;">
                        <div style="font-size:.78rem; font-weight:800; color:#0284c7; margin-bottom:.35rem; display:flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-award"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'التخصص الدقيق المسجل' : 'Registered Specialization'); ?></span>
                        </div>
                        <div style="font-size:1.1rem; font-weight:900; color:#071527;">
                            <?php echo e($faculty->specialization?->name ?? ($faculty->sub_specialization ?: (app()->getLocale() === 'ar' ? 'غير مسجل حالياً' : 'Not assigned'))); ?>

                        </div>
                    </div>

                    <div style="background:#ffffff; border:1.5px solid #e2e8f0; border-radius:14px; padding:1.1rem 1.25rem;">
                        <div style="font-size:.78rem; font-weight:800; color:#0284c7; margin-bottom:.35rem; display:flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-graduation-cap"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي التابع له' : 'Academic Program'); ?></span>
                        </div>
                        <div style="font-size:1.02rem; font-weight:800; color:#071527;">
                            <?php echo e($faculty->department?->name ?? (app()->getLocale() === 'ar' ? 'غير محدد' : 'Unassigned')); ?>

                        </div>
                    </div>
                </div>

                <div style="margin-top:1.25rem; padding:.9rem 1.2rem; background:#eff6ff; border:1px solid #bfdbfe; border-radius:12px; display:flex; align-items:center; gap:.5rem;">
                    <i class="fas fa-info-circle" style="color:#0284c7;"></i>
                    <span style="font-size:.83rem; color:#1e40af; font-weight:700;"><?php echo e(app()->getLocale() === 'ar' ? 'يتم تعيين التخصص الأكاديمي والبرنامج حصراً بواسطة إدارة الكلية لضمان الاعتماد المؤسسي.' : 'Specialization is officially configured by the administration from registered database options.'); ?></span>
                </div>
            </div>
        </div>

        
        <div style="display:flex; align-items:center; gap:1rem; justify-content:flex-end;">
            <a href="<?php echo e(route('faculty.dashboard', ['locale' => app()->getLocale()])); ?>" class="btn btn-outline" style="border-radius:12px; padding:.75rem 1.6rem; font-weight:700;">
                <?php echo e(app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel'); ?>

            </a>
            <button type="submit" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; padding:.75rem 2.2rem; font-weight:800; border-radius:12px; box-shadow:0 6px 18px rgba(2,132,199,0.35); border:none; display:inline-flex; align-items:center; gap:.6rem;">
                <i class="fas fa-save"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'حفظ وتحديث السيرة الذاتية' : 'Save Biography & CV'); ?></span>
            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.faculty', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\faculty\profile\bio.blade.php ENDPATH**/ ?>