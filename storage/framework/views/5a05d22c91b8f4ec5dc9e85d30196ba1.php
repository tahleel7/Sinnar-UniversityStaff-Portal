

<?php
    $member = $member ?? $faculty ?? null;
    $qualifications = $qualifications ?? $member?->qualifications ?? collect();
    $employment = $employment ?? $member?->employmentHistories ?? collect();
    $publications = $publications ?? $member?->publications ?? collect();
    $projects = $projects ?? $member?->projects ?? collect();
    $identifiers = $identifiers ?? $member?->academicIdentifiers ?? collect();
?>

<?php $__env->startSection('title', (app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en) . ' — ' . (app()->getLocale() === 'ar' ? 'الملف الأكاديمي — كلية الفجر للعلوم والتكنولوجيا' : 'Academic Profile — Al Fajr College')); ?>
<?php $__env->startSection('meta_description', app()->getLocale() === 'ar' ? ($member->biography_ar ? Str::limit($member->biography_ar, 160) : 'الملف الأكاديمي لـ ' . $member->full_name_ar . ' بكلية الفجر للعلوم والتكنولوجيا.') : ($member->biography_en ? Str::limit($member->biography_en, 160) : 'Academic profile of ' . $member->full_name_en . ' at Al Fajr College of Science and Technology.')); ?>
<?php $__env->startSection('meta_keywords', (app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en) . ', ' . ($member->department?->name_ar ?? '') . ', كلية الفجر للعلوم والتكنولوجيا, باحث, أبحاث علمية, السودان'); ?>
<?php $__env->startSection('og_image', $member->photo_url); ?>
<?php $__env->startSection('og_type', 'profile'); ?>
<?php $__env->startSection('canonical', route('public.faculty.show', ['locale' => 'ar', 'slug' => $member->slug])); ?>

<?php $__env->startPush('head_meta'); ?>
    
    <meta name="citation_author" content="<?php echo e($member->full_name_en ?: $member->full_name_ar); ?>">
    <meta name="citation_author_institution" content="Al Fajr College of Science and Technology">
    <?php if($member->department): ?>
        <meta name="citation_author_department" content="<?php echo e($member->department->name_en ?: $member->department->name_ar); ?>">
    <?php endif; ?>
    <?php $__currentLoopData = $publications->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <meta name="citation_title" content="<?php echo e($pub->title_en ?: $pub->title_ar); ?>">
        <meta name="citation_publication_date" content="<?php echo e($pub->publication_year); ?>">
        <?php if($pub->journal_or_conference_name): ?>
            <meta name="citation_journal_title" content="<?php echo e($pub->journal_or_conference_name); ?>">
        <?php endif; ?>
        <?php if($pub->volume): ?>
            <meta name="citation_volume" content="<?php echo e($pub->volume); ?>">
        <?php endif; ?>
        <?php if($pub->issue): ?>
            <meta name="citation_issue" content="<?php echo e($pub->issue); ?>">
        <?php endif; ?>
        <?php if($pub->doi): ?>
            <meta name="citation_doi" content="<?php echo e($pub->doi); ?>">
        <?php endif; ?>
        <?php if($pub->repository_url || $pub->publisher_url): ?>
            <meta name="citation_pdf_url" content="<?php echo e($pub->repository_url ?: $pub->publisher_url); ?>">
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopPush(); ?>

