@extends('layouts.admin')
@section('title', app()->getLocale() === 'ar' ? 'إدارة منسقي البرامج الأكاديمية' : 'Program Coordinators')
@section('page-title', app()->getLocale() === 'ar' ? 'منسقو البرامج الأكاديمية' : 'Program Coordinators')

@push('styles')
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        corePlugins: {
            preflight: false,
        }
    }
</script>
<link rel="stylesheet" href="{{ asset('css/admin-coordinators.css') }}">
@endpush

@section('content')
<div style="width:100%; max-width:1600px; margin:0 auto; padding:0.25rem 0.25rem;">

    {{-- Flash Credentials Alert --}}
    @if(session('new_coordinator_credentials'))
    @php $cred = session('new_coordinator_credentials'); @endphp
    <div style="background:linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border:2px solid #10b981; border-radius:18px; padding:1.5rem 1.75rem; margin-bottom:2rem; box-shadow:0 10px 30px rgba(16,185,129,0.15); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1.25rem;">
        <div style="display:flex; align-items:center; gap:1rem;">
            <div style="width:52px; height:52px; border-radius:14px; background:#10b981; color:#fff; display:flex; align-items:center; justify-content:center; font-size:1.5rem; flex-shrink:0;">
                <i class="fas fa-key"></i>
            </div>
            <div>
                <h3 style="margin:0 0 .3rem 0; font-size:1.15rem; font-weight:900; color:#065f46;">
                    {{ app()->getLocale() === 'ar' ? 'تم إنشاء وتعيين منسق البرنامج بنجاح!' : 'Coordinator Account Created Successfully!' }}
                </h3>
                <p style="margin:0; font-size:.9rem; color:#047857; font-weight:700;">
                    {{ app()->getLocale() === 'ar' ? 'يمكن للمنسق الدخول مباشرة إلى بوابته وإضافة أعضاء هيئة التدريس لبرنامجه عبر البيانات التالية:' : 'The coordinator can now log in and manage program faculty using these credentials:' }}
                </p>
                <div style="display:flex; align-items:center; gap:1.5rem; margin-top:.75rem; flex-wrap:wrap; font-size:.92rem;">
                    <div style="background:#fff; padding:.35rem .85rem; border-radius:8px; border:1px solid #a7f3d0; color:#065f46;">
                        <strong>{{ app()->getLocale() === 'ar' ? 'الاسم:' : 'Name:' }}</strong> {{ $cred['name'] }} ({{ $cred['program'] }})
                    </div>
                    <div style="background:#fff; padding:.35rem .85rem; border-radius:8px; border:1px solid #a7f3d0; color:#065f46;">
                        <strong>{{ app()->getLocale() === 'ar' ? 'البريد:' : 'Email:' }}</strong> <span dir="ltr">{{ $cred['email'] }}</span>
                    </div>
                    <div style="background:#fff; padding:.35rem .85rem; border-radius:8px; border:1px solid #a7f3d0; color:#065f46;">
                        <strong>{{ app()->getLocale() === 'ar' ? 'كلمة المرور:' : 'Password:' }}</strong> <code style="font-weight:900; color:#b91c1c; font-size:1rem;">{{ $cred['password'] }}</code>
                    </div>
                </div>
            </div>
        </div>
        <button type="button" onclick="navigator.clipboard.writeText('البريد: {{ $cred['email'] }}\nكلمة المرور: {{ $cred['password'] }}'); alert('{{ app()->getLocale() === 'ar' ? 'تم نسخ بيانات الدخول!' : 'Credentials copied!' }}');" class="btn" style="background:#059669; color:#fff; font-weight:800; padding:.65rem 1.25rem; border-radius:10px; border:none; cursor:pointer;">
            <i class="fas fa-copy"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'نسخ بيانات الدخول' : 'Copy Credentials' }}</span>
        </button>
    </div>
    @endif

    {{-- Page Header --}}
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:2rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="font-size:1.75rem; font-weight:900; color:#0f172a; margin:0 0 .35rem 0; display:flex; align-items:center; gap:.65rem;">
                <i class="fas fa-user-tie" style="color:#0284c7;"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'منسقو البرامج الأكاديمية' : 'Academic Program Coordinators' }}</span>
            </h1>
            <p style="color:#64748b; font-size:.95rem; margin:0;">
                {{ app()->getLocale() === 'ar' ? 'تعيين منسقي البرامج الأكاديمية ومنحهم صلاحية إدارة وإضافة أساتذة البرنامج ليدخلوا إلى بروفايلاتهم.' : 'Assign program coordinators with permissions to add faculty members and manage their programs.' }}
            </p>
        </div>

        <button type="button" onclick="openCoordinatorModal()" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; font-weight:800; font-size:.95rem; padding:.8rem 1.8rem; border-radius:14px; border:none; box-shadow:0 6px 20px rgba(2,132,199,0.35); cursor:pointer; display:inline-flex; align-items:center; gap:.6rem; transition:all .2s;">
            <i class="fas fa-plus-circle"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'إضافة / تعيين منسق برنامج' : 'Assign Program Coordinator' }}</span>
        </button>
    </div>

    {{-- Stats Row --}}
    @php
        $totalPrograms = $departments->count();
        $assignedCount = $departments->whereNotNull('manager_user_id')->count();
        $unassignedCount = $totalPrograms - $assignedCount;
    @endphp
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:1.25rem; margin-bottom:2rem;">
        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:18px; padding:1.35rem 1.5rem; display:flex; align-items:center; gap:1.25rem; box-shadow:0 4px 12px rgba(0,0,0,0.03);">
            <div style="width:52px; height:52px; border-radius:14px; background:#f0f9ff; color:#0284c7; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div>
                <div style="font-size:1.85rem; font-weight:900; color:#0f172a; line-height:1;">{{ $totalPrograms }}</div>
                <div style="color:#64748b; font-size:.85rem; font-weight:700; margin-top:.3rem;">{{ app()->getLocale() === 'ar' ? 'إجمالي البرامج الأكاديمية' : 'Total Programs' }}</div>
            </div>
        </div>

        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:18px; padding:1.35rem 1.5rem; display:flex; align-items:center; gap:1.25rem; box-shadow:0 4px 12px rgba(0,0,0,0.03);">
            <div style="width:52px; height:52px; border-radius:14px; background:#ecfdf5; color:#059669; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">
                <i class="fas fa-user-check"></i>
            </div>
            <div>
                <div style="font-size:1.85rem; font-weight:900; color:#059669; line-height:1;">{{ $assignedCount }}</div>
                <div style="color:#64748b; font-size:.85rem; font-weight:700; margin-top:.3rem;">{{ app()->getLocale() === 'ar' ? 'برامج بمنسقين معتمدين' : 'Assigned Coordinators' }}</div>
            </div>
        </div>

        <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:18px; padding:1.35rem 1.5rem; display:flex; align-items:center; gap:1.25rem; box-shadow:0 4px 12px rgba(0,0,0,0.03);">
            <div style="width:52px; height:52px; border-radius:14px; background:{{ $unassignedCount > 0 ? '#fff1f2' : '#f8fafc' }}; color:{{ $unassignedCount > 0 ? '#e11d48' : '#94a3b8' }}; display:flex; align-items:center; justify-content:center; font-size:1.5rem;">
                <i class="fas fa-triangle-exclamation"></i>
            </div>
            <div>
                <div style="font-size:1.85rem; font-weight:900; color:{{ $unassignedCount > 0 ? '#e11d48' : '#0f172a' }}; line-height:1;">{{ $unassignedCount }}</div>
                <div style="color:#64748b; font-size:.85rem; font-weight:700; margin-top:.3rem;">{{ app()->getLocale() === 'ar' ? 'برامج بحاجة لتعيين منسق' : 'Unassigned Programs' }}</div>
            </div>
        </div>
    </div>

    {{-- Programs & Coordinators Table --}}
    <div style="background:#ffffff; border-radius:20px; border:1px solid #e2e8f0; box-shadow:0 6px 24px rgba(0,0,0,0.04); overflow:hidden;">
        <div style="padding:1.25rem 1.75rem; border-bottom:1px solid #f1f5f9; background:#fafbfc; display:flex; align-items:center; justify-content:space-between;">
            <h2 style="margin:0; font-size:1.1rem; font-weight:900; color:#0f172a; display:flex; align-items:center; gap:.5rem;">
                <i class="fas fa-list-check" style="color:#0284c7;"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'قائمة البرامج الأكاديمية والمنسقين المسؤولين' : 'Programs & Assigned Coordinators' }}</span>
            </h2>
        </div>

        <div class="desktop-table-wrap" style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:{{ app()->getLocale() === 'ar' ? 'right' : 'left' }};">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:1.5px solid #e2e8f0; color:#475569; font-size:.84rem; font-weight:800; text-transform:uppercase;">
                        <th style="padding:1rem 1.5rem;">{{ app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي' : 'Academic Program' }}</th>
                        <th style="padding:1rem 1.5rem;">{{ app()->getLocale() === 'ar' ? 'الكلية' : 'College' }}</th>
                        <th style="padding:1rem 1.5rem;">{{ app()->getLocale() === 'ar' ? 'المنسق المسؤول' : 'Coordinator' }}</th>
                        <th style="padding:1rem 1.5rem;">{{ app()->getLocale() === 'ar' ? 'بيانات التواصل' : 'Contact' }}</th>
                        <th style="padding:1rem 1.25rem; text-align:center; white-space:nowrap;">{{ app()->getLocale() === 'ar' ? 'أساتذة البرنامج' : 'Faculty Count' }}</th>
                        <th style="padding:1rem 1.5rem; text-align:center;">{{ app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                    </tr>
                </thead>
                <tbody style="divide-y:1px solid #f1f5f9; font-size:.92rem;">
                    @forelse($departments as $dept)
                    @php $mgr = $dept->manager; @endphp
                    <tr style="border-bottom:1px solid #f1f5f9; transition:background .15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#ffffff'">
                        <td style="padding:1.25rem 1.5rem;">
                            <div style="font-weight:900; color:#0f172a; font-size:.98rem;">{{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }}</div>
                            <div style="color:#64748b; font-size:.82rem;" dir="ltr">{{ $dept->name_en }}</div>
                        </td>

                        <td style="padding:1.25rem 1.5rem;">
                            <span style="font-weight:700; color:#334155;">{{ app()->getLocale() === 'ar' ? $dept->college?->name_ar : $dept->college?->name_en }}</span>
                        </td>

                        <td style="padding:1.25rem 1.5rem;">
                            @if($mgr)
                            @php
                                $mgrFac = $mgr->facultyMember;
                                $parts = preg_split('/\s+/', trim($mgr->name));
                                $fnameAr = $mgrFac?->first_name_ar ?? ($parts[0] ?? '');
                                $lnameAr = $mgrFac?->last_name_ar ?? (isset($parts[1]) ? implode(' ', array_slice($parts, 1)) : '');
                                $fnameEn = $mgrFac?->first_name_en ?? '';
                                $lnameEn = $mgrFac?->last_name_en ?? '';
                                $rankId = $mgrFac?->academic_rank_id ?? '';
                                $gender = $mgrFac?->gender ?? 'male';
                                $titleAr = $mgrFac?->title_ar ?? 'د.';
                                $phone = $mgr->phone ?? ($mgrFac?->phone ?? '');
                            @endphp
                            <div style="display:flex; align-items:center; gap:.75rem;">
                                <div style="width:40px; height:40px; border-radius:50%; background:#0284c7; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:.95rem;">
                                    {{ Str::upper(Str::substr($mgr->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:800; color:#0f172a;">{{ $mgr->name }}</div>
                                    @if($mgrFac)
                                    <span style="display:inline-flex; align-items:center; gap:.25rem; font-size:.72rem; font-weight:800; background:#ecfdf5; color:#059669; padding:.15rem .55rem; border-radius:6px; border:1px solid #a7f3d0;">
                                        <i class="fas fa-graduation-cap"></i>
                                        <span>{{ (app()->getLocale() === 'ar' ? $mgrFac->academicRank?->name_ar : $mgrFac->academicRank?->name_en) ?? (app()->getLocale() === 'ar' ? 'عضو تدريس' : 'Faculty') }}</span>
                                    </span>
                                    @else
                                    <span style="display:inline-flex; align-items:center; gap:.25rem; font-size:.72rem; font-weight:800; background:#f1f5f9; color:#475569; padding:.15rem .55rem; border-radius:6px; border:1px solid #cbd5e1;">
                                        <i class="fas fa-user-gear"></i>
                                        <span>{{ app()->getLocale() === 'ar' ? 'منسق إداري' : 'Admin Coordinator' }}</span>
                                    </span>
                                    @endif
                                </div>
                            </div>
                            @else
                            <span style="display:inline-flex; align-items:center; gap:.4rem; color:#dc2626; font-size:.82rem; font-weight:700; background:#fee2e2; padding:.3rem .75rem; border-radius:8px;">
                                <i class="fas fa-circle-exclamation"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'غير معين' : 'Unassigned' }}</span>
                            </span>
                            @endif
                        </td>

                        <td style="padding:1.25rem 1.5rem;">
                            @if($mgr)
                            <div style="font-size:.85rem; color:#475569;" dir="ltr"><i class="fas fa-envelope" style="color:#0284c7; margin-right:4px;"></i> {{ $mgr->email }}</div>
                            @if($mgr->phone)
                            <div style="font-size:.82rem; color:#64748b; margin-top:2px;" dir="ltr"><i class="fas fa-phone" style="color:#059669; margin-right:4px;"></i> {{ $mgr->phone }}</div>
                            @endif
                            @else
                            <span style="color:#94a3b8;">—</span>
                            @endif
                        </td>

                        <td style="padding:1.25rem 1.25rem; text-align:center; white-space:nowrap;">
                            <span style="display:inline-flex; align-items:center; justify-content:center; gap:.35rem; background:#f1f5f9; color:#0f172a; font-weight:800; font-size:.85rem; padding:.38rem .85rem; border-radius:999px; border:1px solid #e2e8f0; white-space:nowrap;">
                                <i class="fas fa-users" style="color:#0284c7; font-size:.78rem;"></i>
                                <span>{{ $dept->facultyMembers->count() }}</span>
                                <span>{{ app()->getLocale() === 'ar' ? 'أعضاء' : 'Members' }}</span>
                            </span>
                        </td>

                        <td style="padding:1.25rem 1.5rem; text-align:center;">
                            <div style="display:inline-flex; align-items:center; gap:.5rem;">
                                @if($mgr)
                                <button type="button" onclick='openEditCoordinatorModal({
                                    deptId: {{ $dept->id }},
                                    deptName: @json($dept->name_ar),
                                    mgrName: @json($mgr->name),
                                    email: @json($mgr->email),
                                    phone: @json($phone),
                                    fnameAr: @json($fnameAr),
                                    lnameAr: @json($lnameAr),
                                    fnameEn: @json($fnameEn),
                                    lnameEn: @json($lnameEn),
                                    rankId: @json($rankId),
                                    gender: @json($gender),
                                    titleAr: @json($titleAr),
                                    hasFaculty: {{ $mgrFac ? 'true' : 'false' }}
                                })' class="btn btn-sm" style="background:#0284c7; color:#fff; border-radius:10px; padding:.45rem .95rem; font-size:.84rem; font-weight:800; border:none; cursor:pointer; display:inline-flex; align-items:center; gap:.4rem; box-shadow:0 2px 8px rgba(2,132,199,0.25);" title="{{ app()->getLocale() === 'ar' ? 'تعديل / تغيير المنسق' : 'Edit Coordinator' }}">
                                    <i class="fas fa-user-pen"></i>
                                    <span>{{ app()->getLocale() === 'ar' ? 'تعديل المنسق' : 'Edit' }}</span>
                                </button>

                                <button type="button" onclick="openDeleteCoordinatorModal('{{ $dept->id }}', '{{ addslashes($dept->name_ar) }}', '{{ addslashes($mgr->name) }}', '{{ addslashes($mgr->email) }}')" class="btn btn-sm" style="background:#fee2e2; color:#dc2626; border-radius:10px; padding:.45rem .75rem; font-size:.88rem; border:none; cursor:pointer; transition:all .2s;" onmouseover="this.style.background='#fecaca'" onmouseout="this.style.background='#fee2e2'" title="{{ app()->getLocale() === 'ar' ? 'إلغاء التعيين / حذف' : 'Unassign' }}">
                                    <i class="fas fa-trash-can"></i>
                                </button>
                                @else
                                <button type="button" onclick="openAssignModalFor('{{ $dept->id }}', '{{ addslashes($dept->name_ar) }}')" class="btn btn-sm" style="background:#059669; color:#fff; border-radius:10px; padding:.45rem 1rem; font-size:.84rem; font-weight:800; border:none; cursor:pointer; display:inline-flex; align-items:center; gap:.4rem; box-shadow:0 2px 8px rgba(5,150,105,0.25);" title="{{ app()->getLocale() === 'ar' ? 'تعيين منسق للبرنامج' : 'Assign Coordinator' }}">
                                    <i class="fas fa-user-plus"></i>
                                    <span>{{ app()->getLocale() === 'ar' ? 'تعيين منسق' : 'Assign' }}</span>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding:3rem; text-align:center; color:#64748b;">
                            {{ app()->getLocale() === 'ar' ? 'لا توجد برامج أكاديمية مضافة حالياً.' : 'No academic programs available.' }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards View --}}
        <div class="mobile-cards-list">
            @forelse($departments as $dept)
            @php $mgr = $dept->manager; @endphp
            <div class="m-card">
                <div class="m-card-header">
                    <div>
                        <div class="m-card-title">{{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }}</div>
                        <div class="m-card-sub" dir="ltr">{{ $dept->name_en }}</div>
                    </div>
                    <span style="display:inline-flex; align-items:center; gap:.3rem; background:#f1f5f9; color:#0f172a; font-weight:800; font-size:.76rem; padding:.28rem .7rem; border-radius:999px; border:1px solid #e2e8f0; flex-shrink:0; white-space:nowrap;">
                        <i class="fas fa-users" style="color:#0284c7; font-size:.7rem;"></i>
                        <span>{{ $dept->facultyMembers->count() }}</span>
                        <span>{{ app()->getLocale() === 'ar' ? 'أعضاء' : 'Members' }}</span>
                    </span>
                </div>

                <div class="m-card-body">
                    <div class="m-card-row">
                        <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'الكلية:' : 'College:' }}</span>
                        <span class="m-card-val">{{ app()->getLocale() === 'ar' ? $dept->college?->name_ar : $dept->college?->name_en }}</span>
                    </div>
                    <div class="m-card-row">
                        <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'المنسق:' : 'Coordinator:' }}</span>
                        @if($mgr)
                            @php
                                $mgrFac = $mgr->facultyMember;
                                $parts = preg_split('/\s+/', trim($mgr->name));
                                $fnameAr = $mgrFac?->first_name_ar ?? ($parts[0] ?? '');
                                $lnameAr = $mgrFac?->last_name_ar ?? (isset($parts[1]) ? implode(' ', array_slice($parts, 1)) : '');
                                $fnameEn = $mgrFac?->first_name_en ?? '';
                                $lnameEn = $mgrFac?->last_name_en ?? '';
                                $rankId = $mgrFac?->academic_rank_id ?? '';
                                $gender = $mgrFac?->gender ?? 'male';
                                $titleAr = $mgrFac?->title_ar ?? 'د.';
                                $phone = $mgr->phone ?? ($mgrFac?->phone ?? '');
                            @endphp
                            <div style="display:flex; align-items:center; gap:.45rem; flex-wrap:wrap; justify-content:flex-end;">
                                <span class="m-card-val">{{ $mgr->name }}</span>
                                @if($mgrFac)
                                    <span style="font-size:.7rem; font-weight:800; background:#ecfdf5; color:#059669; padding:.15rem .5rem; border-radius:6px; border:1px solid #a7f3d0;">
                                        <i class="fas fa-graduation-cap"></i> {{ (app()->getLocale() === 'ar' ? $mgrFac->academicRank?->name_ar : $mgrFac->academicRank?->name_en) ?? (app()->getLocale() === 'ar' ? 'عضو تدريس' : 'Faculty') }}
                                    </span>
                                @else
                                    <span style="font-size:.7rem; font-weight:800; background:#f1f5f9; color:#475569; padding:.15rem .5rem; border-radius:6px; border:1px solid #cbd5e1;">
                                        <i class="fas fa-user-gear"></i> {{ app()->getLocale() === 'ar' ? 'منسق إداري' : 'Admin' }}
                                    </span>
                                @endif
                            </div>
                        @else
                            <span style="color:#dc2626; font-size:.78rem; font-weight:800; background:#fee2e2; padding:.2rem .6rem; border-radius:8px;">
                                <i class="fas fa-circle-exclamation"></i> {{ app()->getLocale() === 'ar' ? 'غير معين' : 'Unassigned' }}
                            </span>
                        @endif
                    </div>
                    @if($mgr)
                    <div class="m-card-row">
                        <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'البريد:' : 'Email:' }}</span>
                        <span class="m-card-val" dir="ltr" style="font-size:.78rem; color:#0284c7;">{{ $mgr->email }}</span>
                    </div>
                    @if($mgr->phone)
                    <div class="m-card-row">
                        <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'الهاتف:' : 'Phone:' }}</span>
                        <span class="m-card-val" dir="ltr" style="font-size:.78rem;">{{ $mgr->phone }}</span>
                    </div>
                    @endif
                    @endif
                </div>

                <div class="m-card-footer">
                    @if($mgr)
                    <button type="button" onclick='openEditCoordinatorModal({
                        deptId: {{ $dept->id }},
                        deptName: @json($dept->name_ar),
                        mgrName: @json($mgr->name),
                        email: @json($mgr->email),
                        phone: @json($phone),
                        fnameAr: @json($fnameAr),
                        lnameAr: @json($lnameAr),
                        fnameEn: @json($fnameEn),
                        lnameEn: @json($lnameEn),
                        rankId: @json($rankId),
                        gender: @json($gender),
                        titleAr: @json($titleAr),
                        hasFaculty: {{ $mgrFac ? 'true' : 'false' }}
                    })' class="btn btn-sm" style="background:#0284c7; color:#fff; border-radius:10px; padding:.5rem .9rem; font-size:.82rem; font-weight:800; border:none;">
                        <i class="fas fa-user-pen"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'تعديل المنسق' : 'Edit' }}</span>
                    </button>
                    <button type="button" onclick="openDeleteCoordinatorModal('{{ $dept->id }}', '{{ addslashes($dept->name_ar) }}', '{{ addslashes($mgr->name) }}', '{{ addslashes($mgr->email) }}')" class="btn btn-sm" style="background:#fee2e2; color:#dc2626; border-radius:10px; padding:.5rem .9rem; font-size:.82rem; font-weight:800; border:none; flex:0 0 auto;">
                        <i class="fas fa-trash-can"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Unassign' }}</span>
                    </button>
                    @else
                    <button type="button" onclick="openAssignModalFor('{{ $dept->id }}', '{{ addslashes($dept->name_ar) }}')" class="btn btn-sm" style="background:#059669; color:#fff; border-radius:10px; padding:.5rem 1rem; font-size:.82rem; font-weight:800; border:none;">
                        <i class="fas fa-user-plus"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'تعيين منسق' : 'Assign' }}</span>
                    </button>
                    @endif
                </div>
            </div>
            @empty
            <div style="padding:2.5rem; text-align:center; color:#64748b;">
                {{ app()->getLocale() === 'ar' ? 'لا توجد برامج أكاديمية مضافة حالياً.' : 'No academic programs available.' }}
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════════
     MODAL 1: Add / Assign Program Coordinator (مودل تعيين / إضافة منسق برنامج)
     ══════════════════════════════════════════════════════════════════════ --}}
