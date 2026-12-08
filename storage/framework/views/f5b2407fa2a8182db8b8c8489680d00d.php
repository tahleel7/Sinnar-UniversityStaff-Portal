<?php $__env->startSection('title', isset($qualification) ? (app()->getLocale() === 'ar' ? 'تعديل المؤهل العلمي' : 'Edit Qualification') : (app()->getLocale() === 'ar' ? 'إضافة مؤهل علمي' : 'Add Qualification')); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:850px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-graduation-cap" style="color:var(--primary-gold);"></i>
                <span><?php echo e(isset($qualification) ? (app()->getLocale() === 'ar' ? 'تعديل المؤهل العلمي' : 'Edit Qualification') : (app()->getLocale() === 'ar' ? 'إضافة مؤهل علمي جديد' : 'Add New Qualification')); ?></span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'سجّل تفاصيل الدرجة العلمية، التخصص، الجامعة وسنة التخرج.' : 'Enter degree details, institution, specialization, and graduation year.'); ?>

            </p>
        </div>
        <a href="<?php echo e(route('faculty.qualifications.index', ['locale' => app()->getLocale()])); ?>" class="btn btn-outline">
            <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'الرجوع للمؤهلات' : 'Back to Qualifications'); ?></span>
        </a>
    </div>

    <form action="<?php echo e(isset($qualification) ? route('faculty.qualifications.update', ['locale' => app()->getLocale(), 'qualification' => $qualification->id]) : route('faculty.qualifications.store', ['locale' => app()->getLocale()])); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php if(isset($qualification)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

        <div class="fajr-card" style="margin-bottom:2rem;">
            <div class="fajr-card-header">
                <h2><i class="fas fa-file-invoice"></i> <?php echo e(app()->getLocale() === 'ar' ? 'بيانات المؤهل والجامعة' : 'Degree & University Details'); ?></h2>
            </div>
            <div class="fajr-card-body">
                <div class="form-group">
                    <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'الدرجة العلمية الأكاديمية' : 'Academic Degree'); ?></label>
                    <select name="degree_id" class="form-control">
                        <option value=""><?php echo e(app()->getLocale() === 'ar' ? '-- اختر الدرجة من القائمة --' : '-- Select Degree --'); ?></option>
                        <?php $__currentLoopData = $degrees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $deg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($deg->id); ?>" <?php echo e(old('degree_id', $qualification->degree_id ?? '') == $deg->id ? 'selected' : ''); ?>>
                            <?php echo e(app()->getLocale() === 'ar' ? $deg->name_ar : $deg->name_en); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'أو مسمى الدرجة المخصص (إذا لم يكن في القائمة)' : 'Custom Degree Name (if not listed)'); ?></label>
                    <input type="text" name="degree_name_custom" value="<?php echo e(old('degree_name_custom', $qualification->degree_name_custom ?? '')); ?>" class="form-control" placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'مثال: زمالة الكلية الملكية للأطباء، دبلوم عالي' : 'e.g., Royal College Fellowship, Postgraduate Diploma'); ?>">
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'التخصص (عربي)' : 'Specialization (Arabic)'); ?> <span class="required">*</span></label>
                        <input type="text" name="specialization_ar" value="<?php echo e(old('specialization_ar', $qualification->specialization_ar ?? '')); ?>" class="form-control" dir="rtl" required placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'مثال: علوم الحاسوب، نظم المعلومات' : 'Specialization in Arabic'); ?>">
                        <?php $__errorArgs = ['specialization_ar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="form-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Specialization (English)</label>
                        <input type="text" name="specialization_en" value="<?php echo e(old('specialization_en', $qualification->specialization_en ?? '')); ?>" class="form-control" dir="ltr" placeholder="e.g., Computer Science">
                    </div>

                    <div class="form-group">
                        <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'الجامعة المانحة (عربي)' : 'Awarding University (Arabic)'); ?> <span class="required">*</span></label>
                        <input type="text" name="university_ar" value="<?php echo e(old('university_ar', $qualification->university_ar ?? '')); ?>" class="form-control" dir="rtl" required placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'مثال: جامعة الخرطوم' : 'University in Arabic'); ?>">
                        <?php $__errorArgs = ['university_ar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="form-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Awarding University (English)</label>
                        <input type="text" name="university_en" value="<?php echo e(old('university_en', $qualification->university_en ?? '')); ?>" class="form-control" dir="ltr" placeholder="e.g., University of Khartoum">
                    </div>

                    <div class="form-group">
                        <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'دولة التخرج (عربي)' : 'Country (Arabic)'); ?></label>
                        <input type="text" name="country_ar" value="<?php echo e(old('country_ar', $qualification->country_ar ?? '')); ?>" class="form-control" dir="rtl" placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'مثال: السودان، المملكة المتحدة' : 'Country in Arabic'); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Country (English)</label>
                        <input type="text" name="country_en" value="<?php echo e(old('country_en', $qualification->country_en ?? '')); ?>" class="form-control" dir="ltr" placeholder="e.g., Sudan, United Kingdom">
                    </div>

                    <div class="form-group">
                        <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'سنة التخرج' : 'Graduation Year'); ?> <span class="required">*</span></label>
                        <input type="number" name="graduation_year" value="<?php echo e(old('graduation_year', $qualification->graduation_year ?? '')); ?>" class="form-control" min="1950" max="<?php echo e(date('Y')+1); ?>" required placeholder="2020">
                        <?php $__errorArgs = ['graduation_year'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="form-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex; align-items:center; gap:1rem; justify-content:flex-end;">
            <a href="<?php echo e(route('faculty.qualifications.index', ['locale' => app()->getLocale()])); ?>" class="btn btn-outline">
                <?php echo e(app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel'); ?>

            </a>
            <button type="submit" class="btn btn-navy" style="padding:.75rem 2rem; font-weight:800;">
                <i class="fas fa-save"></i>
                <span><?php echo e(isset($qualification) ? (app()->getLocale() === 'ar' ? 'تحديث المؤهل' : 'Update Qualification') : (app()->getLocale() === 'ar' ? 'حفظ المؤهل' : 'Save Qualification')); ?></span>
            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.faculty', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\faculty\qualifications\form.blade.php ENDPATH**/ ?>