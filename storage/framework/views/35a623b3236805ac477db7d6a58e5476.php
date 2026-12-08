<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'استعادة كلمة المرور — كلية الفجر للعلوم والتكنولوجيا' : 'Reset Password — Al Fajr College'); ?>
<?php $__env->startSection('robots', 'noindex, nofollow'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/auth.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-page-canvas">
    <div class="auth-single-card">
        
        
        <div style="height: 5px; width: 100%; background: linear-gradient(to right, #0284c7, #38bdf8, #0369a1);"></div>

        
        <div style="padding: 2.5rem 2rem 1.5rem; text-align: center; background: linear-gradient(to bottom, #f8fafc, #ffffff); border-bottom: 1px solid #f1f5f9;">
            <div style="width: 64px; height: 64px; margin: 0 auto 1.25rem; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: 2px solid #e0f2fe; border-radius: 18px; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 1.5rem; box-shadow: 0 10px 25px rgba(2, 132, 199, 0.35);">
                <i class="fas fa-key"></i>
            </div>
            <h1 style="font-family: 'Cairo', sans-serif; font-size: 1.65rem; font-weight: 900; color: #0f172a; margin-bottom: 0.5rem; line-height: 1.3;">
                <?php echo e(app()->getLocale() === 'ar' ? 'استعادة كلمة المرور' : 'Password Recovery'); ?>

            </h1>
            <p style="font-size: 0.92rem; color: #64748b; font-weight: 500; line-height: 1.6; margin: 0 auto; max-width: 420px;">
                <?php echo e(app()->getLocale() === 'ar'
                    ? 'أدخل بريدك الإلكتروني المسجل، وسنزودك برابط آمن لإعادة تعيين كلمة المرور.'
                    : 'Enter your registered email address and we will provide a secure password reset link.'); ?>

            </p>
        </div>

        
        <div style="padding: 2.25rem 2.5rem 2.5rem;">
            <?php if(session('status')): ?>
                <div class="auth-alert-success">
                    <i class="fas fa-check-circle" style="font-size: 1.2rem; color: #059669; flex-shrink: 0;"></i>
                    <div><?php echo e(session('status')); ?></div>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('password.email', ['locale' => app()->getLocale()])); ?>" novalidate>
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
                               class="auth-input-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> has-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               value="<?php echo e(old('email')); ?>" 
                               required 
                               autofocus 
                               autocomplete="username" 
                               placeholder="username@fajr.edu.sd">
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

                <button type="submit" class="auth-submit-btn" style="margin-top: 1.25rem;">
                    <i class="fas fa-paper-plane"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'إرسال رابط إعادة التعيين' : 'Send Password Reset Link'); ?></span>
                </button>

                <div style="text-align: center; margin-top: 1.75rem;">
                    <a href="<?php echo e(route('login', ['locale' => app()->getLocale()])); ?>" class="auth-forgot-link" style="display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.92rem;">
                        <i class="fas fa-arrow-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'العودة لتسجيل الدخول' : 'Back to Sign In'); ?></span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\auth\forgot-password.blade.php ENDPATH**/ ?>