

<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'دليل أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty Directory — Al Fajr College'); ?>
<?php $__env->startSection('meta_description', app()->getLocale() === 'ar' ? 'تصفح نخبة أعضاء هيئة التدريس والباحثين في كلية الفجر للعلوم والتكنولوجيا، وتعرف على تخصصاتهم وإنتاجهم الأكاديمي المعتمد.' : 'Browse the faculty members and researchers of Al Fajr College of Science and Technology, their academic specializations and publications.'); ?>
<?php $__env->startSection('meta_keywords', 'دليل أعضاء التدريس, أساتذة كلية الفجر, باحثين كلية الفجر, Al Fajr Faculty, Faculty Directory, Professors, Researchers'); ?>
<?php $__env->startSection('canonical', route('public.faculty.index', ['locale' => 'ar'])); ?>

<?php
    $facultyIndexSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => app()->getLocale() === 'ar' ? 'دليل أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty Directory — Al Fajr College of Science and Technology',
        'url' => route('public.faculty.index', ['locale' => app()->getLocale()]),
        'description' => app()->getLocale() === 'ar' ? 'تصفح نخبة أعضاء هيئة التدريس والباحثين في كلية الفجر للعلوم والتكنولوجيا.' : 'Browse the faculty members and researchers of Al Fajr College.',
        'mainEntity' => [
            '@type' => 'ItemList',
            'numberOfItems' => method_exists($faculty, 'total') ? $faculty->total() : $faculty->count(),
            'itemListElement' => $faculty->values()->map(fn($m, $idx) => [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'url' => route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $m->slug]),
                'name' => app()->getLocale() === 'ar' ? $m->full_name_ar : $m->full_name_en,
            ])->all(),
        ],
    ];
?>

