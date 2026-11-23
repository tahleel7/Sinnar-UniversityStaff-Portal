<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'دليل أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty Directory — Al Fajr College'); ?>
<?php $__env->startSection('meta_description', app()->getLocale() === 'ar' ? 'تصفح نخبة أعضاء هيئة التدريس والباحثين في كلية الفجر للعلوم والتكنولوجيا، وتعرف على تخصصاتهم وإنتاجهم الأكاديمي.' : 'Browse the faculty members and researchers of Al Fajr College of Science and Technology.'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ── Faculty Directory Hero Banner (Smart Blue Luxury Theme with Shapes & Artwork) ── */
    /* Hero banner padding adjusted for clean title and breadcrumbs */
    .faculty-hero-banner {
        position: relative;
        background-color: #071527;
        background-image: 
            radial-gradient(circle at 18% 28%, rgba(56, 189, 248, 0.25) 0%, transparent 45%),
            radial-gradient(circle at 82% 65%, rgba(2, 132, 199, 0.32) 0%, transparent 50%),
            radial-gradient(circle at 50% 0%, rgba(14, 165, 233, 0.18) 0%, transparent 55%),
            linear-gradient(135deg, #071527 0%, #0a2544 35%, #0369a1 80%, #0284c7 100%);
        color: #ffffff;
        padding: 2.75rem 0 4.8rem;
        overflow: hidden;
        z-index: 1;
    }

    /* Ambient Subtle Grid Pattern */
    .hero-grid-pattern {
        position: absolute;
        inset: 0;
        background-image: 
            linear-gradient(to right, rgba(255, 255, 255, 0.04) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
        background-size: 38px 38px;
        mask-image: radial-gradient(ellipse at 50% 45%, #000 65%, transparent 95%);
        -webkit-mask-image: radial-gradient(ellipse at 50% 45%, #000 65%, transparent 95%);
        pointer-events: none;
    }

    /* Floating Abstract Shapes Container */
    .hero-shapes-container {
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
        z-index: 2;
    }

    /* Shape 1: Orbit Rings with Glowing Node */
    .shape-orbit {
        position: absolute;
        border-radius: 50%;
        border: 1.5px dashed rgba(56, 189, 248, 0.32);
        animation: spin-slow 50s linear infinite;
    }
    .shape-orbit-1 {
        width: 420px;
        height: 420px;
        top: -90px;
        <?php echo e(app()->getLocale() === 'ar' ? 'left: 3%;' : 'right: 3%;'); ?>

    }
    .shape-orbit-2 {
        width: 540px;
        height: 540px;
        bottom: -180px;
        <?php echo e(app()->getLocale() === 'ar' ? 'right: -120px;' : 'left: -120px;'); ?>

        border: 1.5px solid rgba(255, 255, 255, 0.06);
    }
    .shape-orbit-node {
        position: absolute;
        top: 35px;
        right: 55px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #38bdf8;
        box-shadow: 0 0 16px #38bdf8, 0 0 32px rgba(56, 189, 248, 0.7);
    }

    /* Shape 2: Floating Glass Diamonds */
    .shape-diamond {
        position: absolute;
        transform: rotate(45deg);
        border: 1.5px solid rgba(56, 189, 248, 0.3);
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.08) 0%, rgba(2, 132, 199, 0.12) 100%);
        backdrop-filter: blur(8px);
        border-radius: 20px;
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.18);
        animation: float-slow 7s ease-in-out infinite alternate;
    }
    .shape-diamond-1 {
        width: 95px;
        height: 95px;
        top: 22%;
        <?php echo e(app()->getLocale() === 'ar' ? 'left: 12%;' : 'right: 12%;'); ?>

    }
    .shape-diamond-2 {
        width: 58px;
        height: 58px;
        bottom: 22%;
        <?php echo e(app()->getLocale() === 'ar' ? 'left: 26%;' : 'right: 26%;'); ?>

        animation-delay: -3.5s;
        border-color: rgba(255, 255, 255, 0.22);
    }

    /* Shape 3: Micro-Dots Matrix */
    .shape-dots-matrix {
        position: absolute;
        top: 14%;
        <?php echo e(app()->getLocale() === 'ar' ? 'right: 3%;' : 'left: 3%;'); ?>

        width: 130px;
        height: 130px;
        background-image: radial-gradient(rgba(56, 189, 248, 0.5) 1.5px, transparent 1.5px);
        background-size: 16px 16px;
        opacity: 0.75;
    }

    /* Shape 4: Scholarly Artwork Watermark (SVG Outline) */
    .shape-scholarly-art {
        position: absolute;
        top: 50%;
        <?php echo e(app()->getLocale() === 'ar' ? 'left: 2%;' : 'right: 2%;'); ?>

        transform: translateY(-50%);
        width: 320px;
        height: 320px;
        opacity: 0.14;
        color: #38bdf8;
    }

    @keyframes spin-slow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    @keyframes float-slow {
        0% { transform: rotate(45deg) translateY(0px); }
        100% { transform: rotate(45deg) translateY(-15px); }
    }

    /* Bottom Decorative Curve */
    .faculty-hero-curve {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        line-height: 0;
        z-index: 2;
    }
    .faculty-hero-curve svg {
        display: block;
        width: 100%;
        height: 52px;
    }

    /* Hero Content Elements */
    .faculty-hero-content {
        position: relative;
        z-index: 5;
        max-width: 920px;
    }
    .faculty-breadcrumbs-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.20);
        padding: 0.35rem 1rem;
        border-radius: 30px;
        font-size: 0.84rem;
        margin-bottom: 1.25rem;
    }
    .faculty-breadcrumbs-pill a {
        color: rgba(255, 255, 255, 0.88);
        text-decoration: none;
        transition: color 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .faculty-breadcrumbs-pill a:hover {
        color: #38bdf8;
    }
    .faculty-breadcrumbs-pill span {
        color: #ffffff;
        font-weight: 700;
    }
    .faculty-badge-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background: linear-gradient(135deg, rgba(56, 189, 248, 0.22) 0%, rgba(2, 132, 199, 0.28) 100%);
        border: 1.5px solid rgba(56, 189, 248, 0.45);
        color: #bae6fd;
        font-size: 0.82rem;
        font-weight: 800;
        padding: 0.35rem 1rem;
        border-radius: 20px;
        margin-bottom: 0.85rem;
        box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25);
    }
    .faculty-hero-title {
        font-size: clamp(2rem, 3.4vw, 2.9rem);
        font-weight: 900;
        color: #ffffff;
        line-height: 1.25;
        margin-bottom: 0.85rem;
        letter-spacing: -0.01em;
    }
    .title-highlight-cyan {
        background: linear-gradient(135deg, #ffffff 25%, #7dd3fc 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .faculty-hero-sub {
        font-size: 1.05rem;
        color: rgba(255, 255, 255, 0.90);
        line-height: 1.65;
        max-width: 740px;
        margin-bottom: 1.6rem;
    }
    .faculty-hero-stats-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.85rem;
    }
    .hero-stat-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 700;
        padding: 0.4rem 0.95rem;
        border-radius: 20px;
    }
    .hero-stat-pill i {
        color: #38bdf8;
    }

    /* ── Search & Filter Box (Luxury Floating Bar) ── */
    .search-wrapper-luxury {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 22px;
        padding: 1.35rem 1.6rem;
        box-shadow: 0 16px 36px -6px rgba(11, 31, 58, 0.12), 0 2px 8px rgba(11, 31, 58, 0.04);
        margin-top: -2.6rem;
        margin-bottom: 2.5rem;
        position: relative;
        z-index: 15;
    }
    .search-row-luxury {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .search-input-group {
        position: relative;
        flex: 2;
        min-width: 250px;
    }
    .search-input-group i {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        <?php echo e(app()->getLocale() === 'ar' ? 'right: 1.1rem;' : 'left: 1.1rem;'); ?>

        color: #0284c7;
        font-size: 0.95rem;
    }
    .search-input-luxury {
        width: 100%;
        height: 48px;
        padding: 0.5rem 1rem 0.5rem <?php echo e(app()->getLocale() === 'ar' ? '2.8rem' : '1rem'); ?>;
        <?php echo e(app()->getLocale() === 'ar' ? 'padding-right: 2.8rem;' : 'padding-left: 2.8rem;'); ?>

        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 14px;
        font-size: 0.92rem;
        font-weight: 600;
        color: #0f172a;
        transition: all 0.25s ease;
    }
    .search-input-luxury:focus {
        background: #ffffff;
        border-color: #0284c7;
        outline: none;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .search-select-luxury {
        height: 48px;
        flex: 1;
        min-width: 180px;
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 14px;
        padding: 0 1rem;
        font-size: 0.9rem;
        font-weight: 700;
        color: #0f172a;
        transition: all 0.25s ease;
        cursor: pointer;
    }
    .search-select-luxury:focus {
        background: #ffffff;
        border-color: #0284c7;
        outline: none;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .btn-filter-luxury {
        height: 48px;
        padding: 0 1.6rem;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #ffffff !important;
        font-size: 0.92rem;
        font-weight: 800;
        border-radius: 14px;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        box-shadow: 0 6px 16px rgba(2, 132, 199, 0.3);
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .btn-filter-luxury:hover {
        background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(2, 132, 199, 0.45);
    }
    .btn-reset-luxury {
        height: 48px;
        padding: 0 1.25rem;
        background: #f1f5f9;
        color: #475569 !important;
        font-size: 0.88rem;
        font-weight: 800;
        border-radius: 14px;
        border: 1.5px solid #cbd5e1;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        text-decoration: none !important;
        transition: all 0.25s ease;
    }
    .btn-reset-luxury:hover {
        background: #e2e8f0;
        color: #0f172a !important;
    }

    /* ── Modern Academic Faculty Cards (Smart Blue Luxury) ── */
    .faculty-cards-grid-modern {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.75rem;
        margin-bottom: 3.5rem;
    }
    .faculty-member-card-luxury {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 25px -4px rgba(11, 31, 58, 0.08), 0 2px 8px -2px rgba(11, 31, 58, 0.04);
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        position: relative;
    }
    .faculty-member-card-luxury::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        transition: height 0.3s ease;
        z-index: 2;
    }
    .faculty-member-card-luxury:hover {
        transform: translateY(-8px);
        box-shadow: 0 22px 45px -8px rgba(7, 21, 39, 0.14), 0 0 0 1.5px #0284c7;
        border-color: transparent;
    }
    .faculty-member-card-luxury:hover::before {
        height: 6px;
    }
    .member-top-banner {
        padding: 2.25rem 1.5rem 1.25rem;
        text-align: center;
        background: linear-gradient(180deg, #f0f9ff 0%, #ffffff 100%);
        border-bottom: 1px solid #e0f2fe;
        position: relative;
    }
    .member-photo-frame {
        position: relative;
        width: 120px;
        height: 120px;
        margin: 0 auto 1.25rem;
    }
    .member-photo-circle {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        border: 3.5px solid #0284c7;
        box-shadow: 0 8px 24px rgba(2, 132, 199, 0.25);
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        display: block;
    }
    .faculty-member-card-luxury:hover .member-photo-circle {
        transform: scale(1.05);
        box-shadow: 0 12px 28px rgba(2, 132, 199, 0.40);
    }
    .member-verified-badge {
        position: absolute;
        bottom: 2px;
        <?php echo e(app()->getLocale() === 'ar' ? 'left: 6px;' : 'right: 6px;'); ?>

        width: 28px;
        height: 28px;
        background: #0284c7;
        color: #ffffff;
        border: 2.5px solid #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        box-shadow: 0 2px 8px rgba(2, 132, 199, 0.35);
    }
    .member-name-text {
        font-size: 1.22rem;
        font-weight: 800;
        color: #071527;
        line-height: 1.35;
        margin-bottom: 0.4rem;
        transition: color 0.25s ease;
    }
    .faculty-member-card-luxury:hover .member-name-text {
        color: #0284c7;
    }
    .member-rank-badge {
        display: inline-flex;
        align-items: center;
        background: #f0f9ff;
        color: #0369a1;
        font-size: 0.82rem;
        font-weight: 800;
        padding: 0.28rem 0.95rem;
        border-radius: 20px;
        margin-bottom: 0.5rem;
        border: 1px solid #bae6fd;
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.08);
    }
    .member-dept-label {
        font-size: 0.86rem;
        color: #475569;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
    }
    .member-info-content {
        padding: 1.35rem 1.5rem 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .member-spec-line {
        font-size: 0.85rem;
        color: #1e293b;
        font-weight: 700;
        margin-bottom: 0.85rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        line-height: 1.4;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.45rem 0.85rem;
    }
    .member-pills-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        margin-bottom: 1.25rem;
    }
    .tag-badge-pill {
        background: #f0f9ff;
        color: #0369a1;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.28rem 0.8rem;
        border-radius: 20px;
        border: 1px solid #bae6fd;
        transition: all 0.25s ease;
    }
    .faculty-member-card-luxury:hover .tag-badge-pill {
        background: #e0f2fe;
        color: #0284c7;
        border-color: #7dd3fc;
    }
    .member-box-bottom {
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.55rem;
    }
    .member-stat-pub {
        font-size: 0.82rem;
        font-weight: 800;
        color: #334155;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 20px;
        padding: 0.38rem 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        white-space: nowrap;
    }
    .member-stat-pub i {
        color: #0284c7;
    }
    .btn-view-profile {
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #ffffff !important;
        font-size: 0.86rem;
        font-weight: 800;
        padding: 0.48rem 1.15rem;
        border-radius: 20px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        box-shadow: 0 4px 14px rgba(2, 132, 199, 0.32);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        flex: 1;
        justify-content: center;
        white-space: nowrap;
    }
    .btn-view-profile:hover {
        background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
        color: #ffffff !important;
        box-shadow: 0 6px 18px rgba(2, 132, 199, 0.5);
        transform: translateY(-2px);
    }
    .btn-orcid-icon {
        background: #a6ce39;
        color: #ffffff !important;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        text-decoration: none !important;
        box-shadow: 0 3px 10px rgba(166, 206, 57, 0.35);
        transition: all 0.25s ease;
        flex-shrink: 0;
    }
    .btn-orcid-icon:hover {
        transform: scale(1.08);
        box-shadow: 0 5px 14px rgba(166, 206, 57, 0.5);
    }

    @media (max-width: 992px) {
        .faculty-cards-grid-modern { grid-template-columns: 1fr 1fr; }
        .shape-orbit-1 { display: none; }
        .shape-scholarly-art { display: none; }
    }
    @media (max-width: 640px) {
        .faculty-cards-grid-modern { grid-template-columns: 1fr; }
        .search-row-luxury { flex-direction: column; align-items: stretch; }
        .search-input-group, .search-select-luxury, .btn-filter-luxury { width: 100%; min-width: 100%; }
        .faculty-hero-banner { padding: 2.5rem 0 4.5rem; }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<div class="faculty-hero-banner">
    
    <div class="hero-grid-pattern"></div>

    
    <div class="hero-shapes-container">
        
        <div class="shape-orbit shape-orbit-1">
            <div class="shape-orbit-node"></div>
        </div>
        
        <div class="shape-orbit shape-orbit-2"></div>

        
        <div class="shape-diamond shape-diamond-1"></div>
        <div class="shape-diamond shape-diamond-2"></div>

        
        <div class="shape-dots-matrix"></div>

        
        <div class="shape-scholarly-art">
            <svg viewBox="0 0 200 200" fill="none" stroke="currentColor" xmlns="http://www.w3.org/2000/svg">
                <!-- Open Book / Wings of Wisdom -->
                <path d="M100 140 C80 120 40 120 20 125 L20 65 C40 60 80 60 100 80 C120 60 160 60 180 65 L180 125 C160 120 120 120 100 140 Z" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                <line x1="100" y1="80" x2="100" y2="140" stroke-width="2.5"/>
                <!-- Radiant Knowledge Beacon -->
                <circle cx="100" cy="50" r="16" stroke-width="2" stroke-dasharray="3 3"/>
                <line x1="100" y1="24" x2="100" y2="16" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="120" y1="32" x2="127" y2="26" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="80" y1="32" x2="73" y2="26" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="126" y1="50" x2="134" y2="50" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="74" y1="50" x2="66" y2="50" stroke-width="2.5" stroke-linecap="round"/>
                <!-- Academic Science Arc -->
                <path d="M40 145 C55 165 80 175 100 175 C120 175 145 165 160 145" stroke-width="2" stroke-linecap="round" stroke-dasharray="4 4"/>
            </svg>
        </div>
    </div>

    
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

    
    <div class="faculty-hero-curve">
        <svg viewBox="0 0 1440 60" preserveAspectRatio="none">
            <path d="M0,0 C320,50 640,60 960,35 C1200,15 1360,40 1440,55 L1440,60 L0,60 Z" fill="#f8fafc"></path>
            <path d="M0,0 C320,50 640,60 960,35 C1200,15 1360,40 1440,55" fill="none" stroke="#38bdf8" stroke-width="2.5" opacity="0.65"></path>
        </svg>
    </div>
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
                            <img src="<?php echo e($member->photo_url); ?>" alt="<?php echo e($member->full_name); ?>" class="member-photo-circle">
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views/public/faculty/index.blade.php ENDPATH**/ ?>