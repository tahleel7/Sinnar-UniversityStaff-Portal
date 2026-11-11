@extends('layouts.app')
@section('title', app()->getLocale() === 'ar' ? 'تسجيل الدخول — بوابة أعضاء هيئة التدريس والباحثين' : 'Login — Faculty & Researchers Portal')
@section('robots', 'noindex, nofollow')

@push('styles')
<style>
    .login-wrapper {
        min-height: calc(100vh - 160px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3rem 1.5rem;
        background: radial-gradient(circle at top right, rgba(0, 86, 179, 0.08) 0%, transparent 50%),
                    radial-gradient(circle at bottom left, rgba(229, 168, 35, 0.08) 0%, transparent 50%);
    }
    .login-card {
        background: var(--white);
        border: 1.5px solid var(--card-border);
        border-radius: 24px;
        box-shadow: 0 20px 50px rgba(13, 43, 77, 0.12);
        width: 100%;
        max-width: 480px;
        overflow: hidden;
        position: relative;
    }
    .login-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, var(--primary-navy) 0%, var(--primary-blue) 50%, var(--primary-gold) 100%);
    }
    .login-card-head {
        padding: 2.5rem 2rem 1.5rem;
        text-align: center;
        background: #fafcff;
        border-bottom: 1px solid var(--card-border);
    }
    .login-card-logo {
        width: 68px;
        height: 68px;
        margin: 0 auto 1.25rem;
        background: linear-gradient(135deg, var(--primary-navy) 0%, var(--primary-blue-mid) 100%);
        border: 2px solid var(--primary-gold);
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 20px rgba(13, 43, 77, 0.2);
    }
    .login-card-logo svg {
        width: 38px;
        height: 38px;
        stroke: var(--primary-gold);
        fill: none;
        stroke-width: 2;
    }
    .login-card-title {
        font-size: 1.35rem;
        font-weight: 900;
        color: var(--primary-navy);
        line-height: 1.3;
        margin-bottom: 0.35rem;
    }
    .login-card-subtitle {
        font-size: 0.88rem;
        color: var(--text-muted);
    }
    .login-card-body {
        padding: 2rem;
    }
    .form-label {
        display: block;
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--primary-navy);
        margin-bottom: 0.5rem;
    }
    .form-group {
        margin-bottom: 1.35rem;
    }
    .quick-logins-box {
        margin-top: 1.75rem;
        padding-top: 1.5rem;
        border-top: 1px dashed var(--card-border);
    }
    .quick-login-title {
        font-size: 0.82rem;
        font-weight: 800;
        color: var(--primary-blue-mid);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    .quick-pills {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    .quick-pill-btn {
        background: #f4f8fc;
        border: 1px solid #d9e5f0;
        border-radius: 10px;
        padding: 0.5rem 0.85rem;
        font-size: 0.8rem;
        color: var(--primary-navy);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: all 0.2s ease;
        text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
        font-family: inherit;
    }
    .quick-pill-btn:hover {
        background: #e6f0fa;
        border-color: var(--primary-blue);
        transform: translateX({{ app()->getLocale() === 'ar' ? '-3px' : '3px' }});
    }
    .quick-pill-btn strong {
        color: var(--primary-blue-mid);
    }
</style>
@endpush

@section('content')
<div class="login-wrapper">
    <div class="login-card">
        {{-- Card Header --}}
        <div class="login-card-head">
            <div class="login-card-logo">
                <svg viewBox="0 0 24 24">
                    <path d="M12 4.5V20M12 4.5C10 3 6 3 2 4.5V19C6 17.5 10 17.5 12 19M12 4.5C14 3 18 3 22 4.5V19C18 17.5 14 17.5 12 19" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 1V3M8 2L9 4M16 2L15 4" stroke-linecap="round"/>
                </svg>
            </div>
            <h1 class="login-card-title">{{ app()->getLocale() === 'ar' ? 'تسجيل الدخول إلى البوابة' : 'Portal Sign In' }}</h1>
            <p class="login-card-subtitle">{{ app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس والباحثين — كلية الفجر للعلوم والتكنولوجيا' : 'Faculty & Researchers Portal — Al Fajr College' }}</p>
        </div>

        {{-- Card Body --}}
        <div class="login-card-body">
            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle" style="margin-top:.2rem;"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store', ['locale' => app()->getLocale()]) }}" id="loginForm" novalidate>
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">
                        {{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني المؤسسي' : 'Institutional Email' }}
                        <span style="color:var(--primary-gold);">*</span>
                    </label>
                    <div class="input-group">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" id="email" name="email" class="form-control"
                               value="{{ old('email') }}"
                               placeholder="user@fajr.edu.sd"
                               required autocomplete="email">
                    </div>
                    @error('email')
                        <div style="color:#dc2626; font-size:.8rem; margin-top:.35rem;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        {{ app()->getLocale() === 'ar' ? 'كلمة المرور' : 'Password' }}
                        <span style="color:var(--primary-gold);">*</span>
                    </label>
                    <div class="input-group">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="••••••••••••" required autocomplete="current-password">
                    </div>
                    @error('password')
                        <div style="color:#dc2626; font-size:.8rem; margin-top:.35rem;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem; font-size:.88rem;">
                    <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer;">
                        <input type="checkbox" name="remember" id="remember" style="accent-color:var(--primary-blue-mid); width:16px; height:16px;">
                        <span>{{ app()->getLocale() === 'ar' ? 'تذكر بيانات الدخول' : 'Remember me' }}</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-navy" style="width:100%; padding:.85rem; font-size:1rem; font-weight:800; border-radius:14px;">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'دخول إلى البوابة' : 'Sign In to Portal' }}</span>
                </button>
            </form>

            {{-- One-Click Demo Credential Helpers for Reviewers --}}
            <div class="quick-logins-box">
                <div class="quick-login-title">
                    <i class="fas fa-key" style="color:var(--primary-gold);"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'حسابات تجريبية سريعة للاختبار (كلمة المرور: password)' : 'Quick Demo Test Accounts (password: password)' }}</span>
                </div>
                <div class="quick-pills">
                    <button type="button" class="quick-pill-btn" onclick="fillLogin('tarig.omer@fajr.edu.sd', 'password')">
                        <span><strong>{{ app()->getLocale() === 'ar' ? 'عضو هيئة تدريس:' : 'Faculty Member:' }}</strong> د. طارق عمر (حاسوب)</span>
                        <i class="fas fa-arrow-left" style="font-size:.7rem;"></i>
                    </button>
                    <button type="button" class="quick-pill-btn" onclick="fillLogin('admin@fajr.edu.sd', 'password')">
                        <span><strong>{{ app()->getLocale() === 'ar' ? 'مدير النظام:' : 'Super Admin:' }}</strong> م. عمر الفاروق</span>
                        <i class="fas fa-arrow-left" style="font-size:.7rem;"></i>
                    </button>
                    <button type="button" class="quick-pill-btn" onclick="fillLogin('affairs@fajr.edu.sd', 'password')">
                        <span><strong>{{ app()->getLocale() === 'ar' ? 'شؤون الأساتذة:' : 'Faculty Affairs:' }}</strong> د. حسن يوسف</span>
                        <i class="fas fa-arrow-left" style="font-size:.7rem;"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function fillLogin(email, pass) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = pass;
}
</script>
@endsection