<?php
    $personSchema = [
        '@type' => 'Person',
        '@id' => route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]) . '#person',
        'name' => $member->full_name_ar,
        'alternateName' => $member->full_name_en,
        'jobTitle' => $member->academicRank?->name_ar ?: $member->academicRank?->name_en,
        'worksFor' => [
            '@type' => 'CollegeOrUniversity',
            '@id' => 'https://fajr.edu.sd#university',
            'name' => 'كلية الفجر للعلوم والتكنولوجيا',
            'alternateName' => 'Al Fajr College of Science and Technology',
            'url' => 'https://fajr.edu.sd',
        ],
        'url' => route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]),
    ];

    if ($member->photo_url) {
        $personSchema['image'] = $member->photo_url;
    }
    if ($member->institutional_email) {
        $personSchema['email'] = 'mailto:' . $member->institutional_email;
    }
    if ($member->department) {
        $personSchema['worksFor']['department'] = [
            '@type' => 'Department',
            'name' => $member->department->name_ar,
            'alternateName' => $member->department->name_en,
        ];
    }
    $bioText = $member->biography_ar ?: $member->biography_en;
    if ($bioText) {
        $personSchema['description'] = Str::limit(strip_tags($bioText), 300);
    }
    $sameAsUrls = $identifiers->map(fn($id) => $id->link_url)->filter()->values()->all();
    if (!empty($sameAsUrls)) {
        $personSchema['sameAs'] = $sameAsUrls;
    }
    if ($qualifications->isNotEmpty()) {
        $personSchema['alumniOf'] = $qualifications->map(fn($q) => [
            '@type' => 'EducationalOrganization',
            'name' => $q->institution_ar ?: $q->institution_en,
        ])->all();
    }
    if ($member->researchInterests->isNotEmpty()) {
        $personSchema['knowsAbout'] = $member->researchInterests->pluck('name_ar')->filter()->values()->all();
    }

    $breadcrumbSchema = [
        '@type' => 'BreadcrumbList',
        '@id' => route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]) . '#breadcrumbs',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home',
                'item' => route('public.home', ['locale' => app()->getLocale()]),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => app()->getLocale() === 'ar' ? 'دليل أعضاء التدريس' : 'Faculty Directory',
                'item' => route('public.faculty.index', ['locale' => app()->getLocale()]),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en,
                'item' => route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]),
            ],
        ],
    ];

    $profilePageSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'ProfilePage',
                '@id' => route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]),
                'url' => route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $member->slug]),
                'name' => (app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en) . ' — ' . (app()->getLocale() === 'ar' ? 'الملف الأكاديمي' : 'Academic Profile'),
                'isPartOf' => [
                    '@type' => 'WebSite',
                    '@id' => route('public.home', ['locale' => app()->getLocale()]) . '#website',
                    'name' => app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology',
                    'url' => route('public.home', ['locale' => app()->getLocale()]),
                ],
                'mainEntity' => $personSchema,
            ],
            $breadcrumbSchema,
        ],
    ];
?>

