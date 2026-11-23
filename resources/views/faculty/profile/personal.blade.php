@extends('layouts.faculty')

@section('title', app()->getLocale() === 'ar' ? 'البيانات الشخصية والمهنية — بوابة أعضاء هيئة التدريس' : 'Personal Information — Faculty Portal')

@section('content')
<div style="max-width:1020px; margin: 0 auto; padding-bottom: 3rem;">
    
    {{-- Header Banner --}}
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.65rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.65rem;">
                <i class="fas fa-id-card-clip" style="color:#0284c7;"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'الملف الشخصي والمهني' : 'Personal & Professional Profile' }}</span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                {{ app()->getLocale() === 'ar' 
                    ? 'البيانات المؤسسية المعتمدة وإدارة بيانات التواصل والصورة الشخصية الرسمية.' 
                    : 'Verified institutional records, official photo, and campus contact details.' 
                }}
            </p>
        </div>
        <div style="display:flex; align-items:center; gap:.65rem;">
            <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}" class="btn btn-outline">
                <i class="fas fa-eye"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'معاينة الملف' : 'View Profile' }}</span>
            </a>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════════
         1. OFFICIAL VERIFIED INSTITUTIONAL DATA (بيانات مؤسسية معتمدة لا تتكرر)
         ══════════════════════════════════════════════════════════════════════════ --}}
    <div class="fajr-card" style="margin-bottom:2rem; border:1.5px solid #bae6fd; background:#ffffff; box-shadow:0 10px 25px -4px rgba(2,132,199,0.08); border-radius:20px; overflow:hidden;">
        <div class="fajr-card-header" style="background:linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-bottom:1.5px solid #bae6fd; padding:1.25rem 1.6rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
            <div style="display:flex; align-items:center; gap:.65rem;">
                <div style="width:38px; height:38px; border-radius:10px; background:#0284c7; color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.1rem; box-shadow:0 3px 8px rgba(2,132,199,0.3);">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <div>
                    <h2 style="color:#071527; font-weight:900; font-size:1.1rem; margin:0;">
                        {{ app()->getLocale() === 'ar' ? 'البيانات الأكاديمية والمؤسسية المعتمدة' : 'Official Verified Institutional Profile' }}
                    </h2>
                    <span style="font-size:.78rem; color:#0369a1; font-weight:700;">
                        {{ app()->getLocale() === 'ar' ? 'سجلات رسمية صادرة ومعتمدة من إدارة الكلية' : 'Official records verified by college administration' }}
                    </span>
                </div>
            </div>

            <span class="badge" style="background:#ecfdf5; color:#047857; border:1.5px solid #a7f3d0; font-weight:800; padding:.4rem .9rem; border-radius:20px; display:inline-flex; align-items:center; gap:.4rem; font-size:.82rem;">
                <i class="fas fa-check-circle"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'معتمد وموثق رسمياً' : 'Verified by College' }}</span>
            </span>
        </div>

        <div class="fajr-card-body" style="padding:1.6rem;">
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:1.25rem;">
                
                {{-- Box 1: Full Name --}}
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:14px; padding:1.1rem 1.25rem;">
                    <div style="font-size:.78rem; font-weight:800; color:#0284c7; margin-bottom:.4rem; display:flex; align-items:center; gap:.4rem;">
                        <i class="fas fa-user-check"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الاسم الرسمي المعتمد (ثنائي اللغة)' : 'Official Bilingual Name' }}</span>
                    </div>
                    <div style="font-size:1.12rem; font-weight:900; color:#071527; line-height:1.35;">
                        {{ $faculty->title_ar }} {{ $faculty->first_name_ar }} {{ $faculty->last_name_ar }}
                    </div>
                    <div style="font-size:.88rem; font-weight:700; color:#475569; margin-top:.25rem;">
                        {{ $faculty->title_en }} {{ $faculty->first_name_en }} {{ $faculty->last_name_en }}
                    </div>
                </div>

                {{-- Box 2: Rank & Program --}}
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:14px; padding:1.1rem 1.25rem;">
                    <div style="font-size:.78rem; font-weight:800; color:#0284c7; margin-bottom:.4rem; display:flex; align-items:center; gap:.4rem;">
                        <i class="fas fa-award"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'الرتبة والبرنامج الأكاديمي' : 'Rank & Academic Program' }}</span>
                    </div>
                    <div style="font-size:1.02rem; font-weight:900; color:#071527;">
                        {{ app()->getLocale() === 'ar' ? ($faculty->academicRank?->name_ar ?? 'عضو هيئة تدريس') : ($faculty->academicRank?->name_en ?? 'Faculty') }}
                    </div>
                    <div style="font-size:.86rem; font-weight:700; color:#0284c7; margin-top:.25rem; display:flex; align-items:center; gap:.4rem;">
                        <i class="fas fa-graduation-cap"></i>
                        <span>{{ app()->getLocale() === 'ar' ? ($faculty->department?->name_ar ?? 'غير محدد') : ($faculty->department?->name_en ?? 'Unassigned') }}</span>
                    </div>
                </div>

                {{-- Box 3: Email & Gender --}}
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:14px; padding:1.1rem 1.25rem;">
                    <div style="font-size:.78rem; font-weight:800; color:#0284c7; margin-bottom:.4rem; display:flex; align-items:center; gap:.4rem;">
                        <i class="fas fa-envelope-circle-check"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'البريد الجامعي المعتمد للدخول' : 'Official Login Email' }}</span>
                    </div>
                    <div style="font-size:.95rem; font-weight:800; color:#071527; font-family:'Fira Code', monospace;">
                        {{ $faculty->institutional_email ?: $faculty->user?->email }}
                    </div>
                    <div style="font-size:.82rem; font-weight:700; color:#64748b; margin-top:.25rem; display:flex; align-items:center; gap:.4rem;">
                        <i class="fas fa-venus-mars"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'النوع:' : 'Gender:' }} {{ $faculty->gender === 'female' ? (app()->getLocale() === 'ar' ? 'أنثى' : 'Female') : (app()->getLocale() === 'ar' ? 'ذكر' : 'Male') }}</span>
                    </div>
                </div>

            </div>

            {{-- Institutional Protection Notice & Change Request Button --}}
            <div style="margin-top:1.25rem; padding:1rem 1.35rem; background:#f0f9ff; border:1.5px solid #bae6fd; border-radius:14px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
                <div style="font-size:.85rem; color:#0369a1; font-weight:700; display:flex; align-items:center; gap:.6rem;">
                    <i class="fas fa-lock" style="color:#0284c7; font-size:1.1rem; flex-shrink:0;"></i>
                    <span>
                        {{ app()->getLocale() === 'ar'
                            ? 'تم إدخال وتوثيق هذه البيانات بواسطة إدارة الكلية لضمان صحة الشهادات ومطابقة الحسابات. لتعديل رتبتك أو اسمك الرسمي يمكنك تقديم طلب تحديث رسمي.'
                            : 'These records are maintained by the administration. To modify official attributes, submit an official update request.'
                        }}
                    </span>
                </div>
                <a href="{{ route('faculty.requests.index', ['locale' => app()->getLocale()]) }}" class="btn btn-sm" style="background:#0284c7; color:#ffffff !important; font-weight:800; font-size:.82rem; padding:.5rem 1.15rem; border-radius:20px; box-shadow:0 3px 10px rgba(2,132,199,0.3); text-decoration:none; display:inline-flex; align-items:center; gap:.45rem; white-space:nowrap;">
                    <i class="fas fa-file-signature"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'تقديم طلب تعديل رسمي' : 'Request Official Change' }}</span>
                </a>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════════
         2. FACULTY PERSONAL & CONTACT ENRICHMENT FORM (البيانات الذاتية والتكميلية)
         ══════════════════════════════════════════════════════════════════════════ --}}
    <form action="{{ route('faculty.profile.personal.update', ['locale' => app()->getLocale()]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- 1. Photo Upload Card --}}
        <div class="fajr-card" style="margin-bottom:1.75rem; border-radius:20px;">
            <div class="fajr-card-header" style="padding:1.15rem 1.5rem;">
                <h2 style="font-size:1.05rem; font-weight:800; color:#071527; display:flex; align-items:center; gap:.5rem;">
                    <i class="fas fa-camera" style="color:#0284c7;"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'الصورة الشخصية الرسمية' : 'Official Profile Photo' }}</span>
                </h2>
            </div>
            <div class="fajr-card-body" style="padding:1.5rem; display:flex; align-items:center; gap:2rem; flex-wrap:wrap;">
                <div style="width:105px; height:105px; border-radius:50%; border:3.5px solid #0284c7; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; font-size:2.2rem; font-weight:800; display:flex; align-items:center; justify-content:center; overflow:hidden; flex-shrink:0; box-shadow:0 8px 24px rgba(2,132,199,0.25);">
                    @if($faculty->photo_path)
                        <img src="{{ Storage::url($faculty->photo_path) }}" alt="{{ $faculty->display_name }}" style="width:100%; height:100%; object-fit:cover;">
                    @else
                        {{ Str::upper(Str::substr($faculty->first_name_ar ?? $faculty->first_name_en ?? 'U', 0, 1)) }}
                    @endif
                </div>
                <div style="flex:1; min-width:260px;">
                    <label class="form-label" style="font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        {{ app()->getLocale() === 'ar' ? 'رفع / تغيير صورتك الشخصية' : 'Upload / Change Photo' }}
                    </label>
                    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="form-control" style="border-radius:12px; padding:.55rem 1rem;">
                    <div class="form-hint" style="color:#64748b; font-size:.8rem; margin-top:.4rem;">
                        <i class="fas fa-circle-info" style="color:#0284c7;"></i>
                        {{ app()->getLocale() === 'ar' 
                            ? 'الصيغ المدعومة: JPG, PNG, WEBP (الحد الأقصى: 2 ميجابايت). تظهر صورتك في الدليل العام للكلية وصفحتك الشخصية.' 
                            : 'Supported formats: JPG, PNG, WEBP (Max: 2MB). Displayed on your public faculty page.' 
                        }}
                    </div>
                    @error('photo')<div class="form-error" style="color:#dc2626; font-size:.82rem; margin-top:.3rem;">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div style="display:flex; align-items:center; gap:1rem; justify-content:flex-end; padding-top:1rem; border-top:1.5px solid #e2e8f0;">
            <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}" class="btn btn-outline" style="border-radius:12px; padding:.75rem 1.6rem; font-weight:700;">
                {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
            </a>
            <button type="submit" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; padding:.75rem 2.2rem; font-weight:800; border-radius:12px; box-shadow:0 6px 18px rgba(2,132,199,0.35); border:none; display:inline-flex; align-items:center; gap:.6rem;">
                <i class="fas fa-save"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'حفظ وتحديث البيانات' : 'Save Changes' }}</span>
            </button>
        </div>
    </form>

</div>
@endsection