<?php $__env->startPush('schema'); ?>
<script type="application/ld+json">
<?php echo json_encode($facultyIndexSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>

</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/public-faculty.css')); ?>?v=<?php echo e(filemtime(public_path('css/public-faculty.css'))); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<div class="faculty-hero-banner">
    <?php echo $__env->make('partials.hero-shapes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div class="container" style="max-width: 1560px; padding: 0 2.5rem;">
        <div class="faculty-hero-content">
            
            <div class="faculty-breadcrumbs-pill">
                <a href="<?php echo e(route('public.home', ['locale' => app()->getLocale()])); ?>">
                    <i class="fas fa-home"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home'); ?></span>
                </a>
                <i class="fas fa-chevron-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>" style="font-size:0.65rem; opacity:0.7;"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'دليل أعضاء هيئة التدريس' : 'Faculty Directory'); ?></span>
            </div>

            <h1 class="faculty-hero-title">
                <?php echo e(app()->getLocale() === 'ar' ? 'دليل أعضاء هيئة التدريس' : 'Faculty & Researchers'); ?>

                <span class="title-highlight-cyan"><?php echo e(app()->getLocale() === 'ar' ? 'والباحثين' : 'Directory'); ?></span>
            </h1>
        </div>
    </div>

    <?php echo $__env->make('partials.hero-curve', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>


<section style="background-color: #f8fafc; padding-bottom: 5rem;">
    <div class="container" style="max-width: 1560px; padding: 0 2.5rem;">
        
        
        <div class="search-wrapper-luxury">
            <form method="GET" action="<?php echo e(route('public.faculty.index', ['locale' => app()->getLocale()])); ?>" id="filterForm">
                <input type="hidden" name="locale" value="<?php echo e(app()->getLocale()); ?>">
                <div class="search-row-luxury">
                    <div class="search-input-group">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                               placeholder="<?php echo e(app()->getLocale() === 'ar' ? 'ابحث بالاسم، التخصص الدقيق، أو البرنامج الأكاديمي...' : 'Search by name, specialization, or program...'); ?>"
                               class="search-input-luxury" autocomplete="off">
                    </div>

                    <select name="department" class="search-select-luxury" onchange="document.getElementById('filterForm').submit()">
                        <option value=""><?php echo e(app()->getLocale() === 'ar' ? 'جميع البرامج الأكاديمية' : 'All Academic Programs'); ?></option>
                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($dept->slug); ?>" <?php echo e(request('department') == $dept->slug ? 'selected' : ''); ?>>
                                <?php echo e(app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <select name="rank" class="search-select-luxury" onchange="document.getElementById('filterForm').submit()">
                        <option value=""><?php echo e(app()->getLocale() === 'ar' ? 'جميع الرتب الأكاديمية' : 'All Academic Ranks'); ?></option>
                        <?php $__currentLoopData = $ranks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($rank->slug); ?>" <?php echo e(request('rank') == $rank->slug ? 'selected' : ''); ?>>
                                <?php echo e(app()->getLocale() === 'ar' ? $rank->name_ar : $rank->name_en); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <button type="submit" class="btn-filter-luxury">
                        <i class="fas fa-filter"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'تصفية' : 'Filter'); ?></span>
                    </button>

                    <?php if(request('search') || request('department') || request('rank')): ?>
                        <a href="<?php echo e(route('public.faculty.index', ['locale' => app()->getLocale()])); ?>" class="btn-reset-luxury">
                            <i class="fas fa-undo"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'إعادة تعيين' : 'Reset'); ?></span>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:.75rem;">
            <div style="color:#071527; font-size:1.02rem; font-weight:800; display:flex; align-items:center; gap:.55rem;">
                <i class="fas fa-user-check" style="color:#0284c7;"></i>
                <span>
                    <?php echo e(app()->getLocale() === 'ar'
                        ? "عرض ({$faculty->total()}) عضو هيئة تدريس معتمد"
                        : "Showing ({$faculty->total()}) verified faculty members"); ?>

                </span>
            </div>

            <?php if(request('search') || request('department') || request('rank')): ?>
            <div style="font-size:0.85rem; color:#64748b; font-weight:700;">
                <i class="fas fa-filter" style="color:#0284c7;"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'تم تطبيق معايير التصفية' : 'Filtered results active'); ?></span>
            </div>
            <?php endif; ?>
        </div>

        
        <?php if($faculty->isEmpty()): ?>
            <div style="text-align:center; padding:4.5rem 2rem; background:#ffffff; border:1.5px dashed #cbd5e1; border-radius:22px; box-shadow:0 8px 24px rgba(11,31,58,0.04);">
                <div style="font-size:3.5rem; margin-bottom:1rem; color:#94a3b8;"><i class="fas fa-search"></i></div>
                <h3 style="color:#071527; font-weight:800; margin-bottom:.5rem;"><?php echo e(app()->getLocale() === 'ar' ? 'لا توجد نتائج مطابقة لبحثك' : 'No matching results found'); ?></h3>
                <p style="color:#64748b; margin-bottom:1.5rem;"><?php echo e(app()->getLocale() === 'ar' ? 'يرجى تجربة كلمات بحث أخرى أو إزالة الفلاتر.' : 'Try adjusting your filters or search keywords.'); ?></p>
                <a href="<?php echo e(route('public.faculty.index', ['locale' => app()->getLocale()])); ?>" class="btn-filter-luxury">
                    <i class="fas fa-undo"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'عرض جميع الأساتذة' : 'View All Faculty'); ?></span>
                </a>
            </div>
        <?php else: ?>
            <div class="faculty-cards-grid-modern">
                <?php $__currentLoopData = $faculty; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="faculty-member-card-luxury">
                    
                    <div class="member-top-banner">
                        <div class="member-photo-frame">
                            <img src="<?php echo e($member->photo_url); ?>" alt="<?php echo e($member->full_name); ?>" class="member-photo-circle" loading="lazy" decoding="async">
                            <span class="member-verified-badge" title="<?php echo e(app()->getLocale() === 'ar' ? 'عضو معتمد' : 'Verified Faculty'); ?>">
                                <i class="fas fa-check"></i>
                            </span>
                        </div>

                        <h3 class="member-name-text"><?php echo e($member->full_name); ?></h3>

                        <?php if($member->academicRank): ?>
                        <div>
                            <span class="member-rank-badge">
                                <i class="fas fa-award" style="margin-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>: 4px; color:#0284c7;"></i>
                                <?php echo e(app()->getLocale() === 'ar' ? $member->academicRank?->name_ar : $member->academicRank?->name_en); ?>

                            </span>
                        </div>
                        <?php endif; ?>

                        <div class="member-dept-label">
                            <i class="fas fa-university" style="font-size:.78rem; color:#0284c7;"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? $member->department?->name_ar : $member->department?->name_en); ?></span>
                        </div>
                    </div>

                    
                    <div class="member-info-content">
                        <?php if($member->sub_specialization): ?>
                        <div class="member-spec-line">
                            <i class="fas fa-brain" style="color:#0284c7; font-size:.82rem;"></i>
                            <span><?php echo e($member->sub_specialization); ?></span>
                        </div>
                        <?php endif; ?>

                        <?php if($member->researchInterests->isNotEmpty()): ?>
                        <div class="member-pills-row">
                            <?php $__currentLoopData = $member->researchInterests->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="tag-badge-pill"><?php echo e(app()->getLocale() === 'ar' ? $interest->name_ar : $interest->name_en); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php endif; ?>

                        
                        <?php if($member->academicIdentifiers->isNotEmpty()): ?>
                        <div class="member-identifiers-circles">
                            <?php $__currentLoopData = $member->academicIdentifiers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e($id->link_url ?: route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug])); ?>" 
                               target="<?php echo e($id->link_url ? '_blank' : '_self'); ?>" 
                               rel="noopener noreferrer" 
                               class="btn-identifier-circle id-<?php echo e($id->identifier_type); ?>" 
                               title="<?php echo e($id->type_label); ?>">
                                <?php if($id->identifier_type === 'orcid'): ?>
                                    <i class="fab fa-orcid"></i>
                                <?php elseif($id->identifier_type === 'google_scholar'): ?>
                                    <i class="fab fa-google"></i>
                                <?php elseif($id->identifier_type === 'researchgate'): ?>
                                    <i class="fab fa-researchgate"></i>
                                <?php elseif($id->identifier_type === 'scopus'): ?>
                                    <i class="fas fa-atom"></i>
                                <?php elseif($id->identifier_type === 'linkedin'): ?>
                                    <i class="fab fa-linkedin-in"></i>
                                <?php else: ?>
                                    <i class="fas fa-link"></i>
                                <?php endif; ?>
                            </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php endif; ?>

                        <div class="member-box-bottom">
                            <span class="member-stat-pub">
                                <i class="fas fa-file-lines"></i>
                                <span><?php echo e($member->publications->count()); ?> <?php echo e(app()->getLocale() === 'ar' ? 'بحث موثق' : 'Publications'); ?></span>
                            </span>

                            <a href="<?php echo e(route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug])); ?>" class="btn-view-profile">
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'عرض الملف' : 'View Profile'); ?></span>
                                <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>" style="font-size:.75rem;"></i>
                            </a>

                            <?php $orcid = $member->academicIdentifiers->where('identifier_type', 'orcid')->first(); ?>
                            <?php if($orcid && $orcid->url): ?>
                            <a href="<?php echo e($orcid->url); ?>" target="_blank" rel="noopener noreferrer" title="ORCID" class="btn-orcid-icon">
                                <i class="fab fa-orcid"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <div style="margin-top: 3.5rem; display:flex; justify-content:center;">
                <?php echo e($faculty->withQueryString()->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\public\faculty\index.blade.php ENDPATH**/ ?>