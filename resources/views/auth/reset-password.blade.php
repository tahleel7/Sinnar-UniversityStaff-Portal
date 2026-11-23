@extends('layouts.app')
@section('title', app()->getLocale() === 'ar' ? 'تعيين كلمة المرور الجديدة — كلية الفجر للعلوم والتكنولوجيا' : 'Set New Password — Al Fajr College')
@section('robots', 'noindex, nofollow')

@push('styles')
<style>
    /* ==========================================================================
       EXECUTIVE RESET PASSWORD CANVAS - AL FAJR FACULTY PORTAL
       ========================================================================== */
    .reset-wrapper {
        min-height: calc(100vh - 160px);
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 44px 20px 56px;
        background-color: #f1f5f9;
        background-image: radial-gradient(#cbd5e1 1.7px, transparent 1.7px);
        background-size: 22px 22px;
        position: relative;
    }

    .reset-card {
        background: #ffffff;
        border-radius: 28px;
        box-shadow: 0 35px 75px -15px rgba(11, 31, 58, 0.25),
                    0 15px 35px -5px rgba(2, 132, 199, 0.14),
                    0 0 0 1.5px rgba(226, 232, 240, 0.95);
        width: 100%;
        max-width: 520px;
        overflow: hidden;
        position: relative;
        z-index: 5;
    }

    .reset-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #0284c7 0%, #38bdf8 50%, #0369a1 100%);
    }

    .reset-card-head {
        padding: 38px 32px 24px;
        text-align: center;
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
        border-bottom: 1.5px solid #f1f5f9;
    }

    .reset-card-logo {
        width: 68px;
        height: 68px;
        margin: 0 auto 1.25rem;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        border: 3px solid #e0f2fe;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 1.75rem;
        box-shadow: 0 10px 25px rgba(2, 132, 199, 0.35);
    }

    .reset-card-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #0b1f3a;
        line-height: 1.3;
        margin-bottom: 0.45rem;
        font-family: 'Cairo', sans-serif;
    }

    .reset-card-subtitle {
        font-size: 0.88rem;
        color: #64748b;
        font-weight: 500;
        line-height: 1.6;
        margin: 0;
    }

    .reset-card-body {
        padding: 32px 34px 38px;
    }

    .fajr-field {
        margin-bottom: 22px;
    }

    .fajr-field label {
        display: block;
        font-size: 0.92rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 9px;
    }

    .fajr-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .fajr-input-wrap .field-icon {
        position: absolute;
        inset-inline-start: 18px;
        color: #94a3b8;
        font-size: 1.05rem;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .fajr-ctrl {
        width: 100%;
        height: 52px;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding-inline-start: 48px;
        padding-inline-end: 48px;
        font-size: 0.98rem;
        color: #0f172a;
        font-family: inherit;
        transition: all 0.25s ease;
    }

    .fajr-ctrl:focus {
        background: #ffffff;
        border-color: #0284c7;
        box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.14);
        outline: none;
    }

    .fajr-ctrl.is-invalid {
        border-color: #ef4444;
        background-color: #fef2f2;
    }

    .fajr-input-wrap:focus-within .field-icon {
        color: #0284c7;
    }

    .btn-toggle-eye {
        position: absolute;
        inset-inline-end: 10px;
        background: transparent;
        border: none;
        color: #94a3b8;
        padding: 8px 12px;
        cursor: pointer;
        font-size: 1.05rem;
        border-radius: 8px;
        transition: color 0.2s ease;
    }

    .btn-toggle-eye:hover {
        color: #0284c7;
    }

    .error-inline {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #ef4444;
        font-size: 0.825rem;
        font-weight: 600;
        margin-top: 6px;
    }

    .btn-submit-reset {
        width: 100%;
        height: 52px;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #ffffff;
        border: none;
        border-radius: 14px;
        font-size: 1.05rem;
        font-weight: 800;
        font-family: inherit;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 6px 18px rgba(2, 132, 199, 0.38);
        transition: all 0.25s ease;
    }

    .btn-submit-reset:hover {
        background: linear-gradient(135deg, #0369a1 0%, #075985 100%);
        box-shadow: 0 8px 24px rgba(2, 132, 199, 0.48);
        transform: translateY(-1px);
    }

    .btn-submit-reset:active {
        transform: translateY(0);
    }

    .back-login-link {
        color: #0284c7;
        font-weight: 700;
        text-decoration: none;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .back-login-link:hover {
        color: #0369a1;
        text-decoration: underline;
    }
</style>
@endpush

@section('content')
<div class="reset-wrapper">
    <div class="reset-card">
        {{-- Card Header --}}
        <div class="reset-card-head">
            <div class="reset-card-logo">
                <i class="fas fa-lock-open"></i>
            </div>
            <h1 class="reset-card-title">{{ app()->getLocale() === 'ar' ? 'تعيين كلمة المرور الجديدة' : 'Reset Password' }}</h1>
            <p class="reset-card-subtitle">
                {{ app()->getLocale() === 'ar'
                    ? 'أدخل كلمة المرور الجديدة لحسابك لتتمكن من تسجيل الدخول مباشرة.'
                    : 'Enter your new password to restore access to your portal account.' }}
            </p>
        </div>

        {{-- Card Body --}}
        <div class="reset-card-body">
            <form method="POST" action="{{ route('password.update', ['locale' => app()->getLocale()]) }}" novalidate>
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Email (Readonly confirmation) -->
                <div class="fajr-field">
                    <label for="email">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email Address' }}</label>
                    <div class="fajr-input-wrap">
                        <i class="fas fa-envelope field-icon"></i>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="fajr-ctrl @error('email') is-invalid @enderror"
                               value="{{ old('email', $email) }}" 
                               required 
                               autocomplete="email">
                    </div>
                    @error('email')
                        <div class="error-inline">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- New Password -->
                <div class="fajr-field">
                    <label for="password">{{ app()->getLocale() === 'ar' ? 'كلمة المرور الجديدة' : 'New Password' }}</label>
                    <div class="fajr-input-wrap">
                        <i class="fas fa-lock field-icon"></i>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="fajr-ctrl @error('password') is-invalid @enderror"
                               placeholder="••••••••" 
                               required 
                               autocomplete="new-password">
                        <button type="button" 
                                class="btn-toggle-eye" 
                                onclick="toggleVisibility('password', this)" 
                                tabindex="-1">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="error-inline">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="fajr-field">
                    <label for="password_confirmation">{{ app()->getLocale() === 'ar' ? 'تأكيد كلمة المرور الجديدة' : 'Confirm New Password' }}</label>
                    <div class="fajr-input-wrap">
                        <i class="fas fa-lock-check field-icon"></i>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               class="fajr-ctrl"
                               placeholder="••••••••" 
                               required 
                               autocomplete="new-password">
                        <button type="button" 
                                class="btn-toggle-eye" 
                                onclick="toggleVisibility('password_confirmation', this)" 
                                tabindex="-1">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit-reset">
                    <span>{{ app()->getLocale() === 'ar' ? 'حفظ كلمة المرور والدخول' : 'Update Password & Sign In' }}</span>
                    <i class="fas fa-arrow-left"></i>
                </button>
            </form>

            <div style="text-align:center; margin-top:1.75rem; padding-top:1.25rem; border-top:1px dashed #e2e8f0;">
                <a href="{{ route('login', ['locale' => app()->getLocale()]) }}" class="back-login-link">
                    <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'العودة إلى شاشة تسجيل الدخول' : 'Back to Sign In' }}</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (!input || !icon) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endpush
