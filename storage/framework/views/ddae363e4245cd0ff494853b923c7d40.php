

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