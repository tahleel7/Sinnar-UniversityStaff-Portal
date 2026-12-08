<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'المنشورات والأبحاث العلمية — بوابة أعضاء هيئة التدريس' : 'My Publications — Faculty Portal'); ?>

<?php $__env->startSection('content'); ?>
<div style="max-width:1400px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-book-open" style="color:var(--primary-gold);"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'منشوراتي وأبحاثي العلمية' : 'My Research Publications'); ?></span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'إدارة وتوثيق المقالات المحكمة، أوراق المؤتمرات، والكتب العلمية.' : 'Add, document, and manage your journal articles, conference papers, and books.'); ?>

            </p>
        </div>
        <a href="<?php echo e(route('faculty.publications.create', ['locale' => app()->getLocale()])); ?>" class="btn btn-navy" style="border-radius:12px; font-weight:800; display:inline-flex; align-items:center; gap:.5rem; padding:.7rem 1.4rem;">
            <i class="fas fa-plus"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'إضافة منشور جديد' : 'Add Publication'); ?></span>
        </a>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $publications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="fajr-card" style="margin-bottom:1.25rem; border-radius:16px; border:1px solid #e2e8f0; background:#ffffff; box-shadow:0 3px 12px rgba(0,0,0,0.03); transition:all .2s;">
        <div class="fajr-card-body" style="padding:1.4rem; display:flex; align-items:flex-start; justify-content:space-between; gap:1.25rem; flex-wrap:wrap;">
            <div style="flex:1; min-width:260px;">
                
                
                <div style="display:flex; align-items:center; gap:.6rem; margin-bottom:.5rem; flex-wrap:wrap;">
                    <span class="tag tag-navy" style="background:#0f2942; color:#ffffff; font-weight:800; font-size:.76rem; border-radius:6px; padding:.25rem .7rem;">
                        <?php echo e($pub->type_label); ?>

                    </span>
                    <span style="font-size:.85rem; font-weight:800; color:var(--primary-navy); background:#f0f5fa; padding:.2rem .65rem; border-radius:6px; border:1px solid #e2e8f0;">
                        <?php echo e($pub->publication_year); ?>

                    </span>
                </div>

                
                <h2 style="font-size:1.18rem; font-weight:900; color:var(--primary-navy); line-height:1.45; margin-bottom:.45rem;">
                    <?php echo e(app()->getLocale() === 'ar' && $pub->title_ar ? $pub->title_ar : ($pub->title_en ?: $pub->title_ar)); ?>

                </h2>

                
                <div style="font-size:.88rem; color:#0284c7; font-weight:800; display:flex; align-items:center; gap:.45rem; margin-bottom:.45rem; flex-wrap:wrap;">
                    <i class="fas fa-user-graduate" style="color:#0284c7;"></i>
                    <span><?php echo e($faculty->display_name); ?></span>
                    <span style="color:#94a3b8;">—</span>
                    <span style="color:#475569; font-weight:700;"><?php echo e($faculty->academicRank?->name_ar); ?></span>
                    <?php if($faculty->department): ?>
                        <span style="color:#94a3b8;">·</span>
                        <span style="color:#64748b; font-weight:600;"><?php echo e($faculty->department->name_ar); ?></span>
                    <?php endif; ?>
                </div>

                
                <?php if($pub->journal_or_conference_name): ?>
                    <div style="font-size:.88rem; color:var(--text-muted); font-style:italic; margin-bottom:.45rem; display:flex; align-items:center; gap:.4rem;">
                        <i class="fas fa-newspaper" style="font-size:.8rem; color:#0284c7;"></i>
                        <span><?php echo e($pub->journal_or_conference_name); ?></span>
                    </div>
                <?php endif; ?>

                
                <div style="display:flex; align-items:center; gap:.65rem; margin-top:.6rem; flex-wrap:wrap;">
                    <?php if($pub->doi): ?>
                        <a href="https://doi.org/<?php echo e($pub->doi); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm" style="font-size:.78rem; font-weight:800; border-radius:8px; padding:.3rem .75rem; display:inline-flex; align-items:center; gap:.35rem;">
                            <i class="fas fa-external-link-alt" style="font-size:.7rem;"></i>
                            <span>DOI: <?php echo e($pub->doi); ?></span>
                        </a>
                    <?php endif; ?>

                    <?php if($pub->publisher_url): ?>
                        <a href="<?php echo e($pub->publisher_url); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm" style="font-size:.78rem; font-weight:800; border-radius:8px; padding:.3rem .75rem; display:inline-flex; align-items:center; gap:.35rem;">
                            <i class="fas fa-link" style="font-size:.7rem;"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'رابط البحث' : 'View Paper'); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            
            <div style="display:flex; align-items:center; gap:.5rem;">
                <a href="<?php echo e(route('faculty.publications.edit', ['locale' => app()->getLocale(), 'publication' => $pub->id])); ?>" class="btn btn-outline btn-sm" style="border-radius:10px; padding:.45rem .85rem;" title="<?php echo e(app()->getLocale() === 'ar' ? 'تعديل' : 'Edit'); ?>">
                    <i class="fas fa-edit"></i>
                </a>
                
                
                <button type="button" 
                        onclick="openDeletePubModal('<?php echo e(route('faculty.publications.destroy', ['locale' => app()->getLocale(), 'publication' => $pub->id])); ?>', '<?php echo e(addslashes($pub->title)); ?>', '<?php echo e($pub->publication_year); ?>')" 
                        class="btn btn-outline btn-sm" 
                        style="color:#dc2626; border-color:#fecaca; background:#fff5f5; border-radius:10px; padding:.45rem .85rem;" 
                        title="<?php echo e(app()->getLocale() === 'ar' ? 'حذف' : 'Delete'); ?>">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="fajr-card" style="text-align:center; padding:3.5rem 2rem; border-radius:20px;">
        <div style="font-size:3.5rem; margin-bottom:1rem; color:var(--primary-gold);"><i class="fas fa-book-open"></i></div>
        <h3 style="font-size:1.25rem; font-weight:800; color:var(--primary-navy); margin-bottom:.5rem;"><?php echo e(app()->getLocale() === 'ar' ? 'لم تُضف أي أبحاث أو منشورات بعد' : 'No publications registered yet'); ?></h3>
        <p style="color:var(--text-muted); margin-bottom:1.5rem;"><?php echo e(app()->getLocale() === 'ar' ? 'ابدأ بتوثيق أبحاثك المحكّمة وأوراق المؤتمرات في بوابتك.' : 'Add your published journal articles and conference papers.'); ?></p>
        <a href="<?php echo e(route('faculty.publications.create', ['locale' => app()->getLocale()])); ?>" class="btn btn-navy" style="border-radius:12px; font-weight:800;">
            <i class="fas fa-plus"></i> <?php echo e(app()->getLocale() === 'ar' ? 'إضافة أول بحث' : 'Add First Publication'); ?>

        </a>
    </div>
    <?php endif; ?>

    <?php if($publications->hasPages()): ?>
    <div style="margin-top:2.5rem; display:flex; justify-content:center;">
        <?php echo e($publications->withQueryString()->links()); ?>

    </div>
    <?php endif; ?>
