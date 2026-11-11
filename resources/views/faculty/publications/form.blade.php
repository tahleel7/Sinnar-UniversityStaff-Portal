@extends('layouts.faculty')
@section('title', isset($publication) ? (app()->getLocale() === 'ar' ? 'تعديل المنشور العلمي' : 'Edit Publication') : (app()->getLocale() === 'ar' ? 'إضافة منشور علمي' : 'Add Publication'))

@section('content')
<div style="max-width:900px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-book-open" style="color:var(--primary-gold);"></i>
                <span>{{ isset($publication) ? (app()->getLocale() === 'ar' ? 'تعديل بيانات المنشور العلمي' : 'Edit Publication') : (app()->getLocale() === 'ar' ? 'إضافة منشور وبحث علمي جديد' : 'Add New Publication') }}</span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                {{ app()->getLocale() === 'ar' ? 'سجّل تفاصيل البحث، المجلة، سنة النشر، ومعرّف DOI.' : 'Document your research paper, publisher, year, and digital object identifier.' }}
            </p>
        </div>
        <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline">
            <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'الرجوع للمنشورات' : 'Back to Publications' }}</span>
        </a>
    </div>

    <form action="{{ isset($publication) ? route('faculty.publications.update', ['locale' => app()->getLocale(), 'publication' => $publication->id]) : route('faculty.publications.store', ['locale' => app()->getLocale()]) }}" method="POST">
        @csrf
        @if(isset($publication)) @method('PUT') @endif

        <div class="fajr-card" style="margin-bottom:2rem;">
            <div class="fajr-card-header">
                <h2><i class="fas fa-file-alt"></i> {{ app()->getLocale() === 'ar' ? 'بيانات المنشور والمجلة' : 'Publication Details' }}</h2>
            </div>
            <div class="fajr-card-body">
                <div class="form-group">
                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'نوع المنشور العلمي' : 'Publication Type' }} <span class="required">*</span></label>
                    <select name="publication_type" class="form-control" required>
                        @php $types=['journal_article'=>'مقالة في مجلة علمية محكّمة / Journal Article','conference_paper'=>'ورقة في مؤتمر علمي / Conference Paper','book'=>'كتاب علمي منشور / Book','book_chapter'=>'فصل في كتاب علمي / Book Chapter','thesis'=>'أطروحة أو رسالة علمية / Thesis','report'=>'تقرير علمي أو فني / Report','other'=>'أخرى / Other']; @endphp
                        @foreach($types as $val=>$label)
                        <option value="{{ $val }}" {{ old('publication_type', $publication->publication_type ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'عنوان البحث بالعربية' : 'Paper Title (Arabic)' }}</label>
                    <input type="text" name="title_ar" value="{{ old('title_ar', $publication->title_ar ?? '') }}" class="form-control" dir="rtl" placeholder="عنوان البحث باللغة العربية">
                    @error('title_ar')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Paper Title (English) <span class="required">*</span></label>
                    <input type="text" name="title_en" value="{{ old('title_en', $publication->title_en ?? '') }}" class="form-control" dir="ltr" required placeholder="Full paper title in English">
                    @error('title_en')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'اسم المجلة / المؤتمر العلمي' : 'Journal / Conference Name' }}</label>
                        <input type="text" name="journal_or_conference_name" value="{{ old('journal_or_conference_name', $publication->journal_or_conference_name ?? '') }}" class="form-control" dir="ltr" placeholder="e.g. IEEE Transactions on Neural Networks">
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'سنة النشر' : 'Publication Year' }} <span class="required">*</span></label>
                        <input type="number" name="publication_year" value="{{ old('publication_year', $publication->publication_year ?? date('Y')) }}" class="form-control" min="1950" max="{{ date('Y')+2 }}" required placeholder="2024">
                        @error('publication_year')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Digital Object Identifier (DOI)</label>
                        <input type="text" name="doi" value="{{ old('doi', $publication->doi ?? '') }}" class="form-control" dir="ltr" placeholder="10.1109/TNNLS.2023.3289123">
                        <div class="form-hint">{{ app()->getLocale() === 'ar' ? 'أدخل المعرف مباشرة دون رابط الموقع' : 'Without https://doi.org/' }}</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">URL / Link</label>
                        <input type="url" name="url" value="{{ old('url', $publication->url ?? '') }}" class="form-control" dir="ltr" placeholder="https://...">
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'المجلد (Volume)' : 'Volume' }}</label>
                        <input type="text" name="volume" value="{{ old('volume', $publication->volume ?? '') }}" class="form-control" placeholder="12">
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'العدد (Issue)' : 'Issue' }}</label>
                        <input type="text" name="issue" value="{{ old('issue', $publication->issue ?? '') }}" class="form-control" placeholder="3">
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'أرقام الصفحات (Pages)' : 'Pages' }}</label>
                        <input type="text" name="pages" value="{{ old('pages', $publication->pages ?? '') }}" class="form-control" placeholder="120-135">
                    </div>

                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الكلمات المفتاحية' : 'Keywords' }}</label>
                        <input type="text" name="keywords_en" value="{{ old('keywords_en', $publication->keywords_en ?? '') }}" class="form-control" dir="ltr" placeholder="ai, machine learning, optimization">
                    </div>
                </div>

                <div class="form-group" style="margin-top:1rem;">
                    <label class="form-label">{{ app()->getLocale() === 'ar' ? 'الملخص العلمي (بالعربية)' : 'Abstract (Arabic)' }}</label>
                    <textarea name="abstract_ar" rows="4" class="form-control" dir="rtl" placeholder="ملخص البحث باللغة العربية...">{{ old('abstract_ar', $publication->abstract_ar ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Abstract (English)</label>
                    <textarea name="abstract_en" rows="4" class="form-control" dir="ltr" placeholder="Scholarly abstract in English...">{{ old('abstract_en', $publication->abstract_en ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div style="display:flex; align-items:center; gap:1rem; justify-content:flex-end;">
            <a href="{{ route('faculty.publications.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline">
                {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
            </a>
            <button type="submit" class="btn btn-navy" style="padding:.75rem 2rem; font-weight:800;">
                <i class="fas fa-save"></i>
                <span>{{ isset($publication) ? (app()->getLocale() === 'ar' ? 'تحديث المنشور' : 'Update Publication') : (app()->getLocale() === 'ar' ? 'حفظ ونشر البحث' : 'Save Publication') }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
