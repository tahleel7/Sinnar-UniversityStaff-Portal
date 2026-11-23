
<style>
    .portal-footer {
        background-color: #071f3a !important;
        background-image: linear-gradient(180deg, #071f3a 0%, #05162a 100%) !important;
        border-top: 3px solid #0284c7;
        color: #cbd5e1;
        padding: 3rem 0 1.5rem;
        margin-top: auto;
        font-family: inherit;
        position: relative;
        z-index: 10;
        width: 100%;
        box-sizing: border-box;
    }
    .portal-footer-inner {
        max-width: 1840px;
        width: 95%;
        margin: auto;
        padding: 0 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 2rem;
        box-sizing: border-box;
    }
    .portal-footer-grid {
        display: grid;
        grid-template-columns: 1.2fr 1.6fr 1fr;
        gap: 3rem;
        align-items: flex-start;
    }
    .portal-footer-brand {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        text-decoration: none;
        color: #ffffff;
        margin-bottom: 0.85rem;
    }
    .portal-footer-brand:hover {
        opacity: 0.95;
    }
    .footer-logo-img {
        height: 52px;
        width: auto;
        object-fit: contain;
    }
    .footer-brand-title {
        font-size: 1.05rem;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.25;
        font-family: 'Cairo', sans-serif;
    }
    .footer-brand-sub {
        font-size: 0.8rem;
        color: #38bdf8;
        font-weight: 700;
    }
    .footer-mission-text {
        color: #94a3b8;
        font-size: 0.88rem;
        line-height: 1.7;
        margin-bottom: 1.25rem;
        margin-top: 0.35rem;
    }
    .footer-social-icons {
        display: flex;
        align-items: center;
        gap: 0.55rem;
    }
    .footer-social-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.25s ease;
    }
    .footer-social-circle:hover {
        background: #0284c7;
        border-color: #38bdf8;
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 6px 14px rgba(2, 132, 199, 0.4);
    }
    .footer-section-title {
        font-size: 1.1rem;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 1.15rem;
        margin-top: 0;
        display: flex;
        align-items: center;
        gap: 0.55rem;
        position: relative;
        padding-bottom: 0.5rem;
        font-family: 'Cairo', sans-serif;
    }
    .footer-section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        <?php echo e(app()->getLocale() === 'ar' ? 'right: 0' : 'left: 0'); ?>;
        width: 40px;
        height: 2px;
        background: #0284c7;
        border-radius: 2px;
    }
    .footer-contact-list {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }
    .footer-contact-row {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }
    .contact-icon-bubble {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: rgba(2, 132, 199, 0.18);
        border: 1px solid rgba(56, 189, 248, 0.35);
        color: #38bdf8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.88rem;
        flex-shrink: 0;
        margin-top: 0.15rem;
    }
    .contact-row-text {
        display: flex;
        flex-direction: column;
        font-size: 0.86rem;
        line-height: 1.45;
    }
    .contact-label {
        font-weight: 800;
        color: #e2e8f0;
        font-size: 0.84rem;
    }
    .contact-val {
        color: #94a3b8;
        font-weight: 500;
    }
    .contact-link {
        color: #38bdf8;
        text-decoration: none;
        font-weight: 700;
        transition: color 0.2s ease;
    }
    .contact-link:hover {
        color: #ffffff;
        text-decoration: underline;
    }
    .footer-links-vertical {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }
    .footer-links-vertical a {
        color: #94a3b8;
        text-decoration: none;
        font-size: 0.86rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        transition: all 0.2s ease;
    }
    .footer-links-vertical a i {
        color: #0284c7;
        font-size: 0.75rem;
        transition: transform 0.2s ease;
    }
    .footer-links-vertical a:hover {
        color: #ffffff;
        transform: translateX(<?php echo e(app()->getLocale() === 'ar' ? '-4px' : '4px'); ?>);
    }
    .footer-links-vertical a:hover i {
        color: #38bdf8;
    }
    .portal-footer-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 0.85rem;
        color: #94a3b8;
        flex-wrap: wrap;
    }
    .footer-copyright {
        font-weight: 600;
        color: #94a3b8;
    }
    .developer-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(2, 132, 199, 0.18);
        border: 1px solid rgba(56, 189, 248, 0.4);
        color: #e0f2fe;
        padding: 0.35rem 0.95rem;
        border-radius: 9999px;
        font-size: 0.82rem;
        font-weight: 700;
    }
    .developer-pill i {
        color: #38bdf8;
    }
    .developer-pill strong {
        color: #ffffff;
        font-weight: 900;
    }
    @media (max-width: 1024px) {
        .portal-footer-grid { grid-template-columns: 1fr; gap: 2rem; }
        .portal-footer-bottom { flex-direction: column; text-align: center; }
    }
</style>

