@extends('layouts.app')
@section('title', app()->getLocale() === 'ar' ? 'استعادة كلمة المرور — كلية الفجر للعلوم والتكنولوجيا' : 'Reset Password — Al Fajr College')
@section('robots', 'noindex, nofollow')

@push('styles')
<style>
    /* ==========================================================================
       EXECUTIVE FORGOT PASSWORD CANVAS - AL FAJR FACULTY PORTAL
       ========================================================================== */
    .forgot-wrapper {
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

    .forgot-card {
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

    .forgot-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #0284c7 0%, #38bdf8 50%, #0369a1 100%);
    }

    .forgot-card-head {
        padding: 38px 32px 24px;
        text-align: center;
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
        border-bottom: 1.5px solid #f1f5f9;
    }

    .forgot-card-logo {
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

    .forgot-card-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #0b1f3a;
        line-height: 1.3;
        margin-bottom: 0.45rem;
        font-family: 'Cairo', sans-serif;
    }

    .forgot-card-subtitle {
        font-size: 0.88rem;
        color: #64748b;
        font-weight: 500;
        line-height: 1.6;
        margin: 0;
    }

    .forgot-card-body {
        padding: 32px 34px 38px;
    }

    .fajr-field {
        margin-bottom: 24px;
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
        padding-inline-end: 20px;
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

    .fajr-alert-success {
        background-color: #f0fdf4;
        border: 1.5px solid #bbf7d0;
        color: #166534;
        border-radius: 14px;
        padding: 14px 18px;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        line-height: 1.6;
        box-shadow: 0 4px 12px rgba(22, 101, 52, 0.08);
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
<div class="forgot-wrapper">
    <div class="forgot-card">
        {{-- Card Header --}}
        <div class="forgot-card-head">
            <div class="forgot-card-logo">
                <i class="fas fa-key"></i>
            </div>
            <h1 class="forgot-card-title">{{ app()->getLocale() === 'ar' ? 'استعادة كلمة المرور' : 'Password Recovery' }}</h1>
            <p class="forgot-card-subtitle">
                {{ app()->getLocale() === 'ar'
                    ? 'أدخل بريدك الإلكتروني المسجل، وسنزودك برابط آمن لإعادة تعيين كلمة المرور.'
                    : 'Enter your registered email address and we will provide a secure password reset link.' }}
            </p>
        </div>

        {{-- Card Body --}}
        <div class="forgot-card-body">
            @if(session('status'))
                <div class="fajr-alert-success">
                    <i class="fas fa-check-circle" style="font-size:1.25rem; margin-top:2px; flex-shrink:0;"></i>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email', ['locale' => app()->getLocale()]) }}" novalidate>
                @csrf
                
                <div class="fajr-field">
                    <label for="email">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email Address' }}</label>
                    <div class="fajr-input-wrap">
                        <i class="fas fa-envelope field-icon"></i>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="fajr-ctrl @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="username@fajr.edu.sd"
                               required 
                               autocomplete="email" 
                               autofocus>
                    </div>
                    @error('email')
                        <div class="error-inline">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn-submit-reset">
                    <span>{{ app()->getLocale() === 'ar' ? 'إرسال رابط إعادة التعيين' : 'Send Password Reset Link' }}</span>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>

            {{-- Back to login link --}}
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
