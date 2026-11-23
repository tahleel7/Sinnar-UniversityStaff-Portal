@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'تسجيل الدخول — بوابة أعضاء هيئة التدريس | كلية الفجر' : 'Sign In — Faculty Portal | Al Fajr College')

@push('styles')
<style>
    /* ==========================================================================
       PRO EXECUTIVE LOGIN PAGE - AL FAJR COLLEGE FACULTY PORTAL
       ========================================================================== */
    .fajr-login-canvas {
        min-height: calc(100vh - 160px);
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 44px 20px 48px; /* Perfectly symmetric top and bottom breathing space */
        background-color: #f1f5f9;
        background-image: radial-gradient(#cbd5e1 1.7px, transparent 1.7px);
        background-size: 22px 22px;
        position: relative;
    }

    /* Prominent, 3D Popped-Out Horizon Frame */
    .fajr-login-frame {
        width: 100%;
        max-width: 1060px;
        background: #ffffff;
        border-radius: 28px;
        /* Prominent Outer 3D Shadows & Highlighting */
        box-shadow: 0 35px 75px -15px rgba(11, 31, 58, 0.28),
                    0 15px 35px -5px rgba(2, 132, 199, 0.16),
                    0 0 0 1.5px rgba(226, 232, 240, 0.95);
        overflow: hidden;
        display: grid;
        grid-template-columns: 1fr 1.05fr;
        min-height: 650px; /* Expanded downwards for perfect vertical harmony */
        position: relative;
        z-index: 5;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    /* ── Right Side: Centered Prestige College Emblem & Identity ── */
    .login-brand-side {
        position: relative;
        background: linear-gradient(145deg, #07172c 0%, #0b2649 55%, #0284c7 100%);
        color: #ffffff;
        padding: 78px 46px; /* Generous vertical balance */
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        overflow: hidden;
    }

    .login-brand-side::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 50% 30%, rgba(255, 255, 255, 0.16) 0%, transparent 60%),
                    radial-gradient(circle at bottom, rgba(2, 132, 199, 0.4) 0%, transparent 70%);
        pointer-events: none;
    }

    .brand-centerpiece {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 100%;
    }

    /* Enlarged High-Resolution Emblem Presentation */
    .brand-logo-card {
        background: #ffffff;
        border-radius: 26px;
        padding: 22px 34px;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.3);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 28px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .brand-logo-card:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 22px 46px rgba(0, 0, 0, 0.35);
    }

    .brand-hero-logo {
        height: 126px; /* Larger high-definition emblem */
        width: auto;
        object-fit: contain;
        image-rendering: -webkit-optimize-contrast;
        image-rendering: crisp-edges;
        filter: drop-shadow(0 3px 8px rgba(0,0,0,0.08));
    }

    .brand-college-title {
        font-family: 'Cairo', sans-serif;
        font-size: 1.75rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.35;
        margin: 0 0 10px 0;
        letter-spacing: -0.2px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }

    .brand-portal-title {
        font-family: 'Cairo', sans-serif;
        font-size: 1.28rem;
        font-weight: 700;
        color: #38bdf8;
        margin: 0 0 6px 0;
        letter-spacing: 0.2px;
    }

    .brand-portal-en {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.9rem;
        color: #bae6fd;
        font-weight: 600;
        letter-spacing: 0.5px;
        opacity: 0.95;
    }

    /* ── Left Side: Pure, Clean Executive Form ── */
    .login-form-side {
        padding: 78px 52px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #ffffff;
    }

    .form-title {
        font-family: 'Cairo', sans-serif;
        font-size: 1.85rem;
        font-weight: 800;
        color: #0b1f3a;
        margin: 0 0 34px 0;
        letter-spacing: -0.3px;
    }

    .fajr-field {
        margin-bottom: 26px;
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
        height: 54px;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding-inline-start: 48px;
        padding-inline-end: 48px;
        font-size: 1rem;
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

    .form-options-split {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 32px;
        font-size: 0.9rem;
    }

    .fajr-checkbox-label {
        display: flex;
        align-items: center;
        gap: 9px;
        cursor: pointer;
        color: #475569;
        font-weight: 600;
        user-select: none;
    }

    .fajr-checkbox-label input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #0284c7;
        border-radius: 4px;
        cursor: pointer;
    }

    .link-forgot-pass {
        color: #0284c7;
        text-decoration: none;
        font-weight: 700;
        transition: color 0.2s ease;
    }

    .link-forgot-pass:hover {
        color: #0369a1;
        text-decoration: underline;
    }

    .btn-submit-login {
        width: 100%;
        height: 54px;
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
        color: #ffffff;
        border: none;
        border-radius: 14px;
        font-size: 1.08rem;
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

    .btn-submit-login:hover {
        background: linear-gradient(135deg, #0369a1 0%, #075985 100%);
        box-shadow: 0 8px 24px rgba(2, 132, 199, 0.48);
        transform: translateY(-1px);
    }

    .btn-submit-login:active {
        transform: translateY(0);
    }

    .fajr-alert {
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 0.88rem;
        margin-bottom: 22px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .fajr-alert-danger {
        background-color: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .fajr-alert-success {
        background-color: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
    }

    /* ── Responsive Adaptations ── */
    @media (max-width: 890px) {
        .fajr-login-canvas {
            padding: 16px 14px 36px;
        }

        .fajr-login-frame {
            grid-template-columns: 1fr;
            max-width: 480px;
            border-radius: 22px;
        }

        .login-brand-side {
            padding: 38px 24px;
        }

        .brand-logo-card {
            padding: 14px 22px;
            margin-bottom: 18px;
        }

        .brand-hero-logo {
            height: 90px;
        }

        .brand-college-title {
            font-size: 1.4rem;
        }

        .brand-portal-title {
            font-size: 1.05rem;
        }

        .login-form-side {
            padding: 34px 26px 40px;
        }

        .form-title {
            font-size: 1.45rem;
            margin-bottom: 24px;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
<div class="fajr-login-canvas">
    <div class="fajr-login-frame">
        
        <!-- Column 1: Centered Prestige College Emblem & Identity -->
        <div class="login-brand-side">
            <div class="brand-centerpiece">
                <div class="brand-logo-card">
                    <img src="{{ asset('images/fajr-logo.png') }}" 
                         alt="{{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College' }}" 
                         class="brand-hero-logo">
                </div>

                <h1 class="brand-college-title">
                    {{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College of Science and Technology' }}
                </h1>
                
                <div class="brand-portal-title">
                    {{ app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس' : 'Faculty & Staff Portal' }}
                </div>

                <div class="brand-portal-en">
                    Faculty & Academic Staff Portal
                </div>
            </div>
        </div>

        <!-- Column 2: Clean Modern Login Form -->
        <div class="login-form-side">
            <h2 class="form-title">{{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Sign In' }}</h2>

            @if(session('status'))
                <div class="fajr-alert fajr-alert-success">
                    <i class="fas fa-check-circle" style="margin-top:2px;"></i>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            @if($errors->has('email') && !old('email'))
                <div class="fajr-alert fajr-alert-danger">
                    <i class="fas fa-exclamation-triangle" style="margin-top:2px;"></i>
                    <div>{{ $errors->first('email') }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store', ['locale' => app()->getLocale()]) }}" autocomplete="on">
                @csrf

                <!-- Email Input -->
                <div class="fajr-field">
                    <label for="email">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email Address' }}</label>
                    <div class="fajr-input-wrap">
                        <i class="fas fa-envelope field-icon"></i>
                        <input id="email" 
                               type="email" 
                               name="email" 
                               class="fajr-ctrl @error('email') is-invalid @enderror" 
                               value="{{ old('email') }}" 
                               placeholder="username@fajr.edu.sd" 
                               required 
                               autofocus 
                               autocomplete="username">
                    </div>
                    @error('email')
                        <div class="error-inline">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="fajr-field">
                    <label for="password">{{ app()->getLocale() === 'ar' ? 'كلمة المرور' : 'Password' }}</label>
                    <div class="fajr-input-wrap">
                        <i class="fas fa-lock field-icon"></i>
                        <input id="password" 
                               type="password" 
                               name="password" 
                               class="fajr-ctrl @error('password') is-invalid @enderror" 
                               placeholder="••••••••" 
                               required 
                               autocomplete="current-password">
                        <button type="button" 
                                class="btn-toggle-eye" 
                                id="togglePasswordBtn" 
                                onclick="togglePasswordVisibility()" 
                                title="{{ app()->getLocale() === 'ar' ? 'عرض / إخفاء كلمة المرور' : 'Show / Hide Password' }}"
                                tabindex="-1">
                            <i class="fas fa-eye" id="passwordEyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="error-inline">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="form-options-split">
                    <label class="fajr-checkbox-label">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>{{ app()->getLocale() === 'ar' ? 'تذكرني على هذا الجهاز' : 'Remember me' }}</span>
                    </label>

                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request', ['locale' => app()->getLocale()]) }}" class="link-forgot-pass">
                            {{ app()->getLocale() === 'ar' ? 'نسيت كلمة المرور؟' : 'Forgot Password?' }}
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit-login">
                    <span>{{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Sign In' }}</span>
                    <i class="fas fa-arrow-left"></i>
                </button>
            </form>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('passwordEyeIcon');
        
        if (!passwordInput || !eyeIcon) return;

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }
</script>
@endpush