<div id="coordinatorModal" class="modal-backdrop" onclick="if(event.target === this) closeCoordinatorModal()">
    <div class="modal-card" style="max-width:1140px; width:96%; max-height:96vh; display:flex; flex-direction:column; border-radius:20px; position:relative; overflow:hidden;">
        
        {{-- Modal Header --}}
        <div style="background:linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%); padding:.85rem 1.6rem; border-bottom:1.5px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; flex-shrink:0;">
            <div style="display:flex; align-items:center; gap:.85rem;">
                <div style="width:40px; height:40px; border-radius:12px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.15rem; box-shadow:0 4px 14px rgba(2,132,199,0.3); flex-shrink:0;">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div>
                    <h3 style="font-size:1.15rem; font-weight:900; color:#0f172a; margin:0 0 .15rem; font-family:'Cairo', sans-serif;">
                        {{ app()->getLocale() === 'ar' ? 'تعيين منسق برنامج أكاديمي' : 'Assign Academic Program Coordinator' }}
                    </h3>
                    <p style="font-size:.78rem; color:#64748b; margin:0;">
                        {{ app()->getLocale() === 'ar' ? 'تحديد البرنامج الشاغر وبيانات المنسق لمنحه صلاحية إدارة أساتذة البرنامج' : 'Select vacant academic program and set coordinator details' }}
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeCoordinatorModal()" style="width:34px; height:34px; border-radius:50%; background:#e2e8f0; border:none; font-size:1.25rem; cursor:pointer; color:#475569; display:flex; align-items:center; justify-content:center; transition:all .2s ease;" onmouseover="this.style.background='#cbd5e1'; this.style.color='#0f172a'" onmouseout="this.style.background='#e2e8f0'; this.style.color='#475569'">&times;</button>
        </div>

        <form id="addCoordinatorForm" method="POST" action="{{ route('admin.coordinators.store', ['locale' => app()->getLocale()]) }}" onsubmit="return validateAddCoordinatorForm(event)" novalidate style="padding:.9rem 1.6rem; background:#ffffff; display:flex; flex-direction:column; gap:.75rem; overflow-y:auto;">
            @csrf
            <input type="hidden" name="_form_type" value="add">

            @if($errors->any() && old('_form_type') === 'add')
            <div style="background:#fef2f2; border:1.5px solid #fca5a5; border-radius:12px; padding:.75rem 1rem; color:#991b1b; font-size:.84rem;">
                <div style="font-weight:900; display:flex; align-items:center; gap:.45rem; margin-bottom:.35rem;">
                    <i class="fas fa-circle-exclamation" style="color:#dc2626;"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'يرجى تصحيح الحقول التالية قبل الحفظ:' : 'Please fix the following errors:' }}</span>
                </div>
                <ul style="margin:0; padding-inline-start:1.25rem; display:flex; flex-direction:column; gap:.15rem; font-weight:700;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div id="addModalClientError" style="display:none; background:#fef2f2; border:1.5px solid #fca5a5; border-radius:12px; padding:.75rem 1rem; color:#991b1b; font-size:.84rem;">
                <div style="font-weight:900; display:flex; align-items:center; gap:.45rem; margin-bottom:.35rem;">
                    <i class="fas fa-circle-exclamation" style="color:#dc2626;"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'يرجى استكمال الحقول المطلوبة التالية:' : 'Please complete the required fields:' }}</span>
                </div>
                <ul id="addModalClientErrorList" style="margin:0; padding-inline-start:1.25rem; display:flex; flex-direction:column; gap:.15rem; font-weight:700;"></ul>
            </div>

            {{-- 1. Compact Top Bar: Program Selection & Assignment Mode in a Single Horizontal Row --}}
            @php $unassignedDepts = $departments->whereNull('manager_user_id'); @endphp
            <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:14px; padding:.65rem 1.1rem; display:grid; grid-template-columns:1.2fr 1fr; gap:1.25rem; align-items:center;">
                {{-- Target Vacant Program --}}
                <div>
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.25rem;">
                        <label class="expert-label" style="margin:0; font-size:.8rem; display:flex; align-items:center; gap:.4rem;">
                            <i class="fas fa-graduation-cap" style="color:#0284c7;"></i>
                            <span>{{ app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي الشاغر *' : 'Target Academic Program *' }}</span>
                        </label>
                        <span style="font-size:.7rem; font-weight:800; background:#f0fdf4; color:#16a34a; padding:.15rem .5rem; border-radius:999px; border:1px solid #bbf7d0;">
                            {{ $unassignedDepts->count() }} {{ app()->getLocale() === 'ar' ? 'شاغر' : 'vacant' }}
                        </span>
                    </div>
                    <select id="modalDepartmentSelect" name="department_id" required class="expert-input" style="font-weight:800; font-size:.88rem; border-color:{{ $errors->has('department_id') && old('_form_type') === 'add' ? '#ef4444' : '#0284c7' }}; background:#ffffff !important;">
                        <option value="">{{ app()->getLocale() === 'ar' ? '— اختر البرنامج الأكاديمي —' : '— Select Academic Program —' }}</option>
                        @forelse($unassignedDepts as $d)
                            <option value="{{ $d->id }}" {{ old('_form_type') === 'add' && old('department_id') == $d->id ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? $d->name_ar : $d->name_en }}</option>
                        @empty
                            <option value="" disabled>{{ app()->getLocale() === 'ar' ? 'جميع البرامج الأكاديمية تم تعيين منسقين لها بالفعل' : 'All academic programs already have assigned coordinators' }}</option>
                        @endforelse
                    </select>
                </div>

                {{-- Assignment Method Selector --}}
                <div>
                    <div class="expert-label" style="margin-bottom:.25rem; font-size:.8rem; display:flex; align-items:center; gap:.4rem;">
                        <i class="fas fa-sliders" style="color:#0284c7;"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'طريقة تعيين المنسق:' : 'Assignment Mode:' }}</span>
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:.5rem;">
                        <label style="display:flex; align-items:center; justify-content:center; gap:.4rem; font-size:.82rem; font-weight:800; color:#0f172a; cursor:pointer; background:#ffffff; padding:.45rem .6rem; border-radius:8px; border:1.5px solid #bae6fd; box-shadow:0 1px 3px rgba(2,132,199,0.06); text-align:center;">
                            <input type="radio" name="assign_type" value="new" {{ old('_form_type') !== 'add' || old('assign_type', 'new') === 'new' ? 'checked' : '' }} onchange="toggleAssignType('new')" style="accent-color:#0284c7; width:15px; height:15px;">
                            <span>{{ app()->getLocale() === 'ar' ? 'إنشاء حساب جديد' : 'New Account' }}</span>
                        </label>
                        <label style="display:flex; align-items:center; justify-content:center; gap:.4rem; font-size:.82rem; font-weight:800; color:#0f172a; cursor:pointer; background:#ffffff; padding:.45rem .6rem; border-radius:8px; border:1.5px solid #e2e8f0; text-align:center;">
                            <input type="radio" name="assign_type" value="existing" {{ old('_form_type') === 'add' && old('assign_type') === 'existing' ? 'checked' : '' }} onchange="toggleAssignType('existing')" style="accent-color:#0284c7; width:15px; height:15px;">
                            <span>{{ app()->getLocale() === 'ar' ? 'اختيار أستاذ حالي' : 'Existing Faculty' }}</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- ══ OPTION A: Existing Faculty Member Selector ══ --}}
            <div id="sectionExisting" style="display:none; background:#f0fdf4; border:1.5px solid #bbf7d0; border-radius:14px; padding:.9rem 1.1rem;">
                <label class="expert-label" style="font-weight:900; color:#166534; font-size:.84rem; margin-bottom:.35rem;">
                    <i class="fas fa-user-check" style="color:#16a34a; margin-inline-end:4px;"></i>
                    {{ app()->getLocale() === 'ar' ? 'اختر الأستاذ الحالي لتعيينه منسقاً لهذا البرنامج *' : 'Select Faculty Member to Assign *' }}
                </label>
                <select id="addExistingUserSelect" name="user_id" class="expert-input" style="font-weight:800; font-size:.88rem; background:#ffffff !important; {{ $errors->has('user_id') && old('_form_type') === 'add' ? 'border-color:#ef4444 !important;' : '' }}">
                    <option value="">{{ app()->getLocale() === 'ar' ? '— اختر الأستاذ من أعضاء هيئة التدريس المسجلين —' : '— Select Faculty Member —' }}</option>
                    @foreach($potentialFaculty as $f)
                        @if($f->user)
                        <option value="{{ $f->user->id }}" {{ old('_form_type') === 'add' && old('user_id') == $f->user->id ? 'selected' : '' }}>{{ $f->full_name_ar }} — {{ $f->academicRank?->name_ar }} ({{ $f->department?->name_ar }})</option>
                        @endif
                    @endforeach
                </select>
                <div style="font-size:.75rem; color:#15803d; margin-top:.35rem;">
                    <i class="fas fa-shield-alt"></i>
                    {{ app()->getLocale() === 'ar' ? 'سيتم منح الأستاذ المختار صلاحية منسق للبرنامج، وسيبقى حسابه وملفه الأكاديمي متاحاً بالكامل.' : 'The selected faculty member will be granted program coordinator rights.' }}
                </div>
            </div>

            {{-- ══ OPTION B: New Coordinator Account Fields (2 Columns) ══ --}}
            <div id="sectionNew" style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; align-items:start;">
                
                {{-- COLUMN 1: Personal & Academic Identity --}}
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:14px; padding:.75rem 1.1rem; display:flex; flex-direction:column; gap:.55rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.4rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0f172a; font-size:.85rem; display:flex; align-items:center; gap:.4rem;">
                            <span style="width:22px; height:22px; border-radius:6px; background:#eff6ff; color:#0284c7; display:inline-flex; align-items:center; justify-content:center; font-size:.75rem;"><i class="fas fa-id-card"></i></span>
                            <span>{{ app()->getLocale() === 'ar' ? '1. البيانات الشخصية والهوية' : '1. Personal & Identity' }}</span>
                        </span>
                        <span style="font-size:.68rem; background:#e0f2fe; color:#0369a1; padding:.15rem .45rem; border-radius:5px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'ملف الأستاذ' : 'Profile' }}</span>
                    </div>

                    {{-- Arabic Names --}}
                    <div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:.65rem;">
                            <div>
                                <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'الاسم الأول (بالعربية) *' : 'First Name (Arabic) *' }}</label>
                                <input type="text" id="addFirstNameAr" name="first_name_ar" value="{{ old('_form_type') === 'add' ? old('first_name_ar') : '' }}" placeholder="مثال: رنا" class="expert-input" style="{{ $errors->has('first_name_ar') && old('_form_type') === 'add' ? 'border-color:#ef4444 !important;' : '' }}">
                            </div>
                            <div>
                                <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'اسم العائلة (بالعربية) *' : 'Last Name (Arabic) *' }}</label>
                                <input type="text" id="addLastNameAr" name="last_name_ar" value="{{ old('_form_type') === 'add' ? old('last_name_ar') : '' }}" placeholder="مثال: علي" class="expert-input" style="{{ $errors->has('last_name_ar') && old('_form_type') === 'add' ? 'border-color:#ef4444 !important;' : '' }}">
                            </div>
                        </div>
                    </div>

                    {{-- English Names --}}
                    <div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:.65rem;">
                            <div>
                                <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'First Name (English) *' : 'First Name (English) *' }}</label>
                                <input type="text" id="addFirstNameEn" name="first_name_en" value="{{ old('_form_type') === 'add' ? old('first_name_en') : '' }}" placeholder="e.g. Rana" dir="ltr" class="expert-input" style="{{ $errors->has('first_name_en') && old('_form_type') === 'add' ? 'border-color:#ef4444 !important;' : '' }}">
                            </div>
                            <div>
                                <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'Last Name (English) *' : 'Last Name (English) *' }}</label>
                                <input type="text" id="addLastNameEn" name="last_name_en" value="{{ old('_form_type') === 'add' ? old('last_name_en') : '' }}" placeholder="e.g. Ali" dir="ltr" class="expert-input" style="{{ $errors->has('last_name_en') && old('_form_type') === 'add' ? 'border-color:#ef4444 !important;' : '' }}">
                            </div>
                        </div>
                    </div>

                    {{-- Academic Faculty Affiliation Toggle --}}
                    <div style="background:#f0fdf4; border:1.5px solid #bbf7d0; border-radius:12px; padding:.75rem 1rem; margin-top:.35rem;">
                        <label style="display:flex; align-items:center; gap:.65rem; cursor:pointer; margin:0; font-weight:800; color:#166534; font-size:.85rem;">
                            <input type="checkbox" name="is_faculty" id="addCoordIsFaculty" value="1" {{ old('_form_type') === 'add' && old('is_faculty') ? 'checked' : '' }} onchange="document.getElementById('addCoordFacultyFields').style.display = this.checked ? 'flex' : 'none';" style="width:18px; height:18px; accent-color:#16a34a; cursor:pointer;">
                            <span>{{ app()->getLocale() === 'ar' ? 'المنسق عضو هيئة تدريس أيضاً (إنشاء ملف أكاديمي)' : 'Coordinator is also a faculty member (create academic profile)' }}</span>
                        </label>
                        <div style="font-size:.72rem; color:#15803d; margin-top:.3rem; line-height:1.4;">
                            {{ app()->getLocale() === 'ar' ? 'إذا كان المنسق أستاذاً بالكلية، حدد هذا الخيار لاختيار رتبته ونشر ملفه في دليل الأساتذة. إذا كان إدارياً بحتاً، اتركه غير محدد.' : 'Check this if the coordinator is also an academic teacher. Leave unchecked if administrative only.' }}
                        </div>
                    </div>

                    <div id="addCoordFacultyFields" style="display:{{ old('_form_type') === 'add' && old('is_faculty') ? 'flex' : 'none' }}; flex-direction:column; gap:.55rem;">
                        {{-- Academic Rank --}}
                        <div>
                            <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية للمنسق' : 'Academic Rank' }}</label>
                            <select name="academic_rank_id" class="expert-input" style="cursor:pointer;">
                                @foreach($academicRanks as $rank)
                                    <option value="{{ $rank->id }}">{{ $rank->name_ar }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Title & Gender --}}
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:.65rem; padding-top:.25rem; border-top:1px dashed #e2e8f0;">
                            <div>
                                <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'اللقب الأكاديمي' : 'Title' }}</label>
                                <select name="title_ar" class="expert-input" style="cursor:pointer;">
                                    <option value="د.">{{ app()->getLocale() === 'ar' ? 'د. (دكتور)' : 'Dr.' }}</option>
                                    <option value="أ.د.">{{ app()->getLocale() === 'ar' ? 'أ.د. (بروفيسور)' : 'Prof.' }}</option>
                                    <option value="م.">{{ app()->getLocale() === 'ar' ? 'م. (مهندس)' : 'Eng.' }}</option>
                                    <option value="أ.">{{ app()->getLocale() === 'ar' ? 'أ. (أستاذ)' : 'Mr.' }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'النوع / الجنس' : 'Gender' }}</label>
                                <select name="gender" class="expert-input" style="cursor:pointer;">
                                    <option value="male">{{ app()->getLocale() === 'ar' ? 'ذكر' : 'Male' }}</option>
                                    <option value="female">{{ app()->getLocale() === 'ar' ? 'أنثى' : 'Female' }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- COLUMN 2: Account Credentials & Access Rights --}}
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:14px; padding:.75rem 1.1rem; display:flex; flex-direction:column; gap:.55rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.4rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.85rem; display:flex; align-items:center; gap:.4rem;">
                            <span style="width:22px; height:22px; border-radius:6px; background:#dbeafe; color:#0284c7; display:inline-flex; align-items:center; justify-content:center; font-size:.75rem;"><i class="fas fa-key"></i></span>
                            <span>{{ app()->getLocale() === 'ar' ? '2. بيانات الحساب وكلمة المرور' : '2. Account & Credentials' }}</span>
                        </span>
                        <span style="font-size:.68rem; background:#0284c7; color:#ffffff; padding:.15rem .45rem; border-radius:5px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Access' }}</span>
                    </div>

                    {{-- Institutional Login Email --}}
                    <div>
                        <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني المؤسسي للدخول *' : 'Institutional Email *' }}</label>
                        <div style="position:relative;">
                            <input type="email" id="addCoordEmail" name="email" value="{{ old('_form_type') === 'add' ? old('email') : '' }}" placeholder="coordinator@fajr.edu.sd" dir="ltr" class="expert-input" style="padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:2.25rem; {{ $errors->has('email') && old('_form_type') === 'add' ? 'border-color:#ef4444 !important;' : '' }}">
                            <span style="position:absolute; top:50%; transform:translateY(-50%); {{ app()->getLocale() === 'ar' ? 'right:10px' : 'left:10px' }}; color:#0284c7; font-size:.9rem;"><i class="fas fa-envelope"></i></span>
                        </div>
                    </div>

                    {{-- Password --}}
                    <div>
                        <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'كلمة المرور الأولية للدخول *' : 'Initial Password *' }}</label>
                        <div style="position:relative;">
                            <input type="text" id="coordPassword" name="password" value="{{ old('_form_type') === 'add' ? old('password', 'FajrCoord@' . date('Y')) : 'FajrCoord@' . date('Y') }}" dir="ltr" class="expert-input" style="padding-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}:2.25rem; font-weight:800; color:#0369a1; background:#ffffff !important; {{ $errors->has('password') && old('_form_type') === 'add' ? 'border-color:#ef4444 !important;' : '' }}">
                            <button type="button" onclick="generateRandomPass()" style="position:absolute; top:50%; transform:translateY(-50%); {{ app()->getLocale() === 'ar' ? 'left:8px' : 'right:8px' }}; background:#e0f2fe; border:none; color:#0284c7; cursor:pointer; width:26px; height:26px; border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:.8rem;" title="{{ app()->getLocale() === 'ar' ? 'توليد كلمة مرور عشوائية' : 'Generate random' }}">
                                <i class="fas fa-arrows-rotate"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Phone Number --}}
                    <div>
                        <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف / الجوال' : 'Phone Number' }}</label>
                        <div style="position:relative;">
                            <input type="text" name="phone" value="{{ old('_form_type') === 'add' ? old('phone') : '' }}" placeholder="+249..." dir="ltr" class="expert-input" style="padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:2.25rem;">
                            <span style="position:absolute; top:50%; transform:translateY(-50%); {{ app()->getLocale() === 'ar' ? 'right:10px' : 'left:10px' }}; color:#64748b; font-size:.9rem;"><i class="fas fa-phone"></i></span>
                        </div>
                    </div>

                    {{-- System Roles Info Badge --}}
                    <div style="background:#ffffff; border:1px solid #bfdbfe; border-radius:10px; padding:.5rem .75rem; font-size:.76rem; color:#0369a1; display:flex; align-items:center; gap:.5rem;">
                        <i class="fas fa-shield-halved" style="font-size:.95rem; color:#0284c7; flex-shrink:0;"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'سيتم منح المنسق صلاحية إدارة أساتذة البرنامج ومتابعة ملفاتهم الأكاديمية.' : 'Grants program coordinator privileges and manages assigned faculty profiles.' }}</span>
                    </div>
                </div>

            </div>

            {{-- Footer Action Bar --}}
            <div style="display:flex; justify-content:flex-end; gap:.75rem; padding-top:.65rem; border-top:1.5px solid #f1f5f9; flex-shrink:0;">
                <button type="button" onclick="closeCoordinatorModal()" class="btn btn-outline" style="border-radius:10px; padding:.55rem 1.4rem; font-weight:800; font-size:.88rem; border:1.5px solid #cbd5e1; background:#ffffff; color:#475569;">
                    {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
                </button>
                <button type="submit" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; font-weight:900; font-size:.88rem; padding:.55rem 1.8rem; border-radius:10px; border:none; box-shadow:0 4px 14px rgba(2,132,199,0.3); cursor:pointer; display:inline-flex; align-items:center; gap:.45rem; transition:all .2s;">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'حفظ وتأكيد التعيين' : 'Save & Assign Coordinator' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════════
     MODAL 2: Edit / Modify Program Coordinator (مودل تعديل منسق البرنامج)
     ══════════════════════════════════════════════════════════════════════ --}}