<?php $__env->startPush('schema'); ?>
<script type="application/ld+json">
<?php echo json_encode($profilePageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>

</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/public-faculty-show.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<div class="profile-hero-banner">
    <?php echo $__env->make('partials.hero-shapes', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="container" style="position: relative; z-index: 3;">
        <div class="breadcrumbs" style="margin-bottom: 1.25rem;">
            <a href="<?php echo e(route('public.home', ['locale' => app()->getLocale()])); ?>"><i class="fas fa-home"></i> <?php echo e(app()->getLocale() === 'ar' ? 'الرئيسية' : 'Home'); ?></a>
            <i class="fas fa-chevron-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>" style="font-size:.65rem; opacity:.7;"></i>
            <a href="<?php echo e(route('public.faculty.index', ['locale' => app()->getLocale()])); ?>"><?php echo e(app()->getLocale() === 'ar' ? 'دليل أعضاء التدريس' : 'Faculty Directory'); ?></a>
            <i class="fas fa-chevron-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>" style="font-size:.65rem; opacity:.7;"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en); ?></span>
        </div>

        <div class="profile-hero-grid">
            <div class="profile-avatar-wrap">
                <img src="<?php echo e($member->photo_url); ?>"
                     alt="<?php echo e(app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en); ?>"
                     class="profile-avatar-img">
                <div class="profile-verified-badge" title="<?php echo e(app()->getLocale() === 'ar' ? 'عضو هيئة تدريس معتمد' : 'Verified Faculty Member'); ?>">
                    <i class="fas fa-check" style="font-size:.85rem;"></i>
                </div>
            </div>

            <div class="profile-hero-details">
                <h1 class="profile-hero-name">
                    <?php echo e(app()->getLocale() === 'ar' ? $member->full_name_ar : $member->full_name_en); ?>

                </h1>
                <div class="profile-hero-rank">
                    <i class="fas fa-award"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? $member->academicRank?->name_ar : $member->academicRank?->name_en); ?></span>
                </div>
                <div class="profile-hero-affiliation">
                    <i class="fas fa-university" style="color:var(--primary-gold);"></i>
                    <span>
                        <?php echo e(app()->getLocale() === 'ar' ? $member->department?->name_ar : $member->department?->name_en); ?>

                        &nbsp;—&nbsp;
                        <?php echo e(app()->getLocale() === 'ar' ? $member->department?->college?->name_ar : $member->department?->college?->name_en); ?>

                    </span>
                </div>

                <?php
                    $orderedIdentifiers = $identifiers->sortBy(function($id) {
                        $priority = [
                            'orcid' => 1,
                            'google_scholar' => 2,
                            'scopus' => 3,
                            'researchgate' => 4,
                            'linkedin' => 5,
                        ];
                        return $priority[$id->identifier_type] ?? 99;
                    });
                ?>

                <div class="profile-hero-actions-bar">
                    <?php if($member->cv_url): ?>
                        <div class="hero-cv-actions">
                            <a href="<?php echo e(route('public.faculty.cv.download', ['locale' => app()->getLocale(), 'slug' => $member->slug])); ?>" class="btn-hero-cv-download">
                                <i class="fas fa-file-pdf"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'تحميل السيرة الذاتية (CV)' : 'Download CV'); ?></span>
                                <i class="fas fa-arrow-down" style="font-size:0.75rem; opacity:0.85;"></i>
                            </a>
                            <a href="<?php echo e(route('public.faculty.cv.view', ['locale' => app()->getLocale(), 'slug' => $member->slug])); ?>" target="_blank" class="btn-hero-cv-view">
                                <i class="fas fa-eye"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة في المتصفح' : 'View in Browser'); ?></span>
                                <i class="fas fa-external-link-alt" style="font-size:0.7rem; opacity:0.75;"></i>
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if($orderedIdentifiers->isNotEmpty()): ?>
                        <?php if($member->cv_url): ?>
                            <div class="hero-actions-divider" aria-hidden="true"></div>
                        <?php endif; ?>
                        <div class="hero-identifiers-group" title="<?php echo e(app()->getLocale() === 'ar' ? 'المعرفات والحسابات الأكاديمية المعتمدة' : 'Verified Academic Profiles'); ?>">
                            <?php $__currentLoopData = $orderedIdentifiers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e($id->link_url ?: '#'); ?>"
                                   target="<?php echo e($id->link_url ? '_blank' : '_self'); ?>"
                                   rel="noopener noreferrer"
                                   class="hero-identifier-btn id-<?php echo e($id->identifier_type); ?>"
                                   title="<?php echo e($id->type_label); ?><?php echo e($id->identifier_value ? ' (' . $id->identifier_value . ')' : ''); ?>"
                                   aria-label="<?php echo e($id->type_label); ?>">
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
                                        <i class="fas fa-graduation-cap"></i>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php echo $__env->make('partials.hero-curve', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</div>


<section class="section-sm">
    <div class="container">
        <div class="profile-layout-grid">
            
            <aside class="profile-sidebar-rail">
                <div class="profile-nav-card">
                    <div class="profile-nav-title"><?php echo e(app()->getLocale() === 'ar' ? 'فهرس الملف الأكاديمي' : 'Profile Navigation'); ?></div>
                    <a href="#biography" class="profile-nav-item"><i class="fas fa-user-tie"></i> <?php echo e(app()->getLocale() === 'ar' ? 'السيرة الذاتية' : 'Biography'); ?></a>
                    <?php if($qualifications->isNotEmpty()): ?>
                        <a href="#qualifications" class="profile-nav-item"><i class="fas fa-graduation-cap"></i> <?php echo e(app()->getLocale() === 'ar' ? 'المؤهلات العلمية' : 'Qualifications'); ?></a>
                    <?php endif; ?>
                    <?php if($employment->isNotEmpty()): ?>
                        <a href="#employment" class="profile-nav-item"><i class="fas fa-briefcase"></i> <?php echo e(app()->getLocale() === 'ar' ? 'التجربة المهنية' : 'Employment'); ?></a>
                    <?php endif; ?>
                    <?php if($member->researchInterests->isNotEmpty()): ?>
                        <a href="#interests" class="profile-nav-item"><i class="fas fa-lightbulb"></i> <?php echo e(app()->getLocale() === 'ar' ? 'الاهتمامات البحثية' : 'Research Interests'); ?></a>
                    <?php endif; ?>
                    <?php if($publications->isNotEmpty()): ?>
                        <a href="#publications" class="profile-nav-item"><i class="fas fa-book-open"></i> <?php echo e(app()->getLocale() === 'ar' ? 'المنشورات العلمية' : 'Publications'); ?> (<?php echo e($publications->count()); ?>)</a>
                    <?php endif; ?>
                    <?php if($projects->isNotEmpty()): ?>
                        <a href="#projects" class="profile-nav-item"><i class="fas fa-project-diagram"></i> <?php echo e(app()->getLocale() === 'ar' ? 'المشاريع البحثية' : 'Projects'); ?></a>
                    <?php endif; ?>

                    <?php if($member->cv_url): ?>
                    <div class="sidebar-cv-box">
                        <a href="<?php echo e(route('public.faculty.cv.download', ['locale' => app()->getLocale(), 'slug' => $member->slug])); ?>" class="btn-sidebar-cv">
                            <i class="fas fa-file-pdf" style="color:#ef4444; font-size:1.15rem;"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'تحميل السيرة الذاتية (CV)' : 'Download CV'); ?></span>
                        </a>
                        <a href="<?php echo e(route('public.faculty.cv.view', ['locale' => app()->getLocale(), 'slug' => $member->slug])); ?>" target="_blank" class="btn-sidebar-cv" style="margin-top:0.45rem; background:#ffffff; color:#475569 !important; border-color:#e2e8f0;">
                            <i class="fas fa-eye" style="color:#0284c7;"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة في المتصفح' : 'View in Browser'); ?></span>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </aside>

            
            <main>
                
                <section id="biography" class="profile-content-card">
                    <div class="profile-card-head" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
                        <h2><i class="fas fa-user-tie"></i> <?php echo e(app()->getLocale() === 'ar' ? 'السيرة الذاتية ومعلومات الاتصال' : 'Biography & Contact Info'); ?></h2>
                        <?php if($member->cv_url): ?>
                            <div class="bio-cv-actions" style="display:flex; gap:0.5rem; align-items:center; flex-wrap:wrap;">
                                <a href="<?php echo e(route('public.faculty.cv.download', ['locale' => app()->getLocale(), 'slug' => $member->slug])); ?>" class="btn-sidebar-cv" style="width:auto; padding:0.45rem 1.15rem; font-size:0.84rem; border-radius:20px; white-space:nowrap;">
                                    <i class="fas fa-file-pdf" style="color:#ef4444;"></i>
                                    <span><?php echo e(app()->getLocale() === 'ar' ? 'تحميل السيرة الذاتية (CV)' : 'Download CV Document'); ?></span>
                                </a>
                                <a href="<?php echo e(route('public.faculty.cv.view', ['locale' => app()->getLocale(), 'slug' => $member->slug])); ?>" target="_blank" class="btn-sidebar-cv" style="width:auto; padding:0.45rem 1rem; font-size:0.84rem; border-radius:20px; background:#ffffff; color:#475569 !important; border-color:#e2e8f0; white-space:nowrap;">
                                    <i class="fas fa-eye" style="color:#0284c7;"></i>
                                    <span><?php echo e(app()->getLocale() === 'ar' ? 'معاينة' : 'View'); ?></span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="profile-card-body">
                        <?php if($member->biography_ar || $member->biography_en): ?>
                            <p class="profile-bio-text">
                                <?php echo e(app()->getLocale() === 'ar' ? ($member->biography_ar ?: $member->biography_en) : ($member->biography_en ?: $member->biography_ar)); ?>

                            </p>
                        <?php else: ?>
                            <div style="background:#f8fafc; border:1px dashed #cbd5e1; border-radius:12px; padding:1.25rem; text-align:center; color:#64748b; font-size:0.92rem; margin-bottom:1.5rem;">
                                <i class="fas fa-info-circle" style="color:#0284c7; margin-inline-end:0.4rem;"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'لم تتم إضافة النبذة التعريفية بعد.' : 'No biography added yet.'); ?></span>
                            </div>
                        <?php endif; ?>

                        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:1.25rem; padding-top:1.25rem; border-top:1px solid #edf2f7;">
                            <?php if($member->institutional_email): ?>
                            <div>
                                <div style="font-size:.78rem; font-weight:800; color:var(--primary-blue-mid); text-transform:uppercase; margin-bottom:.3rem;">
                                    <i class="fas fa-envelope"></i> <?php echo e(app()->getLocale() === 'ar' ? 'البريد المؤسسي' : 'Institutional Email'); ?>

                                </div>
                                <a href="mailto:<?php echo e($member->institutional_email); ?>" style="color:var(--primary-navy); font-weight:700; text-decoration:none;"><?php echo e($member->institutional_email); ?></a>
                            </div>
                            <?php endif; ?>

                            <?php if($member->specialization_id || $member->sub_specialization_ar || $member->sub_specialization_en): ?>
                            <div>
                                <div style="font-size:.78rem; font-weight:800; color:var(--primary-blue-mid); text-transform:uppercase; margin-bottom:.3rem;">
                                    <i class="fas fa-microscope"></i> <?php echo e(app()->getLocale() === 'ar' ? 'التخصص الدقيق المعتمد' : 'Specialization'); ?>

                                </div>
                                <span style="color:var(--text-dark); font-weight:800;">
                                    <?php echo e($member->specialization?->name ?? (app()->getLocale() === 'ar' ? $member->sub_specialization_ar : $member->sub_specialization_en)); ?>

                                </span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>

                
                <?php if($qualifications->isNotEmpty()): ?>
                <section id="qualifications" class="profile-content-card">
                    <div class="profile-card-head">
                        <h2><i class="fas fa-graduation-cap"></i> <?php echo e(app()->getLocale() === 'ar' ? 'المؤهلات والدرجات العلمية' : 'Academic Qualifications'); ?></h2>
                    </div>
                    <div class="profile-card-body">
                        <?php $__currentLoopData = $qualifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $qual): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="timeline-item-row">
                            <div class="timeline-icon-badge">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div style="flex:1;">
                                <div style="font-size:1.05rem; font-weight:800; color:var(--primary-navy);"><?php echo e($qual->degree_title); ?></div>
                                <div style="color:var(--primary-blue-mid); font-weight:700; font-size:.92rem; margin-top:.15rem;">
                                    <?php echo e(app()->getLocale() === 'ar' ? $qual->specialization_ar : ($qual->specialization_en ?: $qual->specialization_ar)); ?>

                                </div>
                                <div style="font-size:.85rem; color:var(--text-muted); margin-top:.35rem; display:flex; gap:1.25rem; flex-wrap:wrap;">
                                    <span><i class="fas fa-university" style="color:var(--primary-gold);"></i> <?php echo e(app()->getLocale() === 'ar' ? $qual->university_ar : ($qual->university_en ?: $qual->university_ar)); ?></span>
                                    <span><i class="fas fa-map-pin"></i> <?php echo e(app()->getLocale() === 'ar' ? $qual->country_ar : ($qual->country_en ?: $qual->country_ar)); ?></span>
                                    <span><i class="fas fa-calendar-alt"></i> <?php echo e($qual->graduation_year); ?></span>
                                </div>
                            </div>
                            <?php if($qual->is_verified): ?>
                                <div><span class="badge badge-verified"><i class="fas fa-check-circle"></i> <?php echo e(app()->getLocale() === 'ar' ? 'معتمد' : 'Verified'); ?></span></div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </section>
                <?php endif; ?>

                
                <?php if($employment->isNotEmpty()): ?>
                <section id="employment" class="profile-content-card">
                    <div class="profile-card-head">
                        <h2><i class="fas fa-briefcase"></i> <?php echo e(app()->getLocale() === 'ar' ? 'الخبرات والتجربة المهنية' : 'Employment & Career History'); ?></h2>
                    </div>
                    <div class="profile-card-body">
                        <?php $__currentLoopData = $employment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="timeline-item-row">
                            <div class="timeline-icon-badge" style="background:#fef3c7; color:#b45309;">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <div style="flex:1;">
                                <div style="font-size:1.05rem; font-weight:800; color:var(--primary-navy);">
                                    <?php echo e(app()->getLocale() === 'ar' ? $job->position_ar : ($job->position_en ?: $job->position_ar)); ?>

                                </div>
                                <div style="font-size:.92rem; color:var(--text-dark); margin-top:.15rem;">
                                    <?php echo e(app()->getLocale() === 'ar' ? $job->institution_ar : ($job->institution_en ?: $job->institution_ar)); ?>

                                </div>
                                <div style="font-size:.84rem; color:var(--text-muted); margin-top:.35rem; display:flex; align-items:center; gap:.5rem;">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span><?php echo e($job->start_date?->format('Y')); ?> – <?php echo e($job->is_current ? (app()->getLocale() === 'ar' ? 'حتى الآن' : 'Present') : ($job->end_date ? $job->end_date->format('Y') : 'Present')); ?></span>
                                    <?php if($job->is_current): ?>
                                        <span class="badge badge-verified" style="font-size:.72rem;"><?php echo e(app()->getLocale() === 'ar' ? 'الوظيفة الحالية' : 'Current Role'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </section>
                <?php endif; ?>

                
                <?php if($member->researchInterests->isNotEmpty()): ?>
                <section id="interests" class="profile-content-card">
                    <div class="profile-card-head">
                        <h2><i class="fas fa-lightbulb"></i> <?php echo e(app()->getLocale() === 'ar' ? 'الاهتمامات البحثية ومجالات التخصص' : 'Research Interests & Fields'); ?></h2>
                    </div>
                    <div class="profile-card-body">
                        <div style="display:flex; flex-wrap:wrap; gap:.6rem;">
                            <?php $__currentLoopData = $member->researchInterests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $interest): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="tag tag-navy" style="font-size:.92rem; padding:.45rem 1rem; border-radius:30px;">
                                    <i class="fas fa-atom" style="font-size:.75rem; color:var(--primary-gold);"></i>
                                    <?php echo e(app()->getLocale() === 'ar' ? $interest->name_ar : $interest->name_en); ?>

                                </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </section>
                <?php endif; ?>

                
                <?php if($publications->isNotEmpty()): ?>
                <section id="publications" class="profile-content-card">
                    <div class="profile-card-head">
                        <h2><i class="fas fa-book-open"></i> <?php echo e(app()->getLocale() === 'ar' ? 'الإنتاج العلمي والمنشورات' : 'Scholarly Publications'); ?></h2>
                        <span class="badge badge-verified"><?php echo e($publications->count()); ?> <?php echo e(app()->getLocale() === 'ar' ? 'أبحاث منشورة' : 'Publications'); ?></span>
                    </div>
                    <div class="profile-card-body">
                        <?php $__currentLoopData = $publications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="pub-item-card" style="margin-bottom:1.25rem; padding:1.25rem; border-radius:14px; border:1px solid #e2e8f0; background:#ffffff; box-shadow:0 2px 10px rgba(0,0,0,0.02);">
                            <div style="display:flex; align-items:center; justify-content:space-between; gap:.75rem; flex-wrap:wrap;">
                                <div style="display:flex; align-items:center; gap:.5rem;">
                                    <span class="tag tag-navy" style="background:#0f2942; color:#ffffff; font-weight:800; font-size:.76rem; border-radius:6px; padding:.25rem .7rem;">
                                        <?php echo e($pub->type_label); ?>

                                    </span>
                                </div>
                                <span style="font-size:1.15rem; font-weight:900; color:var(--primary-navy); background:#f0f5fa; padding:.15rem .7rem; border-radius:8px; border:1px solid #e2e8f0;">
                                    <?php echo e($pub->publication_year); ?>

                                </span>
                            </div>

                            <h3 style="font-size:1.12rem; font-weight:900; color:var(--primary-navy); line-height:1.45; margin-top:.45rem; margin-bottom:.4rem;">
                                <?php echo e(app()->getLocale() === 'ar' && $pub->title_ar ? $pub->title_ar : ($pub->title_en ?: $pub->title_ar)); ?>

                            </h3>

                            
                            <div style="font-size:.86rem; color:#0284c7; font-weight:800; display:flex; align-items:center; gap:.4rem; margin-bottom:.45rem; flex-wrap:wrap;">
                                <i class="fas fa-user-graduate" style="color:#0284c7;"></i>
                                <span><?php echo e($member->display_name); ?></span>
                                <span style="color:#94a3b8;">—</span>
                                <span style="color:#475569; font-weight:700;"><?php echo e($member->academicRank?->name_ar); ?></span>
                            </div>

                            <?php if($pub->journal_or_conference_name): ?>
                                <div style="font-size:.88rem; color:var(--text-muted); font-style:italic; margin-bottom:.45rem; display:flex; align-items:center; gap:.35rem;">
                                    <i class="fas fa-newspaper" style="font-size:.75rem; color:#0284c7;"></i>
                                    <span><?php echo e($pub->journal_or_conference_name); ?></span>
                                </div>
                            <?php endif; ?>

                            <div style="display:flex; align-items:center; gap:.5rem; margin-top:.6rem; flex-wrap:wrap;">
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
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </section>
                <?php endif; ?>

                
                <?php if($projects->isNotEmpty()): ?>
                <section id="projects" class="profile-content-card">
                    <div class="profile-card-head">
                        <h2><i class="fas fa-project-diagram"></i> <?php echo e(app()->getLocale() === 'ar' ? 'المشاريع والمنح البحثية' : 'Research Projects & Grants'); ?></h2>
                    </div>
                    <div class="profile-card-body">
                        <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="pub-item-card" style="margin-bottom:1.25rem;">
                            <div style="display:flex; align-items:center; gap:.5rem; flex-wrap:wrap;">
                                <span class="badge <?php if($project->status === 'ongoing'): ?> badge-pending <?php elseif($project->status === 'completed'): ?> badge-verified <?php else: ?> badge-draft <?php endif; ?>">
                                    <?php echo e($project->status_label); ?>

                                </span>
                                <?php if($project->pivot->role): ?>
                                    <span class="tag tag-navy"><?php echo e(ucfirst(str_replace('_', ' ', $project->pivot->role))); ?></span>
                                <?php endif; ?>
                            </div>
                            <h3 style="font-size:1.1rem; font-weight:800; color:var(--primary-navy);">
                                <?php echo e(app()->getLocale() === 'ar' && $project->title_ar ? $project->title_ar : $project->title_en); ?>

                            </h3>
                            <?php if($project->funding_source): ?>
                                <div style="font-size:.88rem; color:var(--text-muted);"><i class="fas fa-hand-holding-usd" style="color:var(--primary-gold);"></i> <?php echo e($project->funding_source); ?></div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </section>
                <?php endif; ?>
            </main>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php
    $schemaIdentifiers = $identifiers->where('identifier_type','orcid')->first();
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfilePage',
        'mainEntity' => array_filter([
            '@type' => 'Person',
            'name' => $member->full_name_en,
            'givenName' => $member->first_name_en,
            'familyName' => $member->last_name_en,
            'jobTitle' => $member->academicRank->name_en ?? '',
            'worksFor' => [
                '@type' => 'EducationalOrganization',
                'name' => 'Al Fajr College of Science and Technology',
                'url' => 'https://fajr.edu.sd/ar',
            ],
            'image' => $member->photo_url,
            'email' => $member->institutional_email ?: null,
            'identifier' => $schemaIdentifiers ? [
                '@type' => 'PropertyValue',
                'propertyID' => 'ORCID',
                'value' => $schemaIdentifiers->identifier_value,
            ] : null,
        ]),
    ];
?>
<script type="application/ld+json">
<?php echo json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?>

</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views/public/faculty/show.blade.php ENDPATH**/ ?>