@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'تعيين كلمة المرور الجديدة — كلية الفجر للعلوم والتكنولوجيا' : 'Set New Password — Al Fajr College')
@section('robots', 'noindex, nofollow')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')
<div class="auth-page-canvas">
    <div class="auth-single-card">
        
        {{-- Top Accent Line --}}
        <div style="height: 5px; width: 100%; background: linear-gradient(to right, #0284c7, #38bdf8, #0369a1);"></div>

        {{-- Card Header --}}
        <div style="padding: 2.5rem 2rem 1.5rem; text-align: center; background: linear-gradient(to bottom, #f8fafc, #ffffff); border-bottom: 1px solid #f1f5f9;">
            <div style="width: 64px; height: 64px; margin: 0 auto 1.25rem; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); border: 2px solid #e0f2fe; border-radius: 18px; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 1.5rem; box-shadow: 0 10px 25px rgba(2, 132, 199, 0.35);">
                <i class="fas fa-lock-open"></i>
            </div>
            <h1 style="font-family: 'Cairo', sans-serif; font-size: 1.65rem; font-weight: 900; color: #0f172a; margin-bottom: 0.5rem; line-height: 1.3;">
                {{ app()->getLocale() === 'ar' ? 'تعيين كلمة المرور الجديدة' : 'Reset Password' }}
            </h1>
            <p style="font-size: 0.92rem; color: #64748b; font-weight: 500; line-height: 1.6; margin: 0 auto; max-width: 420px;">
                {{ app()->getLocale() === 'ar'
                    ? 'أدخل كلمة المرور الجديدة لحسابك، وتأكد من أن تكون قوية ومكونة من 8 أحرف على الأقل.'
                    : 'Enter your new password. Ensure it is strong and at least 8 characters long.' }}
            </p>
        </div>

        {{-- Card Body --}}
        <div style="padding: 2.25rem 2.5rem 2.5rem;">
            <form method="POST" action="{{ route('password.update', ['locale' => app()->getLocale()]) }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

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
                               value="{{ old('email', $email) }}" 
                               required 
                               autocomplete="username">
                    </div>
                    @error('email')
                        <div class="auth-error-msg">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="auth-field-group">
                    <label for="password" class="auth-field-label">
                        {{ app()->getLocale() === 'ar' ? 'كلمة المرور الجديدة' : 'New Password' }}
                    </label>
                    <div class="auth-input-wrapper">
                        <i class="fas fa-lock auth-input-icon"></i>
                        <input id="password" 
                               type="password" 
                               name="password" 
                               dir="ltr"
                               class="auth-input-control has-toggle @error('password') has-error @enderror" 
                               required 
                               autocomplete="new-password" 
                               placeholder="••••••••">
                        <button type="button" class="auth-toggle-pwd" onclick="toggleResetPass('password', this)" tabindex="-1">
                            <i class="fas fa-eye-slash"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="auth-error-msg">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="auth-field-group">
                    <label for="password_confirmation" class="auth-field-label">
                        {{ app()->getLocale() === 'ar' ? 'تأكيد كلمة المرور' : 'Confirm Password' }}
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
                    <span>{{ app()->getLocale() === 'ar' ? 'حفظ وتحديث كلمة المرور' : 'Update Password' }}</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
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
@endpush
