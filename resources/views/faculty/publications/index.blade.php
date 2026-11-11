@extends('layouts.faculty')
@section('title', app()->getLocale() === 'ar' ? 'المنشورات والأبحاث العلمية — بوابة أعضاء هيئة التدريس' : 'My Publications — Faculty Portal')

@section('content')
<div style="max-width:960px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-book-open" style="color:var(--primary-gold);"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'منشوراتي وأبحاثي العلمية' : 'My Research Publications' }}</span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                {{ app()->getLocale() === 'ar' ? 'إدارة وتوثيق المقالات المحكمة، أوراق المؤتمرات، والكتب العلمية.' : 'Add, document, and manage your journal articles, conference papers, and books.' }}
            </p>
        </div>
        <a href="{{ route('faculty.publications.create', ['locale' => app()->getLocale()]) }}" class="btn btn-navy">
            <i class="fas fa-plus"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'إضافة منشور جديد' : 'Add Publication' }}</span>
        </a>
    </div>

    @forelse($publications as $pub)
    <div class="fajr-card" style="margin-bottom:1.25rem;">
        <div class="fajr-card-body" style="display:flex; align-items:flex-start; justify-content:space-between; gap:1.25rem; flex-wrap:wrap;">
            <div style="flex:1; min-width:260px;">
                <div style="display:flex; align-items:center; gap:.6rem; margin-bottom:.5rem; flex-wrap:wrap;">
                    <span class="tag tag-navy">{{ ucfirst(str_replace('_',' ',$pub->publication_type)) }}</span>
                    <span style="font-size:.85rem; font-weight:800; color:var(--primary-navy); background:#f0f5fa; padding:.15rem .6rem; border-radius:6px;">{{ $pub->publication_year }}</span>
                    @if($pub->is_verified)
                        <span class="badge badge-verified"><i class="fas fa-check-circle"></i> {{ app()->getLocale() === 'ar' ? 'معتمد' : 'Verified' }}</span>
                    @else
                        <span class="badge badge-pending"><i class="far fa-clock"></i> {{ app()->getLocale() === 'ar' ? 'قيد المراجعة' : 'Pending' }}</span>
                    @endif
                </div>

                <h2 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); line-height:1.4; margin-bottom:.35rem;">
                    {{ app()->getLocale() === 'ar' && $pub->title_ar ? $pub->title_ar : $pub->title_en }}
                </h2>

                @if($pub->journal_or_conference_name)
                    <div style="font-size:.88rem; color:var(--text-muted); font-style:italic; margin-bottom:.35rem;">
                        <i class="fas fa-book-reader" style="font-size:.75rem; color:var(--primary-blue);"></i>
                        {{ $pub->journal_or_conference_name }}
                    </div>
                @endif

                @if($pub->doi)
                    <div style="margin-top:.4rem;">
                        <a href="https://doi.org/{{ $pub->doi }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm" style="font-size:.78rem;">
                            <i class="fas fa-external-link-alt"></i>
                            <span>DOI: {{ $pub->doi }}</span>
                        </a>
                    </div>
                @endif
            </div>

            <div style="display:flex; align-items:center; gap:.5rem;">
                <a href="{{ route('faculty.publications.edit', ['locale' => app()->getLocale(), 'publication' => $pub->id]) }}" class="btn btn-outline btn-sm" title="{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('faculty.publications.destroy', ['locale' => app()->getLocale(), 'publication' => $pub->id]) }}" method="POST"
                      onsubmit="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من حذف هذا المنشور؟' : 'Delete this publication?' }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline btn-sm" style="color:#dc2626; border-color:#fecaca;" title="{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="fajr-card" style="text-align:center; padding:3.5rem 2rem;">
        <div style="font-size:3.5rem; margin-bottom:1rem; color:var(--primary-gold);"><i class="fas fa-book-open"></i></div>
        <h3 style="font-size:1.25rem; font-weight:800; color:var(--primary-navy); margin-bottom:.5rem;">{{ app()->getLocale() === 'ar' ? 'لم تُضف أي أبحاث أو منشورات بعد' : 'No publications registered yet' }}</h3>
        <p style="color:var(--text-muted); margin-bottom:1.5rem;">{{ app()->getLocale() === 'ar' ? 'ابدأ بتوثيق أبحاثك المحكّمة وأوراق المؤتمرات في بوابتك.' : 'Add your published journal articles and conference papers.' }}</p>
        <a href="{{ route('faculty.publications.create', ['locale' => app()->getLocale()]) }}" class="btn btn-navy">
            <i class="fas fa-plus"></i> {{ app()->getLocale() === 'ar' ? 'إضافة أول بحث' : 'Add First Publication' }}
        </a>
    </div>
    @endforelse

    @if($publications->hasPages())
    <div style="margin-top:2.5rem; display:flex; justify-content:center;">
        {{ $publications->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
