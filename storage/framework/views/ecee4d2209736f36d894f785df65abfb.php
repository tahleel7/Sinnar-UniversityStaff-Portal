<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'تسجيل الدخول — بوابة أعضاء هيئة التدريس | كلية الفجر' : 'Sign In — Faculty Portal | Al Fajr College'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/auth.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-page-canvas">
    
    
    <div class="auth-split-card">
        
        
        <div class="auth-brand-side">
            <div class="auth-brand-inner">
                
                <div class="auth-logo-badge">
                    <img src="<?php echo e(asset('images/fajr-logo.png')); ?>" 
                         alt="<?php echo e(app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College'); ?>" 
                         class="auth-logo-img">
                </div>

                
                <h1 class="auth-brand-title">
                    <?php echo e(app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College of Science and Technology'); ?>

                </h1>
                
                <div class="auth-brand-subtitle">
                    <?php echo e(app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس' : 'Faculty & Staff Portal'); ?>

                </div>

                <div class="auth-brand-english">
                    Faculty & Academic Staff Portal
                </div>
 
            </div>
        </div>

        
        <div class="auth-form-side">
            <h2 class="auth-header-title">
                <?php echo e(app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Sign In'); ?>

            </h2>
            <p class="auth-header-desc">
                <?php echo e(app()->getLocale() === 'ar' ? 'أدخل بريدك الإلكتروني الأكاديمي وكلمة المرور للمتابعة إلى حسابك.' : 'Enter your academic email address and password to continue.'); ?>

            </p>

            <?php if(session('status')): ?>
                <div class="auth-alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div><?php echo e(session('status')); ?></div>
                </div>
            <?php endif; ?>

            <?php if($errors->has('email') && !old('email')): ?>
                <div class="auth-alert-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div><?php echo e($errors->first('email')); ?></div>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login.store', ['locale' => app()->getLocale()])); ?>" autocomplete="on">
                <?php echo csrf_field(); ?>

                
                <div class="auth-field-group">
                    <label for="email" class="auth-field-label">
                        <?php echo e(app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email Address'); ?>

                    </label>
                    <div class="auth-input-wrapper">
                        <i class="fas fa-envelope auth-input-icon"></i>
                        <input id="email" 
                               type="email" 
                               name="email" 
                               dir="ltr"
                               class="auth-input-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               value="<?php echo e(old('email')); ?>" 
                               placeholder="username@fajr.edu.sd" 
                               required 
                               autofocus 
                               autocomplete="username">
                    </div>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="auth-error-msg">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?php echo e($message); ?></span>
                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="auth-field-group">
                    <label for="password" class="auth-field-label">
                        <?php echo e(app()->getLocale() === 'ar' ? 'كلمة المرور' : 'Password'); ?>

                    </label>
                    <div class="auth-input-wrapper">
                        <i class="fas fa-lock auth-input-icon"></i>
                        <input id="password" 
                               type="password" 
                               name="password" 
                               dir="ltr"
                               class="auth-input-control has-toggle <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               placeholder="••••••••" 
                               required 
                               autocomplete="current-password">
                        <button type="button" 
                                class="auth-toggle-pwd" 
                                id="togglePasswordBtn" 
                                onclick="togglePasswordVisibility()" 
                                aria-label="<?php echo e(app()->getLocale() === 'ar' ? 'إظهار كلمة المرور' : 'Show Password'); ?>"
                                title="<?php echo e(app()->getLocale() === 'ar' ? 'عرض / إخفاء كلمة المرور' : 'Show / Hide Password'); ?>"
                                tabindex="-1">
                            <i class="fas fa-eye-slash" id="passwordEyeIcon"></i>
                        </button>
                    </div>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="auth-error-msg">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?php echo e($message); ?></span>
                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="auth-options-row">
                    <label class="auth-checkbox-label">
                        <input type="checkbox" name="remember" id="remember" class="auth-checkbox-input" <?php echo e(old('remember') ? 'checked' : ''); ?>>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'تذكرني على هذا الجهاز' : 'Remember me'); ?></span>
                    </label>

                    <?php if(Route::has('password.request')): ?>
                        <a href="<?php echo e(route('password.request', ['locale' => app()->getLocale()])); ?>" class="auth-forgot-link">
                            <?php echo e(app()->getLocale() === 'ar' ? 'نسيت كلمة المرور؟' : 'Forgot Password?'); ?>

                        </a>
                    <?php endif; ?>
                </div>

                
                <button type="submit" class="auth-submit-btn">
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Sign In'); ?></span>
                    <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>"></i>
                </button>
            </form>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('passwordEyeIcon');
        const toggleBtn = document.getElementById('togglePasswordBtn');
        
        if (!passwordInput || !eyeIcon) return;

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
            if (toggleBtn) toggleBtn.style.color = '#0284c7';
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
            if (toggleBtn) toggleBtn.style.color = '#64748b';
        }
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views/auth/login.blade.php ENDPATH**/ ?>