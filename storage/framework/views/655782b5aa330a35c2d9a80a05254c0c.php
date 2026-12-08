<?php $__env->startSection('title', app()->getLocale() === 'ar' ? 'إعدادات الحساب وبيانات الدخول' : 'Account & Security Settings'); ?>
<?php $__env->startSection('page-title', app()->getLocale() === 'ar' ? 'إعدادات الحساب وبيانات الدخول' : 'Account & Security Settings'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .account-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 20px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        overflow: hidden;
        transition: all 0.2s ease;
    }
    .account-card:hover {
        box-shadow: 0 8px 24px rgba(2, 132, 199, 0.08);
        border-color: #cbd5e1;
    }
    .account-card-header {
        padding: 1.25rem 1.75rem;
        border-bottom: 1.5px solid #f1f5f9;
        background: #fafbfc;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .account-card-body {
        padding: 1.75rem;
    }
    .expert-input-group {
        position: relative;
    }
    .expert-input-group .expert-input {
        width: 100%;
        height: 46px;
        padding: 0.55rem 1.1rem;
        font-size: 0.92rem;
        color: #0f172a;
        background: #ffffff !important;
        border: 2px solid #cbd5e1;
        border-radius: 12px;
        outline: none;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }
    .expert-input-group .expert-input:focus {
        border-color: #0284c7 !important;
        box-shadow: 0 0 0 3.5px rgba(2, 132, 199, 0.18) !important;
    }

    /* ── High-Contrast, Prominent Dropdowns & Inputs (تنسيق حدود وإطارات القوائم المنسدلة) ── */
    .expert-select, select.expert-input {
        width: 100%;
        height: 48px;
        padding: 0.65rem 1.15rem;
        font-size: 0.92rem;
        font-family: inherit;
        font-weight: 700;
        color: #0f172a;
        background-color: #ffffff !important;
        border: 2px solid #94a3b8 !important; /* Visible, clear, high-contrast border */
        border-radius: 12px;
        outline: none;
        box-sizing: border-box;
        box-shadow: 0 2px 5px rgba(15, 23, 42, 0.05);
        transition: all 0.2s ease;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%230284c7' stroke-width='2.5'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19.5 8.25l-7.5 7.5-7.5-7.5'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: left 14px center !important;
        background-size: 16px 16px !important;
        cursor: pointer;
        padding-left: 2.75rem !important;
    }
    [dir="ltr"] .expert-select, [dir="ltr"] select.expert-input {
        background-position: right 14px center !important;
        padding-left: 1.15rem !important;
        padding-right: 2.75rem !important;
    }
    .expert-select:hover, select.expert-input:hover {
        border-color: #0284c7 !important;
        box-shadow: 0 3px 8px rgba(2, 132, 199, 0.12);
    }
    .expert-select:focus, select.expert-input:focus {
        border-color: #0284c7 !important;
        box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.22) !important;
        background-color: #ffffff !important;
    }

    /* ── Modal Backdrop & Card Animations (مودلات أنيقة سريعة وخفيفة) ── */
    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        padding: 1.25rem;
        animation: modalFadeIn 0.2s ease-out;
    }
    .modal-card {
        background: #ffffff;
        border-radius: 22px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.28);
        animation: modalSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        overflow: hidden;
    }
    @keyframes modalFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes modalSlideUp {
        from { transform: translateY(18px) scale(0.97); opacity: 0; }
        to { transform: translateY(0) scale(1); opacity: 1; }
    }
    .expert-input-icon {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        color: #0284c7;
        font-size: 1.05rem;
        pointer-events: none;
    }
    .toggle-pass-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: #f1f5f9;
        border: none;
        color: #64748b;
        cursor: pointer;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        transition: all 0.15s ease;
    }
    .toggle-pass-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
    }
    .expert-label {
        display: block;
        font-weight: 800;
        font-size: 0.86rem;
        color: #1e293b;
        margin-bottom: 0.4rem;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div style="width:100%; max-width:1400px; margin:0 auto; padding:0.25rem 0.25rem 2rem;">

    
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <div style="display:flex; align-items:center; gap:.5rem; font-size:.82rem; color:#64748b; margin-bottom:.35rem; font-weight:700;">
                <a href="<?php echo e(route('admin.dashboard', ['locale' => app()->getLocale()])); ?>" style="color:#0284c7; text-decoration:none;"><?php echo e(app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard'); ?></a>
                <span>/</span>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'الملف الشخصي والحساب' : 'Profile & Account'); ?></span>
            </div>
            <h1 style="font-size:1.75rem; font-weight:900; color:#0f172a; margin:0; display:flex; align-items:center; gap:.65rem;">
                <i class="fas fa-user-shield" style="color:#0284c7;"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'إعدادات الحساب وبيانات الدخول' : 'Account & Login Credentials'); ?></span>
            </h1>
        </div>

        <span style="display:inline-flex; align-items:center; gap:.5rem; background:#e0f2fe; color:#0369a1; padding:.45rem 1.1rem; border-radius:999px; font-weight:800; font-size:.84rem; border:1.5px solid #bae6fd;">
            <i class="fas fa-shield-halved"></i>
            <span><?php echo e($user->isSuperAdmin() ? (app()->getLocale() === 'ar' ? 'صلاحية: مدير النظام الكاملة' : 'Role: Super Administrator') : (app()->getLocale() === 'ar' ? 'صلاحية: منسق برنامج' : 'Role: Coordinator')); ?></span>
        </span>
    </div>

    
    <div style="background:#ffffff; border:1.5px solid #e2e8f0; border-radius:20px; padding:1.5rem 2rem; margin-bottom:2rem; box-shadow:0 4px 16px rgba(15,23,42,0.04); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1.5rem;">
        
        <div style="display:flex; align-items:center; gap:1.35rem;">
            <div style="width:68px; height:68px; border-radius:18px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.85rem; font-weight:900; box-shadow:0 6px 18px rgba(2,132,199,0.3); border:2.5px solid #e0f2fe; flex-shrink:0;">
                <?php echo e(Str::upper(Str::substr($user->name, 0, 1))); ?>

            </div>
            <div>
                <div style="display:flex; align-items:center; gap:.75rem; flex-wrap:wrap;">
                    <h2 style="font-size:1.4rem; font-weight:900; margin:0; color:#0f172a; font-family:'Cairo', sans-serif;"><?php echo e($user->name); ?></h2>
                    <span style="font-size:.74rem; background:#ecfdf5; color:#059669; padding:.25rem .75rem; border-radius:999px; font-weight:800; border:1px solid #a7f3d0; display:inline-flex; align-items:center; gap:.35rem;">
                        <i class="fas fa-circle-check"></i>
                        <?php echo e(app()->getLocale() === 'ar' ? 'حساب نشط ومفعل' : 'Active Account'); ?>

                    </span>
                </div>
                <div style="display:flex; align-items:center; gap:1rem; margin-top:.5rem; flex-wrap:wrap; font-size:.86rem;">
                    <span style="display:inline-flex; align-items:center; gap:.45rem; background:#f8fafc; padding:.35rem .85rem; border-radius:10px; border:1px solid #e2e8f0;">
                        <i class="fas fa-envelope" style="color:#0284c7;"></i>
                        <span dir="ltr" style="color:#0f172a; font-weight:700;"><?php echo e($user->email); ?></span>
                    </span>
                    <span style="display:inline-flex; align-items:center; gap:.45rem; background:#f8fafc; padding:.35rem .85rem; border-radius:10px; border:1px solid #e2e8f0;">
                        <i class="fas fa-phone" style="color:#0284c7;"></i>
                        <span dir="ltr" style="color:<?php echo e($user->phone ? '#0f172a' : '#94a3b8'); ?>; font-weight:800;">
                            <?php echo e($user->phone ? $user->phone : (app()->getLocale() === 'ar' ? 'لم يتم تسجيل هاتف' : 'No phone registered')); ?>

                        </span>
                    </span>
                    <span style="display:inline-flex; align-items:center; gap:.45rem; background:#f8fafc; padding:.35rem .85rem; border-radius:10px; border:1px solid #e2e8f0;">
                        <i class="fas fa-calendar-check" style="color:#0284c7;"></i>
                        <span style="color:#475569; font-weight:700;"><?php echo e(app()->getLocale() === 'ar' ? 'تاريخ التسجيل:' : 'Member since:'); ?> <?php echo e($user->created_at?->format('Y-m-d')); ?></span>
                    </span>
                </div>
            </div>
        </div>

        <div style="background:#f0f9ff; border:1.5px solid #bae6fd; border-radius:14px; padding:.75rem 1.25rem; text-align:center;">
            <div style="font-size:.76rem; color:#0369a1; font-weight:800;"><?php echo e(app()->getLocale() === 'ar' ? 'المستوى الأمني' : 'Security Level'); ?></div>
            <div style="font-size:1.05rem; font-weight:900; color:#0284c7; margin-top:.2rem; display:flex; align-items:center; justify-content:center; gap:.4rem;">
                <i class="fas fa-lock"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'محمي ومعتمد' : 'Protected'); ?></span>
            </div>
        </div>
    </div>

    
    <?php if(session('success')): ?>
    <div style="background:#ecfdf5; border:1.5px solid #a7f3d0; color:#065f46; padding:1rem 1.35rem; border-radius:14px; margin-bottom:1.5rem; display:flex; align-items:center; gap:.75rem; font-weight:800; font-size:.92rem; box-shadow:0 4px 12px rgba(16,185,129,0.1);">
        <div style="width:32px; height:32px; border-radius:50%; background:#10b981; color:#fff; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
            <i class="fas fa-check"></i>
        </div>
        <span><?php echo e(session('success')); ?></span>
    </div>
    <?php endif; ?>

    <?php if(session('success_password')): ?>
    <div style="background:#ecfdf5; border:1.5px solid #a7f3d0; color:#065f46; padding:1rem 1.35rem; border-radius:14px; margin-bottom:1.5rem; display:flex; align-items:center; gap:.75rem; font-weight:800; font-size:.92rem; box-shadow:0 4px 12px rgba(16,185,129,0.1);">
        <div style="width:32px; height:32px; border-radius:50%; background:#10b981; color:#fff; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
            <i class="fas fa-key"></i>
        </div>
        <span><?php echo e(session('success_password')); ?></span>
    </div>
    <?php endif; ?>

    <?php if(session('success_faculty')): ?>
    <div style="background:#ecfdf5; border:1.5px solid #a7f3d0; color:#065f46; padding:1rem 1.35rem; border-radius:14px; margin-bottom:1.5rem; display:flex; align-items:center; gap:.75rem; font-weight:800; font-size:.92rem; box-shadow:0 4px 12px rgba(16,185,129,0.1);">
        <div style="width:32px; height:32px; border-radius:50%; background:#10b981; color:#fff; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <span><?php echo e(session('success_faculty')); ?></span>
    </div>
    <?php endif; ?>

    <?php if(session('warning')): ?>
    <div style="background:#fffbeb; border:1.5px solid #fde68a; color:#92400e; padding:1rem 1.35rem; border-radius:14px; margin-bottom:1.5rem; display:flex; align-items:center; gap:.75rem; font-weight:800; font-size:.92rem; box-shadow:0 4px 12px rgba(245,158,11,0.1);">
        <div style="width:32px; height:32px; border-radius:50%; background:#f59e0b; color:#fff; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <span><?php echo e(session('warning')); ?></span>
    </div>
    <?php endif; ?>

    <?php if(isset($errors) && $errors->any()): ?>
    <div style="background:#fef2f2; border:1.5px solid #fecaca; color:#991b1b; padding:1rem 1.35rem; border-radius:14px; margin-bottom:1.5rem; box-shadow:0 4px 12px rgba(220,38,38,0.08);">
        <div style="display:flex; align-items:center; gap:.65rem; font-weight:900; margin-bottom:.5rem; font-size:.95rem;">
            <i class="fas fa-triangle-exclamation" style="font-size:1.15rem; color:#dc2626;"></i>
            <span><?php echo e(app()->getLocale() === 'ar' ? 'يرجى مراجعة الأخطاء التالية:' : 'Please check the following errors:'); ?></span>
        </div>
        <ul style="margin:0; padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>:1.5rem; font-size:.88rem; font-weight:700; line-height:1.6;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($err); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    
    <div class="account-cards-grid" style="display:grid; grid-template-columns:1fr 1fr; gap:1.75rem; align-items:start;">

        
        <div class="account-card">
            <div class="account-card-header">
                <div style="display:flex; align-items:center; gap:.75rem;">
                    <div style="width:40px; height:40px; border-radius:12px; background:#e0f2fe; color:#0284c7; display:flex; align-items:center; justify-content:center; font-size:1.15rem;">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div>
                        <h3 style="margin:0; font-size:1.1rem; font-weight:900; color:#0f172a; font-family:'Cairo', sans-serif;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'البيانات الأساسية والبريد' : 'Profile & Email'); ?>

                        </h3>
                        <p style="margin:0; font-size:.78rem; color:#64748b;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'تعديل اسم مدير النظام والبريد الإلكتروني للدخول' : 'Update administrator name and login email'); ?>

                        </p>
                    </div>
                </div>
                <span style="font-size:.74rem; background:#f1f5f9; color:#475569; padding:.25rem .65rem; border-radius:8px; font-weight:800;">
                    <?php echo e(app()->getLocale() === 'ar' ? 'بيانات الهوية' : 'Identity'); ?>

                </span>
            </div>

            <form method="POST" action="<?php echo e(route('admin.account.profile.update', ['locale' => app()->getLocale()])); ?>" class="account-card-body" style="display:flex; flex-direction:column; gap:1.25rem;">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div>
                    <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'اسم مدير النظام بالكامل *' : 'Full Name *'); ?></label>
                    <div class="expert-input-group">
                        <input type="text" name="name" value="<?php echo e(old('name', $user->name)); ?>" required class="expert-input" style="padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>:2.75rem;">
                        <span class="expert-input-icon" style="<?php echo e(app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px'); ?>;"><i class="fas fa-user"></i></span>
                    </div>
                </div>

                
                <div>
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.35rem;">
                        <label class="expert-label" style="margin:0;"><?php echo e(app()->getLocale() === 'ar' ? 'البريد الإلكتروني المؤسسي للدخول *' : 'Institutional Email *'); ?></label>
                        <span style="font-size:.72rem; color:#0284c7; font-weight:800; background:#f0f9ff; padding:.15rem .5rem; border-radius:6px; border:1px solid #bae6fd;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'اسم المستخدم للدخول' : 'Login Username'); ?>

                        </span>
                    </div>
                    <div class="expert-input-group">
                        <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" dir="ltr" required class="expert-input" style="padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>:2.75rem; font-weight:700;">
                        <span class="expert-input-icon" style="<?php echo e(app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px'); ?>;"><i class="fas fa-envelope"></i></span>
                    </div>
                    <div style="font-size:.76rem; color:#64748b; margin-top:.35rem; display:flex; align-items:center; gap:.35rem;">
                        <i class="fas fa-circle-info" style="color:#0284c7;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'هذا البريد يُستخدم مباشرة لتسجيل الدخول إلى البوابة ولتلقي إشعارات النظام.' : 'Used directly for logging into the portal and receiving alerts.'); ?></span>
                    </div>
                </div>

                
                <div>
                    <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'رقم الهاتف / الجوال' : 'Phone Number'); ?></label>
                    <div class="expert-input-group">
                        <input type="text" name="phone" value="<?php echo e(old('phone', $user->phone)); ?>" placeholder="+249..." dir="ltr" class="expert-input" style="padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>:2.75rem;">
                        <span class="expert-input-icon" style="<?php echo e(app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px'); ?>; color:#64748b;"><i class="fas fa-phone"></i></span>
                    </div>
                </div>

                
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:12px; padding:.9rem 1.15rem; font-size:.82rem; color:#475569; display:flex; align-items:center; gap:.85rem;">
                    <div style="width:36px; height:36px; border-radius:10px; background:#e0f2fe; color:#0284c7; display:flex; align-items:center; justify-content:center; font-size:1.05rem; flex-shrink:0;">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <div>
                        <strong style="color:#0f172a; display:block;"><?php echo e(app()->getLocale() === 'ar' ? 'الصلاحيات الإدارية الكاملة:' : 'Full Administrative Access:'); ?></strong>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'الحساب يمتلك صلاحيات إدارة منسقي البرامج، الهيكل الأكاديمي، ومراجعة وتدقيق الأساتذة.' : 'Full access to program coordinators, structure, and faculty reviews.'); ?></span>
                    </div>
                </div>

                
                <div style="padding-top:.75rem; border-top:1.5px solid #f1f5f9; display:flex; justify-content:flex-end;">
                    <button type="submit" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; font-weight:800; font-size:.9rem; padding:.75rem 2rem; border-radius:12px; border:none; box-shadow:0 4px 14px rgba(2,132,199,0.3); cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; transition:all .2s;">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'حفظ تعديلات البيانات' : 'Save Profile Changes'); ?></span>
                    </button>
                </div>
            </form>
        </div>

        
        <div class="account-card" style="border-color:#bae6fd;">
            <div class="account-card-header" style="background:linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); border-bottom-color:#bae6fd;">
                <div style="display:flex; align-items:center; gap:.75rem;">
                    <div style="width:40px; height:40px; border-radius:12px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.15rem; box-shadow:0 4px 12px rgba(2,132,199,0.3);">
                        <i class="fas fa-key"></i>
                    </div>
                    <div>
                        <h3 style="margin:0; font-size:1.1rem; font-weight:900; color:#0369a1; font-family:'Cairo', sans-serif;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'تغيير كلمة المرور والأمان' : 'Change Password & Security'); ?>

                        </h3>
                        <p style="margin:0; font-size:.78rem; color:#0284c7;">
                            <?php echo e(app()->getLocale() === 'ar' ? 'تحديث كلمة مرور الدخول وتأمين حساب الإدارة' : 'Update credentials and secure your account'); ?>

                        </p>
                    </div>
                </div>
                <span style="font-size:.74rem; background:#0284c7; color:#ffffff; padding:.25rem .75rem; border-radius:8px; font-weight:800;">
                    <i class="fas fa-lock"></i> <?php echo e(app()->getLocale() === 'ar' ? 'الأمان' : 'Security'); ?>

                </span>
            </div>

            <form method="POST" action="<?php echo e(route('admin.account.password.update', ['locale' => app()->getLocale()])); ?>" class="account-card-body" style="display:flex; flex-direction:column; gap:1.25rem;">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div>
                    <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'كلمة المرور الحالية للتأكيد *' : 'Current Password *'); ?></label>
                    <div class="expert-input-group">
                        <input type="password" id="inputCurrentPass" name="current_password" required placeholder="••••••••••••" dir="ltr" class="expert-input" style="padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>:2.75rem; padding-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>:2.75rem;">
                        <span class="expert-input-icon" style="<?php echo e(app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px'); ?>;"><i class="fas fa-lock"></i></span>
                        <button type="button" class="toggle-pass-btn" onclick="togglePasswordVisibility('inputCurrentPass', this)" aria-label="<?php echo e(app()->getLocale() === 'ar' ? 'إظهار كلمة المرور' : 'Show password'); ?>" style="<?php echo e(app()->getLocale() === 'ar' ? 'left:8px' : 'right:8px'); ?>;">
                            <i class="fas fa-eye-slash"></i>
                        </button>
                    </div>
                    <div style="font-size:.76rem; color:#64748b; margin-top:.35rem;">
                        <?php echo e(app()->getLocale() === 'ar' ? 'مطلوبة للتحقق من هويتك قبل اعتماد التغيير' : 'Required to confirm your identity before changes'); ?>

                    </div>
                </div>

                
                <div>
                    <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'كلمة المرور الجديدة *' : 'New Password *'); ?></label>
                    <div class="expert-input-group">
                        <input type="password" id="inputNewPass" name="password" required placeholder="••••••••••••" dir="ltr" class="expert-input" style="padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>:2.75rem; padding-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>:2.75rem;">
                        <span class="expert-input-icon" style="<?php echo e(app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px'); ?>;"><i class="fas fa-key"></i></span>
                        <button type="button" class="toggle-pass-btn" onclick="togglePasswordVisibility('inputNewPass', this)" aria-label="<?php echo e(app()->getLocale() === 'ar' ? 'إظهار كلمة المرور' : 'Show password'); ?>" style="<?php echo e(app()->getLocale() === 'ar' ? 'left:8px' : 'right:8px'); ?>;">
                            <i class="fas fa-eye-slash"></i>
                        </button>
                    </div>
                </div>

                
                <div>
                    <label class="expert-label"><?php echo e(app()->getLocale() === 'ar' ? 'تأكيد كلمة المرور الجديدة *' : 'Confirm New Password *'); ?></label>
                    <div class="expert-input-group">
                        <input type="password" id="inputConfirmPass" name="password_confirmation" required placeholder="••••••••••••" dir="ltr" class="expert-input" style="padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>:2.75rem; padding-<?php echo e(app()->getLocale() === 'ar' ? 'left' : 'right'); ?>:2.75rem;">
                        <span class="expert-input-icon" style="<?php echo e(app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px'); ?>;"><i class="fas fa-circle-check"></i></span>
                        <button type="button" class="toggle-pass-btn" onclick="togglePasswordVisibility('inputConfirmPass', this)" aria-label="<?php echo e(app()->getLocale() === 'ar' ? 'إظهار كلمة المرور' : 'Show password'); ?>" style="<?php echo e(app()->getLocale() === 'ar' ? 'left:8px' : 'right:8px'); ?>;">
                            <i class="fas fa-eye-slash"></i>
                        </button>
                    </div>
                </div>

                
                <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:12px; padding:.85rem 1rem; font-size:.78rem; color:#1e40af; line-height:1.6;">
                    <div style="font-weight:900; margin-bottom:.35rem; display:flex; align-items:center; gap:.4rem;">
                        <i class="fas fa-shield-halved" style="color:#0284c7;"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'متطلبات كلمة المرور القوية:' : 'Strong Password Guidelines:'); ?></span>
                    </div>
                    <ul style="margin:0; padding-<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>:1.25rem;">
                        <li><?php echo e(app()->getLocale() === 'ar' ? 'يجب ألا تقل عن 8 خانات.' : 'At least 8 characters long.'); ?></li>
                        <li><?php echo e(app()->getLocale() === 'ar' ? 'يفضل أن تجمع بين أحرف إنجليزية، أرقام، ورموز خاصة (!@#$).' : 'Combine uppercase, lowercase, numbers, and symbols.'); ?></li>
                    </ul>
                </div>

                
                <div style="padding-top:.75rem; border-top:1.5px solid #f1f5f9; display:flex; justify-content:flex-end;">
                    <button type="submit" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; font-weight:800; font-size:.9rem; padding:.75rem 2rem; border-radius:12px; border:none; box-shadow:0 4px 14px rgba(2,132,199,0.3); cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; transition:all .2s;">
                        <i class="fas fa-key"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'تحديث كلمة المرور الآن' : 'Update Password Now'); ?></span>
                    </button>
                </div>
            </form>
        </div>

    </div>

    
    <div class="account-card" style="margin-top:2.25rem; border-radius:22px; border:1.5px solid <?php echo e($faculty ? '#a7f3d0' : '#cbd5e1'); ?>; border-top:5px solid <?php echo e($faculty ? '#059669' : '#0284c7'); ?>; background:#ffffff; box-shadow:0 8px 24px rgba(15,23,42,0.05);">
        <div class="account-card-header" style="background:<?php echo e($faculty ? 'linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%)' : 'linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%)'); ?>; border-bottom:1.5px solid <?php echo e($faculty ? '#bbf7d0' : '#e2e8f0'); ?>; padding:1.35rem 1.75rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
            <div style="display:flex; align-items:center; gap:.85rem;">
                <div style="width:46px; height:46px; border-radius:14px; background:<?php echo e($faculty ? 'linear-gradient(135deg, #059669 0%, #10b981 100%)' : 'linear-gradient(135deg, #0284c7 0%, #0369a1 100%)'); ?>; color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.3rem; box-shadow:0 4px 14px <?php echo e($faculty ? 'rgba(5,150,105,0.3)' : 'rgba(2,132,199,0.3)'); ?>;">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div>
                    <h3 style="margin:0; font-size:1.2rem; font-weight:900; color:#0f172a; font-family:'Cairo', sans-serif;">
                        <?php echo e(app()->getLocale() === 'ar' ? 'الصفة الأكاديمية وملف هيئة التدريس' : 'Faculty Affiliation & Academic Profile'); ?>

                    </h3>
                    <p style="margin:0; font-size:.82rem; color:#64748b; margin-top:.15rem;">
                        <?php echo e(app()->getLocale() === 'ar' ? 'التحكم في ربط الحساب بملف تدريسي كأستاذ/محاضر بالكلية، أو إبقائه حساباً إدارياً بحتاً' : 'Manage whether this administrative account holds an active academic faculty appointment'); ?>

                    </p>
                </div>
            </div>

            <?php if($faculty): ?>
                <span style="font-size:.84rem; background:#ecfdf5; color:#047857; padding:.45rem 1.1rem; border-radius:999px; font-weight:900; border:1.5px solid #a7f3d0; display:inline-flex; align-items:center; gap:.45rem; box-shadow:0 2px 8px rgba(5,150,105,0.12);">
                    <i class="fas fa-circle-check" style="font-size:1rem;"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'عضو هيئة تدريس معتمد بالكلية' : 'Active Faculty Member'); ?></span>
                </span>
            <?php else: ?>
                <span style="font-size:.84rem; background:#f1f5f9; color:#334155; padding:.45rem 1.1rem; border-radius:999px; font-weight:900; border:1.5px solid #cbd5e1; display:inline-flex; align-items:center; gap:.45rem; box-shadow:0 2px 6px rgba(0,0,0,0.04);">
                    <i class="fas fa-user-gear" style="font-size:1rem; color:#64748b;"></i>
                    <span><?php echo e(app()->getLocale() === 'ar' ? 'حساب إداري بحت (ليس عضو تدريس)' : 'Administrative Account Only'); ?></span>
                </span>
            <?php endif; ?>
        </div>

        <div style="padding:1.75rem;">
            <?php if($faculty): ?>
                
                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:1.25rem; margin-bottom:1.5rem;">
                    <div style="background:#ffffff; border:1.5px solid #e2e8f0; border-top:3.5px solid #d97706; border-radius:16px; padding:1.15rem 1.35rem; box-shadow:0 2px 10px rgba(15,23,42,0.03);">
                        <span style="font-size:.76rem; color:#64748b; font-weight:800; display:block; margin-bottom:.35rem;"><?php echo e(app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية' : 'Academic Rank'); ?></span>
                        <strong style="font-size:1.1rem; color:#0f172a; display:flex; align-items:center; gap:.5rem;">
                            <span style="width:28px; height:28px; border-radius:8px; background:#fef3c7; color:#d97706; display:inline-flex; align-items:center; justify-content:center; font-size:.85rem;"><i class="fas fa-award"></i></span>
                            <span><?php echo e($faculty->academicRank ? (app()->getLocale() === 'ar' ? $faculty->academicRank->name_ar : $faculty->academicRank->name_en) : (app()->getLocale() === 'ar' ? 'غير محددة' : 'Not assigned')); ?></span>
                        </strong>
                    </div>

                    <div style="background:#ffffff; border:1.5px solid #e2e8f0; border-top:3.5px solid #0284c7; border-radius:16px; padding:1.15rem 1.35rem; box-shadow:0 2px 10px rgba(15,23,42,0.03);">
                        <span style="font-size:.76rem; color:#64748b; font-weight:800; display:block; margin-bottom:.35rem;"><?php echo e(app()->getLocale() === 'ar' ? 'البرنامج / القسم الأكاديمي' : 'Department / Program'); ?></span>
                        <strong style="font-size:1.1rem; color:#0f172a; display:flex; align-items:center; gap:.5rem;">
                            <span style="width:28px; height:28px; border-radius:8px; background:#e0f2fe; color:#0284c7; display:inline-flex; align-items:center; justify-content:center; font-size:.85rem;"><i class="fas fa-building-columns"></i></span>
                            <span><?php echo e($faculty->department ? (app()->getLocale() === 'ar' ? $faculty->department->name_ar : $faculty->department->name_en) : (app()->getLocale() === 'ar' ? 'غير محدد' : 'Not assigned')); ?></span>
                        </strong>
                    </div>

                    <div style="background:#ffffff; border:1.5px solid #e2e8f0; border-top:3.5px solid #059669; border-radius:16px; padding:1.15rem 1.35rem; box-shadow:0 2px 10px rgba(15,23,42,0.03);">
                        <span style="font-size:.76rem; color:#64748b; font-weight:800; display:block; margin-bottom:.35rem;"><?php echo e(app()->getLocale() === 'ar' ? 'حالة الظهور في دليل التدريس' : 'Public Directory Status'); ?></span>
                        <strong style="font-size:1.1rem; color:#059669; display:flex; align-items:center; gap:.5rem;">
                            <span style="width:28px; height:28px; border-radius:8px; background:#ecfdf5; color:#059669; display:inline-flex; align-items:center; justify-content:center; font-size:.85rem;"><i class="fas fa-globe"></i></span>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'ظاهر ومدرج بالدليل العام' : 'Visible in Faculty Directory'); ?></span>
                        </strong>
                    </div>
                </div>

                
                <div style="background:linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%); border:1.5px solid #bbf7d0; border-right:4.5px solid #10b981; border-radius:16px; padding:1.25rem 1.5rem; margin-bottom:1.5rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1.25rem;">
                    <div style="display:flex; align-items:center; gap:.85rem; color:#166534; font-size:.9rem; font-weight:700;">
                        <div style="width:38px; height:38px; border-radius:10px; background:#dcfce7; color:#16a34a; display:flex; align-items:center; justify-content:center; font-size:1.15rem; flex-shrink:0;">
                            <i class="fas fa-id-badge"></i>
                        </div>
                        <span style="line-height:1.6;">
                            <?php echo e(app()->getLocale() === 'ar' 
                                ? 'بما أنك عضو هيئة تدريس، فإن رابط «ملفي الأكاديمي» متاح لك في القائمة الجانبية لإدارة أبحاثك وشهاداتك وسيرتك الذاتية وتحديثها مباشرة.' 
                                : 'Because you are affiliated as faculty, "My Academic Profile" is active for managing research, publications, and CV.'); ?>

                        </span>
                    </div>

                    <div style="display:flex; align-items:center; gap:.75rem;">
                        <a href="<?php echo e(route('faculty.profile.show', ['locale' => app()->getLocale()])); ?>" target="_blank" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#fff; font-weight:800; border-radius:12px; font-size:.88rem; padding:.65rem 1.35rem; display:inline-flex; align-items:center; gap:.5rem; text-decoration:none; box-shadow:0 3px 10px rgba(2,132,199,0.25);">
                            <i class="fas fa-pen-to-square"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'إدارة ملفي الأكاديمي' : 'Open Academic Profile'); ?></span>
                        </a>
                        <a href="<?php echo e(route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $faculty->slug])); ?>" target="_blank" class="btn btn-outline" style="font-weight:800; border-radius:12px; font-size:.88rem; padding:.65rem 1.35rem; display:inline-flex; align-items:center; gap:.5rem; border:1.5px solid #cbd5e1; background:#ffffff; color:#334155;">
                            <i class="fas fa-arrow-up-right-from-square"></i>
                            <span><?php echo e(app()->getLocale() === 'ar' ? 'الملف العام' : 'Public View'); ?></span>
                        </a>
                    </div>
                </div>

                
                <div style="background:#fffaf0; border:1.5px solid #fed7aa; border-radius:16px; padding:1.25rem 1.5rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1.25rem;">
                    <div style="display:flex; align-items:center; gap:.75rem;">
                        <div style="width:36px; height:36px; border-radius:10px; background:#ffedd5; color:#ea580c; display:flex; align-items:center; justify-content:center; font-size:1.05rem; flex-shrink:0;">
                            <i class="fas fa-triangle-exclamation"></i>
                        </div>
                        <div>
                            <div style="font-size:.9rem; font-weight:800; color:#9a3412;"><?php echo e(app()->getLocale() === 'ar' ? 'إلغاء الارتباط الأكاديمي (حساب إداري فقط):' : 'Unlink Academic Profile (Admin Only):'); ?></div>
                            <div style="font-size:.8rem; color:#7c2d12; margin-top:.15rem;">
                                <?php echo e(app()->getLocale() === 'ar' ? 'إذا كنت مديراً تقنياً أو إدارياً فقط ولست من طاقم التدريس، يمكنك إلغاء ملف التدريس لإخفاء حسابك من دليل الأساتذة.' : 'If you are purely technical/administrative staff, you can unlink this academic profile.'); ?>

                            </div>
                        </div>
                    </div>

                    <button type="button" onclick="openUnlinkModal()" class="btn" style="background:#fee2e2; color:#dc2626; border:1.5px solid #fca5a5; font-weight:800; font-size:.88rem; padding:.65rem 1.5rem; border-radius:12px; cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; transition:all .2s; box-shadow:0 2px 6px rgba(220,38,38,0.1);">
                        <i class="fas fa-user-slash"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'إلغاء الملف الأكاديمي (تحويل لإداري بحت)' : 'Unlink Profile'); ?></span>
                    </button>
                </div>

            <?php else: ?>
                
                
                
                <div style="background:linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border:1.5px solid #e2e8f0; border-right:4.5px solid #0284c7; border-radius:18px; padding:1.4rem 1.6rem; margin-bottom:1.5rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1.25rem;">
                    <div style="display:flex; align-items:flex-start; gap:1rem; flex:1; min-width:280px;">
                        <div style="width:44px; height:44px; border-radius:12px; background:#e0f2fe; color:#0284c7; display:flex; align-items:center; justify-content:center; font-size:1.3rem; flex-shrink:0; margin-top:.15rem; box-shadow:0 3px 8px rgba(2,132,199,0.15);">
                            <i class="fas fa-shield-halved"></i>
                        </div>
                        <div>
                            <h4 style="margin:0 0 .35rem 0; font-size:1.02rem; font-weight:900; color:#0f172a;">
                                <?php echo e(app()->getLocale() === 'ar' ? 'حسابك الحالي إداري بحت (لا يمتلك ملفاً أكاديمياً)' : 'Administrative Account Only (No Faculty Profile)'); ?>

                            </h4>
                            <p style="margin:0; font-size:.86rem; color:#475569; line-height:1.65;">
                                <?php echo e(app()->getLocale() === 'ar'
                                    ? 'هذا الحساب مخصص للإدارة وإشراف النظام فقط، ولذلك تم حجبه تلقائياً عن دليل أعضاء هيئة التدريس العام وبوابات البحث العلمي تجنباً للخلط. إذا كنت في الواقع من أعضاء هيئة التدريس بالكلية (أستاذ، مشارك، مساعد، محاضر...)، يمكنك الضغط على الزر لإنشاء وتفعيل ملفك الأكاديمي فوراً.'
                                    : 'This account is designated for administrative management only and is excluded from the public faculty directory. If you also hold an academic faculty appointment, activate your profile now.'); ?>

                            </p>
                        </div>
                    </div>

                </div>

                
                <div style="background:#ffffff; border:1.5px solid #e2e8f0; border-radius:18px; padding:1.5rem 1.75rem; box-shadow:0 2px 10px rgba(15,23,42,0.02);">
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.35rem; padding-bottom:.75rem; border-bottom:1.5px solid #f1f5f9; flex-wrap:wrap; gap:.75rem;">
                        <div style="display:flex; align-items:center; gap:.65rem;">
                            <span style="width:32px; height:32px; border-radius:8px; background:#ecfdf5; color:#059669; display:inline-flex; align-items:center; justify-content:center; font-size:.95rem;"><i class="fas fa-id-card-clip"></i></span>
                            <h4 style="margin:0; font-size:1rem; font-weight:900; color:#0f172a;">
                                <?php echo e(app()->getLocale() === 'ar' ? 'إعداد وتفعيل الملف الأكاديمي كعضو هيئة تدريس:' : 'Configure & Activate Academic Profile:'); ?>

                            </h4>
                        </div>
                        <span style="font-size:.76rem; font-weight:800; background:#f0f9ff; color:#0284c7; padding:.25rem .7rem; border-radius:8px; border:1px solid #bae6fd;">
                            <i class="fas fa-sliders" style="margin-left:4px;"></i> <?php echo e(app()->getLocale() === 'ar' ? 'خيارات التعيين الأكاديمي' : 'Appointment Options'); ?>

                        </span>
                    </div>

                    <form method="POST" action="<?php echo e(route('admin.account.faculty.create', ['locale' => app()->getLocale()])); ?>">
                        <?php echo csrf_field(); ?>
                        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(230px, 1fr)); gap:1.35rem; margin-bottom:1.5rem;">
                            
                            <div>
                                <label class="expert-label">
                                    <i class="fas fa-award" style="color:#d97706; margin-left:4px;"></i>
                                    <?php echo e(app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية *' : 'Academic Rank *'); ?>

                                </label>
                                <select name="academic_rank_id" required class="expert-select">
                                    <option value=""><?php echo e(app()->getLocale() === 'ar' ? '— اختر الرتبة الأكاديمية —' : '— Select Academic Rank —'); ?></option>
                                    <?php $__currentLoopData = $academicRanks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($rank->id); ?>"><?php echo e(app()->getLocale() === 'ar' ? $rank->name_ar : $rank->name_en); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            
                            <div>
                                <label class="expert-label">
                                    <i class="fas fa-building-columns" style="color:#0284c7; margin-left:4px;"></i>
                                    <?php echo e(app()->getLocale() === 'ar' ? 'البرنامج / القسم الأكاديمي *' : 'Academic Program *'); ?>

                                </label>
                                <?php if(isset($managedDepartment) && $managedDepartment && !$user->isSuperAdmin()): ?>
                                    <input type="hidden" name="department_id" value="<?php echo e($managedDepartment->id); ?>">
                                    <select class="expert-select" disabled style="background:#f1f5f9 !important; cursor:not-allowed;">
                                        <option value="<?php echo e($managedDepartment->id); ?>" selected><?php echo e(app()->getLocale() === 'ar' ? $managedDepartment->name_ar : $managedDepartment->name_en); ?></option>
                                    </select>
                                <?php else: ?>
                                    <select name="department_id" required class="expert-select">
                                        <option value=""><?php echo e(app()->getLocale() === 'ar' ? '— اختر البرنامج الأكاديمي —' : '— Select Program —'); ?></option>
                                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($dept->id); ?>" <?php echo e((isset($managedDepartment) && $managedDepartment?->id === $dept->id) ? 'selected' : ''); ?>><?php echo e(app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                <?php endif; ?>
                            </div>

                            
                            <div>
                                <label class="expert-label">
                                    <i class="fas fa-user-tag" style="color:#6366f1; margin-left:4px;"></i>
                                    <?php echo e(app()->getLocale() === 'ar' ? 'اللقب الأكاديمي' : 'Title'); ?>

                                </label>
                                <select name="title_ar" class="expert-select">
                                    <option value="د."><?php echo e(app()->getLocale() === 'ar' ? 'د. (دكتور)' : 'Dr.'); ?></option>
                                    <option value="أ.د."><?php echo e(app()->getLocale() === 'ar' ? 'أ.د. (بروفيسور)' : 'Prof.'); ?></option>
                                    <option value="م."><?php echo e(app()->getLocale() === 'ar' ? 'م. (مهندس)' : 'Eng.'); ?></option>
                                    <option value="أ."><?php echo e(app()->getLocale() === 'ar' ? 'أ. (أستاذ)' : 'Mr.'); ?></option>
                                </select>
                            </div>

                            
                            <div>
                                <label class="expert-label">
                                    <i class="fas fa-venus-mars" style="color:#64748b; margin-left:4px;"></i>
                                    <?php echo e(app()->getLocale() === 'ar' ? 'النوع / الجنس *' : 'Gender *'); ?>

                                </label>
                                <select name="gender" required class="expert-select">
                                    <option value="male"><?php echo e(app()->getLocale() === 'ar' ? 'ذكر' : 'Male'); ?></option>
                                    <option value="female"><?php echo e(app()->getLocale() === 'ar' ? 'أنثى' : 'Female'); ?></option>
                                </select>
                            </div>
                        </div>

                        <div style="display:flex; justify-content:flex-end; padding-top:1rem; border-top:1.5px solid #f1f5f9;">
                            <button type="submit" class="btn" style="background:linear-gradient(135deg, #059669 0%, #047857 100%); color:#ffffff; font-weight:900; font-size:.92rem; padding:.8rem 2.4rem; border-radius:14px; border:none; box-shadow:0 4px 16px rgba(5,150,105,0.32); cursor:pointer; display:inline-flex; align-items:center; gap:.55rem; transition:all .2s;">
                                <i class="fas fa-circle-check" style="font-size:1.1rem;"></i>
                                <span><?php echo e(app()->getLocale() === 'ar' ? 'تفعيل وإنشاء ملفي الأكاديمي كعضو هيئة تدريس' : 'Activate My Faculty Profile'); ?></span>
                            </button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>


<div id="unlinkFacultyModal" class="modal-backdrop" onclick="if(event.target === this) closeUnlinkModal()">
    <div class="modal-card" style="max-width:500px; width:100%; border:2px solid #fecaca; position:relative; overflow:hidden;">
        
        <button type="button" onclick="closeUnlinkModal()" style="position:absolute; top:16px; <?php echo e(app()->getLocale() === 'ar' ? 'left:16px' : 'right:16px'); ?>; width:34px; height:34px; border-radius:50%; background:#f1f5f9; border:none; color:#64748b; font-size:1.2rem; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#e2e8f0'; this.style.color='#0f172a'" onmouseout="this.style.background='#f1f5f9'; this.style.color='#64748b'">&times;</button>

        
        <div style="height:6px; background:linear-gradient(90deg, #dc2626 0%, #ef4444 100%);"></div>

        <div style="padding:2.2rem 1.85rem 1.75rem; text-align:center;">
            
            <div style="width:72px; height:72px; border-radius:50%; background:#fef2f2; border:2.5px solid #fecaca; color:#dc2626; font-size:2rem; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; box-shadow:0 8px 22px rgba(220,38,38,0.2);">
                <i class="fas fa-user-slash"></i>
            </div>

            <h3 style="font-size:1.3rem; font-weight:900; color:#0f172a; margin:0 0 .5rem 0; font-family:'Cairo', sans-serif;">
                <?php echo e(app()->getLocale() === 'ar' ? 'تأكيد إلغاء الصفة الأكاديمية' : 'Confirm Unlinking Academic Profile'); ?>

            </h3>

            <p style="color:#64748b; font-size:.88rem; line-height:1.65; margin:0 0 1.25rem 0;">
                <?php echo e(app()->getLocale() === 'ar'
                    ? 'هل أنت متأكد من رغبتك في إلغاء صفتك الأكاديمية؟ سيتم إخفاء حسابك من دليل أعضاء هيئة التدريس العام وإزالة رابط «ملفي الأكاديمي» من قائمتك الجانبية، وسيصبح حسابك إدارياً بحتاً.'
                    : 'Are you sure you want to unlink your faculty profile? Your account will be removed from the public faculty directory and become administrative only.'); ?>

            </p>

            <div style="background:#fff1f2; border:1px solid #fecdd3; border-radius:12px; padding:.75rem 1rem; margin-bottom:1.5rem; font-size:.82rem; color:#9f1239; text-align:<?php echo e(app()->getLocale() === 'ar' ? 'right' : 'left'); ?>; display:flex; align-items:center; gap:.5rem;">
                <i class="fas fa-circle-info" style="color:#e11d48; font-size:1.05rem; flex-shrink:0;"></i>
                <span><?php echo e(app()->getLocale() === 'ar' ? 'ملاحظة: يمكنك إعادة تفعيل صفتك الأكاديمية في أي وقت لاحقاً من هذه الصفحة بنقرة زر واحدة.' : 'You can reactivate your faculty profile at any time from this page.'); ?></span>
            </div>

            <form id="unlinkFacultyForm" method="POST" action="<?php echo e(route('admin.account.faculty.destroy', ['locale' => app()->getLocale()])); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <div style="display:flex; align-items:center; gap:.85rem; justify-content:center;">
                    <button type="button" onclick="closeUnlinkModal()" class="btn btn-outline" style="border-radius:12px; padding:.65rem 1.6rem; font-weight:800; font-size:.88rem; border:1.5px solid #cbd5e1; background:#ffffff; color:#475569; cursor:pointer;">
                        <?php echo e(app()->getLocale() === 'ar' ? 'تراجع' : 'Cancel'); ?>

                    </button>
                    <button type="submit" class="btn" style="background:linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color:#ffffff; font-weight:900; font-size:.88rem; padding:.65rem 1.75rem; border-radius:12px; border:none; box-shadow:0 4px 14px rgba(220,38,38,0.3); cursor:pointer; display:inline-flex; align-items:center; gap:.5rem;">
                        <i class="fas fa-trash-can"></i>
                        <span><?php echo e(app()->getLocale() === 'ar' ? 'نعم، إلغاء وتحويل لإداري' : 'Yes, Unlink Profile'); ?></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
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

// ── Modals Controls for Academic Faculty Persona ──
function openUnlinkModal() {
    const modal = document.getElementById('unlinkFacultyModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeUnlinkModal() {
    const modal = document.getElementById('unlinkFacultyModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Escape Key to Dismiss All Modals
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeUnlinkModal();
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\mb\Desktop\fajr-faculty-portal\resources\views\admin\account\index.blade.php ENDPATH**/ ?>