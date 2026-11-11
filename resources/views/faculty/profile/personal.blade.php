@extends('layouts.faculty')

@section('title', app()->getLocale() === 'ar' ? 'البيانات الشخصية — بوابة أعضاء هيئة التدريس' : 'Personal Information — Faculty Portal')

@section('content')
<div style="max-width:960px; margin: 0 auto;">
    {{-- Header Banner --}}
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-id-card" style="color:var(--primary-gold);"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'تعديل البيانات الشخصية' : 'Edit Personal Information' }}</span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                {{ app()->getLocale() === 'ar' ? 'تحديث الاسم باللغتين، بيانات التواصل، والمكتب الأكاديمي.' : 'Update your bilingual names, contact information, and institutional email.' }}
            </p>
        </div>
        <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}" class="btn btn-outline">
            <i class="fas fa-eye"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'عرض الملف' : 'View Profile' }}</span>
        </a>
    </div>

    <form action="{{ route('faculty.profile.personal.update', ['locale' => app()->getLocale()]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- 1. Photo Upload Card --}}
        <div class="fajr-card" style="margin-bottom:1.75rem;">
            <div class="fajr-card-header">
                <h2><i class="fas fa-camera"></i> {{ app()->getLocale() === 'ar' ? 'الصورة الشخصية الرسمية' : 'Official Profile Photo' }}</h2>
            </div>
            <div class="fajr-card-body" style="display:flex; align-items:center; gap:2rem; flex-wrap:wrap;">
                <div style="width:96px; height:96px; border-radius:50%; border:3px solid var(--primary-gold); background:var(--primary-navy); color:var(--primary-gold); font-size:2.2rem; font-weight:800; display:flex; align-items:center; justify-content:center; overflow:hidden; flex-shrink:0; box-shadow:0 8px 20px rgba(13,43,77,0.15);">
                    @if($faculty->photo_path)
                        <img src="{{ Storage::url($faculty->photo_path) }}" alt="" style="width:100%; height:100%; object-fit:cover;">
                    @else
                        {{ Str::upper(Str::substr($faculty->display_name ?? 'ف', 0, 1)) }}
                    @endif
                </div>
                <div style="flex:1; min-width:260px;">
                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اختيار صورة جديدة' : 'Choose New Photo' }}</label>
                    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="form-control">
                    <div class="form-hint">{{ app()->getLocale() === 'ar' ? 'الصيغ المدعومة: JPG, PNG, WEBP (الحد الأقصى: 2 ميجابايت). يُفضل صورة شخصية رسمية واضحة.' : 'Supported formats: JPG, PNG, WEBP (Max 2MB). Professional headshot recommended.' }}</div>
                    @error('photo')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- 2. Arabic Name Card --}}
        <div class="fajr-card" style="margin-bottom:1.75rem;">
            <div class="fajr-card-header">
                <h2><i class="fas fa-language"></i> {{ app()->getLocale() === 'ar' ? 'الاسم باللغة العربية' : 'Name in Arabic' }}</h2>
            </div>
            <div class="fajr-card-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الاسم الأول' : 'First Name (Arabic)' }} <span class="required">*</span></label>
                        <input type="text" name="first_name_ar" value="{{ old('first_name_ar', $faculty->first_name_ar) }}" class="form-control" dir="rtl" required>
                        @error('first_name_ar')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم الأب / الاسم الأوسط' : 'Father / Middle Name' }}</label>
                        <input type="text" name="middle_name_ar" value="{{ old('middle_name_ar', $faculty->middle_name_ar) }}" class="form-control" dir="rtl">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم العائلة / اللقب' : 'Last Name (Arabic)' }} <span class="required">*</span></label>
                        <input type="text" name="last_name_ar" value="{{ old('last_name_ar', $faculty->last_name_ar) }}" class="form-control" dir="rtl" required>
                        @error('last_name_ar')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اللقب الأكاديمي' : 'Title (Arabic)' }}</label>
                        <input type="text" name="title_ar" value="{{ old('title_ar', $faculty->title_ar) }}" class="form-control" dir="rtl" placeholder="مثال: د. أو أ. د.">
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. English Name Card --}}
        <div class="fajr-card" style="margin-bottom:1.75rem;">
            <div class="fajr-card-header">
                <h2><i class="fas fa-globe"></i> {{ app()->getLocale() === 'ar' ? 'الاسم باللغة الإنجليزية' : 'Name in English' }}</h2>
            </div>
            <div class="fajr-card-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">First Name (English) <span class="required">*</span></label>
                        <input type="text" name="first_name_en" value="{{ old('first_name_en', $faculty->first_name_en) }}" class="form-control" dir="ltr" required>
                        @error('first_name_en')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Middle Name (English)</label>
                        <input type="text" name="middle_name_en" value="{{ old('middle_name_en', $faculty->middle_name_en) }}" class="form-control" dir="ltr">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Last Name (English) <span class="required">*</span></label>
                        <input type="text" name="last_name_en" value="{{ old('last_name_en', $faculty->last_name_en) }}" class="form-control" dir="ltr" required>
                        @error('last_name_en')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Title (English)</label>
                        <input type="text" name="title_en" value="{{ old('title_en', $faculty->title_en) }}" class="form-control" dir="ltr" placeholder="e.g., Dr. or Prof.">
                    </div>
                </div>
            </div>
        </div>

        {{-- 4. Contact & Location Card --}}
        <div class="fajr-card" style="margin-bottom:2rem;">
            <div class="fajr-card-header">
                <h2><i class="fas fa-map-marker-alt"></i> {{ app()->getLocale() === 'ar' ? 'بيانات التواصل والمكتب الجامعي' : 'Contact & Campus Location' }}</h2>
            </div>
            <div class="fajr-card-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني المؤسسي' : 'Institutional Email' }}</label>
                        <input type="email" name="institutional_email" value="{{ old('institutional_email', $faculty->institutional_email) }}" class="form-control" dir="ltr" placeholder="username@fajr.edu.sd">
                        <div class="form-hint">{{ app()->getLocale() === 'ar' ? 'البريد المعتمد الظاهر للجمهور والباحثين.' : 'Official email visible on your public directory page.' }}</div>
                        @error('institutional_email')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'هاتف المكتب / التحويلة' : 'Office Phone' }}</label>
                        <input type="text" name="phone_office" value="{{ old('phone_office', $faculty->phone_office) }}" class="form-control" dir="ltr" placeholder="+249...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'موقع المكتب في الحرم الجامعي' : 'Office Location' }}</label>
                        <input type="text" name="office_location" value="{{ old('office_location', $faculty->office_location) }}" class="form-control" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: المبنى الرئيسي، الطابق الثاني، مكتب 204' : 'e.g., Main Building, Floor 2, Room 204' }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الجنس' : 'Gender' }}</label>
                        <select name="gender" class="form-control">
                            <option value="">{{ app()->getLocale() === 'ar' ? '-- اختر --' : '-- Select --' }}</option>
                            <option value="male" {{ old('gender', $faculty->gender) === 'male' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'ذكر' : 'Male' }}</option>
                            <option value="female" {{ old('gender', $faculty->gender) === 'female' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'أنثى' : 'Female' }}</option>
                        </select>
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
                <span>{{ app()->getLocale() === 'ar' ? 'حفظ البيانات الشخصية' : 'Save Personal Information' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
