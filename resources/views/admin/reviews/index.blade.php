@extends('layouts.admin')
@section('title', app()->getLocale() === 'ar' ? 'مراجعة الطلبات' : 'Review Requests')
@section('page-title', app()->getLocale() === 'ar' ? 'مراجعة طلبات تحديث الملفات' : 'Profile Update Review Queue')

@section('content')
{{-- Tabs --}}
<div style="display:flex; gap:.5rem; margin-bottom:1.5rem; flex-wrap:wrap;">
    @php $statuses = [''=>app()->getLocale()==='ar'?'الكل':'All','submitted'=>app()->getLocale()==='ar'?'مُقدَّمة':'Submitted','under_review'=>app()->getLocale()==='ar'?'قيد المراجعة':'Under Review','approved'=>app()->getLocale()==='ar'?'موافق عليها':'Approved','rejected'=>app()->getLocale()==='ar'?'مرفوضة':'Rejected']; @endphp
    @foreach($statuses as $key => $label)
    <a href="{{ route('admin.reviews.index', ['locale' => app()->getLocale(), 'status' => $key]) }}"
       class="btn {{ request('status', '') === $key ? 'btn-navy' : 'btn-outline' }} btn-sm">
        {{ $label }}
    </a>
    @endforeach
</div>

<div class="card">
    <div class="card-header">
        <h2>
            {{ app()->getLocale() === 'ar' ? 'الطلبات' : 'Requests' }}
            <span style="font-weight:400; color:var(--gray-500); font-size:.85rem;">({{ $requests->total() }})</span>
        </h2>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ app()->getLocale() === 'ar' ? 'عضو التدريس' : 'Faculty Member' }}</th>
                    <th>{{ app()->getLocale() === 'ar' ? 'القسم' : 'Department' }}</th>
                    <th>{{ app()->getLocale() === 'ar' ? 'النوع' : 'Type' }}</th>
                    <th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                    <th>{{ app()->getLocale() === 'ar' ? 'تاريخ الإرسال' : 'Submitted' }}</th>
                    <th>{{ app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                <tr>
                    <td style="color:var(--gray-400); font-size:.78rem;">{{ $req->id }}</td>
                    <td>
                        <div style="font-weight:600;">{{ $req->facultyMember?->display_name }}</div>
                        <div style="font-size:.75rem; color:var(--gray-500);">{{ $req->submittedBy?->name }}</div>
                    </td>
                    <td style="font-size:.84rem;">{{ app()->getLocale() === 'ar' ? $req->facultyMember?->department?->name_ar : $req->facultyMember?->department?->name_en }}</td>
                    <td style="font-size:.82rem;">{{ $req->request_type_label ?? ucfirst(str_replace('_',' ',$req->request_type)) }}</td>
                    <td><span class="badge badge-{{ $req->status }}">{{ ucfirst(str_replace('_',' ',$req->status)) }}</span></td>
                    <td style="font-size:.8rem; color:var(--gray-500);">
                        {{ $req->submitted_at?->format('d M Y') }}<br>
                        <span style="font-size:.72rem;">{{ $req->submitted_at?->diffForHumans() }}</span>
                    </td>
                    <td>
                        <div style="display:flex; gap:.4rem;">
                            <a href="{{ route('admin.reviews.show', ['locale' => app()->getLocale(), 'request' => $req->id]) }}"
                               class="btn btn-navy btn-sm">
                                <i class="fas fa-eye"></i>
                                {{ app()->getLocale() === 'ar' ? 'مراجعة' : 'Review' }}
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:3rem; color:var(--gray-400);">
                        <div style="font-size:2.5rem; margin-bottom:.75rem;">📋</div>
                        {{ app()->getLocale() === 'ar' ? 'لا توجد طلبات بهذه الحالة' : 'No requests with this status' }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($requests->hasPages())
    <div style="padding:1rem 1.5rem; border-top:1px solid var(--gray-100);">
        {{ $requests->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
