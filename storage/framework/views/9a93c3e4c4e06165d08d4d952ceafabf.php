

<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology'); ?>
<?php $__env->startSection('meta_description', app()->getLocale() === 'ar' ? 'المنصة الرسمية المعتمدة لأعضاء هيئة التدريس والباحثين بكلية الفجر للعلوم والتكنولوجيا. تصفح الملفات الأكاديمية والإنتاج العلمي والأبحاث المحكمة والمشاريع.' : 'Official Faculty & Researchers Portal at Al Fajr College of Science and Technology. Explore verified academic profiles, scholarly publications, and research projects.'); ?>
<?php $__env->startSection('meta_keywords', 'كلية الفجر للعلوم والتكنولوجيا, دليل أعضاء هيئة التدريس, أبحاث علمية, باحثين, السودان, تصنيف الجامعات, Webometrics, QS, Al Fajr College of Science and Technology, Faculty Portal, Researchers'); ?>
<?php $__env->startSection('canonical', route('public.home', ['locale' => 'ar'])); ?>

<?php
    $homeSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'CollegeOrUniversity',
                '@id' => 'https://fajr.edu.sd#university',
                'name' => 'كلية الفجر للعلوم والتكنولوجيا',
                'alternateName' => [
                    'Al Fajr College of Science and Technology',
                    'Al-Fajr College',
                    'كلية الفجر',
                ],
                'url' => 'https://fajr.edu.sd',
                'logo' => asset('images/fajr-logo.png'),
                'sameAs' => [
                    'https://www.facebook.com/fajrcollege',
                    'http://sjhs.fajr.edu.sd/index.php/sjhs',
                    'https://el.fajr.edu.sd/',
                ],
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressCountry' => 'SD',
                    'addressLocality' => 'Khartoum',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => route('public.home', ['locale' => app()->getLocale()]) . '#website',
                'url' => route('public.home', ['locale' => app()->getLocale()]),
                'name' => app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College of Science and Technology',
                'publisher' => [
                    '@id' => 'https://fajr.edu.sd#university',
                ],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => [
                        '@type' => 'EntryPoint',
                        'urlTemplate' => route('public.faculty.index', ['locale' => app()->getLocale()]) . '?search={search_term_string}',
                    ],
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            [
                '@type' => 'Periodical',
                '@id' => 'http://sjhs.fajr.edu.sd/index.php/sjhs#journal',
                'name' => 'Sudan Journal of Health Sciences',
                'alternateName' => 'مجلة السودان للعلوم الصحية',
                'url' => 'http://sjhs.fajr.edu.sd/index.php/sjhs',
                'publisher' => [
                    '@id' => 'https://fajr.edu.sd#university',
                ],
                'inLanguage' => ['ar', 'en'],
                'isAccessibleForFree' => true,
                'sameAs' => 'http://sjhs.fajr.edu.sd/index.php/sjhs',
            ],
        ],
    ];
?>

