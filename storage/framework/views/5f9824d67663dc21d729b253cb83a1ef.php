<?php $__env->startSection('title', isset($employment) ? (app()->getLocale() === 'ar' ? 'تعديل الخبرة المهنية' : 'Edit Employment') : (app()->getLocale() === 'ar' ? 'إضافة خبرة مهنية' : 'Add Employment')); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:850px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-briefcase" style="color:var(--primary-gold);"></i>
                <span><?php echo e(isset($employment) ? (app()->getLocale() === 'ar' ? 'تعديل الخبرة المهنية' : 'Edit Employment') : (app()->getLocale() === 'ar' ? 'إضافة خبرة وتجربة مهنية جديدة' : 'Add New Employment')); ?></span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'سجّل المسمى الوظيفي، المؤسسة، والفترة الزمنية.' : 'Enter position title, institution, department, and timeline.'); ?>

            </p>
        </div>
        <a href="<?php echo e(route('faculty.employment.index', ['locale' => app()->getLocale()])); ?>" class="btn btn-outline">
            <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'الرجوع للقائمة' : 'Back to History'); ?></span>
        </a>
    </div>

    <form action="<?php echo e(isset($employment) ? route('faculty.employment.update', ['locale' => app()->getLocale(), 'employment' => $employment->id]) : route('faculty.employment.store', ['locale' => app()->getLocale()])); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php if(isset($employment)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

        <div class="fajr-card" style="margin-bottom:2rem;">
            <div class="fajr-card-header">
                <h2><i class="fas fa-building"></i> <?php echo e(app()->getLocale() === 'ar' ? 'بيانات الوظيفة والمؤسسة' : 'Position & Institution Details'); ?></h2>
            </div>
            <div class="fajr-card-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'المسمى الوظيفي (عربي)' : 'Position Title (Arabic)'); ?> <span class="required">*</span></label>
                        <input type="text" name="position_ar" value="<?php echo e(old('position_ar', $employment->position_ar ?? '')); ?>" class="form-control" dir="rtl" required placeholder="مثال: أستاذ مشارك، رئيس قسم">
                        <?php $__errorArgs = ['position_ar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="form-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Position Title (English)</label>
                        <input type="text" name="position_en" value="<?php echo e(old('position_en', $employment->position_en ?? '')); ?>" class="form-control" dir="ltr" placeholder="e.g. Associate Professor, Head of Department">
                    </div>

                    <div class="form-group">
                        <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'اسم المؤسسة / الجامعة (عربي)' : 'Institution / University (Arabic)'); ?> <span class="required">*</span></label>
                        <input type="text" name="institution_ar" value="<?php echo e(old('institution_ar', $employment->institution_ar ?? '')); ?>" class="form-control" dir="rtl" required placeholder="مثال: كلية الفجر للعلوم والتكنولوجيا للعلوم والتكنولوجيا">
                        <?php $__errorArgs = ['institution_ar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="form-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Institution / University (English)</label>
                        <input type="text" name="institution_en" value="<?php echo e(old('institution_en', $employment->institution_en ?? '')); ?>" class="form-control" dir="ltr" placeholder="e.g. Al Fajr College of Science and Technology">
                    </div>

                    <div class="form-group">
                        <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي أو الكلية (عربي)' : 'Academic Program / College (Arabic)'); ?></label>
                        <input type="text" name="department_ar" value="<?php echo e(old('department_ar', $employment->department_ar ?? '')); ?>" class="form-control" dir="rtl" placeholder="مثال: قسم علوم الحاسوب">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Department / College (English)</label>
                        <input type="text" name="department_en" value="<?php echo e(old('department_en', $employment->department_en ?? '')); ?>" class="form-control" dir="ltr" placeholder="e.g. Department of Computer Science">
                    </div>

                    <div class="form-group">
                        <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'تاريخ البدء' : 'Start Date'); ?> <span class="required">*</span></label>
                        <input type="date" name="start_date" value="<?php echo e(old('start_date', isset($employment) && $employment->start_date ? $employment->start_date->format('Y-m-d') : '')); ?>" class="form-control" required>
                        <?php $__errorArgs = ['start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="form-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'تاريخ الانتهاء' : 'End Date'); ?></label>
                        <input type="date" name="end_date" id="end_date" value="<?php echo e(old('end_date', isset($employment) && $employment->end_date ? $employment->end_date->format('Y-m-d') : '')); ?>" class="form-control">
                        <div class="form-hint"><?php echo e(app()->getLocale() === 'ar' ? 'اتركه فارغاً إذا كان هذا عملك الحالي' : 'Leave empty if this is your current role'); ?></div>
                    </div>
                </div>

                <div class="form-group" style="margin-top:.5rem;">
                    <label style="display:flex; align-items:center; gap:.6rem; cursor:pointer; font-weight:700; color:var(--primary-navy);">
                        <input type="checkbox" name="is_current" id="is_current" value="1" <?php echo e(old('is_current', $employment->is_current ?? false) ? 'checked' : ''); ?> style="width:18px; height:18px; accent-color:var(--primary-blue);">
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'هذه وظيفتي الحالية' : 'This is my current role'); ?></span>
                    </label>
                </div>

                <div class="form-group" style="margin-top:1.25rem;">
                    <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'وصف المهام والمسؤوليات (عربي)' : 'Responsibilities & Description (Arabic)'); ?></label>
                    <textarea name="description_ar" rows="3" class="form-control" dir="rtl" placeholder="أبرز المهام الإدارية والتدريسية..."><?php echo e(old('description_ar', $employment->description_ar ?? '')); ?></textarea>
                </div>
            </div>
        </div>

        <div style="display:flex; align-items:center; gap:1rem; justify-content:flex-end;">
            <a href="<?php echo e(route('faculty.employment.index', ['locale' => app()->getLocale()])); ?>" class="btn btn-outline">
                <?php echo e(app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel'); ?>

            </a>
            <button type="submit" class="btn btn-navy" style="padding:.75rem 2rem; font-weight:800;">
                <i class="fas fa-save"></i>
                <span><?php echo e(isset($employment) ? (app()->getLocale() === 'ar' ? 'تحديث السجل' : 'Update Employment') : (app()->getLocale() === 'ar' ? 'حفظ السجل' : 'Save Employment')); ?></span>
            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.faculty', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\faculty\employment\form.blade.php ENDPATH**/ ?>