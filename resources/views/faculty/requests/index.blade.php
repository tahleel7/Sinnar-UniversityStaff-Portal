@extends('layouts.faculty')
@section('title', app()->getLocale() === 'ar' ? 'طلبات التحديث والاعتماد — بوابة أعضاء هيئة التدريس' : 'Update Requests — Faculty Portal')

@section('content')
<div style="max-width:1400px; margin: 0 auto;">
    <div style="margin-bottom:1.5rem;">
        <h1 style="font-size:1.6rem; font-weight:900; color:var(--primary-navy); margin-bottom:.3rem; display:flex; align-items:center; gap:.6rem;">
            <i class="fas fa-clipboard-check" style="color:var(--primary-gold);"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'طلبات التحديث والاعتماد الأكاديمي' : 'Profile Update & Verification Requests' }}</span>
        </h1>
        <p style="color:var(--text-muted); font-size:.92rem; margin:0;">
            {{ app()->getLocale() === 'ar' ? 'إرسال ومتابعة مسار مراجعة واعتماد ملفك الأكاديمي من قبل إدارة النظام.' : 'Submit and track the review workflow and administrative approvals for your academic record.' }}
        </p>
    </div>



    {{-- Submission Card --}}
    <div class="fajr-card" style="margin-bottom:1.75rem; border:2px solid var(--primary-gold);">
        <div class="fajr-card-body" style="padding:1.5rem;">
            @if($faculty->profile_status !== 'under_review')
            <h3 style="font-size:1.15rem; font-weight:800; color:var(--primary-navy); margin-bottom:.5rem; display:flex; align-items:center; gap:.5rem;">
                <i class="fas fa-paper-plane" style="color:var(--primary-gold);"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'إرسال طلب اعتماد وتحديث الملف الأكاديمي' : 'Submit Profile Update Request' }}</span>
            </h3>
            <p style="color:var(--text-muted); font-size:.88rem; margin-bottom:1rem;">
                {{ app()->getLocale() === 'ar' ? 'قم بإرسال بياناتك المحدثة إلى إدارة النظام لمراجعتها واعتماد نشرها على البوابة العامة.' : 'Submit your latest profile updates for administrative review and publication.' }}
            </p>
            <form action="{{ route('faculty.requests.store', ['locale' => app()->getLocale()]) }}" method="POST">
                @csrf
                <input type="hidden" name="request_type" value="profile_update">
                <div style="margin-bottom:1rem;">
                    <label style="display:block; font-size:.85rem; font-weight:700; color:var(--primary-navy); margin-bottom:.35rem;">
                        {{ app()->getLocale() === 'ar' ? 'ملاحظات أو توضيحات للإدارة (اختياري):' : 'Notes for Admin Reviewer (Optional):' }}
                    </label>
                    <textarea name="notes" class="form-control" rows="2" style="width:100%; padding:.75rem; border:1.5px solid var(--card-border); border-radius:10px; font-family:inherit; font-size:.9rem;" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: تم تحديث السيرة الذاتية وإضافة أحدث المؤهلات والمنشورات العلمية.' : 'e.g. Updated biography, qualifications and latest publications.' }}"></textarea>
                </div>
                <div style="display:flex; justify-content:flex-end;">
                    <button type="submit" class="btn btn-gold" style="font-weight:800; padding:.75rem 2rem; font-size:.95rem;">
                        <i class="fas fa-paper-plane"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'تأكيد وإرسال الطلب للمراجعة' : 'Confirm & Submit for Review' }}</span>
                    </button>
                </div>
            </form>
            @else
            <div style="display:flex; align-items:center; gap:1rem;">
                <div style="width:48px; height:48px; border-radius:12px; background:#fef3c7; color:#d97706; display:flex; align-items:center; justify-content:center; font-size:1.4rem; flex-shrink:0;">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div>
                    <h4 style="font-size:1.05rem; font-weight:800; color:#92400e; margin:0 0 .25rem;">{{ app()->getLocale() === 'ar' ? 'طلبك قيد المراجعة والاعتماد حالياً' : 'Your profile is currently under review' }}</h4>
                    <p style="font-size:.86rem; color:#b45309; margin:0;">{{ app()->getLocale() === 'ar' ? 'تم استلام طلب التحديث وهو الآن قيد التدقيق من قبل مدير النظام. ستصلك النتيجة فور الانتهاء.' : 'Your update request is currently being processed by the system administrator.' }}</p>
                </div>
            </div>
            @endif
        </div>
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
                        <div style="font-size:1.05rem; font-weight:800; color:var(--primary-navy); margin-bottom:.35rem;">
                            {{ $req->request_type === 'profile_update' ? (app()->getLocale() === 'ar' ? 'طلب تحديث واعتماد الملف' : 'Profile Update Request') : ucfirst(str_replace('_',' ',$req->request_type)) }}
                        </div>
                        <div style="display:flex; align-items:center; gap:.5rem; flex-wrap:wrap; font-size:.8rem;">
                            @if($req->submitted_at)
                            @php
                                $subSudan = $req->submitted_at->timezone('Africa/Khartoum');
                            @endphp
                            <span style="display:inline-flex; align-items:center; gap:.4rem; background:#f1f5f9; border:1px solid #e2e8f0; padding:.25rem .65rem; border-radius:6px; color:#475569;">
                                <i class="far fa-calendar-alt" style="color:var(--primary-blue-mid);"></i>
                                <span style="font-weight:600;">{{ app()->getLocale() === 'ar' ? 'تاريخ التقديم:' : 'Submitted:' }}</span>
                                <span style="color:var(--primary-navy); font-weight:700;">{{ $subSudan->translatedFormat('d F Y') }}</span>
                                <span style="color:#cbd5e1; margin:0 1px;">|</span>
                                <i class="far fa-clock" style="color:var(--primary-blue-mid); font-size:.75rem;"></i>
                                <span dir="ltr" style="color:var(--primary-navy); font-weight:700;">{{ $subSudan->translatedFormat('h:i A') }}</span>
                            </span>
                            @endif

                            @if($req->reviewed_at)
                            @php
                                $revSudan = $req->reviewed_at->timezone('Africa/Khartoum');
                            @endphp
                            <span style="display:inline-flex; align-items:center; gap:.4rem; background:{{ $req->status === 'approved' ? '#f0fdf4' : ($req->status === 'rejected' ? '#fef2f2' : '#f8fafc') }}; border:1px solid {{ $req->status === 'approved' ? '#bbf7d0' : ($req->status === 'rejected' ? '#fecaca' : '#e2e8f0') }}; padding:.25rem .65rem; border-radius:6px; color:{{ $req->status === 'approved' ? '#166534' : ($req->status === 'rejected' ? '#991b1b' : '#475569') }};">
                                <i class="{{ $req->status === 'approved' ? 'fas fa-check-circle' : ($req->status === 'rejected' ? 'fas fa-times-circle' : 'fas fa-calendar-check') }}"></i>
                                <span style="font-weight:600;">{{ app()->getLocale() === 'ar' ? 'تاريخ القرار:' : 'Decision:' }}</span>
                                <span style="font-weight:700;">{{ $revSudan->translatedFormat('d F Y') }}</span>
                                <span style="opacity:0.4; margin:0 1px;">|</span>
                                <i class="far fa-clock" style="font-size:.75rem;"></i>
                                <span dir="ltr" style="font-weight:700;">{{ $revSudan->translatedFormat('h:i A') }}</span>
                            </span>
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
                <span class="badge badge-{{ $req->status }}" style="font-size:.82rem; padding:.35rem .85rem; font-weight:800;">
                    @if($req->status === 'approved') 
                        <i class="fas fa-check-circle"></i> <span>{{ app()->getLocale() === 'ar' ? 'معتمد' : 'Approved' }}</span>
                    @elseif($req->status === 'rejected') 
                        <i class="fas fa-times-circle"></i> <span>{{ app()->getLocale() === 'ar' ? 'مرفوض' : 'Rejected' }}</span>
                    @elseif($req->status === 'under_review')
                        <i class="fas fa-hourglass-half"></i> <span>{{ app()->getLocale() === 'ar' ? 'قيد المراجعة' : 'Under Review' }}</span>
                    @else 
                        <i class="fas fa-clock"></i> <span>{{ app()->getLocale() === 'ar' ? 'تم الإرسال' : 'Submitted' }}</span>
                    @endif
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
