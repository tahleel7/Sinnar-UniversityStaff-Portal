@extends('layouts.faculty')
@section('title', isset($qualification) ? (app()->getLocale() === 'ar' ? 'تعديل المؤهل العلمي' : 'Edit Qualification') : (app()->getLocale() === 'ar' ? 'إضافة مؤهل علمي' : 'Add Qualification'))

@section('content')
<div style="max-width:850px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-graduation-cap" style="color:var(--primary-gold);"></i>
                <span>{{ isset($qualification) ? (app()->getLocale() === 'ar' ? 'تعديل المؤهل العلمي' : 'Edit Qualification') : (app()->getLocale() === 'ar' ? 'إضافة مؤهل علمي جديد' : 'Add New Qualification') }}</span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                {{ app()->getLocale() === 'ar' ? 'سجّل تفاصيل الدرجة العلمية، التخصص، الجامعة وسنة التخرج.' : 'Enter degree details, institution, specialization, and graduation year.' }}
            </p>
        </div>
        <a href="{{ route('faculty.qualifications.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline">
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'الرجوع للمؤهلات' : 'Back to Qualifications' }}</span>
        </a>
    </div>

    <form action="{{ isset($qualification) ? route('faculty.qualifications.update', ['locale' => app()->getLocale(), 'qualification' => $qualification->id]) : route('faculty.qualifications.store', ['locale' => app()->getLocale()]) }}" method="POST">
        @csrf
        @if(isset($qualification)) @method('PUT') @endif

        <div class="fajr-card" style="margin-bottom:2rem;">
            <div class="fajr-card-header">
                <h2><i class="fas fa-file-invoice"></i> {{ app()->getLocale() === 'ar' ? 'بيانات المؤهل والجامعة' : 'Degree & University Details' }}</h2>
            </div>
            <div class="fajr-card-body">
                <div class="form-group">
                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الدرجة العلمية الأكاديمية' : 'Academic Degree' }}</label>
                    <select name="degree_id" class="form-control">
                        <option value="">{{ app()->getLocale() === 'ar' ? '-- اختر الدرجة من القائمة --' : '-- Select Degree --' }}</option>
                        @foreach($degrees as $deg)
                        <option value="{{ $deg->id }}" {{ old('degree_id', $qualification->degree_id ?? '') == $deg->id ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? $deg->name_ar : $deg->name_en }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'أو مسمى الدرجة المخصص (إذا لم يكن في القائمة)' : 'Custom Degree Name (if not listed)' }}</label>
                    <input type="text" name="degree_name_custom" value="{{ old('degree_name_custom', $qualification->degree_name_custom ?? '') }}" class="form-control" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: زمالة الكلية الملكية للأطباء، دبلوم عالي' : 'e.g., Royal College Fellowship, Postgraduate Diploma' }}">
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'التخصص (عربي)' : 'Specialization (Arabic)' }} <span class="required">*</span></label>
                        <input type="text" name="specialization_ar" value="{{ old('specialization_ar', $qualification->specialization_ar ?? '') }}" class="form-control" dir="rtl" required placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: علوم الحاسوب، نظم المعلومات' : 'Specialization in Arabic' }}">
                        @error('specialization_ar')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Specialization (English)</label>
                        <input type="text" name="specialization_en" value="{{ old('specialization_en', $qualification->specialization_en ?? '') }}" class="form-control" dir="ltr" placeholder="e.g., Computer Science">
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الجامعة المانحة (عربي)' : 'Awarding University (Arabic)' }} <span class="required">*</span></label>
                        <input type="text" name="university_ar" value="{{ old('university_ar', $qualification->university_ar ?? '') }}" class="form-control" dir="rtl" required placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: جامعة الخرطوم' : 'University in Arabic' }}">
                        @error('university_ar')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Awarding University (English)</label>
                        <input type="text" name="university_en" value="{{ old('university_en', $qualification->university_en ?? '') }}" class="form-control" dir="ltr" placeholder="e.g., University of Khartoum">
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'دولة التخرج (عربي)' : 'Country (Arabic)' }}</label>
                        <input type="text" name="country_ar" value="{{ old('country_ar', $qualification->country_ar ?? '') }}" class="form-control" dir="rtl" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: السودان، المملكة المتحدة' : 'Country in Arabic' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Country (English)</label>
                        <input type="text" name="country_en" value="{{ old('country_en', $qualification->country_en ?? '') }}" class="form-control" dir="ltr" placeholder="e.g., Sudan, United Kingdom">
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'سنة التخرج' : 'Graduation Year' }} <span class="required">*</span></label>
                        <input type="number" name="graduation_year" value="{{ old('graduation_year', $qualification->graduation_year ?? '') }}" class="form-control" min="1950" max="{{ date('Y')+1 }}" required placeholder="2020">
                        @error('graduation_year')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex; align-items:center; gap:1rem; justify-content:flex-end;">
            <a href="{{ route('faculty.qualifications.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline">
                {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
            </a>
            <button type="submit" class="btn btn-navy" style="padding:.75rem 2rem; font-weight:800;">
                <i class="fas fa-save"></i>
                <span>{{ isset($qualification) ? (app()->getLocale() === 'ar' ? 'تحديث المؤهل' : 'Update Qualification') : (app()->getLocale() === 'ar' ? 'حفظ المؤهل' : 'Save Qualification') }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
