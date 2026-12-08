<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'المعرّفات العلمية — بوابة أعضاء هيئة التدريس' : 'Academic Identifiers — Faculty Portal'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:1400px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fab fa-orcid" style="color:#a6ce39;"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'المعرّفات والروابط الأكاديمية الدولية' : 'Scholarly Identifiers & Profiles'); ?></span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'اربط حساباتك العلمية الدولية مثل ORCID و Google Scholar و Scopus لتعزيز ظهور إنتاجك البحثي.' : 'Connect international research profiles to boost citation visibility and indexing.'); ?>

            </p>
        </div>
        <a href="<?php echo e(route('faculty.profile.show', ['locale' => app()->getLocale()])); ?>" class="btn btn-outline">
            <i class="fas fa-eye"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة الملف' : 'View Profile'); ?></span>
        </a>
    </div>

    
    <div class="fajr-card" style="margin-bottom:2rem;">
        <div class="fajr-card-header">
            <h2><i class="fas fa-plus-circle"></i> <?php echo e(app()->getLocale() === 'ar' ? 'إضافة معرّف أو رابط أكاديمي' : 'Add New Identifier'); ?></h2>
        </div>
        <div class="fajr-card-body">
            <form action="<?php echo e(route('faculty.identifiers.store', ['locale' => app()->getLocale()])); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'نوع المنصة / المعرّف' : 'Platform / Identifier Type'); ?> <span class="required">*</span></label>
                        <select name="identifier_type" class="form-control" required>
                            <option value=""><?php echo e(app()->getLocale() === 'ar' ? '-- اختر المنصة --' : '-- Select Platform --'); ?></option>
                            <option value="orcid">ORCID iD</option>
                            <option value="google_scholar">Google Scholar</option>
                            <option value="scopus">Scopus Author ID</option>
                            <option value="researchgate">ResearchGate</option>
                            <option value="wos">Web of Science ResearcherID</option>
                            <option value="linkedin">LinkedIn</option>
                            <option value="personal_website"><?php echo e(app()->getLocale() === 'ar' ? 'الموقع الشخصي / المدونة' : 'Personal Website'); ?></option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'الرابط الكامل أو رقم المعرّف' : 'URL or Identifier ID'); ?> <span class="required">*</span></label>
                        <input type="text" name="identifier_value" value="<?php echo e(old('identifier_value')); ?>" class="form-control" dir="ltr" placeholder="https://orcid.org/0000-0002-..." required>
                        <?php $__errorArgs = ['identifier_value'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="form-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div style="display:flex; justify-content:flex-end;">
                    <button type="submit" class="btn btn-navy" style="padding:.65rem 1.75rem;">
                        <i class="fas fa-plus"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'إضافة المعرّف' : 'Add Identifier'); ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    
    <?php if($identifiers->isNotEmpty()): ?>
    <div class="fajr-card">
        <div class="fajr-card-header">
            <h2><i class="fas fa-link"></i> <?php echo e(app()->getLocale() === 'ar' ? 'المعرّفات المعتمدة المرتبطة بملفك' : 'Connected Scholarly Identifiers'); ?></h2>
            <span class="badge badge-verified"><?php echo e($identifiers->count()); ?> <?php echo e(app()->getLocale() === 'ar' ? 'معرّفات' : 'Connected'); ?></span>
        </div>
        <div class="fajr-card-body" style="padding:0;">
            <?php
                $icons = [
                    'orcid' => ['fab fa-orcid', '#a6ce39'],
                    'google_scholar' => ['fab fa-google', '#4285F4'],
                    'researchgate' => ['fab fa-researchgate', '#00CCBB'],
                    'scopus' => ['fas fa-atom', '#e9711c'],
                    'linkedin' => ['fab fa-linkedin', '#0077B5'],
                    'personal_website' => ['fas fa-globe', '#0d2b4d'],
                    'wos' => ['fas fa-flask', '#5c32a8'],
                ];
            ?>
            <?php $__currentLoopData = $identifiers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $ic = $icons[$id->identifier_type] ?? ['fas fa-link', '#0d2b4d']; ?>
            <div style="display:flex; align-items:center; gap:1.25rem; padding:1.25rem 1.75rem; border-bottom:1px solid #edf2f7; justify-content:space-between; flex-wrap:wrap;">
                <div style="display:flex; align-items:center; gap:1rem; min-width:240px; flex:1;">
                    <div style="width:48px; height:48px; border-radius:12px; background:#f0f5fa; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:1.4rem; color:<?php echo e($ic[1]); ?>;">
                        <i class="<?php echo e($ic[0]); ?>"></i>
                    </div>
                    <div>
                        <div style="font-weight:800; font-size:.95rem; color:var(--primary-navy);">
                            <?php echo e(ucfirst(str_replace('_',' ',$id->identifier_type))); ?>

                        </div>
                        <a href="<?php echo e($id->identifier_value); ?>" target="_blank" rel="noopener noreferrer" style="font-size:.84rem; color:var(--primary-blue-mid); text-decoration:none; display:inline-flex; align-items:center; gap:.35rem;">
                            <span><?php echo e(Str::limit($id->identifier_value, 45)); ?></span>
                            <i class="fas fa-external-link-alt" style="font-size:.7rem;"></i>
                        </a>
                    </div>
                </div>

                <div style="display:flex; align-items:center; gap:1rem;">
                    <?php if($id->is_verified): ?>
                        <span class="badge badge-verified"><i class="fas fa-check-circle"></i> <?php echo e(app()->getLocale() === 'ar' ? 'معتمد' : 'Verified'); ?></span>
                    <?php endif; ?>
                    <form action="<?php echo e(route('faculty.identifiers.destroy', ['locale' => app()->getLocale(), 'identifier' => $id->id])); ?>" method="POST"
                          onsubmit="return confirm('<?php echo e(app()->getLocale() === 'ar' ? 'هل أنت متأكد من حذف هذا المعرّف؟' : 'Are you sure you want to delete this identifier?'); ?>')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-outline btn-sm" style="color:#dc2626; border-color:#fecaca;" title="<?php echo e(app()->getLocale() === 'ar' ? 'حذف' : 'Delete'); ?>">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.faculty', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\faculty\identifiers\index.blade.php ENDPATH**/ ?>