<div id="editCoordinatorModal" class="modal-backdrop" onclick="if(event.target === this) closeEditCoordinatorModal()">
    <div class="modal-card" style="max-width:1140px; width:96%; max-height:96vh; display:flex; flex-direction:column; border-radius:20px; position:relative; overflow:hidden;">
        
        {{-- Modal Header --}}
        <div style="background:linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%); padding:.85rem 1.6rem; border-bottom:1.5px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center; flex-shrink:0;">
            <div style="display:flex; align-items:center; gap:.85rem;">
                <div style="width:40px; height:40px; border-radius:12px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.15rem; box-shadow:0 4px 14px rgba(2,132,199,0.3); flex-shrink:0;">
                    <i class="fas fa-user-pen"></i>
                </div>
                <div>
                    <div style="display:inline-flex; align-items:center; gap:.35rem; background:#e0f2fe; color:#0369a1; padding:.15rem .6rem; border-radius:20px; font-size:.74rem; font-weight:800; margin-bottom:.15rem; border:1px solid #bae6fd;">
                        <i class="fas fa-graduation-cap"></i>
                        <span id="editDeptBadgeText">البرنامج الأكاديمي</span>
                    </div>
                    <h3 style="font-size:1.15rem; font-weight:900; color:#0f172a; margin:0; font-family:'Cairo', sans-serif;">
                        {{ app()->getLocale() === 'ar' ? 'تعديل وتحديث منسق البرنامج' : 'Modify Program Coordinator' }}
                    </h3>
                </div>
            </div>
            <button type="button" onclick="closeEditCoordinatorModal()" style="width:34px; height:34px; border-radius:50%; background:#e2e8f0; border:none; font-size:1.25rem; cursor:pointer; color:#475569; display:flex; align-items:center; justify-content:center; transition:all .2s ease;" onmouseover="this.style.background='#cbd5e1'; this.style.color='#0f172a'" onmouseout="this.style.background='#e2e8f0'; this.style.color='#475569'">&times;</button>
        </div>

        <form id="editCoordinatorForm" method="POST" action="" onsubmit="return validateEditCoordinatorForm(event)" novalidate style="padding:.9rem 1.6rem; background:#ffffff; display:flex; flex-direction:column; gap:.75rem; overflow-y:auto;">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form_type" value="edit">
            <input type="hidden" name="_edit_dept_id" id="editDeptIdHidden" value="{{ old('_edit_dept_id') }}">
            <input type="hidden" name="_edit_dept_name" id="editDeptNameHidden" value="{{ old('_edit_dept_name') }}">

            @if($errors->any() && old('_form_type') === 'edit')
            <div style="background:#fef2f2; border:1.5px solid #fca5a5; border-radius:12px; padding:.75rem 1rem; color:#991b1b; font-size:.84rem;">
                <div style="font-weight:900; display:flex; align-items:center; gap:.45rem; margin-bottom:.35rem;">
                    <i class="fas fa-circle-exclamation" style="color:#dc2626;"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'يرجى تصحيح الحقول التالية قبل حفظ التعديلات:' : 'Please fix the following errors:' }}</span>
                </div>
                <ul style="margin:0; padding-inline-start:1.25rem; display:flex; flex-direction:column; gap:.15rem; font-weight:700;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div id="editModalClientError" style="display:none; background:#fef2f2; border:1.5px solid #fca5a5; border-radius:12px; padding:.75rem 1rem; color:#991b1b; font-size:.84rem;">
                <div style="font-weight:900; display:flex; align-items:center; gap:.45rem; margin-bottom:.35rem;">
                    <i class="fas fa-circle-exclamation" style="color:#dc2626;"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'يرجى استكمال الحقول المطلوبة التالية:' : 'Please complete the required fields:' }}</span>
                </div>
                <ul id="editModalClientErrorList" style="margin:0; padding-inline-start:1.25rem; display:flex; flex-direction:column; gap:.15rem; font-weight:700;"></ul>
            </div>

            {{-- Compact Top Bar: Current Coordinator Summary & Mode Switcher in Single Row --}}
            <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:14px; padding:.65rem 1.1rem; display:grid; grid-template-columns:1.2fr 1fr; gap:1.25rem; align-items:center;">
                
                {{-- Current Summary Info --}}
                <div style="display:flex; align-items:center; justify-content:space-between; gap:.75rem;">
                    <div style="display:flex; align-items:center; gap:.7rem;">
                        <div style="width:36px; height:36px; border-radius:10px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:1rem; flex-shrink:0;">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div>
                            <div style="font-size:.72rem; font-weight:800; color:#64748b;">{{ app()->getLocale() === 'ar' ? 'المنسق الحالي المعتمد:' : 'Current Coordinator:' }}</div>
                            <div style="display:flex; align-items:center; gap:.5rem;">
                                <span id="editCurrentNameText" style="font-weight:900; color:#0f172a; font-size:.95rem;">—</span>
                                <span id="editCurrentEmailText" style="font-size:.76rem; color:#0284c7; font-weight:700;" dir="ltr">—</span>
                            </div>
                        </div>
                    </div>
                    <span style="font-size:.7rem; font-weight:800; background:#ecfdf5; color:#059669; padding:.2rem .6rem; border-radius:999px; border:1px solid #a7f3d0;">
                        <i class="fas fa-check-circle"></i> {{ app()->getLocale() === 'ar' ? 'معتمد' : 'Active' }}
                    </span>
                </div>

                {{-- Mode Switch Buttons --}}
                <div>
                    <div style="background:#f1f5f9; border-radius:10px; padding:3px; display:grid; grid-template-columns:1fr 1fr; gap:3px;">
                        <button type="button" id="btnModeUpdate" onclick="toggleEditMode('update_current')" style="padding:.45rem; border-radius:8px; font-weight:800; font-size:.82rem; border:none; cursor:pointer; background:#fff; color:#0284c7; box-shadow:0 1px 4px rgba(0,0,0,0.06); transition:all .2s;">
                            <i class="fas fa-user-pen"></i> {{ app()->getLocale() === 'ar' ? 'تعديل بيانات الحالي' : 'Edit Current' }}
                        </button>
                        <button type="button" id="btnModeReassign" onclick="toggleEditMode('reassign_existing')" style="padding:.45rem; border-radius:8px; font-weight:800; font-size:.82rem; border:none; cursor:pointer; background:transparent; color:#64748b; transition:all .2s;">
                            <i class="fas fa-arrows-rotate"></i> {{ app()->getLocale() === 'ar' ? 'استبدال بأستاذ آخر' : 'Reassign' }}
                        </button>
                    </div>
                </div>
                <input type="hidden" id="editModeInput" name="mode" value="update_current">
            </div>

            {{-- ══ MODE 1: Update Current Coordinator Info (2 Columns) ══ --}}
            <div id="secUpdateCurrent" style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; align-items:start;">
                
                {{-- Column 1: Personal Info --}}
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:14px; padding:.75rem 1.1rem; display:flex; flex-direction:column; gap:.55rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.4rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0f172a; font-size:.85rem; display:flex; align-items:center; gap:.4rem;">
                            <span style="width:22px; height:22px; border-radius:6px; background:#eff6ff; color:#0284c7; display:inline-flex; align-items:center; justify-content:center; font-size:.75rem;"><i class="fas fa-id-card"></i></span>
                            <span>{{ app()->getLocale() === 'ar' ? '1. البيانات الشخصية والهوية' : '1. Personal & Identity' }}</span>
                        </span>
                        <span style="font-size:.68rem; background:#e0f2fe; color:#0369a1; padding:.15rem .45rem; border-radius:5px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'بيانات المنسق' : 'Coordinator' }}</span>
                    </div>

                    {{-- Arabic Names --}}
                    <div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:.65rem;">
                            <div>
                                <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'الاسم الأول (بالعربية) *' : 'First Name *' }}</label>
                                <input type="text" id="editFirstNameAr" name="first_name_ar" placeholder="مثال: رنا" class="expert-input">
                            </div>
                            <div>
                                <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'اسم العائلة (بالعربية) *' : 'Last Name *' }}</label>
                                <input type="text" id="editLastNameAr" name="last_name_ar" placeholder="مثال: علي" class="expert-input">
                            </div>
                        </div>
                    </div>

                    {{-- English Names --}}
                    <div>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:.65rem;">
                            <div>
                                <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'First Name (English) *' : 'First Name *' }}</label>
                                <input type="text" id="editFirstNameEn" name="first_name_en" placeholder="e.g. Rana" dir="ltr" class="expert-input">
                            </div>
                            <div>
                                <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'Last Name (English) *' : 'Last Name *' }}</label>
                                <input type="text" id="editLastNameEn" name="last_name_en" placeholder="e.g. Ali" dir="ltr" class="expert-input">
                            </div>
                        </div>
                    </div>

                    {{-- Academic Faculty Affiliation Toggle for Edit --}}
                    <input type="hidden" name="is_faculty_toggle" value="1">
                    <div style="background:#f0fdf4; border:1.5px solid #bbf7d0; border-radius:12px; padding:.75rem 1rem; margin-top:.35rem;">
                        <label style="display:flex; align-items:center; gap:.65rem; cursor:pointer; margin:0; font-weight:800; color:#166534; font-size:.85rem;">
                            <input type="checkbox" name="is_faculty" id="editIsFaculty" value="1" onchange="document.getElementById('editCoordFacultyFields').style.display = this.checked ? 'flex' : 'none';" style="width:18px; height:18px; accent-color:#16a34a; cursor:pointer;">
                            <span>{{ app()->getLocale() === 'ar' ? 'المنسق عضو هيئة تدريس أيضاً (إنشاء/تحديث ملف أكاديمي)' : 'Coordinator is also a faculty member' }}</span>
                        </label>
                        <div style="font-size:.72rem; color:#15803d; margin-top:.3rem; line-height:1.4;">
                            {{ app()->getLocale() === 'ar' ? 'حدد هذا الخيار لتمكين الملف الأكاديمي والرتبة العلمية للمنسق. إلغاء التحديد يحوّل حسابه إلى إداري بحت.' : 'Check to enable faculty appointment & rank. Unchecking will make coordinator purely administrative.' }}
                        </div>
                    </div>

                    <div id="editCoordFacultyFields" style="display:none; flex-direction:column; gap:.55rem;">
                        {{-- Academic Rank --}}
                        <div>
                            <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية للمنسق' : 'Academic Rank' }}</label>
                            <select id="editAcademicRankId" name="academic_rank_id" class="expert-input" style="cursor:pointer;">
                                @foreach($academicRanks as $rank)
                                    <option value="{{ $rank->id }}">{{ $rank->name_ar }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Title & Gender --}}
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:.65rem; padding-top:.25rem; border-top:1px dashed #e2e8f0;">
                            <div>
                                <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'اللقب الأكاديمي' : 'Title' }}</label>
                                <select id="editTitleAr" name="title_ar" class="expert-input" style="cursor:pointer;">
                                    <option value="د.">{{ app()->getLocale() === 'ar' ? 'د. (دكتور)' : 'Dr.' }}</option>
                                    <option value="أ.د.">{{ app()->getLocale() === 'ar' ? 'أ.د. (بروفيسور)' : 'Prof.' }}</option>
                                    <option value="م.">{{ app()->getLocale() === 'ar' ? 'م. (مهندس)' : 'Eng.' }}</option>
                                    <option value="أ.">{{ app()->getLocale() === 'ar' ? 'أ. (أستاذ)' : 'Mr.' }}</option>
                                </select>
                            </div>
                            <div>
                                <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'النوع / الجنس' : 'Gender' }}</label>
                                <select id="editGender" name="gender" class="expert-input" style="cursor:pointer;">
                                    <option value="male">{{ app()->getLocale() === 'ar' ? 'ذكر' : 'Male' }}</option>
                                    <option value="female">{{ app()->getLocale() === 'ar' ? 'أنثى' : 'Female' }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Column 2: Account & Login --}}
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:14px; padding:.75rem 1.1rem; display:flex; flex-direction:column; gap:.55rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.4rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.85rem; display:flex; align-items:center; gap:.4rem;">
                            <span style="width:22px; height:22px; border-radius:6px; background:#dbeafe; color:#0284c7; display:inline-flex; align-items:center; justify-content:center; font-size:.75rem;"><i class="fas fa-key"></i></span>
                            <span>{{ app()->getLocale() === 'ar' ? '2. بيانات الحساب والدخول' : '2. Account Credentials' }}</span>
                        </span>
                        <span style="font-size:.68rem; background:#0284c7; color:#ffffff; padding:.15rem .45rem; border-radius:5px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'تسجيل الدخول' : 'Login' }}</span>
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني المؤسسي *' : 'Institutional Email *' }}</label>
                        <div style="position:relative;">
                            <input type="email" id="editEmail" name="email" placeholder="coordinator@fajr.edu.sd" dir="ltr" class="expert-input" style="padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:2.25rem;">
                            <span style="position:absolute; top:50%; transform:translateY(-50%); {{ app()->getLocale() === 'ar' ? 'right:10px' : 'left:10px' }}; color:#0284c7; font-size:.9rem;"><i class="fas fa-envelope"></i></span>
                        </div>
                    </div>

                    {{-- Password (Optional) --}}
                    <div>
                        <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'تعيين كلمة مرور جديدة (اختياري)' : 'New Password (Optional)' }}</label>
                        <div style="position:relative;">
                            <input type="text" id="editPassword" name="password" placeholder="{{ app()->getLocale() === 'ar' ? 'اتركه فارغاً للإبقاء على الحالية' : 'Leave blank to keep unchanged' }}" dir="ltr" class="expert-input" style="padding-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}:2.25rem; background:#ffffff !important;">
                            <button type="button" onclick="generateEditPass()" style="position:absolute; top:50%; transform:translateY(-50%); {{ app()->getLocale() === 'ar' ? 'left:8px' : 'right:8px' }}; background:#e0f2fe; border:none; color:#0284c7; cursor:pointer; width:26px; height:26px; border-radius:6px; display:flex; align-items:center; justify-content:center; font-size:.8rem;" title="{{ app()->getLocale() === 'ar' ? 'توليد كلمة سر عشوائية' : 'Generate random' }}">
                                <i class="fas fa-arrows-rotate"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label class="expert-label">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف' : 'Phone' }}</label>
                        <div style="position:relative;">
                            <input type="text" id="editPhone" name="phone" placeholder="+249..." dir="ltr" class="expert-input" style="padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:2.25rem;">
                            <span style="position:absolute; top:50%; transform:translateY(-50%); {{ app()->getLocale() === 'ar' ? 'right:10px' : 'left:10px' }}; color:#64748b; font-size:.9rem;"><i class="fas fa-phone"></i></span>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ══ MODE 2: Reassign to Another Existing Faculty ══ --}}
            <div id="secReassignExisting" style="display:none; background:#f0fdf4; border:1.5px solid #bbf7d0; border-radius:14px; padding:.9rem 1.1rem;">
                <label class="expert-label" style="font-weight:900; color:#166534; font-size:.84rem; margin-bottom:.35rem;">
                    <i class="fas fa-arrows-rotate" style="color:#16a34a; margin-inline-end:4px;"></i>
                    {{ app()->getLocale() === 'ar' ? 'اختر الأستاذ الجديد لتعيينه منسقاً لهذا البرنامج *' : 'Select New Faculty Member *' }}
                </label>
                <select id="editSelectUserId" name="new_user_id" class="expert-input" style="font-weight:800; font-size:.88rem; background:#ffffff !important;">
                    <option value="">{{ app()->getLocale() === 'ar' ? '— اختر الأستاذ الجديد من القائمة —' : '— Select Faculty —' }}</option>
                    @foreach($potentialFaculty as $f)
                        @if($f->user)
                        <option value="{{ $f->user->id }}">{{ $f->full_name_ar }} — {{ $f->academicRank?->name_ar }} ({{ $f->department?->name_ar }})</option>
                        @endif
                    @endforeach
                </select>
                <div style="font-size:.76rem; color:#15803d; margin-top:.35rem;">
                    <i class="fas fa-circle-info" style="color:#16a34a;"></i>
                    {{ app()->getLocale() === 'ar' ? 'سيتم نقل صلاحية إدارة البرنامج للأستاذ المختار، مع الحفاظ على سجل المنسق السابق كعضو هيئة تدريس.' : 'Program coordination will be transferred to the selected faculty member.' }}
                </div>
            </div>

            {{-- Footer Action Bar --}}
            <div style="display:flex; justify-content:flex-end; gap:.75rem; padding-top:.65rem; border-top:1.5px solid #f1f5f9; flex-shrink:0;">
                <button type="button" onclick="closeEditCoordinatorModal()" class="btn btn-outline" style="border-radius:10px; padding:.55rem 1.4rem; font-weight:800; font-size:.88rem; border:1.5px solid #cbd5e1; background:#ffffff; color:#475569;">
                    {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
                </button>
                <button type="submit" id="btnSaveEditCoordinator" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; font-weight:900; font-size:.88rem; padding:.55rem 1.8rem; border-radius:10px; border:none; box-shadow:0 4px 14px rgba(2,132,199,0.3); cursor:pointer; display:inline-flex; align-items:center; gap:.45rem; transition:all .2s;">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'حفظ التعديلات وتأكيد التعيين' : 'Save Changes' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════════
     MODAL 3: Prominent Delete / Unassign Confirmation Modal
     (مودل تأكيد إلغاء تعيين المنسق الاحترافي)
     ══════════════════════════════════════════════════════════════════════ --}}
