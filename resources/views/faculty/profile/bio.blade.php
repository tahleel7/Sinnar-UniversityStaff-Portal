@extends('layouts.faculty')
@section('title', app()->getLocale() === 'ar' ? 'السيرة الذاتية والتخصص — بوابة أعضاء هيئة التدريس' : 'Biography & Specialization — Faculty Portal')

@section('content')
<div style="max-width:960px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-align-left" style="color:var(--primary-gold);"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'السيرة الذاتية والتخصص الدقيق' : 'Biography & Sub-Specialization' }}</span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                {{ app()->getLocale() === 'ar' ? 'اكتب نبذة أكاديمية متكاملة تبرز مسيرتك العلمية والبحثية للزوار والباحثين.' : 'Describe your academic path, expertise, and scholarly achievements.' }}
            </p>
        </div>
        <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}" class="btn btn-outline">
            <i class="fas fa-eye"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'معاينة الملف' : 'View Profile' }}</span>
        </a>
    </div>

    <form action="{{ route('faculty.profile.bio.update', ['locale' => app()->getLocale()]) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- 1. Arabic Biography Card --}}
        <div class="fajr-card" style="margin-bottom:1.75rem;">
            <div class="fajr-card-header">
                <h2><i class="fas fa-paragraph"></i> {{ app()->getLocale() === 'ar' ? 'السيرة الذاتية (باللغة العربية)' : 'Biography (Arabic)' }}</h2>
            </div>
            <div class="fajr-card-body">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'النبذة الأكاديمية والمهنية' : 'Academic & Professional Biography' }}</label>
                    <textarea name="biography_ar" rows="7" class="form-control" dir="rtl"
                        placeholder="{{ app()->getLocale() === 'ar' ? 'اكتب هنا نبذة شاملة عن اهتماماتك الأكاديمية، خلفيتك التدريسية، وأبرز إنجازاتك العلمية...' : 'Write your academic biography in Arabic...' }}">{{ old('biography_ar', $faculty->biography_ar) }}</textarea>
                    <div class="form-hint">{{ app()->getLocale() === 'ar' ? 'ستظهر هذه النبذة في صدارة ملفك الأكاديمي العام.' : 'This text will be prominently featured on your public page.' }}</div>
                    @error('biography_ar')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- 2. English Biography Card --}}
        <div class="fajr-card" style="margin-bottom:1.75rem;">
            <div class="fajr-card-header">
                <h2><i class="fas fa-globe"></i> {{ app()->getLocale() === 'ar' ? 'السيرة الذاتية (باللغة الإنجليزية)' : 'Biography (English)' }}</h2>
            </div>
            <div class="fajr-card-body">
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label">Biography & Overview (English)</label>
                    <textarea name="biography_en" rows="7" class="form-control" dir="ltr"
                        placeholder="Provide an overview of your academic background, teaching experience, and research contributions in English...">{{ old('biography_en', $faculty->biography_en) }}</textarea>
                    <div class="form-hint">Displayed to international visitors when viewing your profile in English.</div>
                    @error('biography_en')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- 3. Sub-Specialization Card --}}
        <div class="fajr-card" style="margin-bottom:2rem;">
            <div class="fajr-card-header">
                <h2><i class="fas fa-microscope"></i> {{ app()->getLocale() === 'ar' ? 'التخصص الدقيق والمجال العلمي' : 'Sub-Specialization & Scientific Field' }}</h2>
            </div>
            <div class="fajr-card-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'التخصص الدقيق (عربي)' : 'Sub-Specialization (Arabic)' }}</label>
                        <input type="text" name="sub_specialization_ar" value="{{ old('sub_specialization_ar', $faculty->sub_specialization_ar) }}" class="form-control" dir="rtl" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: الذكاء الاصطناعي ومعالجة اللغات الطبيعية' : 'e.g. Artificial Intelligence & NLP' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sub-Specialization (English)</label>
                        <input type="text" name="sub_specialization_en" value="{{ old('sub_specialization_en', $faculty->sub_specialization_en) }}" class="form-control" dir="ltr" placeholder="e.g. Artificial Intelligence & NLP">
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div style="display:flex; align-items:center; gap:1rem; justify-content:flex-end;">
            <a href="{{ route('faculty.dashboard', ['locale' => app()->getLocale()]) }}" class="btn btn-outline">
                {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
            </a>
            <button type="submit" class="btn btn-navy" style="padding:.75rem 2rem; font-weight:800;">
                <i class="fas fa-save"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'حفظ السيرة الذاتية' : 'Save Biography' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
