<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'تعيين كلمة المرور الجديدة — كلية الفجر للعلوم والتكنولوجيا' : 'Set New Password — Al Fajr College'); ?>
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
                <i class="fas fa-lock-open"></i>
            </div>
            <h1 style="font-family: 'Cairo', sans-serif; font-size: 1.65rem; font-weight: 900; color: #0f172a; margin-bottom: 0.5rem; line-height: 1.3;">
                <?php echo e(app()->getLocale() === 'ar' ? 'تعيين كلمة المرور الجديدة' : 'Reset Password'); ?>

            </h1>
            <p style="font-size: 0.92rem; color: #64748b; font-weight: 500; line-height: 1.6; margin: 0 auto; max-width: 420px;">
                <?php echo e(app()->getLocale() === 'ar'
                    ? 'أدخل كلمة المرور الجديدة لحسابك، وتأكد من أن تكون قوية ومكونة من 8 أحرف على الأقل.'
                    : 'Enter your new password. Ensure it is strong and at least 8 characters long.'); ?>

            </p>
        </div>

        
        <div style="padding: 2.25rem 2.5rem 2.5rem;">
            <form method="POST" action="<?php echo e(route('password.update', ['locale' => app()->getLocale()])); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="token" value="<?php echo e($token); ?>">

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
                               value="<?php echo e(old('email', $email)); ?>" 
                               required 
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
                        <?php echo e(app()->getLocale() === 'ar' ? 'كلمة المرور الجديدة' : 'New Password'); ?>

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
                               required 
                               autocomplete="new-password" 
                               placeholder="••••••••">
                        <button type="button" class="auth-toggle-pwd" onclick="toggleResetPass('password', this)" tabindex="-1">
                            <i class="fas fa-eye-slash"></i>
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

                <div class="auth-field-group">
                    <label for="password_confirmation" class="auth-field-label">
                        <?php echo e(app()->getLocale() === 'ar' ? 'تأكيد كلمة المرور' : 'Confirm Password'); ?>

                    </label>
                    <div class="auth-input-wrapper">
                        <i class="fas fa-shield-alt auth-input-icon"></i>
                        <input id="password_confirmation" 
                               type="password" 
                               name="password_confirmation" 
                               dir="ltr"
                               class="auth-input-control has-toggle" 
                               required 
                               autocomplete="new-password" 
                               placeholder="••••••••">
                        <button type="button" class="auth-toggle-pwd" onclick="toggleResetPass('password_confirmation', this)" tabindex="-1">
                            <i class="fas fa-eye-slash"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="auth-submit-btn" style="margin-top: 1.5rem;">
                    <i class="fas fa-check"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'حفظ وتحديث كلمة المرور' : 'Update Password'); ?></span>
                </button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function toggleResetPass(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        if (!input || !icon) return;
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'fas fa-eye';
            btn.style.color = '#0284c7';
        } else {
            input.type = 'password';
            icon.className = 'fas fa-eye-slash';
            btn.style.color = '#64748b';
        }
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\auth\reset-password.blade.php ENDPATH**/ ?>