<div id="deleteCoordinatorModal" class="modal-backdrop" onclick="if(event.target === this) closeDeleteCoordinatorModal()">
    <div class="modal-card" style="max-width:540px; width:100%; border:2px solid #fecaca; position:relative; overflow:hidden;">
        {{-- Close Button --}}
        <button type="button" onclick="closeDeleteCoordinatorModal()" style="position:absolute; top:18px; {{ app()->getLocale() === 'ar' ? 'left:18px' : 'right:18px' }}; width:36px; height:36px; border-radius:50%; background:#f1f5f9; border:none; color:#64748b; font-size:1.25rem; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all .2s;">&times;</button>

        {{-- Top Accent Bar (Crimson) --}}
        <div style="height:6px; background:linear-gradient(90deg, #dc2626 0%, #ef4444 50%, #f87171 100%);"></div>

        <div style="padding:2.2rem 2rem 1.75rem; text-align:center;">
            {{-- Big Crimson Warning Icon --}}
            <div style="width:76px; height:76px; border-radius:50%; background:#fef2f2; border:3px solid #fecaca; color:#dc2626; font-size:2.2rem; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; box-shadow:0 8px 24px rgba(220,38,38,0.2);">
                <i class="fas fa-user-xmark"></i>
            </div>

            <h3 style="font-size:1.35rem; font-weight:900; color:#071527; margin:0 0 .45rem 0;">
                {{ app()->getLocale() === 'ar' ? 'تأكيد إلغاء تعيين منسق البرنامج' : 'Confirm Coordinator Unassignment' }}
            </h3>

            <p style="color:#64748b; font-size:.9rem; line-height:1.6; margin:0 0 1.25rem 0;">
                {{ app()->getLocale() === 'ar'
                    ? 'هل أنت متأكد من رغبتك في إلغاء تعيين المنسق من هذا البرنامج الأكاديمي؟'
                    : 'Are you sure you want to unassign this coordinator from the academic program?' }}
            </p>

            {{-- Coordinator & Program Info Card --}}
            <div style="text-align:{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}; background:#fff1f2; border:1.5px solid #fecdd3; border-radius:14px; padding:1.1rem 1.25rem; margin-bottom:1.25rem;">
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.4rem;">
                    <span style="font-size:.76rem; font-weight:800; color:#e11d48;">{{ app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي:' : 'Program:' }}</span>
                    <span id="deleteModalDeptName" style="font-weight:900; color:#9f1239; font-size:.88rem;">—</span>
                </div>
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.4rem;">
                    <span style="font-size:.76rem; font-weight:800; color:#e11d48;">{{ app()->getLocale() === 'ar' ? 'المنسق الحالي:' : 'Coordinator:' }}</span>
                    <span id="deleteModalCoordName" style="font-weight:900; color:#0f172a; font-size:.88rem;">—</span>
                </div>
                <div style="display:flex; align-items:center; justify-content:space-between;">
                    <span style="font-size:.76rem; font-weight:800; color:#e11d48;">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني:' : 'Email:' }}</span>
                    <span id="deleteModalCoordEmail" style="font-weight:700; color:#64748b; font-size:.84rem;" dir="ltr">—</span>
                </div>
            </div>

            <div style="background:#f8fafc; border-radius:10px; padding:.75rem 1rem; margin-bottom:1.5rem; font-size:.82rem; color:#64748b; text-align:{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}; line-height:1.5;">
                <i class="fas fa-info-circle" style="color:#0284c7; margin-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}:4px;"></i>
                {{ app()->getLocale() === 'ar'
                    ? 'ملاحظة: سيتم إلغاء صلاحية التنسيق ولن يتمكن من إضافة أساتذة جدد، ولكن سيبقى حسابه وسجله الأكاديمي كعضو هيئة تدريس محفوظاً بالنظام.'
                    : 'Note: Coordinator authority will be removed, but their faculty profile and record will remain safe in the system.' }}
            </div>

            {{-- Actions --}}
            <form id="deleteCoordinatorForm" method="POST" action="" onsubmit="document.getElementById('btnConfirmDelete').disabled = true; document.getElementById('btnConfirmDelete').innerHTML = '<i class=\'fas fa-spinner fa-spin\'></i> {{ app()->getLocale() === 'ar' ? 'جاري الإلغاء...' : 'Processing...' }}';">
                @csrf
                @method('DELETE')

                <div style="display:flex; align-items:center; gap:1rem; justify-content:center;">
                    <button type="button" onclick="closeDeleteCoordinatorModal()" class="btn btn-outline" style="border-radius:12px; padding:.75rem 1.6rem; font-weight:800; border-color:#cbd5e1; color:#475569;">
                        {{ app()->getLocale() === 'ar' ? 'تراجع / إلغاء' : 'Cancel' }}
                    </button>
                    <button type="submit" id="btnConfirmDelete" class="btn" style="background:linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color:#ffffff; font-weight:900; font-size:.95rem; padding:.8rem 2rem; border-radius:12px; border:none; box-shadow:0 6px 18px rgba(220,38,38,0.35); cursor:pointer; display:inline-flex; align-items:center; gap:.5rem; transition:all .2s;">
                        <i class="fas fa-user-xmark"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'تأكيد إلغاء التعيين الآن' : 'Confirm Unassign' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // ── Main Add Modal Controls ──
    function openCoordinatorModal() {
        document.getElementById('coordinatorModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function openAssignModalFor(deptId, deptName) {
        const select = document.getElementById('modalDepartmentSelect');
        if (select) select.value = deptId;
        openCoordinatorModal();
    }

    function closeCoordinatorModal() {
        document.getElementById('coordinatorModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    function toggleAssignType(type) {
        const secNew = document.getElementById('sectionNew');
        const secExist = document.getElementById('sectionExisting');
        if (type === 'new') {
            secNew.style.display = 'grid';
            secExist.style.display = 'none';
        } else {
            secNew.style.display = 'none';
            secExist.style.display = 'block';
        }
    }

    function generateRandomPass() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789!@#$%';
        let pass = 'Fajr@';
        for (let i = 0; i < 6; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('coordPassword').value = pass;
    }

    // ── Client-side Validation Helpers ──
    function showModalValidationErrors(boxId, listId, errors) {
        const box = document.getElementById(boxId);
        const list = document.getElementById(listId);
        if (!box || !list) return;
        list.innerHTML = errors.map(err => `<li>${err}</li>`).join('');
        box.style.display = 'block';
        box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function clearFieldHighlight(el) {
        if (el) el.style.borderColor = '';
    }

    function markFieldError(el) {
        if (el) el.style.borderColor = '#ef4444';
    }

    function validateAddCoordinatorForm(e) {
        const isAr = '{{ app()->getLocale() }}' === 'ar';
        const errors = [];
        const deptEl = document.getElementById('modalDepartmentSelect');
        const assignType = document.querySelector('#addCoordinatorForm input[name="assign_type"]:checked')?.value || 'new';
        const errBox = document.getElementById('addModalClientError');
        if (errBox) errBox.style.display = 'none';

        [deptEl, document.getElementById('addExistingUserSelect'), document.getElementById('addFirstNameAr'), document.getElementById('addLastNameAr'), document.getElementById('addFirstNameEn'), document.getElementById('addLastNameEn'), document.getElementById('addCoordEmail'), document.getElementById('coordPassword')].forEach(clearFieldHighlight);

        if (!deptEl || !deptEl.value) {
            markFieldError(deptEl);
            errors.push(isAr ? 'يرجى اختيار البرنامج الأكاديمي الشاغر.' : 'Please select a vacant academic program.');
        }

        if (assignType === 'existing') {
            const existEl = document.getElementById('addExistingUserSelect');
            if (!existEl || !existEl.value) {
                markFieldError(existEl);
                errors.push(isAr ? 'يرجى اختيار الأستاذ الحالي من القائمة.' : 'Please select an existing faculty member.');
            }
        } else {
            const fnameAr = document.getElementById('addFirstNameAr');
            const lnameAr = document.getElementById('addLastNameAr');
            const fnameEn = document.getElementById('addFirstNameEn');
            const lnameEn = document.getElementById('addLastNameEn');
            const emailEl = document.getElementById('addCoordEmail');
            const passEl  = document.getElementById('coordPassword');

            if (!fnameAr.value.trim()) { markFieldError(fnameAr); errors.push(isAr ? 'الاسم الأول (بالعربية) مطلوب.' : 'First Name (Arabic) is required.'); }
            if (!lnameAr.value.trim()) { markFieldError(lnameAr); errors.push(isAr ? 'اسم العائلة (بالعربية) مطلوب.' : 'Last Name (Arabic) is required.'); }
            if (!fnameEn.value.trim()) { markFieldError(fnameEn); errors.push(isAr ? 'الاسم الأول (بالإنجليزية) مطلوب.' : 'First Name (English) is required.'); }
            if (!lnameEn.value.trim()) { markFieldError(lnameEn); errors.push(isAr ? 'اسم العائلة (بالإنجليزية) مطلوب.' : 'Last Name (English) is required.'); }
            if (!emailEl.value.trim()) {
                markFieldError(emailEl);
                errors.push(isAr ? 'البريد الإلكتروني المؤسسي للدخول مطلوب.' : 'Institutional email is required.');
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailEl.value.trim())) {
                markFieldError(emailEl);
                errors.push(isAr ? 'صيغة البريد الإلكتروني غير صحيحة.' : 'Please enter a valid email address.');
            }
            if (!passEl.value.trim() || passEl.value.trim().length < 6) {
                markFieldError(passEl);
                errors.push(isAr ? 'كلمة المرور الأولية مطلوبة (6 أحرف على الأقل).' : 'Password must be at least 6 characters.');
            }
        }

        if (errors.length > 0) {
            e.preventDefault();
            showModalValidationErrors('addModalClientError', 'addModalClientErrorList', errors);
            return false;
        }
        return true;
    }

    function validateEditCoordinatorForm(e) {
        const isAr = '{{ app()->getLocale() }}' === 'ar';
        const errors = [];
        const mode = document.getElementById('editModeInput').value;
        const errBox = document.getElementById('editModalClientError');
        if (errBox) errBox.style.display = 'none';

        const fnameAr = document.getElementById('editFirstNameAr');
        const lnameAr = document.getElementById('editLastNameAr');
        const fnameEn = document.getElementById('editFirstNameEn');
        const lnameEn = document.getElementById('editLastNameEn');
        const emailEl = document.getElementById('editEmail');
        const passEl  = document.getElementById('editPassword');
        const userEl  = document.getElementById('editSelectUserId');
        const isFac   = document.getElementById('editIsFaculty').checked;

        [fnameAr, lnameAr, fnameEn, lnameEn, emailEl, passEl, userEl].forEach(clearFieldHighlight);

        if (mode === 'reassign_existing') {
            if (!userEl.value) {
                markFieldError(userEl);
                errors.push(isAr ? 'يرجى اختيار الأستاذ الجديد من القائمة.' : 'Please select the new faculty member.');
            }
        } else {
            if (!fnameAr.value.trim()) { markFieldError(fnameAr); errors.push(isAr ? 'الاسم الأول (بالعربية) مطلوب.' : 'First Name (Arabic) is required.'); }
            if (!lnameAr.value.trim()) { markFieldError(lnameAr); errors.push(isAr ? 'اسم العائلة (بالعربية) مطلوب.' : 'Last Name (Arabic) is required.'); }
            if (isFac) {
                if (!fnameEn.value.trim()) { markFieldError(fnameEn); errors.push(isAr ? 'الاسم الأول (بالإنجليزية) مطلوب عند تفعيل الملف الأكاديمي.' : 'First Name (English) is required for faculty profile.'); }
                if (!lnameEn.value.trim()) { markFieldError(lnameEn); errors.push(isAr ? 'اسم العائلة (بالإنجليزية) مطلوب عند تفعيل الملف الأكاديمي.' : 'Last Name (English) is required for faculty profile.'); }
            }
            if (!emailEl.value.trim()) {
                markFieldError(emailEl);
                errors.push(isAr ? 'البريد الإلكتروني المؤسسي مطلوب.' : 'Institutional email is required.');
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailEl.value.trim())) {
                markFieldError(emailEl);
                errors.push(isAr ? 'صيغة البريد الإلكتروني غير صحيحة.' : 'Please enter a valid email address.');
            }
            if (passEl.value.trim() && passEl.value.trim().length < 6) {
                markFieldError(passEl);
                errors.push(isAr ? 'كلمة المرور الجديدة يجب أن لا تقل عن 6 أحرف.' : 'New password must be at least 6 characters.');
            }
        }

        if (errors.length > 0) {
            e.preventDefault();
            showModalValidationErrors('editModalClientError', 'editModalClientErrorList', errors);
            return false;
        }
        return true;
    }

    // ── Edit Coordinator Modal Controls ──
    function openEditCoordinatorModal(data) {
        const modal = document.getElementById('editCoordinatorModal');
        const form = document.getElementById('editCoordinatorForm');
        
        // Set dynamic action URL
        const locale = '{{ app()->getLocale() }}';
        form.action = `/${locale}/admin/coordinators/${data.deptId}`;
        document.getElementById('editDeptIdHidden').value = data.deptId || '';
        document.getElementById('editDeptNameHidden').value = data.deptName || '';
        const errBox = document.getElementById('editModalClientError');
        if (errBox) errBox.style.display = 'none';

        // Populate details header
        document.getElementById('editDeptBadgeText').textContent = data.deptName;
        document.getElementById('editCurrentNameText').textContent = data.mgrName;
        document.getElementById('editCurrentEmailText').textContent = data.email;

        // Populate individual fields identically to Add Modal
        document.getElementById('editFirstNameAr').value = data.fnameAr || '';
        document.getElementById('editLastNameAr').value = data.lnameAr || '';
        document.getElementById('editFirstNameEn').value = data.fnameEn || '';
        document.getElementById('editLastNameEn').value = data.lnameEn || '';
        document.getElementById('editEmail').value = data.email || '';
        document.getElementById('editPhone').value = data.phone || '';
        if (data.rankId) {
            document.getElementById('editAcademicRankId').value = data.rankId;
        }
        if (data.gender) {
            document.getElementById('editGender').value = data.gender;
        }
        if (data.titleAr) {
            document.getElementById('editTitleAr').value = data.titleAr;
        }
        document.getElementById('editPassword').value = '';

        const hasFaculty = !!data.hasFaculty;
        document.getElementById('editIsFaculty').checked = hasFaculty;
        document.getElementById('editCoordFacultyFields').style.display = hasFaculty ? 'flex' : 'none';

        // Reset mode to update_current
        toggleEditMode('update_current');

        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeEditCoordinatorModal() {
        document.getElementById('editCoordinatorModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    function toggleEditMode(mode) {
        document.getElementById('editModeInput').value = mode;
        const btnUpdate = document.getElementById('btnModeUpdate');
        const btnReassign = document.getElementById('btnModeReassign');
        const secUpdate = document.getElementById('secUpdateCurrent');
        const secReassign = document.getElementById('secReassignExisting');

        const firstNameAr = document.getElementById('editFirstNameAr');
        const lastNameAr = document.getElementById('editLastNameAr');
        const email = document.getElementById('editEmail');
        const selectUser = document.getElementById('editSelectUserId');

        if (mode === 'update_current') {
            secUpdate.style.display = 'grid';
            secReassign.style.display = 'none';

            btnUpdate.style.background = '#fff';
            btnUpdate.style.color = '#0284c7';
            btnUpdate.style.boxShadow = '0 2px 6px rgba(0,0,0,0.06)';

            btnReassign.style.background = 'transparent';
            btnReassign.style.color = '#64748b';
            btnReassign.style.boxShadow = 'none';

            if (firstNameAr) firstNameAr.required = true;
            if (lastNameAr) lastNameAr.required = true;
            if (email) email.required = true;
            if (selectUser) selectUser.required = false;
        } else {
            secUpdate.style.display = 'none';
            secReassign.style.display = 'block';

            btnReassign.style.background = '#fff';
            btnReassign.style.color = '#0284c7';
            btnReassign.style.boxShadow = '0 2px 6px rgba(0,0,0,0.06)';

            btnUpdate.style.background = 'transparent';
            btnUpdate.style.color = '#64748b';
            btnUpdate.style.boxShadow = 'none';

            if (firstNameAr) firstNameAr.required = false;
            if (lastNameAr) lastNameAr.required = false;
            if (email) email.required = false;
            if (selectUser) selectUser.required = true;
        }
    }

    function generateEditPass() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789!@#$%';
        let pass = 'Fajr@';
        for (let i = 0; i < 6; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('editPassword').value = pass;
    }

    // ── Delete / Unassign Modal Controls ──
    function openDeleteCoordinatorModal(deptId, deptName, mgrName, mgrEmail) {
        const modal = document.getElementById('deleteCoordinatorModal');
        const form = document.getElementById('deleteCoordinatorForm');

        const locale = '{{ app()->getLocale() }}';
        form.action = `/${locale}/admin/coordinators/${deptId}`;

        document.getElementById('deleteModalDeptName').textContent = deptName;
        document.getElementById('deleteModalCoordName').textContent = mgrName;
        document.getElementById('deleteModalCoordEmail').textContent = mgrEmail;

        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteCoordinatorModal() {
        document.getElementById('deleteCoordinatorModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Escape Key Listener to dismiss all modals
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCoordinatorModal();
            closeEditCoordinatorModal();
            closeDeleteCoordinatorModal();
        }
    });

    // Reopen modal & restore previous inputs automatically if server-side validation failed
    document.addEventListener('DOMContentLoaded', function() {
        @if($errors->any())
            const failedFormType = @json(old('_form_type'));
            if (failedFormType === 'add') {
                toggleAssignType(@json(old('assign_type', 'new')));
                openCoordinatorModal();
            } else if (failedFormType === 'edit') {
                const locale = '{{ app()->getLocale() }}';
                const deptId = @json(old('_edit_dept_id'));
                const deptName = @json(old('_edit_dept_name'));
                const form = document.getElementById('editCoordinatorForm');
                if (form && deptId) {
                    form.action = `/${locale}/admin/coordinators/${deptId}`;
                }
                if (deptName) {
                    document.getElementById('editDeptBadgeText').textContent = deptName;
                }
                document.getElementById('editFirstNameAr').value = @json(old('first_name_ar', ''));
                document.getElementById('editLastNameAr').value  = @json(old('last_name_ar', ''));
                document.getElementById('editFirstNameEn').value = @json(old('first_name_en', ''));
                document.getElementById('editLastNameEn').value  = @json(old('last_name_en', ''));
                document.getElementById('editEmail').value       = @json(old('email', ''));
                document.getElementById('editPhone').value       = @json(old('phone', ''));
                document.getElementById('editPassword').value    = '';

                const oldRank = @json(old('academic_rank_id'));
                const oldGender = @json(old('gender'));
                const oldTitle = @json(old('title_ar'));
                const oldNewUser = @json(old('new_user_id'));
                if (oldRank) document.getElementById('editAcademicRankId').value = oldRank;
                if (oldGender) document.getElementById('editGender').value = oldGender;
                if (oldTitle) document.getElementById('editTitleAr').value = oldTitle;
                if (oldNewUser) document.getElementById('editSelectUserId').value = oldNewUser;

                const isFac = @json((bool) old('is_faculty'));
                document.getElementById('editIsFaculty').checked = isFac;
                document.getElementById('editCoordFacultyFields').style.display = isFac ? 'flex' : 'none';

                toggleEditMode(@json(old('mode', 'update_current')));
                document.getElementById('editCoordinatorModal').style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        @endif
    });
</script>
@endsection