<?php $__env->startPush('schema'); ?>
<script type="application/ld+json">
<?php echo json_encode($homeSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>

</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
    <?php if(!empty($heroCircularImageUrl)): ?>
    <link rel="preload" as="image" href="<?php echo e($heroCircularImageUrl); ?>" fetchpriority="high">
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/public-home.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<section class="hero-wave-wrapper">
    <div class="hero-wave-container <?php echo e(empty($heroCircularImageUrl) ? 'hero-no-image' : ''); ?>">
        
        <div class="hero-text-content">
            <h1 class="hero-main-title">
                <span class="hero-title-light"><?php echo e(app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس' : 'Faculty & Researchers'); ?></span>
                <span class="hero-title-gradient"><?php echo e(app()->getLocale() === 'ar' ? 'والباحثين المعتمدين' : 'Official Portal'); ?></span>
            </h1>

            <p class="hero-sub-title">
                <?php echo e(app()->getLocale() === 'ar'
                    ? 'اكتشف الكفاءات الأكاديمية وتصفح الملفات الشخصية المعتمدة للأساتذة والباحثين، واستعرض الإنتاج العلمي والمشاريع البحثية لمجتمع كلية الفجر للعلوم والتكنولوجيا.'
                    : 'Discover academic competencies, browse verified faculty & researcher profiles, and explore scholarly publications of our academic community.'); ?>

            </p>

            <div class="hero-cta-buttons">
                <a href="<?php echo e(route('public.faculty.index', ['locale' => app()->getLocale()])); ?>" class="btn-cta-gold">
                    <i class="fas fa-user-friends"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'تصفح دليل الأساتذة' : 'Browse Faculty Directory'); ?></span>
                </a>
                <a href="<?php echo e(route('public.publications.index', ['locale' => app()->getLocale()])); ?>" class="btn-cta-outline">
                    <i class="fas fa-book-open"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Research & Publications'); ?></span>
                </a>
            </div>
        </div>

        <?php
            $slidesList = !empty($heroSlides) ? $heroSlides : (!empty($heroCircularImageUrl) ? [$heroCircularImageUrl] : []);
        ?>
        <?php if(!empty($slidesList)): ?>
        
        <div class="hero-circular-frame-wrap">
            
            <div class="hero-circular-portal" id="heroCircularPortal">
                <?php $__currentLoopData = $slidesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sIdx => $slideUrl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <img src="<?php echo e($slideUrl); ?>"
                     alt="<?php echo e(app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty Members & Researchers — Al Fajr College of Science and Technology'); ?>"
                     class="hero-slide-img <?php echo e($sIdx === 0 ? 'is-active' : ''); ?>"
                     <?php if($sIdx === 0): ?> fetchpriority="high" <?php else: ?> loading="lazy" <?php endif; ?>>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <?php if(count($slidesList) > 1): ?>
            <div class="hero-slider-dots" id="heroSliderDots" aria-label="<?php echo e(app()->getLocale() === 'ar' ? 'التنقل بين الصور' : 'Slide navigation'); ?>">
                <?php $__currentLoopData = $slidesList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sIdx => $slideUrl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button type="button"
                        class="hero-slider-dot <?php echo e($sIdx === 0 ? 'is-active' : ''); ?>"
                        data-slide-index="<?php echo e($sIdx); ?>"
                        aria-label="<?php echo e(($sIdx + 1)); ?>"></button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    
    <div class="hero-curved-wave">
        <svg viewBox="0 0 1440 95" preserveAspectRatio="none">
            
            <path class="wave-accent-stroke" d="M0,60 C400,90 900,10 1440,70 L1440,95 L0,95 Z"></path>
            
            <path class="wave-fill-bg" d="M0,64 C400,94 900,14 1440,74 L1440,95 L0,95 Z"></path>
        </svg>
    </div>
</section>


<section class="metric-cards-section">
    <div class="metrics-grid-row">
        
        <a href="<?php echo e(route('public.departments.index', ['locale' => app()->getLocale()])); ?>" class="quick-gateway-card card-gold">
            <div class="card-accent-bar"></div>
            <div class="gateway-icon-box">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="gateway-stat-num" data-count="<?php echo e($stats['departments'] ?? 5); ?>">0</div>
            <h3 class="gateway-title"><?php echo e(app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs'); ?></h3>
            <span class="gateway-action-btn">
                <span><?php echo e(app()->getLocale() === 'ar' ? 'استكشف البرامج' : 'Explore Programs'); ?></span>
                <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>"></i>
            </span>
        </a>

        
        <a href="<?php echo e(route('public.faculty.index', ['locale' => app()->getLocale()])); ?>" class="quick-gateway-card card-blue">
            <div class="card-accent-bar"></div>
            <div class="gateway-icon-box">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="gateway-stat-num" data-count="<?php echo e($stats['faculty'] ?? 2); ?>">0</div>
            <h3 class="gateway-title"><?php echo e(app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس' : 'Faculty Members'); ?></h3>
            <span class="gateway-action-btn">
                <span><?php echo e(app()->getLocale() === 'ar' ? 'تصفح الدليل الأكاديمي' : 'Browse Directory'); ?></span>
                <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>"></i>
            </span>
        </a>

        
        <a href="<?php echo e(route('public.publications.index', ['locale' => app()->getLocale()])); ?>" class="quick-gateway-card card-amber">
            <div class="card-accent-bar"></div>
            <div class="gateway-icon-box">
                <i class="fas fa-microscope"></i>
            </div>
            <div class="gateway-stat-num" data-count="<?php echo e($stats['publications'] ?? 3); ?>">0</div>
            <h3 class="gateway-title"><?php echo e(app()->getLocale() === 'ar' ? 'أبحاث ومنشورات محكمة' : 'Scholarly Publications'); ?></h3>
            <span class="gateway-action-btn">
                <span><?php echo e(app()->getLocale() === 'ar' ? 'دليل الأبحاث والمجلة' : 'Explore Research'); ?></span>
                <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>"></i>
            </span>
        </a>
    </div>
</section>


<section class="home-band home-band-soft">
<div class="container" style="max-width:1560px; padding:0 2.5rem;">
    
    <div class="portal-section-header">
        <span class="portal-section-tag"><?php echo e(app()->getLocale() === 'ar' ? 'نخبة الكفاءات' : 'Faculty Competencies'); ?></span>
        <h2><?php echo e(app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس والباحثين' : 'Faculty Members & Researchers'); ?></h2>
        <p><?php echo e(app()->getLocale() === 'ar' ? 'الملفات الأكاديمية والمهنية المعتمدة لنخبة الأساتذة والباحثين في كلية الفجر للعلوم والتكنولوجيا' : 'Verified academic and professional portfolios of esteemed faculty members and researchers'); ?></p>
        <div class="portal-section-header-line"></div>
    </div>

    <div class="section-title-wrap">
        <span style="font-size:0.92rem; font-weight:700; color:#64748b;">
            <i class="fas fa-user-check" style="color:#0284c7;"></i>
            <?php echo e(app()->getLocale() === 'ar' ? 'الملفات الأكاديمية النشطة والمحدثة' : 'Active and verified faculty profiles'); ?>

        </span>
        <a href="<?php echo e(route('public.faculty.index', ['locale' => app()->getLocale()])); ?>" class="btn-cta-gold" style="font-size:.88rem; padding:.55rem 1.4rem;">
            <span><?php echo e(app()->getLocale() === 'ar' ? 'عرض الدليل الأكاديمي كاملاً' : 'View Full Directory'); ?></span>
            <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>"></i>
        </a>
    </div>

    <div class="faculty-cards-grid">
        <?php $__currentLoopData = $featuredFaculty; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="fajr-member-box">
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
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
</section>


<section class="home-band home-band-warm">
<div class="container" style="max-width:1560px; padding:0 2.5rem;">
    <div id="departments-section" class="portal-section-header">
        <span class="portal-section-tag" style="background:#e0f2fe; color:#0284c7; border-color:#bae6fd;"><?php echo e(app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs'); ?></span>
        <h2><?php echo e(app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs'); ?></h2>
        <p><?php echo e(app()->getLocale() === 'ar' ? 'استعرض الكادر التدريسي والأبحاث المعتمدة مصنفة وفق البرامج الأكاديمية بكلية الفجر' : 'Explore faculty staff and scientific publications categorized by academic program'); ?></p>
        <div class="portal-section-header-line"></div>
    </div>

    <div class="section-title-wrap">
        <span style="font-size:0.92rem; font-weight:700; color:#64748b;">
            <i class="fas fa-layer-group" style="color:#0284c7;"></i>
            <?php echo e(app()->getLocale() === 'ar' ? 'البرامج التخصصية المعتمدة' : 'Accredited academic programs'); ?>

        </span>
        <a href="<?php echo e(route('public.departments.index', ['locale' => app()->getLocale()])); ?>" class="btn-lang-pill">
            <span><?php echo e(app()->getLocale() === 'ar' ? 'جميع البرامج الأكاديمية' : 'All Academic Programs'); ?></span>
            <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>"></i>
        </a>
    </div>

    <div class="depts-grid-cards">
        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $icons = [
                'CSIT' => 'fa-laptop-code',
                'EEE'  => 'fa-bolt',
                'MLS'  => 'fa-microscope',
                'AFS'  => 'fa-chart-pie',
                'BSC'  => 'fa-atom',
            ];
            $icon = $icons[$dept->code] ?? 'fa-graduation-cap';
        ?>
        <a href="<?php echo e(route('public.departments.show', ['locale' => app()->getLocale(), 'slug' => $dept->slug])); ?>" class="dept-card-item">
            <div>
                <div class="dept-card-header">
                    <div class="dept-card-icon">
                        <i class="fas <?php echo e($icon); ?>"></i>
                    </div>
                    <?php if($dept->code): ?>
                    <span class="dept-code-badge"><?php echo e($dept->code); ?></span>
                    <?php endif; ?>
                </div>

                <div class="dept-card-name">
                    <?php echo e(app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en); ?>

                </div>

                <?php if($dept->specializations_count > 0): ?>
                <div class="dept-card-specs">
                    <i class="fas fa-layer-group" style="color:#0284c7; font-size:.78rem;"></i>
                    <span><?php echo e($dept->specializations_count); ?> <?php echo e(app()->getLocale() === 'ar' ? 'تخصصات دقيقة معتمدة' : 'Specializations'); ?></span>
                </div>
                <?php endif; ?>
            </div>

            <div class="dept-card-footer">
                <span class="dept-faculty-pill">
                    <i class="fas fa-user-graduate"></i>
                    <span><?php echo e($dept->faculty_members_count); ?> <?php echo e(app()->getLocale() === 'ar' ? ($dept->faculty_members_count == 1 ? 'عضو هيئة تدريس' : ($dept->faculty_members_count == 2 ? 'عضوان بهيئة التدريس' : ($dept->faculty_members_count >= 3 && $dept->faculty_members_count <= 10 ? 'أعضاء هيئة تدريس' : 'عضو هيئة تدريس'))) : 'Faculty Members'); ?></span>
                </span>
                <span class="dept-action-arrow">
                    <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>"></i>
                </span>
            </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
</section>


<section class="home-band home-band-sky">
<div class="container" style="max-width:1560px; padding:0 2.5rem;">
    <div id="publications-section" class="portal-section-header">
        <span class="portal-section-tag" style="background:#e0f2fe; color:#0284c7; border-color:#bae6fd;"><?php echo e(app()->getLocale() === 'ar' ? 'الإنتاج العلمي' : 'Scholarly Output'); ?></span>
        <h2><?php echo e(app()->getLocale() === 'ar' ? 'الأبحاث والمنشورات' : 'Research & Publications'); ?></h2>
        <p><?php echo e(app()->getLocale() === 'ar' ? 'أحدث الأبحاث العلمية والأوراق المحكمة المنشورة لأعضاء هيئة التدريس والباحثين' : 'Latest peer-reviewed scientific research and publications by faculty members'); ?></p>
        <div class="portal-section-header-line"></div>
    </div>

    <div class="section-title-wrap">
        <span style="font-size:0.92rem; font-weight:700; color:#64748b;">
            <i class="fas fa-microscope" style="color:#0284c7;"></i>
            <?php echo e(app()->getLocale() === 'ar' ? 'أحدث الأبحاث العلمية المعتمدة' : 'Recent Verified Publications'); ?>

        </span>
        <a href="<?php echo e(route('public.publications.index', ['locale' => app()->getLocale()])); ?>" class="btn-lang-pill">
            <span><?php echo e(app()->getLocale() === 'ar' ? 'جميع الأبحاث والمنشورات' : 'All Research & Publications'); ?></span>
            <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>"></i>
        </a>
    </div>

    <div class="pubs-grid-cards">
        <?php $__empty_1 = true; $__currentLoopData = $recentPublications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $typeIcons = [
                'journal_article'  => 'fa-newspaper',
                'conference_paper' => 'fa-chalkboard-teacher',
                'book'             => 'fa-book',
                'book_chapter'     => 'fa-book-open',
                'thesis'           => 'fa-graduation-cap',
            ];
            $typeIcon = $typeIcons[$pub->publication_type] ?? 'fa-file-lines';
            $pubUrl = $pub->doi ? "https://doi.org/{$pub->doi}" : route('public.publications.index', ['locale' => app()->getLocale(), 'search' => $pub->title]);
        ?>
        <div class="pub-clean-card">
            <div>
                
                <div class="pub-card-top">
                    <span class="pub-type-badge">
                        <i class="fas <?php echo e($typeIcon); ?>"></i>
                        <span><?php echo e($pub->type_label); ?></span>
                    </span>
                    <span class="pub-year-badge">
                        <i class="far fa-calendar-alt"></i>
                        <span><?php echo e($pub->publication_year); ?></span>
                    </span>
                </div>

                
                <h4 class="pub-card-title">
                    <a href="<?php echo e($pubUrl); ?>" <?php echo $pub->doi ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> title="<?php echo e($pub->title); ?>">
                        <?php echo e($pub->title); ?>

                    </a>
                </h4>
            </div>

            
            <div class="pub-card-footer">
                <?php if($pub->journal_or_conference_name): ?>
                <span class="pub-venue-text" title="<?php echo e($pub->journal_or_conference_name); ?>">
                    <i class="fas fa-bookmark"></i>
                    <span><?php echo e(Str::limit($pub->journal_or_conference_name, 40)); ?></span>
                </span>
                <?php else: ?>
                <span class="pub-venue-text" style="color:#94a3b8;">
                    <i class="fas fa-university"></i>
                    <span>كلية الفجر للعلوم والتكنولوجيا</span>
                </span>
                <?php endif; ?>

                <a href="<?php echo e($pubUrl); ?>" <?php echo $pub->doi ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="pub-card-action" title="<?php echo e(app()->getLocale() === 'ar' ? 'عرض البحث' : 'View Publication'); ?>">
                    <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>"></i>
                </a>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 18px; color: #64748b;">
            <i class="fas fa-book-open" style="font-size: 2.2rem; color: #94a3b8; margin-bottom: 0.8rem;"></i>
            <p style="font-size: 1rem; font-weight: 700; margin: 0;"><?php echo e(app()->getLocale() === 'ar' ? 'لا توجد أبحاث منشورة حالياً' : 'No publications available yet'); ?></p>
        </div>
        <?php endif; ?>
    </div>
</div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Circular Hero Multi-Image Slider
    const portal = document.getElementById('heroCircularPortal');
    if (portal) {
        const slides = Array.from(portal.querySelectorAll('.hero-slide-img'));
        const dots = Array.from(document.querySelectorAll('#heroSliderDots .hero-slider-dot'));
        if (slides.length > 1) {
            let current = 0;
            let timer = null;

            function goToSlide(idx) {
                slides[current].classList.remove('is-active');
                if (dots[current]) dots[current].classList.remove('is-active');
                current = (idx + slides.length) % slides.length;
                slides[current].classList.add('is-active');
                if (dots[current]) dots[current].classList.add('is-active');
            }

            function startAuto() {
                stopAuto();
                timer = setInterval(() => goToSlide(current + 1), 4500);
            }

            function stopAuto() {
                if (timer) {
                    clearInterval(timer);
                    timer = null;
                }
            }

            dots.forEach((dot) => {
                dot.addEventListener('click', () => {
                    goToSlide(parseInt(dot.dataset.slideIndex, 10));
                    startAuto();
                });
            });

            portal.addEventListener('mouseenter', stopAuto);
            portal.addEventListener('mouseleave', startAuto);

            // Touch swipe support on mobile
            let touchStartX = 0;
            portal.addEventListener('touchstart', (e) => {
                touchStartX = e.changedTouches[0].screenX;
            }, { passive: true });
            portal.addEventListener('touchend', (e) => {
                const diff = e.changedTouches[0].screenX - touchStartX;
                if (Math.abs(diff) > 35) {
                    goToSlide(diff < 0 ? current + 1 : current - 1);
                    startAuto();
                }
            }, { passive: true });

            startAuto();
        }
    }

    // 2. Animated Stat Numbers (Count-Up with easeOutCubic)
    const statElements = document.querySelectorAll('.gateway-stat-num[data-count]');
    function animateCounter(el) {
        if (el.dataset.animated === '1') return;
        el.dataset.animated = '1';
        const target = parseInt(el.dataset.count, 10) || 0;
        if (target === 0) {
            el.textContent = '0';
            return;
        }
        const duration = 1100;
        const startTime = performance.now();

        function tick(now) {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(target * eased).toLocaleString('en-US');
            if (progress < 1) {
                requestAnimationFrame(tick);
            } else {
                el.textContent = target.toLocaleString('en-US');
                el.classList.add('is-counted');
            }
        }
        requestAnimationFrame(tick);
    }

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        statElements.forEach((el) => {
            el.textContent = (parseInt(el.dataset.count, 10) || 0).toLocaleString('en-US');
        });
        return;
    }

    const statObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.25 });

    statElements.forEach((el) => statObserver.observe(el));
});
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views/public/home.blade.php ENDPATH**/ ?>