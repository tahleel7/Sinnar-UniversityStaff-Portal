@extends('layouts.faculty')
@section('title', isset($publication) ? (app()->getLocale() === 'ar' ? 'تعديل المنشور العلمي' : 'Edit Publication') : (app()->getLocale() === 'ar' ? 'إضافة منشور وبحث علمي' : 'Add Publication'))

@section('content')
<div style="max-width:860px; margin: 0 auto; padding-bottom: 3rem;">
    {{-- Top Header Bar --}}
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-book-open" style="color:#0284c7;"></i>
                <span>{{ isset($publication) ? (app()->getLocale() === 'ar' ? 'تعديل بيانات البحث العلمي' : 'Edit Research Publication') : (app()->getLocale() === 'ar' ? 'إضافة منشور وبحث علمي جديد' : 'Add New Research Publication') }}</span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                {{ app()->getLocale() === 'ar' 
                    ? 'سجّل البيانات الأساسية للبحث العلمي (العنوان، المجلة أو المؤتمر، سنة النشر ورابط التوثيق).' 
                    : 'Record essential publication details: title, journal or conference, year, and reference link.' 
                }}
            </p>
        </div>
        <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline" style="border-radius:12px; font-weight:700;">
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'الرجوع للمنشورات' : 'Back to Publications' }}</span>
        </a>
    </div>

    <form action="{{ isset($publication) ? route('faculty.publications.update', ['locale' => app()->getLocale(), 'publication' => $publication->id]) : route('faculty.publications.store', ['locale' => app()->getLocale()]) }}" method="POST">
        @csrf
        @if(isset($publication)) @method('PUT') @endif

        {{-- Streamlined Essential Publication Card --}}
        <div class="fajr-card" style="margin-bottom:2rem; border-radius:20px; border:1.5px solid #bae6fd; background:#ffffff; box-shadow:0 8px 24px rgba(2,132,199,0.06);">
            
            <div class="fajr-card-header" style="background:linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-bottom:1.5px solid #bae6fd; padding:1.2rem 1.6rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;">
                <h2 style="font-size:1.05rem; font-weight:900; color:#071527; display:flex; align-items:center; gap:.55rem; margin:0;">
                    <i class="fas fa-file-lines" style="color:#0284c7;"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'البيانات الأساسية للمنشور العلمي' : 'Essential Publication Details' }}</span>
                </h2>
                <span class="badge" style="background:#0284c7; color:#ffffff; font-weight:800; padding:.3rem .75rem; border-radius:20px; font-size:.78rem;">
                    {{ app()->getLocale() === 'ar' ? 'نموذج مبسط وسريع' : 'Fast & Streamlined' }}
                </span>
            </div>

            <div class="fajr-card-body" style="padding:1.6rem; display:flex; flex-direction:column; gap:1.35rem;">
                
                {{-- 1. Publication Type --}}
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" style="font-weight:800; color:#1e293b; margin-bottom:.4rem; display:flex; align-items:center; gap:.4rem;">
                        <i class="fas fa-layer-group" style="color:#0284c7; font-size:.85rem;"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'نوع المنشور العلمي' : 'Publication Type' }} <span style="color:#dc2626;">*</span></span>
                    </label>
                    <select name="publication_type" class="form-control" required style="border-radius:12px; height:46px; font-weight:700; cursor:pointer;">
                        @php 
                            $types = [
                                'journal_article'  => app()->getLocale() === 'ar' ? 'مقالة في مجلة علمية محكّمة (Journal Article)' : 'Journal Article',
                                'conference_paper' => app()->getLocale() === 'ar' ? 'ورقة في مؤتمر علمي (Conference Paper)' : 'Conference Paper',
                                'book'             => app()->getLocale() === 'ar' ? 'كتاب علمي منشور (Book)' : 'Book',
                                'book_chapter'     => app()->getLocale() === 'ar' ? 'فصل في كتاب علمي (Book Chapter)' : 'Book Chapter',
                                'thesis'           => app()->getLocale() === 'ar' ? 'أطروحة / رسالة علمية (Thesis / Dissertation)' : 'Thesis',
                                'report'           => app()->getLocale() === 'ar' ? 'تقرير علمي أو فني (Technical Report)' : 'Report',
                                'other'            => app()->getLocale() === 'ar' ? 'منشور علمي آخر (Other)' : 'Other',
                            ]; 
                            $currentType = old('publication_type', $publication->publication_type ?? 'journal_article');
                        @endphp
                        @foreach($types as $val => $label)
                            <option value="{{ $val }}" {{ $currentType === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- 2. Unified Research Title (عربي أو إنجليزي بحقل واحد سهل ومباشر) --}}
                <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" style="font-weight:800; color:#1e293b; margin-bottom:.4rem; display:flex; align-items:center; gap:.4rem;">
                        <i class="fas fa-heading" style="color:#0284c7; font-size:.85rem;"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'عنوان البحث العلمي' : 'Research Paper Title' }} <span style="color:#dc2626;">*</span></span>
                    </label>
                    @php
                        $currentTitle = old('title', $publication->title_en ?? ($publication->title_ar ?? ''));
                    @endphp
                    <input type="text" name="title" value="{{ $currentTitle }}" required class="form-control" 
                           placeholder="{{ app()->getLocale() === 'ar' ? 'أدخل عنوان البحث كما نُشر في المجلة أو المؤتمر (بالعربية أو الإنجليزية)...' : 'Full paper title as published in the journal or conference...' }}" 
                           style="border-radius:12px; height:48px; font-weight:700; font-size:.95rem;">
                    <div class="form-hint" style="color:#64748b; font-size:.8rem; margin-top:.4rem;">
                        <i class="fas fa-circle-info" style="color:#0284c7;"></i>
                        {{ app()->getLocale() === 'ar' ? 'يمكنك كتابة العنوان باللغة التي نُشر بها البحث مباشرة دون الحاجة لترجمته.' : 'Enter title in its original published language.' }}
                    </div>
                    @error('title')<div class="form-error" style="color:#dc2626; font-size:.82rem; margin-top:.3rem;">{{ $message }}</div>@enderror
                </div>

                {{-- 3. Journal Name & Year (صف مدمج للبيانات الأساسية) --}}
                <div style="display:grid; grid-template-columns:2fr 1fr; gap:1.25rem;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label" style="font-weight:800; color:#1e293b; margin-bottom:.4rem; display:flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-book-bookmark" style="color:#0284c7; font-size:.85rem;"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'اسم المجلة / المؤتمر العلمي' : 'Journal / Conference Name' }}</span>
                        </label>
                        <input type="text" name="journal_or_conference_name" value="{{ old('journal_or_conference_name', $publication->journal_or_conference_name ?? '') }}" class="form-control" 
                               placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: IEEE Transactions / مجلة جامعة الفجر' : 'e.g. IEEE Transactions on Neural Networks' }}" 
                               style="border-radius:12px; height:46px;">
                        @error('journal_or_conference_name')<div class="form-error" style="color:#dc2626; font-size:.82rem; margin-top:.3rem;">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label" style="font-weight:800; color:#1e293b; margin-bottom:.4rem; display:flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-calendar" style="color:#0284c7; font-size:.85rem;"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'سنة النشر' : 'Publication Year' }} <span style="color:#dc2626;">*</span></span>
                        </label>
                        <input type="number" name="publication_year" value="{{ old('publication_year', $publication->publication_year ?? date('Y')) }}" min="1950" max="{{ date('Y')+2 }}" required class="form-control" 
                               placeholder="2024" style="border-radius:12px; height:46px; font-weight:700;">
                        @error('publication_year')<div class="form-error" style="color:#dc2626; font-size:.82rem; margin-top:.3rem;">{{ $message }}</div>@enderror
                    </div>
                </div>

                {{-- 4. Verification & Digital Identifiers (DOI & URL) --}}
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.25rem; padding-top:.5rem; border-top:1.5px dashed #e2e8f0;">
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label" style="font-weight:800; color:#1e293b; margin-bottom:.4rem; display:flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-fingerprint" style="color:#0284c7; font-size:.85rem;"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'معرّف البحث الرقمي (DOI)' : 'Digital Object Identifier (DOI)' }}</span>
                        </label>
                        <input type="text" name="doi" value="{{ old('doi', $publication->doi ?? '') }}" class="form-control" dir="ltr" 
                               placeholder="10.1109/TNNLS.2023.3289123" style="border-radius:12px; height:46px;">
                        <div class="form-hint" style="color:#64748b; font-size:.78rem; margin-top:.35rem;">
                            {{ app()->getLocale() === 'ar' ? 'أدخل كود المعرّف مباشرة دون رابط الموقع.' : 'Without https://doi.org/' }}
                        </div>
                        @error('doi')<div class="form-error" style="color:#dc2626; font-size:.82rem; margin-top:.3rem;">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label" style="font-weight:800; color:#1e293b; margin-bottom:.4rem; display:flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-link" style="color:#0284c7; font-size:.85rem;"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'رابط البحث على الإنترنت (URL)' : 'Paper URL / Direct Link' }}</span>
                        </label>
                        <input type="url" name="url" value="{{ old('url', $publication->publisher_url ?? ($publication->url ?? '')) }}" class="form-control" dir="ltr" 
                               placeholder="https://..." style="border-radius:12px; height:46px;">
                        <div class="form-hint" style="color:#64748b; font-size:.78rem; margin-top:.35rem;">
                            {{ app()->getLocale() === 'ar' ? 'رابط صفحة البحث لدى دار النشر أو المجلة للوصول المباشر.' : 'Direct web link to the paper at the publisher website.' }}
                        </div>
                        @error('url')<div class="form-error" style="color:#dc2626; font-size:.82rem; margin-top:.3rem;">{{ $message }}</div>@enderror
                    </div>
                </div>

            </div>
        </div>

        {{-- Action Buttons --}}
        <div style="display:flex; align-items:center; gap:1rem; justify-content:flex-end;">
            <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline" style="border-radius:12px; padding:.75rem 1.6rem; font-weight:700;">
                {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
            </a>
            <button type="submit" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; padding:.75rem 2.2rem; font-weight:800; border-radius:12px; box-shadow:0 6px 18px rgba(2,132,199,0.35); border:none; display:inline-flex; align-items:center; gap:.6rem;">
                <i class="fas fa-check-circle"></i>
                <span>{{ isset($publication) ? (app()->getLocale() === 'ar' ? 'تحديث بيانات البحث' : 'Update Publication') : (app()->getLocale() === 'ar' ? 'حفظ ونشر البحث العلمي' : 'Save Publication') }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
