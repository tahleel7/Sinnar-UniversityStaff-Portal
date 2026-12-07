<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'صور سلايدر الواجهة الرئيسية' : 'Homepage Hero Slider Images'); ?>
<?php $__env->startSection('page-title', app()->getLocale() === 'ar' ? 'إدارة سلايدر الواجهة الرئيسية' : 'Homepage Hero Slider Settings'); ?>

<?php $__env->startSection('content'); ?>
<div style="width:100%; max-width:1150px; margin:0 auto; padding:0.25rem 0 2.5rem;">

    
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <div style="display:flex; align-items:center; gap:.5rem; font-size:.82rem; color:#64748b; margin-bottom:.35rem; font-weight:700;">
                <a href="<?php echo e(route('admin.dashboard', ['locale' => app()->getLocale()])); ?>" style="color:#0284c7; text-decoration:none;">
                    <?php echo e(app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard'); ?>

                </a>
                <span>/</span>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'صورة الواجهة الرئيسية' : 'Homepage Hero Slider'); ?></span>
            </div>
            <h1 style="font-size:1.65rem; font-weight:900; color:#0f172a; margin:0; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-images" style="color:#0284c7;"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'سلايدر الإطار الدائري بالصفحة الرئيسية' : 'Homepage Circular Hero Slider'); ?></span>
            </h1>
        </div>

        <a href="<?php echo e(route('public.home', ['locale' => app()->getLocale()])); ?>" target="_blank"
           style="display:inline-flex; align-items:center; gap:.5rem; background:#f0f9ff; color:#0369a1; border:1.5px solid #bae6fd; padding:.55rem 1.15rem; border-radius:12px; font-weight:800; font-size:.85rem; text-decoration:none;">
            <i class="fas fa-external-link-alt"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة الصفحة الرئيسية' : 'Preview Homepage'); ?></span>
        </a>
    </div>

    
    <?php if(session('success')): ?>
    <div style="background:#ecfdf5; border:1.5px solid #a7f3d0; color:#065f46; padding:1rem 1.25rem; border-radius:14px; margin-bottom:1.5rem; display:flex; align-items:center; gap:.75rem; font-weight:800;">
        <div style="width:30px; height:30px; border-radius:50%; background:#10b981; color:#fff; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
            <i class="fas fa-check"></i>
        </div>
        <span><?php echo e(session('success')); ?></span>
    </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
    <div style="background:#fef2f2; border:1.5px solid #fecaca; color:#991b1b; padding:1rem 1.25rem; border-radius:14px; margin-bottom:1.5rem; font-weight:700;">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div><i class="fas fa-circle-exclamation"></i> <?php echo e($err); ?></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>

    
    <div style="background:#ffffff; border:1.5px solid #e2e8f0; border-radius:20px; box-shadow:0 6px 24px rgba(15,23,42,0.05); overflow:hidden; margin-bottom:1.75rem;">
        <div style="padding:1.25rem 1.75rem; border-bottom:1.5px solid #f1f5f9; background:#fafbfc; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:.75rem;">
            <div style="display:flex; align-items:center; gap:.75rem;">
                <div style="width:40px; height:40px; border-radius:12px; background:linear-gradient(135deg, #0284c7, #0369a1); color:#fff; display:flex; align-items:center; justify-content:center; font-size:1.1rem;">
                    <i class="fas fa-circle-play"></i>
                </div>
                <div>
                    <h2 style="margin:0; font-size:1.08rem; font-weight:900; color:#0f172a;">
                        <?php echo e(app()->getLocale() === 'ar' ? 'الإطار الدائري التفاعلي (سلايدر متعدد الصور)' : 'Interactive Circular Frame (Multi-Image Slider)'); ?>

                    </h2>
                    <p style="margin:0; font-size:.8rem; color:#64748b;">
                        <?php echo e(app()->getLocale() === 'ar' ? 'أضف صورة واحدة أو عدة صور لتتحرك تلقائياً بشكل احترافي داخل الإطار الدائري' : 'Add one or multiple images to animate smoothly inside the circular frame'); ?>

                    </p>
                </div>
            </div>

            <span style="background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; padding:.3rem .85rem; border-radius:999px; font-size:.78rem; font-weight:800;">
                <i class="fas fa-layer-group"></i>
                <?php echo e(count($slides)); ?> <?php echo e(app()->getLocale() === 'ar' ? 'صور نشطة' : 'Active Slides'); ?>

            </span>
        </div>

        <div style="padding:1.75rem; display:grid; grid-template-columns:repeat(auto-fit, minmax(290px, 1fr)); gap:2rem; align-items:center;">

            
            <div style="display:flex; flex-direction:column; align-items:center; justify-content:center; background:linear-gradient(135deg, #071f3a 0%, #0c4a6e 100%); border-radius:18px; padding:2rem 1.5rem; gap:1rem;">
                <div style="font-size:.78rem; font-weight:800; color:#bae6fd;">
                    <?php echo e(app()->getLocale() === 'ar' ? 'معاينة حية للسلايدر الدائري' : 'Live Circular Slider Preview'); ?>

                </div>

                <div id="adminSliderCircle" style="width:220px; height:220px; border-radius:50%; overflow:hidden; border:6px solid #ffffff; box-shadow:0 0 0 8px rgba(2,132,199,0.4), 0 0 0 18px rgba(2,132,199,0.18), 0 20px 45px rgba(0,0,0,0.45); background:#0b1f3a; position:relative; display:flex; align-items:center; justify-content:center;">
                    <?php $__empty_1 = true; $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <img src="<?php echo e($slide['url']); ?>"
                             alt="Slide <?php echo e($idx + 1); ?>"
                             class="admin-preview-slide"
                             style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover; object-position:center center; opacity:<?php echo e($idx === 0 ? '1' : '0'); ?>; transition:opacity .9s ease;">
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div style="text-align:center; color:#94a3b8; padding:1rem;">
                            <i class="fas fa-image-slash" style="font-size:2.4rem; margin-bottom:.5rem; display:block; color:#64748b;"></i>
                            <span style="font-size:.82rem; font-weight:700;"><?php echo e(app()->getLocale() === 'ar' ? 'الإطار مخفي حالياً' : 'Frame Currently Hidden'); ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if(count($slides) > 1): ?>
                    <div style="font-size:.75rem; color:#7dd3fc; font-weight:700;">
                        <i class="fas fa-arrows-rotate fa-spin" style="animation-duration:4s;"></i>
                        <?php echo e(app()->getLocale() === 'ar' ? 'يتبدل تلقائياً بين الصور' : 'Auto-rotating preview'); ?>

                    </div>
                <?php endif; ?>
            </div>

            
            <div style="display:flex; flex-direction:column; gap:1.25rem;">
                <form method="POST" action="<?php echo e(route('admin.site-settings.hero-image.update', ['locale' => app()->getLocale()])); ?>" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:1rem;">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label for="heroCircularInput" style="display:block; font-weight:800; font-size:.92rem; color:#0f172a; margin-bottom:.5rem;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'إضافة صورة أو عدة صور للسلايدر' : 'Add One or Multiple Images to Slider'); ?>

                        </label>
                        <input type="file"
                               id="heroCircularInput"
                               name="hero_circular_images[]"
                               accept="image/jpeg,image/png,image/webp"
                               multiple
                               required
                               onchange="showSelectedFileCount(this)"
                               style="width:100%; padding:.8rem; border:2px dashed #94a3b8; border-radius:12px; background:#f8fafc; font-size:.86rem; cursor:pointer;">
                        <div id="selectedFilesHint" style="font-size:.77rem; color:#0284c7; font-weight:700; margin-top:.4rem; display:none;"></div>
                        <div style="font-size:.76rem; color:#64748b; margin-top:.4rem; line-height:1.5;">
                            <?php echo e(app()->getLocale() === 'ar'
                                ? 'يمكنك تحديد أكثر من صورة معاً (JPG, PNG, WebP — بحد أقصى 5 ميجابايت للصورة). ستُضاف الصور إلى السلايدر وتتحرك تلقائياً.'
                                : 'You can select multiple files at once (JPG, PNG, WebP — max 5 MB each). Images will be appended to the slider.'); ?>

                        </div>
                    </div>

                    <button type="submit" style="background:linear-gradient(135deg, #0284c7, #0369a1); color:#fff; border:none; border-radius:12px; padding:.85rem 1.5rem; font-weight:800; font-size:.92rem; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; gap:.55rem; box-shadow:0 4px 14px rgba(2,132,199,0.28);">
                        <i class="fas fa-cloud-arrow-up"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'رفع وإضافة للسلايدر' : 'Upload & Add to Slider'); ?></span>
                    </button>
                </form>

                
                <div style="border-top:1.5px solid #f1f5f9; padding-top:1.1rem; display:flex; flex-wrap:wrap; gap:.75rem;">
                    <?php if(!$isHidden): ?>
                    <form method="POST" action="<?php echo e(route('admin.site-settings.hero-image.destroy', ['locale' => app()->getLocale()])); ?>" onsubmit="return confirm('<?php echo e(app()->getLocale() === 'ar' ? 'هل تريد حذف وإخفاء جميع صور الإطار الدائري من الصفحة الرئيسية؟' : 'Hide and remove all circular hero images?'); ?>');" style="flex:1; min-width:160px;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" style="width:100%; background:#fff1f2; color:#be123c; border:1.5px solid #fecdd3; border-radius:12px; padding:.7rem 1rem; font-weight:800; font-size:.84rem; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; gap:.45rem;">
                            <i class="fas fa-eye-slash"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'إخفاء وحذف الكل' : 'Hide & Delete All'); ?></span>
                        </button>
                    </form>
                    <?php endif; ?>

                    <?php if($hasCustom || $isHidden || count($slides) !== 1): ?>
                    <form method="POST" action="<?php echo e(route('admin.site-settings.hero-image.restore', ['locale' => app()->getLocale()])); ?>" style="flex:1; min-width:160px;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" style="width:100%; background:#f8fafc; color:#334155; border:1.5px solid #cbd5e1; border-radius:12px; padding:.7rem 1rem; font-weight:800; font-size:.84rem; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; gap:.45rem;">
                            <i class="fas fa-rotate-left"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'استعادة الافتراضية' : 'Restore Default'); ?></span>
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    
    <div style="background:#ffffff; border:1.5px solid #e2e8f0; border-radius:20px; box-shadow:0 4px 16px rgba(15,23,42,0.04); overflow:hidden;">
        <div style="padding:1.1rem 1.75rem; border-bottom:1.5px solid #f1f5f9; background:#fafbfc; display:flex; align-items:center; justify-content:space-between;">
            <h3 style="margin:0; font-size:1rem; font-weight:900; color:#0f172a; display:flex; align-items:center; gap:.5rem;">
                <i class="fas fa-sliders" style="color:#0284c7;"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'ترتيب وإدارة الصور الحالية' : 'Manage & Reorder Current Slides'); ?></span>
            </h3>
            <span style="font-size:.78rem; color:#64748b; font-weight:700;">
                <?php echo e(app()->getLocale() === 'ar' ? 'يمكنك إعادة ترتيب كل صورة أو حذفها بشكل مستقل' : 'Reorder or remove individual slides'); ?>

            </span>
        </div>

        <div style="padding:1.5rem;">
            <?php if(count($slides) > 0): ?>
                <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px, 1fr)); gap:1.25rem;">
                    <?php $__currentLoopData = $slides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div style="border:1.5px solid #e2e8f0; border-radius:16px; overflow:hidden; background:#f8fafc; display:flex; flex-direction:column;">
                        <div style="position:relative; aspect-ratio:1/1; background:#0b1f3a; overflow:hidden;">
                            <img src="<?php echo e($slide['url']); ?>" alt="Slide <?php echo e($idx + 1); ?>" style="width:100%; height:100%; object-fit:cover; display:block;">
                            <span style="position:absolute; top:10px; inset-inline-start:10px; background:rgba(7,31,58,0.82); color:#fff; font-size:.72rem; font-weight:800; padding:.22rem .6rem; border-radius:999px;">
                                #<?php echo e($idx + 1); ?> <?php echo e($slide['is_default'] ? (app()->getLocale() === 'ar' ? '• افتراضية' : '• Default') : ''); ?>

                            </span>
                        </div>
                        <div style="padding:.75rem; display:flex; align-items:center; justify-content:space-between; gap:.4rem; background:#fff;">
                            <div style="display:flex; gap:.35rem;">
                                <?php if($idx > 0): ?>
                                <form method="POST" action="<?php echo e(route('admin.site-settings.hero-image.move', ['locale' => app()->getLocale()])); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="index" value="<?php echo e($idx); ?>">
                                    <input type="hidden" name="direction" value="up">
                                    <button type="submit" title="<?php echo e(app()->getLocale() === 'ar' ? 'تقديم' : 'Move Up'); ?>" style="width:32px; height:32px; border-radius:8px; border:1px solid #cbd5e1; background:#f8fafc; color:#334155; cursor:pointer;">
                                        <i class="fas fa-arrow-up"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                                <?php if($idx < count($slides) - 1): ?>
                                <form method="POST" action="<?php echo e(route('admin.site-settings.hero-image.move', ['locale' => app()->getLocale()])); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="index" value="<?php echo e($idx); ?>">
                                    <input type="hidden" name="direction" value="down">
                                    <button type="submit" title="<?php echo e(app()->getLocale() === 'ar' ? 'تأخير' : 'Move Down'); ?>" style="width:32px; height:32px; border-radius:8px; border:1px solid #cbd5e1; background:#f8fafc; color:#334155; cursor:pointer;">
                                        <i class="fas fa-arrow-down"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>

                            <form method="POST" action="<?php echo e(route('admin.site-settings.hero-image.slide.destroy', ['locale' => app()->getLocale()])); ?>" onsubmit="return confirm('<?php echo e(app()->getLocale() === 'ar' ? 'حذف هذه الصورة من السلايدر؟' : 'Remove this slide?'); ?>');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <input type="hidden" name="index" value="<?php echo e($idx); ?>">
                                <button type="submit" style="height:32px; padding:0 .75rem; border-radius:8px; border:1px solid #fecdd3; background:#fff1f2; color:#be123c; font-weight:800; font-size:.78rem; cursor:pointer; display:inline-flex; align-items:center; gap:.35rem;">
                                    <i class="fas fa-trash-can"></i>
                                    <span><?php echo e(app()->getLocale() === 'ar' ? 'حذف' : 'Delete'); ?></span>
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div style="text-align:center; padding:2.5rem 1rem; color:#64748b;">
                    <i class="fas fa-images" style="font-size:2.5rem; color:#cbd5e1; margin-bottom:.75rem; display:block;"></i>
                    <div style="font-weight:800; font-size:.95rem; color:#334155;">
                        <?php echo e(app()->getLocale() === 'ar' ? 'لا توجد صور مضافة حالياً (الإطار الدائري مخفي في الواجهة)' : 'No slides currently active (circular frame is hidden)'); ?>

                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function showSelectedFileCount(input) {
    const hint = document.getElementById('selectedFilesHint');
    if (!hint || !input.files) return;
    if (input.files.length > 0) {
        hint.style.display = 'block';
        hint.textContent = '<?php echo e(app()->getLocale() === "ar" ? "تم اختيار " : "Selected "); ?>' + input.files.length + '<?php echo e(app()->getLocale() === "ar" ? " صورة جاهزة للرفع" : " image(s) ready to upload"); ?>';
    } else {
        hint.style.display = 'none';
    }
}

(function () {
    const slides = document.querySelectorAll('.admin-preview-slide');
    if (slides.length <= 1) return;
    let current = 0;
    setInterval(() => {
        slides[current].style.opacity = '0';
        current = (current + 1) % slides.length;
        slides[current].style.opacity = '1';
    }, 3500);
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views/admin/site-settings/index.blade.php ENDPATH**/ ?>