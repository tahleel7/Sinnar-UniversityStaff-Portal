@extends('layouts.admin')
@section('title', app()->getLocale() === 'ar' ? 'إعدادات الحساب وبيانات الدخول' : 'Account & Security Settings')
@section('page-title', app()->getLocale() === 'ar' ? 'إعدادات الحساب وبيانات الدخول' : 'Account & Security Settings')

@push('styles')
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
        height: 44px;
        padding: 0.55rem 1.1rem;
        font-size: 0.92rem;
        color: #0f172a;
        background: #ffffff !important;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        outline: none;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }
    .expert-input-group .expert-input:focus {
        border-color: #0284c7 !important;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15) !important;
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
@endpush

@section('content')
<div style="width:100%; max-width:1400px; margin:0 auto; padding:0.25rem 0.25rem 2rem;">

    {{-- Breadcrumb & Head --}}
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <div style="display:flex; align-items:center; gap:.5rem; font-size:.82rem; color:#64748b; margin-bottom:.35rem; font-weight:700;">
                <a href="{{ route('admin.dashboard', ['locale' => app()->getLocale()]) }}" style="color:#0284c7; text-decoration:none;">{{ app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard' }}</a>
                <span>/</span>
                <span>{{ app()->getLocale() === 'ar' ? 'الملف الشخصي والحساب' : 'Profile & Account' }}</span>
            </div>
            <h1 style="font-size:1.75rem; font-weight:900; color:#0f172a; margin:0; display:flex; align-items:center; gap:.65rem;">
                <i class="fas fa-user-shield" style="color:#0284c7;"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'إعدادات الحساب وبيانات الدخول' : 'Account & Login Credentials' }}</span>
            </h1>
        </div>

        <span style="display:inline-flex; align-items:center; gap:.5rem; background:#e0f2fe; color:#0369a1; padding:.45rem 1.1rem; border-radius:999px; font-weight:800; font-size:.84rem; border:1.5px solid #bae6fd;">
            <i class="fas fa-shield-halved"></i>
            <span>{{ $user->isSuperAdmin() ? (app()->getLocale() === 'ar' ? 'صلاحية: مدير النظام الكاملة' : 'Role: Super Administrator') : (app()->getLocale() === 'ar' ? 'صلاحية: منسق برنامج' : 'Role: Coordinator') }}</span>
        </span>
    </div>

    {{-- Profile Overview Top Card (White Elegant Theme) --}}
    <div style="background:#ffffff; border:1.5px solid #e2e8f0; border-radius:20px; padding:1.5rem 2rem; margin-bottom:2rem; box-shadow:0 4px 16px rgba(15,23,42,0.04); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1.5rem;">
        
        <div style="display:flex; align-items:center; gap:1.35rem;">
            <div style="width:68px; height:68px; border-radius:18px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.85rem; font-weight:900; box-shadow:0 6px 18px rgba(2,132,199,0.3); border:2.5px solid #e0f2fe; flex-shrink:0;">
                {{ Str::upper(Str::substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div style="display:flex; align-items:center; gap:.75rem; flex-wrap:wrap;">
                    <h2 style="font-size:1.4rem; font-weight:900; margin:0; color:#0f172a; font-family:'Cairo', sans-serif;">{{ $user->name }}</h2>
                    <span style="font-size:.74rem; background:#ecfdf5; color:#059669; padding:.25rem .75rem; border-radius:999px; font-weight:800; border:1px solid #a7f3d0; display:inline-flex; align-items:center; gap:.35rem;">
                        <i class="fas fa-circle-check"></i>
                        {{ app()->getLocale() === 'ar' ? 'حساب نشط ومفعل' : 'Active Account' }}
                    </span>
                </div>
                <div style="display:flex; align-items:center; gap:1rem; margin-top:.5rem; flex-wrap:wrap; font-size:.86rem;">
                    <span style="display:inline-flex; align-items:center; gap:.45rem; background:#f8fafc; padding:.35rem .85rem; border-radius:10px; border:1px solid #e2e8f0;">
                        <i class="fas fa-envelope" style="color:#0284c7;"></i>
                        <span dir="ltr" style="color:#0f172a; font-weight:700;">{{ $user->email }}</span>
                    </span>
                    <span style="display:inline-flex; align-items:center; gap:.45rem; background:#f8fafc; padding:.35rem .85rem; border-radius:10px; border:1px solid #e2e8f0;">
                        <i class="fas fa-phone" style="color:#0284c7;"></i>
                        <span dir="ltr" style="color:{{ $user->phone ? '#0f172a' : '#94a3b8' }}; font-weight:800;">
                            {{ $user->phone ? $user->phone : (app()->getLocale() === 'ar' ? 'لم يتم تسجيل هاتف' : 'No phone registered') }}
                        </span>
                    </span>
                    <span style="display:inline-flex; align-items:center; gap:.45rem; background:#f8fafc; padding:.35rem .85rem; border-radius:10px; border:1px solid #e2e8f0;">
                        <i class="fas fa-calendar-check" style="color:#0284c7;"></i>
                        <span style="color:#475569; font-weight:700;">{{ app()->getLocale() === 'ar' ? 'تاريخ التسجيل:' : 'Member since:' }} {{ $user->created_at?->format('Y-m-d') }}</span>
                    </span>
                </div>
            </div>
        </div>

        <div style="background:#f0f9ff; border:1.5px solid #bae6fd; border-radius:14px; padding:.75rem 1.25rem; text-align:center;">
            <div style="font-size:.76rem; color:#0369a1; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'المستوى الأمني' : 'Security Level' }}</div>
            <div style="font-size:1.05rem; font-weight:900; color:#0284c7; margin-top:.2rem; display:flex; align-items:center; justify-content:center; gap:.4rem;">
                <i class="fas fa-lock"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'محمي ومعتمد' : 'Protected' }}</span>
            </div>
        </div>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
    <div style="background:#ecfdf5; border:1.5px solid #a7f3d0; color:#065f46; padding:1rem 1.35rem; border-radius:14px; margin-bottom:1.5rem; display:flex; align-items:center; gap:.75rem; font-weight:800; font-size:.92rem; box-shadow:0 4px 12px rgba(16,185,129,0.1);">
        <div style="width:32px; height:32px; border-radius:50%; background:#10b981; color:#fff; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
            <i class="fas fa-check"></i>
        </div>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('success_password'))
    <div style="background:#ecfdf5; border:1.5px solid #a7f3d0; color:#065f46; padding:1rem 1.35rem; border-radius:14px; margin-bottom:1.5rem; display:flex; align-items:center; gap:.75rem; font-weight:800; font-size:.92rem; box-shadow:0 4px 12px rgba(16,185,129,0.1);">
        <div style="width:32px; height:32px; border-radius:50%; background:#10b981; color:#fff; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
            <i class="fas fa-key"></i>
        </div>
        <span>{{ session('success_password') }}</span>
    </div>
    @endif

    @if(isset($errors) && $errors->any())
    <div style="background:#fef2f2; border:1.5px solid #fecaca; color:#991b1b; padding:1rem 1.35rem; border-radius:14px; margin-bottom:1.5rem; box-shadow:0 4px 12px rgba(220,38,38,0.08);">
        <div style="display:flex; align-items:center; gap:.65rem; font-weight:900; margin-bottom:.5rem; font-size:.95rem;">
            <i class="fas fa-triangle-exclamation" style="font-size:1.15rem; color:#dc2626;"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'يرجى مراجعة الأخطاء التالية:' : 'Please check the following errors:' }}</span>
        </div>
        <ul style="margin:0; padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:1.5rem; font-size:.88rem; font-weight:700; line-height:1.6;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Grid 2 Cards: Profile Details (Left) + Password Change (Right) --}}
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.75rem; align-items:start;">

        {{-- CARD 1: Update Profile & Email --}}
        <div class="account-card">
            <div class="account-card-header">
                <div style="display:flex; align-items:center; gap:.75rem;">
                    <div style="width:40px; height:40px; border-radius:12px; background:#e0f2fe; color:#0284c7; display:flex; align-items:center; justify-content:center; font-size:1.15rem;">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div>
                        <h3 style="margin:0; font-size:1.1rem; font-weight:900; color:#0f172a; font-family:'Cairo', sans-serif;">
                            {{ app()->getLocale() === 'ar' ? 'البيانات الأساسية والبريد' : 'Profile & Email' }}
                        </h3>
                        <p style="margin:0; font-size:.78rem; color:#64748b;">
                            {{ app()->getLocale() === 'ar' ? 'تعديل اسم مدير النظام والبريد الإلكتروني للدخول' : 'Update administrator name and login email' }}
                        </p>
                    </div>
                </div>
                <span style="font-size:.74rem; background:#f1f5f9; color:#475569; padding:.25rem .65rem; border-radius:8px; font-weight:800;">
                    {{ app()->getLocale() === 'ar' ? 'بيانات الهوية' : 'Identity' }}
                </span>
            </div>

            <form method="POST" action="{{ route('admin.account.profile.update', ['locale' => app()->getLocale()]) }}" class="account-card-body" style="display:flex; flex-direction:column; gap:1.25rem;">
                @csrf
                @method('PUT')

                {{-- Full Name --}}
                <div>
                    <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'اسم مدير النظام بالكامل *' : 'Full Name *' }}</label>
                    <div class="expert-input-group">
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="expert-input" style="padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:2.75rem;">
                        <span class="expert-input-icon" style="{{ app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px' }};"><i class="fas fa-user"></i></span>
                    </div>
                </div>

                {{-- Institutional Login Email --}}
                <div>
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.35rem;">
                        <label class="expert-label" style="margin:0;">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني المؤسسي للدخول *' : 'Institutional Email *' }}</label>
                        <span style="font-size:.72rem; color:#0284c7; font-weight:800; background:#f0f9ff; padding:.15rem .5rem; border-radius:6px; border:1px solid #bae6fd;">
                            {{ app()->getLocale() === 'ar' ? 'اسم المستخدم للدخول' : 'Login Username' }}
                        </span>
                    </div>
                    <div class="expert-input-group">
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" dir="ltr" required class="expert-input" style="padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:2.75rem; font-weight:700;">
                        <span class="expert-input-icon" style="{{ app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px' }};"><i class="fas fa-envelope"></i></span>
                    </div>
                    <div style="font-size:.76rem; color:#64748b; margin-top:.35rem; display:flex; align-items:center; gap:.35rem;">
                        <i class="fas fa-circle-info" style="color:#0284c7;"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'هذا البريد يُستخدم مباشرة لتسجيل الدخول إلى البوابة ولتلقي إشعارات النظام.' : 'Used directly for logging into the portal and receiving alerts.' }}</span>
                    </div>
                </div>

                {{-- Phone Number --}}
                <div>
                    <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف / الجوال' : 'Phone Number' }}</label>
                    <div class="expert-input-group">
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+249..." dir="ltr" class="expert-input" style="padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:2.75rem;">
                        <span class="expert-input-icon" style="{{ app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px' }}; color:#64748b;"><i class="fas fa-phone"></i></span>
                    </div>
                </div>

                {{-- Role & Department Info Badge --}}
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:12px; padding:.9rem 1.15rem; font-size:.82rem; color:#475569; display:flex; align-items:center; gap:.85rem;">
                    <div style="width:36px; height:36px; border-radius:10px; background:#e0f2fe; color:#0284c7; display:flex; align-items:center; justify-content:center; font-size:1.05rem; flex-shrink:0;">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <div>
                        <strong style="color:#0f172a; display:block;">{{ app()->getLocale() === 'ar' ? 'الصلاحيات الإدارية الكاملة:' : 'Full Administrative Access:' }}</strong>
                        <span>{{ app()->getLocale() === 'ar' ? 'الحساب يمتلك صلاحيات إدارة منسقي البرامج، الهيكل الأكاديمي، ومراجعة وتدقيق الأساتذة.' : 'Full access to program coordinators, structure, and faculty reviews.' }}</span>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div style="padding-top:.75rem; border-top:1.5px solid #f1f5f9; display:flex; justify-content:flex-end;">
                    <button type="submit" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; font-weight:800; font-size:.9rem; padding:.75rem 2rem; border-radius:12px; border:none; box-shadow:0 4px 14px rgba(2,132,199,0.3); cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; transition:all .2s;">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'حفظ تعديلات البيانات' : 'Save Profile Changes' }}</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- CARD 2: Security & Password Update --}}
        <div class="account-card" style="border-color:#bae6fd;">
            <div class="account-card-header" style="background:linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); border-bottom-color:#bae6fd;">
                <div style="display:flex; align-items:center; gap:.75rem;">
                    <div style="width:40px; height:40px; border-radius:12px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.15rem; box-shadow:0 4px 12px rgba(2,132,199,0.3);">
                        <i class="fas fa-key"></i>
                    </div>
                    <div>
                        <h3 style="margin:0; font-size:1.1rem; font-weight:900; color:#0369a1; font-family:'Cairo', sans-serif;">
                            {{ app()->getLocale() === 'ar' ? 'تغيير كلمة المرور والأمان' : 'Change Password & Security' }}
                        </h3>
                        <p style="margin:0; font-size:.78rem; color:#0284c7;">
                            {{ app()->getLocale() === 'ar' ? 'تحديث كلمة مرور الدخول وتأمين حساب الإدارة' : 'Update credentials and secure your account' }}
                        </p>
                    </div>
                </div>
                <span style="font-size:.74rem; background:#0284c7; color:#ffffff; padding:.25rem .75rem; border-radius:8px; font-weight:800;">
                    <i class="fas fa-lock"></i> {{ app()->getLocale() === 'ar' ? 'الأمان' : 'Security' }}
                </span>
            </div>

            <form method="POST" action="{{ route('admin.account.password.update', ['locale' => app()->getLocale()]) }}" class="account-card-body" style="display:flex; flex-direction:column; gap:1.25rem;">
                @csrf
                @method('PUT')

                {{-- Current Password --}}
                <div>
                    <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'كلمة المرور الحالية للتأكيد *' : 'Current Password *' }}</label>
                    <div class="expert-input-group">
                        <input type="password" id="inputCurrentPass" name="current_password" required placeholder="••••••••••••" dir="ltr" class="expert-input" style="padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:2.75rem; padding-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}:2.75rem;">
                        <span class="expert-input-icon" style="{{ app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px' }};"><i class="fas fa-lock"></i></span>
                        <button type="button" class="toggle-pass-btn" onclick="togglePasswordVisibility('inputCurrentPass', this)" style="{{ app()->getLocale() === 'ar' ? 'left:8px' : 'right:8px' }};">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div style="font-size:.76rem; color:#64748b; margin-top:.35rem;">
                        {{ app()->getLocale() === 'ar' ? 'مطلوبة للتحقق من هويتك قبل اعتماد التغيير' : 'Required to confirm your identity before changes' }}
                    </div>
                </div>

                {{-- New Password --}}
                <div>
                    <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'كلمة المرور الجديدة *' : 'New Password *' }}</label>
                    <div class="expert-input-group">
                        <input type="password" id="inputNewPass" name="password" required placeholder="••••••••••••" dir="ltr" class="expert-input" style="padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:2.75rem; padding-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}:2.75rem;">
                        <span class="expert-input-icon" style="{{ app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px' }};"><i class="fas fa-key"></i></span>
                        <button type="button" class="toggle-pass-btn" onclick="togglePasswordVisibility('inputNewPass', this)" style="{{ app()->getLocale() === 'ar' ? 'left:8px' : 'right:8px' }};">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                {{-- Confirm New Password --}}
                <div>
                    <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'تأكيد كلمة المرور الجديدة *' : 'Confirm New Password *' }}</label>
                    <div class="expert-input-group">
                        <input type="password" id="inputConfirmPass" name="password_confirmation" required placeholder="••••••••••••" dir="ltr" class="expert-input" style="padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:2.75rem; padding-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}:2.75rem;">
                        <span class="expert-input-icon" style="{{ app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px' }};"><i class="fas fa-circle-check"></i></span>
                        <button type="button" class="toggle-pass-btn" onclick="togglePasswordVisibility('inputConfirmPass', this)" style="{{ app()->getLocale() === 'ar' ? 'left:8px' : 'right:8px' }};">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                {{-- Password Guidelines Box --}}
                <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:12px; padding:.85rem 1rem; font-size:.78rem; color:#1e40af; line-height:1.6;">
                    <div style="font-weight:900; margin-bottom:.35rem; display:flex; align-items:center; gap:.4rem;">
                        <i class="fas fa-shield-halved" style="color:#0284c7;"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'متطلبات كلمة المرور القوية:' : 'Strong Password Guidelines:' }}</span>
                    </div>
                    <ul style="margin:0; padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:1.25rem;">
                        <li>{{ app()->getLocale() === 'ar' ? 'يجب ألا تقل عن 8 خانات.' : 'At least 8 characters long.' }}</li>
                        <li>{{ app()->getLocale() === 'ar' ? 'يفضل أن تجمع بين أحرف إنجليزية، أرقام، ورموز خاصة (!@#$).' : 'Combine uppercase, lowercase, numbers, and symbols.' }}</li>
                    </ul>
                </div>

                {{-- Submit Button --}}
                <div style="padding-top:.75rem; border-top:1.5px solid #f1f5f9; display:flex; justify-content:flex-end;">
                    <button type="submit" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; font-weight:800; font-size:.9rem; padding:.75rem 2rem; border-radius:12px; border:none; box-shadow:0 4px 14px rgba(2,132,199,0.3); cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; transition:all .2s;">
                        <i class="fas fa-key"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'تحديث كلمة المرور الآن' : 'Update Password Now' }}</span>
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
        icon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
    }
}
</script>
@endsection
