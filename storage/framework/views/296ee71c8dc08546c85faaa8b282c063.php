<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'الاهتمامات البحثية — بوابة أعضاء هيئة التدريس' : 'Research Interests — Faculty Portal'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:850px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-lightbulb" style="color:var(--primary-gold);"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'الاهتمامات والمجالات البحثية' : 'Research Interests'); ?></span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'حدد مجالاتك واهتماماتك البحثية لتسهيل بناء الشراكات الأكاديمية والبحثية.' : 'Specify your scientific topics to help students and peer researchers find your work.'); ?>

            </p>
        </div>
        <a href="<?php echo e(route('faculty.profile.show', ['locale' => app()->getLocale()])); ?>" class="btn btn-outline">
            <i class="fas fa-eye"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة الملف' : 'View Profile'); ?></span>
        </a>
    </div>

    <form action="<?php echo e(route('faculty.interests.update', ['locale' => app()->getLocale()])); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="fajr-card" style="margin-bottom:2rem;">
            <div class="fajr-card-header">
                <h2><i class="fas fa-tags"></i> <?php echo e(app()->getLocale() === 'ar' ? 'الكلمات المفتاحية والمجالات' : 'Keywords & Fields'); ?></h2>
            </div>
            <div class="fajr-card-body">
                <div class="form-group">
                    <label class="form-label"><?php echo e(app()->getLocale() === 'ar' ? 'الاهتمامات البحثية (افصل بينها بفواصل)' : 'Research Interests (Comma-separated)'); ?></label>
                    <textarea name="interests" rows="5" class="form-control"
                        placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'مثال: الذكاء الاصطناعي، تعلم الآلة، شبكات الحساسات اللاسلكية، معالجة اللغات الطبيعية' : 'e.g., Machine Learning, Artificial Intelligence, Wireless Sensor Networks, Data Science'); ?>"><?php echo e(old('interests', $interests->map(fn($i) => app()->getLocale() === 'ar' ? ($i->name_ar ?: $i->name_en) : ($i->name_en ?: $i->name_ar))->join(app()->getLocale() === 'ar' ? '، ' : ', '))); ?></textarea>
                    <div class="form-hint"><?php echo e(app()->getLocale() === 'ar' ? 'افصل بين كل مجال بفاصلة (,). ستظهر هذه الاهتمامات كوسوم تفاعلية في دليلك الأكاديمي.' : 'Separate each topic with a comma. They will appear as clickable badges in your public profile.'); ?></div>
                </div>

                <?php if($interests->isNotEmpty()): ?>
                <div style="margin-top:1.5rem; padding-top:1.25rem; border-top:1px solid #edf2f7;">
                    <div style="font-size:.84rem; font-weight:800; color:var(--primary-navy); margin-bottom:.75rem;">
                        <i class="fas fa-check-circle" style="color:var(--primary-gold);"></i>
                        <?php echo e(app()->getLocale() === 'ar' ? 'الاهتمامات المسجلة حالياً في ملفك:' : 'Currently Registered Interests:'); ?>

                    </div>
                    <div style="display:flex; flex-wrap:wrap; gap:.5rem;">
                        <?php $__currentLoopData = $interests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="tag tag-navy" style="font-size:.9rem; padding:.4rem .95rem; border-radius:30px;">
                            <i class="fas fa-atom" style="font-size:.75rem; color:var(--primary-gold);"></i>
                            <?php echo e(app()->getLocale() === 'ar' ? $interest->name_ar : $interest->name_en); ?>

                        </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div style="display:flex; align-items:center; gap:1rem; justify-content:flex-end;">
            <a href="<?php echo e(route('faculty.dashboard', ['locale' => app()->getLocale()])); ?>" class="btn btn-outline">
                <?php echo e(app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel'); ?>

            </a>
            <button type="submit" class="btn btn-navy" style="padding:.75rem 2rem; font-weight:800;">
                <i class="fas fa-save"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'حفظ الاهتمامات' : 'Save Interests'); ?></span>
            </button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.faculty', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\faculty\profile\interests.blade.php ENDPATH**/ ?>