</div>


<div id="deletePubModal" style="display:none; position:fixed; inset:0; z-index:99999; background:rgba(7, 21, 39, 0.72); backdrop-filter:blur(8px); align-items:center; justify-content:center; padding:1.25rem;">
    <div style="background:#ffffff; border-radius:24px; max-width:500px; width:100%; box-shadow:0 25px 60px rgba(0,0,0,0.35); border:1.5px solid #fecaca; overflow:hidden; position:relative; animation:modalPopIn .2s ease-out;">
        
        
        <button type="button" onclick="closeDeletePubModal()" style="position:absolute; top:16px; <?php echo e(app()->getLocale() === 'ar' ? 'left:16px' : 'right:16px'); ?>; width:36px; height:36px; border-radius:50%; background:#f1f5f9; border:none; color:#64748b; font-size:1.25rem; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#e2e8f0'; this.style.color='#0f172a'" onmouseout="this.style.background='#f1f5f9'; this.style.color='#64748b'">&times;</button>

        
        <div style="height:6px; background:linear-gradient(90deg, #dc2626 0%, #ef4444 50%, #f87171 100%);"></div>

        <div style="padding:2.2rem 2rem 1.75rem; text-align:center;">
            
            
            <div style="width:76px; height:76px; border-radius:50%; background:#fef2f2; border:3px solid #fecaca; color:#dc2626; font-size:2rem; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; box-shadow:0 8px 24px rgba(220,38,38,0.2);">
                <i class="fas fa-trash-can"></i>
            </div>

            <h3 style="font-size:1.3rem; font-weight:900; color:#071527; margin:0 0 .45rem 0;">
                <?php echo e(app()->getLocale() === 'ar' ? 'تأكيد حذف المنشور العلمي' : 'Confirm Publication Deletion'); ?>

            </h3>

            <p style="color:#64748b; font-size:.88rem; line-height:1.6; margin:0 0 1.25rem 0;">
                <?php echo e(app()->getLocale() === 'ar' 
                    ? 'هل أنت متأكد من رغبتك في حذف هذا المنشور نهائياً من سجلك الأكاديمي؟ لا يمكن التراجع عن هذا الإجراء.' 
                    : 'Are you sure you want to permanently delete this publication from your academic record? This action cannot be undone.'); ?>

            </p>

            
            <div style="text-align:<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>; background:#fff1f2; border:1.5px solid #fecdd3; border-radius:14px; padding:1rem 1.25rem; margin-bottom:1.5rem;">
                <div style="font-size:.74rem; font-weight:800; color:#e11d48; margin-bottom:.3rem; display:flex; align-items:center; gap:.4rem;">
                    <i class="fas fa-book-open"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'عنوان المنشور المراد حذفه:' : 'Publication Title:'); ?></span>
                </div>
                <div id="delPubTitle" style="font-size:.92rem; color:#9f1239; font-weight:900; line-height:1.5;"></div>
            </div>

            
            <form id="deletePubForm" method="POST" action="">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>

                <div style="display:flex; align-items:center; gap:1rem; justify-content:center;">
                    <button type="button" onclick="closeDeletePubModal()" class="btn btn-outline" style="border-radius:12px; padding:.75rem 1.6rem; font-weight:800; border-color:#cbd5e1; color:#475569; cursor:pointer;">
                        <?php echo e(app()->getLocale() === 'ar' ? 'تراجع / إلغاء' : 'Cancel'); ?>

                    </button>
                    
                    <button type="submit" class="btn" style="background:linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color:#ffffff; font-weight:900; font-size:.92rem; padding:.75rem 1.8rem; border-radius:12px; border:none; box-shadow:0 6px 18px rgba(220,38,38,0.35); cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; transition:all .2s;">
                        <i class="fas fa-trash-can"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'تأكيد الحذف نهائياً' : 'Yes, Delete'); ?></span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>



<script>
    function openDeletePubModal(actionUrl, title, year) {
        const form = document.getElementById('deletePubForm');
        const titleBox = document.getElementById('delPubTitle');
        const modal = document.getElementById('deletePubModal');

        if (form) form.action = actionUrl;
        if (titleBox) {
            titleBox.textContent = title + (year ? ' (' + year + ')' : '');
        }

        if (modal) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
    }

    function closeDeletePubModal() {
        const modal = document.getElementById('deletePubModal');
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }

    // Close on background click
    document.getElementById('deletePubModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeDeletePubModal();
    });

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeDeletePubModal();
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.faculty', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\faculty\publications\index.blade.php ENDPATH**/ ?>