<footer class="portal-footer">
    <div class="portal-footer-inner">
        <div class="portal-footer-grid">
            
            <div class="footer-col-brand">
                <a href="<?php echo e(route('public.home', ['locale' => app()->getLocale()])); ?>" class="portal-footer-brand">
                    <img src="<?php echo e(asset('images/fajr-logo.png')); ?>" alt="<?php echo e(app()->getLocale() === 'ar' ? 'شعار كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College Logo'); ?>" class="footer-logo-img">
                    <div>
                        <div class="footer-brand-title"><?php echo e(app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College of Science and Technology'); ?></div>
                        <div class="footer-brand-sub"><?php echo e(app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين' : 'Faculty & Researchers Portal'); ?></div>
                    </div>
                </a>
                <p class="footer-mission-text">
                    <?php echo e(app()->getLocale() === 'ar' 
                        ? 'صرح أكاديمي رائد يسعى للتميز المعرفي والبحث العلمي وبناء الكفاءات الوطنية المتخصصة وفق أعلى معايير الجودة والاعتماد الأكاديمي.' 
                        : 'A leading academic institution striving for excellence in scientific research, quality education, and national development.'); ?>

                </p>
                <div class="footer-social-icons">
                    <a href="https://www.facebook.com/fajrcollege?mibextid=LQQJ4d" target="_blank" class="footer-social-circle" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://wa.me/249122009545" target="_blank" class="footer-social-circle" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            
            <div class="footer-col-contact">
                <h4 class="footer-section-title">
                    <i class="fas fa-headset" style="color:#38bdf8;"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'تواصل معنا' : 'Contact Us'); ?></span>
                </h4>
                <div class="footer-contact-list">
                    
                    <div class="footer-contact-row">
                        <div class="contact-icon-bubble">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-row-text">
                            <span class="contact-label"><?php echo e(app()->getLocale() === 'ar' ? 'الموقع الأول — الخرطوم:' : 'Main Campus — Khartoum:'); ?></span>
                            <span class="contact-val"><?php echo e(app()->getLocale() === 'ar' ? 'الخرطوم الحي الراقي | شارع الخرطوم مدني | مقابل معرض جياد للسيارات' : 'Khartoum, Al-Raqi District | Khartoum-Madani Road | Facing Giad Motors'); ?></span>
                        </div>
                    </div>

                    
                    <div class="footer-contact-row">
                        <div class="contact-icon-bubble">
                            <i class="fas fa-compass"></i>
                        </div>
                        <div class="contact-row-text">
                            <span class="contact-label"><?php echo e(app()->getLocale() === 'ar' ? 'الموقع الثاني — بورتسودان:' : 'Second Campus — Port Sudan:'); ?></span>
                            <span class="contact-val"><?php echo e(app()->getLocale() === 'ar' ? 'بورتسودان | شارع الخليج | جوار مستشفى الموانئ' : 'Port Sudan | Gulf Street | Next to Ports Hospital'); ?></span>
                        </div>
                    </div>

                    
                    <div style="display:flex; gap:1.5rem; flex-wrap:wrap; margin-top:0.25rem;">
                        <div class="footer-contact-row" style="margin:0;">
                            <div class="contact-icon-bubble">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="contact-row-text">
                                <span class="contact-label"><?php echo e(app()->getLocale() === 'ar' ? 'هاتف التواصل:' : 'Phone:'); ?></span>
                                <a href="tel:+249122009545" class="contact-link" dir="ltr">+249122009545</a>
                            </div>
                        </div>

                        <div class="footer-contact-row" style="margin:0;">
                            <div class="contact-icon-bubble">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-row-text">
                                <span class="contact-label"><?php echo e(app()->getLocale() === 'ar' ? 'البريد الإلكتروني:' : 'Email:'); ?></span>
                                <a href="mailto:info@fajr.edu.sd" class="contact-link">info@fajr.edu.sd</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="footer-col-links">
                <h4 class="footer-section-title">
                    <i class="fas fa-link" style="color:#38bdf8;"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'روابط البوابة' : 'Portal Links'); ?></span>
                </h4>
                <ul class="footer-links-vertical">
                    <li>
                        <a href="https://fajr.edu.sd/<?php echo e(app()->getLocale()); ?>" target="_blank">
                            <i class="fas fa-globe"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'الموقع الرئيسي' : 'Main Website'); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('public.home', ['locale' => app()->getLocale()])); ?>">
                            <i class="fas fa-home"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'الرئيسية (بوابة التدريس والبحوث)' : 'Faculty Portal Home'); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('public.faculty.index', ['locale' => app()->getLocale()])); ?>">
                            <i class="fas fa-users"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'دليل أعضاء هيئة التدريس' : 'Faculty Directory'); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('public.departments.index', ['locale' => app()->getLocale()])); ?>">
                            <i class="fas fa-graduation-cap"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs'); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('public.publications.index', ['locale' => app()->getLocale()])); ?>">
                            <i class="fas fa-book-open"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'الأبحاث والإنتاج العلمي' : 'Publications'); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="http://sjhs.fajr.edu.sd/index.php/sjhs" target="_blank">
                            <i class="fas fa-flask"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'المجلات العلمية المحكمة' : 'Scientific Journals'); ?></span>
                        </a>
                    </li>
                    <?php if(auth()->guard()->check()): ?>
                    <li>
                        <a href="<?php echo e(auth()->user()->isSuperAdmin() ? route('admin.dashboard', ['locale' => app()->getLocale()]) : route('faculty.dashboard', ['locale' => app()->getLocale()])); ?>">
                            <i class="fas fa-gauge-high"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'لوحة التحكم الخاصة بي' : 'My Dashboard'); ?></span>
                        </a>
                    </li>
                    <?php else: ?>
                    <li>
                        <a href="<?php echo e(route('login', ['locale' => app()->getLocale()])); ?>">
                            <i class="fas fa-sign-in-alt"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'تسجيل الدخول إلى البوابة' : 'Login to Portal'); ?></span>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        
        <div class="portal-footer-bottom">
            <div class="footer-copyright">
                <span><?php echo e(app()->getLocale() === 'ar' ? 'جميع الحقوق محفوظة © كلية الفجر للعلوم والتكنولوجيا' : 'All Rights Reserved © Al Fajr College of Science and Technology'); ?> <?php echo e(date('Y')); ?></span>
            </div>
            <div class="developer-pill">
                <i class="fas fa-code" style="color:#38bdf8;"></i>
                <span>developed by <strong>Tahleel Nazar</strong></span>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views/partials/footer.blade.php ENDPATH**/ ?>