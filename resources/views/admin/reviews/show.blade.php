@extends('layouts.admin')
@section('title', app()->getLocale() === 'ar' ? 'مراجعة الطلب' : 'Review Request')
@section('page-title', app()->getLocale() === 'ar' ? 'مراجعة طلب التحديث' : 'Review Update Request')

@section('content')
<div style="display:flex; gap:.75rem; margin-bottom:1.5rem;">
    <a href="{{ route('admin.reviews.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm">
        <i class="fas fa-arrow-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}"></i>
        {{ app()->getLocale() === 'ar' ? 'العودة للقائمة' : 'Back to Queue' }}
    </a>
    <span class="badge badge-{{ $request->status }}" style="font-size:.82rem; padding:.35rem .75rem;">
        {{ ucfirst(str_replace('_',' ',$request->status)) }}
    </span>
</div>

<div style="display:grid; grid-template-columns:2fr 1fr; gap:1.5rem; align-items:start;">
    {{-- Left: Proposed Changes --}}
    <div>
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <h2>{{ app()->getLocale() === 'ar' ? 'بيانات التحديث المقترحة' : 'Proposed Changes' }}</h2>
            </div>
            <div class="card-body">
                @foreach($request->revisions as $revision)
                <div style="margin-bottom:1.5rem;">
                    <h3 style="font-size:.85rem; font-weight:700; color:var(--navy); margin-bottom:.75rem; text-transform:uppercase; letter-spacing:.04em;">
                        {{ ucfirst(str_replace('_',' ',$revision->section)) }}
                    </h3>
                    @if(is_array($revision->proposed_data))
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:.75rem;">
                        @foreach($revision->proposed_data as $field => $newVal)
                        @php $oldVal = $revision->original_data[$field] ?? null; $changed = $oldVal !== $newVal; @endphp
                        <div style="border-radius:8px; border:1px solid {{ $changed ? '#fde68a' : 'var(--gray-200)' }}; background:{{ $changed ? '#fffbeb' : 'var(--gray-50)' }}; padding:.75rem;">
                            <div style="font-size:.7rem; font-weight:600; color:var(--gray-500); text-transform:uppercase; margin-bottom:.35rem;">{{ str_replace('_',' ',$field) }}</div>
                            @if($changed)
                            <div style="font-size:.78rem; color:var(--danger); text-decoration:line-through; margin-bottom:.2rem;">{{ $oldVal ?: '—' }}</div>
                            <div style="font-size:.88rem; color:var(--success); font-weight:600;">{{ $newVal ?: '—' }}</div>
                            @else
                            <div style="font-size:.88rem; color:var(--gray-700);">{{ $newVal ?: '—' }}</div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        {{-- Comments Thread --}}
        <div class="card">
            <div class="card-header"><h2>{{ app()->getLocale() === 'ar' ? 'سجل التعليقات' : 'Comments' }}</h2></div>
            <div class="card-body">
                @forelse($request->comments as $comment)
                <div style="display:flex; gap:.75rem; margin-bottom:1rem; padding-bottom:1rem; border-bottom:1px solid var(--gray-100);">
                    <div style="width:36px; height:36px; border-radius:50%; background:var(--navy); color:var(--gold); display:flex; align-items:center; justify-content:center; font-weight:700; flex-shrink:0;">
                        {{ Str::upper(Str::substr($comment->commenter?->name ?? '?', 0, 1)) }}
                    </div>
                    <div style="flex:1;">
                        <div style="display:flex; align-items:center; gap:.5rem; margin-bottom:.3rem;">
                            <span style="font-weight:600; font-size:.85rem;">{{ $comment->commenter?->name }}</span>
                            <span style="font-size:.74rem; color:var(--gray-400);">{{ $comment->created_at?->diffForHumans() }}</span>
                        </div>
                        <p style="font-size:.86rem; color:var(--gray-700); max-width:none;">{{ $comment->comment_text }}</p>
                    </div>
                </div>
                @empty
                <p style="color:var(--gray-400); font-size:.86rem; text-align:center; padding:1rem 0;">{{ app()->getLocale() === 'ar' ? 'لا توجد تعليقات بعد' : 'No comments yet' }}</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Right: Faculty Info + Action Panel --}}
    <div>
        {{-- Faculty Card --}}
        <div class="card" style="margin-bottom:1rem;">
            <div class="card-body" style="text-align:center;">
                <div style="width:70px; height:70px; border-radius:50%; background:var(--navy); color:var(--gold); font-size:1.5rem; font-weight:700; display:flex; align-items:center; justify-content:center; margin:0 auto .75rem;">
                    {{ Str::upper(Str::substr($request->facultyMember?->display_name ?? '?', 0, 1)) }}
                </div>
                <div style="font-weight:700; color:var(--navy);">{{ $request->facultyMember?->display_name }}</div>
                <div style="font-size:.8rem; color:var(--gray-500); margin-top:.2rem;">{{ $request->facultyMember?->academicRank?->name_ar }}</div>
                <div style="font-size:.8rem; color:var(--gray-500);">{{ $request->facultyMember?->department?->name_ar }}</div>
                <div style="margin-top:.75rem; font-size:.78rem; color:var(--gray-500);">
                    {{ app()->getLocale() === 'ar' ? 'أُرسل بواسطة:' : 'Submitted by:' }} {{ $request->submittedBy?->name }}<br>
                    {{ $request->submitted_at?->format('d M Y H:i') }}
                </div>
            </div>
        </div>

        {{-- Submission Notes --}}
        @if($request->submission_notes)
        <div class="card" style="margin-bottom:1rem;">
            <div class="card-header"><h2 style="font-size:.88rem;">{{ app()->getLocale() === 'ar' ? 'ملاحظات مقدِّم الطلب' : 'Submission Notes' }}</h2></div>
            <div class="card-body">
                <p style="font-size:.86rem; color:var(--gray-700); max-width:none;">{{ $request->submission_notes }}</p>
            </div>
        </div>
        @endif

        {{-- Action Panel --}}
        @if(in_array($request->status, ['submitted','under_review']))
        <div class="card">
            <div class="card-header"><h2>{{ app()->getLocale() === 'ar' ? 'القرار' : 'Decision' }}</h2></div>
            <div class="card-body">
                {{-- Approve --}}
                <form action="{{ route('admin.reviews.approve', ['locale' => app()->getLocale(), 'request' => $request->id]) }}" method="POST" style="margin-bottom:1rem;">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">{{ app()->getLocale() === 'ar' ? 'ملاحظات الموافقة (اختياري)' : 'Approval notes (optional)' }}</label>
                        <textarea name="notes" rows="2" class="form-control" placeholder="{{ app()->getLocale() === 'ar' ? 'أضف تعليقاً...' : 'Add a note...' }}"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success" style="width:100%;" onclick="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من الموافقة؟' : 'Confirm approval?' }}')">
                        <i class="fas fa-check"></i> {{ app()->getLocale() === 'ar' ? 'موافقة ونشر الملف' : 'Approve & Publish Profile' }}
                    </button>
                </form>

                <hr style="margin:1rem 0; border-color:var(--gray-200);">

                {{-- Reject --}}
                <form action="{{ route('admin.reviews.reject', ['locale' => app()->getLocale(), 'request' => $request->id]) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" style="color:var(--danger);">{{ app()->getLocale() === 'ar' ? 'سبب الرفض (مطلوب)' : 'Rejection reason (required)' }}</label>
                        <textarea name="notes" rows="3" class="form-control" required minlength="10"
                            placeholder="{{ app()->getLocale() === 'ar' ? 'اشرح سبب الرفض للعضو...' : 'Explain the reason to the faculty member...' }}"></textarea>
                        @error('notes')<div style="color:var(--danger); font-size:.78rem; margin-top:.3rem;">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-danger" style="width:100%;" onclick="return confirm('{{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من الرفض؟' : 'Confirm rejection?' }}')">
                        <i class="fas fa-times"></i> {{ app()->getLocale() === 'ar' ? 'رفض الطلب' : 'Reject Request' }}
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-body">
                <div style="text-align:center; padding:1rem 0;">
                    <span class="badge badge-{{ $request->status }}" style="font-size:.9rem; padding:.5rem 1rem;">
                        {{ ucfirst(str_replace('_',' ',$request->status)) }}
                    </span>
                    @if($request->review_decision_notes)
                    <p style="margin-top:.75rem; font-size:.85rem; color:var(--gray-600); max-width:none;">{{ $request->review_decision_notes }}</p>
                    @endif
                    <p style="font-size:.78rem; color:var(--gray-400); margin-top:.5rem;">
                        {{ app()->getLocale() === 'ar' ? 'بواسطة' : 'by' }} {{ $request->reviewedBy?->name }} · {{ $request->reviewed_at?->format('d M Y') }}
                    </p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
