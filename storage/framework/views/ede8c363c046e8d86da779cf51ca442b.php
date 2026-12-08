<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">

    
    <?php $__currentLoopData = ['ar', 'en']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <url>
        <loc><?php echo e(route('public.home', ['locale' => $loc])); ?></loc>
        <xhtml:link rel="alternate" hreflang="ar" href="<?php echo e(route('public.home', ['locale' => 'ar'])); ?>"/>
        <xhtml:link rel="alternate" hreflang="en" href="<?php echo e(route('public.home', ['locale' => 'en'])); ?>"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="<?php echo e(route('public.home', ['locale' => 'ar'])); ?>"/>
        <lastmod><?php echo e($siteUpdated); ?></lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <?php $__currentLoopData = ['ar', 'en']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <url>
        <loc><?php echo e(route('public.faculty.index', ['locale' => $loc])); ?></loc>
        <xhtml:link rel="alternate" hreflang="ar" href="<?php echo e(route('public.faculty.index', ['locale' => 'ar'])); ?>"/>
        <xhtml:link rel="alternate" hreflang="en" href="<?php echo e(route('public.faculty.index', ['locale' => 'en'])); ?>"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="<?php echo e(route('public.faculty.index', ['locale' => 'ar'])); ?>"/>
        <lastmod><?php echo e($siteUpdated); ?></lastmod>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <?php $__currentLoopData = $facultyMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = ['ar', 'en']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <url>
            <loc><?php echo e(route('public.faculty.show', ['locale' => $loc, 'slug' => $member->slug])); ?></loc>
            <xhtml:link rel="alternate" hreflang="ar" href="<?php echo e(route('public.faculty.show', ['locale' => 'ar', 'slug' => $member->slug])); ?>"/>
            <xhtml:link rel="alternate" hreflang="en" href="<?php echo e(route('public.faculty.show', ['locale' => 'en', 'slug' => $member->slug])); ?>"/>
            <xhtml:link rel="alternate" hreflang="x-default" href="<?php echo e(route('public.faculty.show', ['locale' => 'ar', 'slug' => $member->slug])); ?>"/>
            <lastmod><?php echo e($member->updated_at?->toAtomString() ?? $siteUpdated); ?></lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.9</priority>
        </url>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <?php $__currentLoopData = ['ar', 'en']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <url>
        <loc><?php echo e(route('public.departments.index', ['locale' => $loc])); ?></loc>
        <xhtml:link rel="alternate" hreflang="ar" href="<?php echo e(route('public.departments.index', ['locale' => 'ar'])); ?>"/>
        <xhtml:link rel="alternate" hreflang="en" href="<?php echo e(route('public.departments.index', ['locale' => 'en'])); ?>"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="<?php echo e(route('public.departments.index', ['locale' => 'ar'])); ?>"/>
        <lastmod><?php echo e($siteUpdated); ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = ['ar', 'en']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <url>
            <loc><?php echo e(route('public.departments.show', ['locale' => $loc, 'slug' => $dept->slug])); ?></loc>
            <xhtml:link rel="alternate" hreflang="ar" href="<?php echo e(route('public.departments.show', ['locale' => 'ar', 'slug' => $dept->slug])); ?>"/>
            <xhtml:link rel="alternate" hreflang="en" href="<?php echo e(route('public.departments.show', ['locale' => 'en', 'slug' => $dept->slug])); ?>"/>
            <xhtml:link rel="alternate" hreflang="x-default" href="<?php echo e(route('public.departments.show', ['locale' => 'ar', 'slug' => $dept->slug])); ?>"/>
            <lastmod><?php echo e($dept->updated_at?->toAtomString() ?? $siteUpdated); ?></lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.8</priority>
        </url>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    
    <?php $__currentLoopData = ['ar', 'en']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <url>
        <loc><?php echo e(route('public.publications.index', ['locale' => $loc])); ?></loc>
        <xhtml:link rel="alternate" hreflang="ar" href="<?php echo e(route('public.publications.index', ['locale' => 'ar'])); ?>"/>
        <xhtml:link rel="alternate" hreflang="en" href="<?php echo e(route('public.publications.index', ['locale' => 'en'])); ?>"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="<?php echo e(route('public.publications.index', ['locale' => 'ar'])); ?>"/>
        <lastmod><?php echo e($siteUpdated); ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</urlset>
<?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\public\sitemap.blade.php ENDPATH**/ ?>