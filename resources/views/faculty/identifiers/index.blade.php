@extends('layouts.faculty')
@section('title', app()->getLocale() === 'ar' ? 'المعرّفات العلمية — بوابة أعضاء هيئة التدريس' : 'Academic Identifiers — Faculty Portal')

@section('content')
<div style="max-width:1400px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fab fa-orcid" style="color:#a6ce39;"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'المعرّفات والروابط الأكاديمية الدولية' : 'Scholarly Identifiers & Profiles' }}</span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                {{ app()->getLocale() === 'ar' ? 'اربط حساباتك العلمية الدولية مثل ORCID و Google Scholar و Scopus لتعزيز ظهور إنتاجك البحثي.' : 'Connect international research profiles to boost citation visibility and indexing.' }}
            </p>
        </div>
        <a href="{{ route('faculty.profile.show', ['locale' => app()->getLocale()]) }}" class="btn btn-outline">
            <i class="fas fa-eye"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'معاينة الملف' : 'View Profile' }}</span>
        </a>
    </div>

    {{-- Add Identifier Card --}}
    <div class="fajr-card" style="margin-bottom:2rem;">
        <div class="fajr-card-header">
            <h2><i class="fas fa-plus-circle"></i> {{ app()->getLocale() === 'ar' ? 'إضافة معرّف أو رابط أكاديمي' : 'Add New Identifier' }}</h2>
        </div>
        <div class="fajr-card-body">
            <form action="{{ route('faculty.identifiers.store', ['locale' => app()->getLocale()]) }}" method="POST">
                @csrf
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'نوع المنصة / المعرّف' : 'Platform / Identifier Type' }} <span class="required">*</span></label>
                        <select name="identifier_type" class="form-control" required>
                            <option value="">{{ app()->getLocale() === 'ar' ? '-- اختر المنصة --' : '-- Select Platform --' }}</option>
                            <option value="orcid">ORCID iD</option>
                            <option value="google_scholar">Google Scholar</option>
                            <option value="scopus">Scopus Author ID</option>
                            <option value="researchgate">ResearchGate</option>
                            <option value="wos">Web of Science ResearcherID</option>
                            <option value="linkedin">LinkedIn</option>
                            <option value="personal_website">{{ app()->getLocale() === 'ar' ? 'الموقع الشخصي / المدونة' : 'Personal Website' }}</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الرابط الكامل أو رقم المعرّف' : 'URL or Identifier ID' }} <span class="required">*</span></label>
                        <input type="text" name="identifier_value" value="{{ old('identifier_value') }}" class="form-control" dir="ltr" placeholder="https://orcid.org/0000-0002-..." required>
                        @error('identifier_value')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div style="display:flex; justify-content:flex-end;">
                    <button type="submit" class="btn btn-navy" style="padding:.65rem 1.75rem;">
                        <i class="fas fa-plus"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'إضافة المعرّف' : 'Add Identifier' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Existing Identifiers Card --}}
    @if($identifiers->isNotEmpty())
    <div class="fajr-card">
        <div class="fajr-card-header">
            <h2><i class="fas fa-link"></i> {{ app()->getLocale() === 'ar' ? 'المعرّفات المعتمدة المرتبطة بملفك' : 'Connected Scholarly Identifiers' }}</h2>
            <span class="badge badge-verified">{{ $identifiers->count() }} {{ app()->getLocale() === 'ar' ? 'معرّفات' : 'Connected' }}</span>
        </div>
        <div class="fajr-card-body" style="padding:0;">
            @php
                $icons = [
                    'orcid' => ['fab fa-orcid', '#a6ce39'],
                    'google_scholar' => ['fab fa-google', '#4285F4'],
                    'researchgate' => ['fab fa-researchgate', '#00CCBB'],
                    'scopus' => ['fas fa-atom', '#e9711c'],
                    'linkedin' => ['fab fa-linkedin', '#0077B5'],
                    'personal_website' => ['fas fa-globe', '#0d2b4d'],
                    'wos' => ['fas fa-flask', '#5c32a8'],
                ];
            @endphp
            @foreach($identifiers as $id)
            @php $ic = $icons[$id->identifier_type] ?? ['fas fa-link', '#0d2b4d']; @endphp
            <div style="display:flex; align-items:center; gap:1.25rem; padding:1.25rem 1.75rem; border-bottom:1px solid #edf2f7; justify-content:space-between; flex-wrap:wrap;">
                <div style="display:flex; align-items:center; gap:1rem; min-width:240px; flex:1;">
                    <div style="width:48px; height:48px; border-radius:12px; background:#f0f5fa; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:1.4rem; color:{{ $ic[1] }};">
                        <i class="{{ $ic[0] }}"></i>
                    </div>
                    <div>
                        <div style="font-weight:800; font-size:.95rem; color:var(--primary-navy);">
                            {{ ucfirst(str_replace('_',' ',$id->identifier_type)) }}
                        </div>
                        <a href="{{ $id->identifier_value }}" target="_blank" rel="noopener noreferrer" style="font-size:.84rem; color:var(--primary-blue-mid); text-decoration:none; display:inline-flex; align-items:center; gap:.35rem;">
                            <span>{{ Str::limit($id->identifier_value, 45) }}</span>
                            <i class="fas fa-external-link-alt" style="font-size:.7rem;"></i>
                        </a>
                    </div>
                </div>

                <div style="display:flex; align-items:center; gap:1rem;">
                    @if($id->is_verified)
                        <span class="badge badge-verified"><i class="fas fa-check-circle"></i> {{ app()->getLocale() === 'ar' ? 'معتمد' : 'Verified' }}</span>
                    @endif
                    <form action="{{ route('faculty.identifiers.destroy', ['locale' => app()->getLocale(), 'identifier' => $id->id]) }}" method="POST"
                          onsubmit="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من حذف هذا المعرّف؟' : 'Are you sure you want to delete this identifier?' }}')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline btn-sm" style="color:#dc2626; border-color:#fecaca;" title="{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
