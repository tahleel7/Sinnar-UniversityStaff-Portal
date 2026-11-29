@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'تسجيل الدخول — بوابة أعضاء هيئة التدريس | كلية الفجر' : 'Sign In — Faculty Portal | Al Fajr College')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<div class="auth-page-canvas">
    
    {{-- Elevated 3D Split Card Frame --}}
    <div class="auth-split-card">
        
        {{-- Side 1: Brand & College Emblem (Right in RTL, Left in LTR) --}}
        <div class="auth-brand-side">
            <div class="auth-brand-inner">
                {{-- Logo Badge --}}
                <div class="auth-logo-badge">
                    <img src="{{ asset('images/fajr-logo.png') }}" 
                         alt="{{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College' }}" 
                         class="auth-logo-img">
                </div>

                {{-- Titles --}}
                <h1 class="auth-brand-title">
                    {{ app()->getLocale() === 'ar' ? 'كلية الفجر للعلوم والتكنولوجيا' : 'Al Fajr College of Science and Technology' }}
                </h1>
                
                <div class="auth-brand-subtitle">
                    {{ app()->getLocale() === 'ar' ? 'بوابة أعضاء هيئة التدريس' : 'Faculty & Staff Portal' }}
                </div>

                <div class="auth-brand-english">
                    Faculty & Academic Staff Portal
                </div>
 
            </div>
        </div>

        {{-- Side 2: Clean Modern Login Form (Left in RTL, Right in LTR) --}}
        <div class="auth-form-side">
            <h2 class="auth-header-title">
                {{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Sign In' }}
            </h2>
            <p class="auth-header-desc">
                {{ app()->getLocale() === 'ar' ? 'أدخل بريدك الإلكتروني الأكاديمي وكلمة المرور للمتابعة إلى حسابك.' : 'Enter your academic email address and password to continue.' }}
            </p>

            @if(session('status'))
                <div class="auth-alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            @if($errors->has('email') && !old('email'))
                <div class="auth-alert-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>{{ $errors->first('email') }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store', ['locale' => app()->getLocale()]) }}" autocomplete="on">
                @csrf

                {{-- Email Input --}}
                <div class="auth-field-group">
                    <label for="email" class="auth-field-label">
                        {{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email Address' }}
                    </label>
                    <div class="auth-input-wrapper">
                        <i class="fas fa-envelope auth-input-icon"></i>
                        <input id="email" 
                               type="email" 
                               name="email" 
                               dir="ltr"
                               class="auth-input-control @error('email') has-error @enderror" 
                               value="{{ old('email') }}" 
                               placeholder="username@fajr.edu.sd" 
                               required 
                               autofocus 
                               autocomplete="username">
                    </div>
                    @error('email')
                        <div class="auth-error-msg">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                {{-- Password Input --}}
                <div class="auth-field-group">
                    <label for="password" class="auth-field-label">
                        {{ app()->getLocale() === 'ar' ? 'كلمة المرور' : 'Password' }}
                    </label>
                    <div class="auth-input-wrapper">
                        <i class="fas fa-lock auth-input-icon"></i>
                        <input id="password" 
                               type="password" 
                               name="password" 
                               dir="ltr"
                               class="auth-input-control has-toggle @error('password') has-error @enderror" 
                               placeholder="••••••••" 
                               required 
                               autocomplete="current-password">
                        <button type="button" 
                                class="auth-toggle-pwd" 
                                id="togglePasswordBtn" 
                                onclick="togglePasswordVisibility()" 
                                aria-label="{{ app()->getLocale() === 'ar' ? 'إظهار كلمة المرور' : 'Show Password' }}"
                                title="{{ app()->getLocale() === 'ar' ? 'عرض / إخفاء كلمة المرور' : 'Show / Hide Password' }}"
                                tabindex="-1">
                            <i class="fas fa-eye-slash" id="passwordEyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="auth-error-msg">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                {{-- Remember Me & Forgot Password --}}
                <div class="auth-options-row">
                    <label class="auth-checkbox-label">
                        <input type="checkbox" name="remember" id="remember" class="auth-checkbox-input" {{ old('remember') ? 'checked' : '' }}>
                        <span>{{ app()->getLocale() === 'ar' ? 'تذكرني على هذا الجهاز' : 'Remember me' }}</span>
                    </label>

                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request', ['locale' => app()->getLocale()]) }}" class="auth-forgot-link">
                            {{ app()->getLocale() === 'ar' ? 'نسيت كلمة المرور؟' : 'Forgot Password?' }}
                        </a>
                    @endif
                </div>

                {{-- Submit Button --}}
                <button type="submit" class="auth-submit-btn">
                    <span>{{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Sign In' }}</span>
                    <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i>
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
@endpush
