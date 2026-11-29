@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'استعادة كلمة المرور — كلية الفجر للعلوم والتكنولوجيا' : 'Reset Password — Al Fajr College')
@section('robots', 'noindex, nofollow')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<div class="auth-page-canvas">
    <div class="auth-single-card">
        
        {{-- Card Top Accent Line --}}
        <div style="height: 5px; width: 100%; background: linear-gradient(to right, #0284c7, #38bdf8, #0369a1);"></div>

        {{-- Card Header --}}
        <div style="padding: 2.5rem 2rem 1.5rem; text-align: center; background: linear-gradient(to bottom, #f8fafc, #ffffff); border-bottom: 1px solid #f1f5f9;">
            <div style="width: 64px; height: 64px; margin: 0 auto 1.25rem; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: 2px solid #e0f2fe; border-radius: 18px; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 1.5rem; box-shadow: 0 10px 25px rgba(2, 132, 199, 0.35);">
                <i class="fas fa-key"></i>
            </div>
            <h1 style="font-family: 'Cairo', sans-serif; font-size: 1.65rem; font-weight: 900; color: #0f172a; margin-bottom: 0.5rem; line-height: 1.3;">
                {{ app()->getLocale() === 'ar' ? 'استعادة كلمة المرور' : 'Password Recovery' }}
            </h1>
            <p style="font-size: 0.92rem; color: #64748b; font-weight: 500; line-height: 1.6; margin: 0 auto; max-width: 420px;">
                {{ app()->getLocale() === 'ar'
                    ? 'أدخل بريدك الإلكتروني المسجل، وسنزودك برابط آمن لإعادة تعيين كلمة المرور.'
                    : 'Enter your registered email address and we will provide a secure password reset link.' }}
            </p>
        </div>

        {{-- Card Body --}}
        <div style="padding: 2.25rem 2.5rem 2.5rem;">
            @if(session('status'))
                <div class="auth-alert-success">
                    <i class="fas fa-check-circle" style="font-size: 1.2rem; color: #059669; flex-shrink: 0;"></i>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email', ['locale' => app()->getLocale()]) }}" novalidate>
                @csrf
                
                <div class="auth-field-group">
                    <label for="email" class="auth-field-label">
                        {{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني' : 'Email Address' }}
                    </label>
                    <div class="auth-input-wrapper">
                        <i class="fas fa-envelope auth-input-icon"></i>
                        <input id="email" 
                               type="email" 
                               name="email" 
                               class="auth-input-control @error('email') has-error @enderror" 
                               value="{{ old('email') }}" 
                               required 
                               autofocus 
                               autocomplete="username" 
                               placeholder="username@fajr.edu.sd">
                    </div>
                    @error('email')
                        <div class="auth-error-msg">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <button type="submit" class="auth-submit-btn" style="margin-top: 1.25rem;">
                    <i class="fas fa-paper-plane"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'إرسال رابط إعادة التعيين' : 'Send Password Reset Link' }}</span>
                </button>

                <div style="text-align: center; margin-top: 1.75rem;">
                    <a href="{{ route('login', ['locale' => app()->getLocale()]) }}" class="auth-forgot-link" style="display: inline-flex; align-items: center; gap: 0.5rem; font-size: 0.92rem;">
                        <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'العودة لتسجيل الدخول' : 'Back to Sign In' }}</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
