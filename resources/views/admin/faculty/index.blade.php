@extends('layouts.admin')
@section('title', app()->getLocale() === 'ar' ? 'إدارة أعضاء هيئة التدريس' : 'Manage Faculty')
@section('page-title', app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس' : 'Faculty Members')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>{{ app()->getLocale() === 'ar' ? 'جميع أعضاء هيئة التدريس' : 'All Faculty Members' }}
            <span style="font-weight:400; color:var(--gray-500);">({{ $members->total() }})</span>
        </h2>
        <form method="GET" style="display:flex; gap:.5rem;">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" style="max-width:220px;" placeholder="{{ app()->getLocale() === 'ar' ? 'بحث...' : 'Search...' }}">
            <select name="department" class="form-control" style="max-width:160px;" onchange="this.form.submit()">
                <option value="">{{ app()->getLocale() === 'ar' ? 'كل الأقسام' : 'All Departments' }}</option>
                @foreach($departments ?? [] as $dept)
                <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-navy btn-sm"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>{{ app()->getLocale() === 'ar' ? 'الاسم' : 'Name' }}</th>
                    <th>{{ app()->getLocale() === 'ar' ? 'القسم' : 'Department' }}</th>
                    <th>{{ app()->getLocale() === 'ar' ? 'الرتبة' : 'Rank' }}</th>
                    <th>{{ app()->getLocale() === 'ar' ? 'حالة الملف' : 'Profile' }}</th>
                    <th>{{ app()->getLocale() === 'ar' ? 'الاكتمال' : 'Completion' }}</th>
                    <th>{{ app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr>
                    <td>
                        <div style="font-weight:600;">{{ $member->display_name }}</div>
                        <div style="font-size:.75rem; color:var(--gray-500);">{{ $member->institutional_email }}</div>
                    </td>
                    <td style="font-size:.84rem;">{{ app()->getLocale() === 'ar' ? $member->department?->name_ar : $member->department?->name_en }}</td>
                    <td style="font-size:.82rem;">{{ app()->getLocale() === 'ar' ? $member->academicRank?->name_ar : $member->academicRank?->name_en }}</td>
                    <td>
                        <span class="badge badge-{{ $member->profile_status }}">
                            {{ ucfirst(str_replace('_',' ',$member->profile_status)) }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex; align-items:center; gap:.5rem;">
                            <div style="flex:1; height:6px; background:var(--gray-200); border-radius:3px; overflow:hidden; min-width:60px;">
                                <div style="height:100%; width:{{ $member->completion_percentage ?? 0 }}%; background:{{ ($member->completion_percentage ?? 0) >= 80 ? 'var(--success)' : (($member->completion_percentage ?? 0) >= 50 ? 'var(--gold)' : 'var(--danger)') }}; border-radius:3px;"></div>
                            </div>
                            <span style="font-size:.75rem; color:var(--gray-500);">{{ $member->completion_percentage ?? 0 }}%</span>
                        </div>
                    </td>
                    <td>
                        <a href="{{ route('admin.faculty.show', ['locale' => app()->getLocale(), 'member' => $member->id]) }}" class="btn btn-outline btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center; padding:3rem; color:var(--gray-400);">
                    {{ app()->getLocale() === 'ar' ? 'لا يوجد أعضاء هيئة تدريس' : 'No faculty members found' }}
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($members->hasPages())
    <div style="padding:1rem 1.5rem; border-top:1px solid var(--gray-100);">
        {{ $members->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
