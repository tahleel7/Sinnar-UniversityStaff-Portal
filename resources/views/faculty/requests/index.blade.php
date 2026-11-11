@extends('layouts.faculty')
@section('title', app()->getLocale() === 'ar' ? 'طلبات التحديث والاعتماد — بوابة أعضاء هيئة التدريس' : 'Update Requests — Faculty Portal')

@section('content')
<div style="max-width:960px; margin: 0 auto;">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.75rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-clipboard-check" style="color:var(--primary-gold);"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'طلبات التحديث والاعتماد الأكاديمي' : 'Profile Update & Verification Requests' }}</span>
            </h1>
            <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
                {{ app()->getLocale() === 'ar' ? 'متابعة مسار مراجعة واعتماد ملفك الأكاديمي من قبل شؤون الأساتذة ورؤساء الأقسام.' : 'Track the review workflow and administrative approvals for your academic record.' }}
            </p>
        </div>

        @if($faculty->profile_status !== 'under_review')
        <form action="{{ route('faculty.requests.store', ['locale' => app()->getLocale()]) }}" method="POST">
            @csrf
            <input type="hidden" name="request_type" value="profile_update">
            <button type="submit" class="btn btn-gold" style="font-weight:800; padding:.75rem 1.75rem;"
                onclick="return confirm('{{ app()->getLocale() === 'ar' ? 'هل تود إرسال ملفك الأكاديمي المحدث للمراجعة والاعتماد؟' : 'Submit your profile for administrative review and publication?' }}')">
                <i class="fas fa-paper-plane"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'إرسال الملف للمراجعة والنشر' : 'Submit for Review' }}</span>
            </button>
        </form>
        @else
        <div style="background:#fef3c7; border:1px solid #fde68a; color:#92400e; padding:.65rem 1.25rem; border-radius:12px; font-size:.88rem; font-weight:700; display:flex; align-items:center; gap:.5rem;">
            <i class="fas fa-hourglass-half"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'ملفك قيد المراجعة حالياً من قبل الإدارة.' : 'Your profile is currently under review.' }}</span>
        </div>
        @endif
    </div>

    @forelse($requests as $req)
    <div class="fajr-card" style="margin-bottom:1.25rem;">
        <div class="fajr-card-body" style="display:flex; align-items:center; justify-content:space-between; gap:1.25rem; flex-wrap:wrap;">
            <div style="flex:1; min-width:260px;">
                <div style="display:flex; align-items:center; gap:.65rem; margin-bottom:.4rem;">
                    <div style="width:40px; height:40px; border-radius:10px; background:#eff6ff; color:var(--primary-blue-mid); display:flex; align-items:center; justify-content:center; font-size:1.1rem;">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <div>
                        <div style="font-size:1.05rem; font-weight:800; color:var(--primary-navy);">
                            {{ ucfirst(str_replace('_',' ',$req->request_type)) }}
                        </div>
                        <div style="font-size:.82rem; color:var(--text-muted); display:flex; align-items:center; gap:.5rem;">
                            <span>{{ app()->getLocale() === 'ar' ? 'تاريخ التقديم:' : 'Submitted:' }} {{ $req->submitted_at?->format('d M Y - H:i') }}</span>
                            @if($req->reviewed_at)
                                <span>·</span>
                                <span>{{ app()->getLocale() === 'ar' ? 'تاريخ القرار:' : 'Reviewed:' }} {{ $req->reviewed_at?->format('d M Y') }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($req->review_decision_notes)
                <div style="margin-top:.75rem; padding:.75rem 1rem; background:#f8fafc; border-radius:10px; border:1px solid var(--card-border); font-size:.85rem; color:var(--text-dark);">
                    <strong style="color:var(--primary-navy);"><i class="fas fa-comment-dots" style="color:var(--primary-gold);"></i> {{ app()->getLocale() === 'ar' ? 'ملاحظات اللجنة والمراجع:' : 'Reviewer notes:' }}</strong> {{ $req->review_decision_notes }}
                </div>
                @endif
            </div>

            <div style="display:flex; align-items:center; gap:.75rem;">
                <span class="badge badge-{{ $req->status }}" style="font-size:.82rem; padding:.35rem .85rem;">
                    @if($req->status === 'approved') <i class="fas fa-check-circle"></i>
                    @elseif($req->status === 'rejected') <i class="fas fa-times-circle"></i>
                    @else <i class="fas fa-clock"></i> @endif
                    {{ ucfirst(str_replace('_',' ',$req->status)) }}
                </span>
                <a href="{{ route('faculty.requests.show', ['locale' => app()->getLocale(), 'request' => $req->id]) }}" class="btn btn-outline btn-sm">
                    <i class="fas fa-eye"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'تفاصيل الطلب' : 'Details' }}</span>
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="fajr-card" style="text-align:center; padding:3.5rem 2rem;">
        <div style="font-size:3.5rem; margin-bottom:1rem; color:var(--primary-gold);"><i class="fas fa-clipboard-list"></i></div>
        <h3 style="font-size:1.25rem; font-weight:800; color:var(--primary-navy); margin-bottom:.5rem;">{{ app()->getLocale() === 'ar' ? 'لا توجد طلبات تحديث سابقة' : 'No update requests submitted yet' }}</h3>
        <p style="color:var(--text-muted); margin-bottom:1.5rem;">{{ app()->getLocale() === 'ar' ? 'عند الانتهاء من إدخال بياناتك الأكاديمية ومؤهلاتك، اضغط على زر إرسال الملف للمراجعة.' : 'Once you complete entering your profile data, submit it for institutional review.' }}</p>
    </div>
    @endforelse

    @if($requests->hasPages())
    <div style="margin-top:2.5rem; display:flex; justify-content:center;">
        {{ $requests->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
