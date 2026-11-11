@extends('layouts.admin')
@section('title', app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Admin Dashboard')
@section('page-title', app()->getLocale() === 'ar' ? 'لوحة التحكم الرئيسية' : 'Admin Dashboard')

@section('content')
<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-icon stat-icon-blue"><i class="fas fa-users"></i></div>
        <div>
            <div class="stat-value">{{ $stats['total_faculty'] ?? 0 }}</div>
            <div class="stat-label">{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس' : 'Faculty Members' }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-gold"><i class="fas fa-clock"></i></div>
        <div>
            <div class="stat-value">{{ $stats['pending_reviews'] ?? 0 }}</div>
            <div class="stat-label">{{ app()->getLocale() === 'ar' ? 'طلبات بانتظار المراجعة' : 'Pending Reviews' }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-green"><i class="fas fa-check-circle"></i></div>
        <div>
            <div class="stat-value">{{ $stats['published_profiles'] ?? 0 }}</div>
            <div class="stat-label">{{ app()->getLocale() === 'ar' ? 'ملفات منشورة' : 'Published Profiles' }}</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-red"><i class="fas fa-book"></i></div>
        <div>
            <div class="stat-value">{{ $stats['total_publications'] ?? 0 }}</div>
            <div class="stat-label">{{ app()->getLocale() === 'ar' ? 'منشورات علمية' : 'Publications' }}</div>
        </div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
    {{-- Pending Reviews --}}
    <div class="card">
        <div class="card-header">
            <h2>{{ app()->getLocale() === 'ar' ? 'الطلبات الحديثة' : 'Recent Requests' }}</h2>
            <a href="{{ route('admin.reviews.index', ['locale' => app()->getLocale()]) }}" class="btn btn-outline btn-sm">
                {{ app()->getLocale() === 'ar' ? 'عرض الكل' : 'View All' }}
            </a>
        </div>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>{{ app()->getLocale() === 'ar' ? 'عضو التدريس' : 'Faculty' }}</th>
                        <th>{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Status' }}</th>
                        <th>{{ app()->getLocale() === 'ar' ? 'بتاريخ' : 'Date' }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentRequests ?? [] as $req)
                    <tr>
                        <td>
                            <div style="font-weight:600; font-size:.85rem;">{{ $req->facultyMember?->display_name }}</div>
                            <div style="font-size:.75rem; color:var(--gray-500);">{{ $req->facultyMember?->department?->name_ar }}</div>
                        </td>
                        <td><span class="badge badge-{{ $req->status }}">{{ ucfirst(str_replace('_',' ',$req->status)) }}</span></td>
                        <td style="font-size:.78rem; color:var(--gray-500);">{{ $req->submitted_at?->diffForHumans() }}</td>
                        <td>
                            <a href="{{ route('admin.reviews.show', ['locale' => app()->getLocale(), 'request' => $req->id]) }}" class="btn btn-navy btn-sm">{{ app()->getLocale() === 'ar' ? 'مراجعة' : 'Review' }}</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center; color:var(--gray-500); padding:2rem;">
                        {{ app()->getLocale() === 'ar' ? 'لا توجد طلبات معلقة' : 'No pending requests' }}
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Department Summary --}}
    <div class="card">
        <div class="card-header">
            <h2>{{ app()->getLocale() === 'ar' ? 'الأقسام الأكاديمية' : 'Academic Departments' }}</h2>
        </div>
        <div class="card-body">
            @forelse($departmentStats ?? [] as $dept)
            <div style="display:flex; align-items:center; justify-content:space-between; padding:.6rem 0; border-bottom:1px solid var(--gray-100);">
                <div>
                    <div style="font-weight:600; font-size:.88rem;">{{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }}</div>
                </div>
                <div style="display:flex; align-items:center; gap:.5rem;">
                    <span class="badge badge-submitted">{{ $dept->faculty_members_count }} {{ app()->getLocale() === 'ar' ? 'عضو' : 'members' }}</span>
                </div>
            </div>
            @empty
            <div style="color:var(--gray-500); text-align:center; padding:2rem; font-size:.88rem;">
                {{ app()->getLocale() === 'ar' ? 'لم تُضف أقسام بعد' : 'No departments added yet' }}
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
