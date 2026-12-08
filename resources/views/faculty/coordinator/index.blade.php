@extends('layouts.faculty')
@section('title', app()->getLocale() === 'ar' ? 'إدارة أساتذة البرنامج — ' . $department->name_ar : 'Program Faculty — ' . $department->name_en)

@section('content')
<div style="max-width:1440px; margin:0 auto; padding:2rem 1.25rem;">

    {{-- Flash Credentials Alert --}}
    @if(session('new_faculty_credentials'))
    @php $cred = session('new_faculty_credentials'); @endphp
    <div style="background:linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); border:2px solid #10b981; border-radius:18px; padding:1.5rem 1.75rem; margin-bottom:2rem; box-shadow:0 10px 30px rgba(16,185,129,0.15); display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1.25rem;">
        <div style="display:flex; align-items:center; gap:1rem;">
            <div style="width:52px; height:52px; border-radius:14px; background:#10b981; color:#fff; display:flex; align-items:center; justify-content:center; font-size:1.5rem; flex-shrink:0;">
                <i class="fas fa-user-check"></i>
            </div>
            <div>
                <h3 style="margin:0 0 .3rem 0; font-size:1.15rem; font-weight:900; color:#065f46;">
                    {{ app()->getLocale() === 'ar' ? 'تم إنشاء حساب عضو هيئة التدريس بنجاح!' : 'Faculty Account Created Successfully!' }}
                </h3>
                <p style="margin:0; font-size:.9rem; color:#047857; font-weight:700;">
                    {{ app()->getLocale() === 'ar' ? 'يمكن للأستاذ الآن تسجيل الدخول مباشرة إلى بوابته وتعديل ملفه عبر البيانات التالية:' : 'The faculty member can now log in and manage their profile using these credentials:' }}
                </p>
                <div style="display:flex; align-items:center; gap:1.5rem; margin-top:.75rem; flex-wrap:wrap; font-size:.92rem;">
                    <div style="background:#fff; padding:.35rem .85rem; border-radius:8px; border:1px solid #a7f3d0; color:#065f46;">
                        <strong>{{ app()->getLocale() === 'ar' ? 'الاسم:' : 'Name:' }}</strong> {{ $cred['name'] }}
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

    {{-- Header Banner --}}
    <div class="fajr-card" style="margin-bottom:2rem; background:linear-gradient(135deg, #071527 0%, #0b1f3a 50%, #0369a1 100%); color:#ffffff; padding:2rem 2.25rem; border-radius:22px; position:relative; overflow:hidden;">
        <div style="position:relative; z-index:2; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1.5rem;">
            <div>
                <div style="display:inline-flex; align-items:center; gap:.5rem; background:rgba(255,255,255,0.12); padding:.35rem .85rem; border-radius:30px; font-size:.82rem; font-weight:800; margin-bottom:.75rem; border:1px solid rgba(255,255,255,0.18);">
                    <i class="fas fa-user-tie" style="color:#38bdf8;"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'بوابة منسق البرنامج الأكاديمي' : 'Academic Program Coordinator Portal' }}</span>
                    <span>·</span>
                    <span style="color:#fde047;">{{ $department->college?->name_ar }}</span>
                </div>
                <h1 style="font-size:1.85rem; font-weight:900; margin:0 0 .5rem 0; color:#ffffff;">
                    {{ $department->name_ar }}
                </h1>
                <p style="color:#cbd5e1; font-size:.95rem; margin:0; max-width:680px; line-height:1.6;">
                    {{ app()->getLocale() === 'ar'
                        ? 'إدارة أعضاء هيئة التدريس التابعين للبرنامج، إضافة حسابات جديدة، وتمكين الأساتذة من تسجيل الدخول وإدارة ملفاتهم الأكاديمية ونشر أبحاثهم.'
                        : 'Manage program faculty members, create accounts, and enable faculty to log in and manage their academic profiles.' }}
                </p>
            </div>

            <div>
                <button type="button" onclick="openAddMemberModal()" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; font-weight:900; font-size:.95rem; padding:.85rem 2rem; border-radius:14px; border:none; box-shadow:0 8px 24px rgba(2,132,199,0.4); cursor:pointer; display:inline-flex; align-items:center; gap:.65rem; transition:all .2s;">
                    <i class="fas fa-user-plus" style="font-size:1.1rem;"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'إضافة عضو هيئة تدريس للبرنامج' : 'Add Program Faculty Member' }}</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Filter and Search Bar --}}
    <div class="fajr-card" style="margin-bottom:1.5rem; padding:1.25rem 1.5rem; border-radius:18px;">
        <form method="GET" action="{{ route('faculty.coordinator.members', ['locale' => app()->getLocale()]) }}" style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
            <div style="flex:1; min-width:260px; position:relative;">
                <i class="fas fa-search" style="position:absolute; {{ app()->getLocale() === 'ar' ? 'right:14px' : 'left:14px' }}; top:14px; color:#94a3b8;"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ app()->getLocale() === 'ar' ? 'البحث بالاسم أو البريد الإلكتروني...' : 'Search by name or email...' }}" class="form-control" style="border-radius:12px; padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:2.4rem; height:44px;">
            </div>

            <div style="display:flex; align-items:center; gap:.75rem; flex-wrap:wrap;">
                <select name="rank" class="form-control" style="border-radius:12px; height:44px; min-width:180px;" onchange="this.form.submit()">
                    <option value="">{{ app()->getLocale() === 'ar' ? '— جميع الرتب الأكاديمية —' : '— All Academic Ranks —' }}</option>
                    @foreach($ranks as $r)
                        <option value="{{ $r->id }}" {{ request('rank') == $r->id ? 'selected' : '' }}>{{ $r->name_ar }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn" style="background:#0b1f3a; color:#fff; border-radius:12px; height:44px; padding:0 1.25rem; font-weight:800; border:none; cursor:pointer;">
                    <i class="fas fa-filter"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'تصفية' : 'Filter' }}</span>
                </button>

                @if(request()->hasAny(['search', 'rank']))
                <a href="{{ route('faculty.coordinator.members', ['locale' => app()->getLocale()]) }}" class="btn btn-outline" style="border-radius:12px; height:44px; padding:0 1rem; display:inline-flex; align-items:center;">
                    {{ app()->getLocale() === 'ar' ? 'إعادة تعيين' : 'Reset' }}
                </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Members Table Card --}}
    <div class="fajr-card" style="border-radius:20px; overflow:hidden;">
        <div class="fajr-card-header" style="padding:1.25rem 1.75rem; display:flex; align-items:center; justify-content:space-between;">
            <h2 style="font-size:1.1rem; font-weight:900; color:var(--primary-navy); margin:0; display:flex; align-items:center; gap:.5rem;">
                <i class="fas fa-users" style="color:#0284c7;"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس بالبرنامج' : 'Program Faculty Members' }}</span>
                <span style="background:#e0f2fe; color:#0369a1; font-size:.82rem; font-weight:800; padding:.2rem .65rem; border-radius:12px; margin-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:.5rem;">
                    {{ $members->total() }} {{ app()->getLocale() === 'ar' ? 'أستاذ' : 'Members' }}
                </span>
            </h2>
        </div>

        <div class="desktop-table-wrap" style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:{{ app()->getLocale() === 'ar' ? 'right' : 'left' }};">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:1.5px solid #e2e8f0; color:#475569; font-size:.84rem; font-weight:800;">
                        <th style="padding:1rem 1.5rem;">{{ app()->getLocale() === 'ar' ? 'عضو هيئة التدريس' : 'Faculty Member' }}</th>
                        <th style="padding:1rem 1.5rem;">{{ app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية' : 'Rank' }}</th>
                        <th style="padding:1rem 1.5rem;">{{ app()->getLocale() === 'ar' ? 'التخصص الدقيق' : 'Specialization' }}</th>
                        <th style="padding:1rem 1.5rem;">{{ app()->getLocale() === 'ar' ? 'البريد المؤسسي' : 'Institutional Email' }}</th>
                        <th style="padding:1rem 1.5rem; text-align:center;">{{ app()->getLocale() === 'ar' ? 'حالة الملف' : 'Profile Status' }}</th>
                        <th style="padding:1rem 1.5rem; text-align:center;">{{ app()->getLocale() === 'ar' ? 'الملف العام' : 'Public Profile' }}</th>
                    </tr>
                </thead>
                <tbody style="font-size:.92rem;">
                    @forelse($members as $m)
                    <tr style="border-bottom:1px solid #f1f5f9; transition:background .15s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#ffffff'">
                        <td style="padding:1.15rem 1.5rem;">
                            <div style="display:flex; align-items:center; gap:.85rem;">
                                @if($m->photo_path)
                                    <img src="{{ Storage::url($m->photo_path) }}" alt="" style="width:44px; height:44px; border-radius:50%; object-fit:cover; border:2px solid #0284c7;">
                                @else
                                    <div style="width:44px; height:44px; border-radius:50%; background:var(--primary-navy); color:var(--primary-gold); display:flex; align-items:center; justify-content:center; font-weight:900; font-size:1rem; flex-shrink:0;">
                                        {{ Str::upper(Str::substr($m->first_name_ar ?: 'ف', 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div style="font-weight:900; color:var(--primary-navy); font-size:1rem;">
                                        {{ $m->title_ar }} {{ $m->full_name_ar }}
                                    </div>
                                    <div style="font-size:.8rem; color:#64748b;" dir="ltr">
                                        {{ $m->title_en }} {{ $m->full_name_en }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td style="padding:1.15rem 1.5rem;">
                            <span style="font-weight:800; color:#0f172a; background:#f1f5f9; padding:.3rem .75rem; border-radius:8px; font-size:.85rem;">
                                {{ $m->academicRank?->name_ar }}
                            </span>
                        </td>

                        <td style="padding:1.15rem 1.5rem;">
                            <span style="color:#334155; font-weight:700;">
                                {{ $m->specialization?->name_ar ?: ($m->sub_specialization_ar ?: '—') }}
                            </span>
                        </td>

                        <td style="padding:1.15rem 1.5rem;">
                            <div dir="ltr" style="font-size:.88rem; color:#0284c7; font-weight:700;">
                                <i class="fas fa-envelope" style="margin-right:4px;"></i> {{ $m->institutional_email }}
                            </div>
                            @if($m->phone)
                            <div dir="ltr" style="font-size:.8rem; color:#64748b; margin-top:2px;">
                                <i class="fas fa-phone" style="margin-right:4px;"></i> {{ $m->phone }}
                            </div>
                            @endif
                        </td>

                        <td style="padding:1.15rem 1.5rem; text-align:center;">
                            @if($m->profile_status === 'published' || $m->profile_status === 'approved')
                                <span style="display:inline-flex; align-items:center; gap:.35rem; background:#ecfdf5; color:#059669; font-weight:800; font-size:.8rem; padding:.3rem .75rem; border-radius:20px; border:1px solid #a7f3d0;">
                                    <i class="fas fa-circle-check"></i>
                                    <span>{{ app()->getLocale() === 'ar' ? 'منشور ومعتمد' : 'Published' }}</span>
                                </span>
                            @else
                                <span style="display:inline-flex; align-items:center; gap:.35rem; background:#fffbeb; color:#d97706; font-weight:800; font-size:.8rem; padding:.3rem .75rem; border-radius:20px; border:1px solid #fde68a;">
                                    <i class="fas fa-clock"></i>
                                    <span>{{ app()->getLocale() === 'ar' ? 'قيد التحديث' : 'In Review' }}</span>
                                </span>
                            @endif
                        </td>

                        <td style="padding:1.15rem 1.5rem; text-align:center;">
                            <a href="{{ route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $m->slug]) }}" target="_blank" class="btn btn-outline btn-sm" style="border-radius:10px; font-weight:700; padding:.4rem .8rem; font-size:.82rem;">
                                <i class="fas fa-external-link-alt"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'معاينة' : 'Preview' }}</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="padding:3.5rem; text-align:center; color:#64748b;">
                            <i class="fas fa-users-slash" style="font-size:2.5rem; color:#cbd5e1; margin-bottom:.75rem; display:block;"></i>
                            <div style="font-weight:800; font-size:1.1rem; color:var(--primary-navy);">{{ app()->getLocale() === 'ar' ? 'لا يوجد أعضاء هيئة تدريس مسجلين بهذا البحث' : 'No faculty members found.' }}</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards View --}}
        <div class="mobile-cards-list">
            @forelse($members as $m)
            <div class="m-card">
                <div class="m-card-header">
                    <div style="display:flex; align-items:center; gap:.75rem;">
                        @if($m->photo_path)
                            <img src="{{ Storage::url($m->photo_path) }}" alt="" style="width:42px; height:42px; border-radius:50%; object-fit:cover; border:2px solid #0284c7;">
                        @else
                            <div style="width:42px; height:42px; border-radius:50%; background:var(--primary-navy); color:var(--primary-gold); display:flex; align-items:center; justify-content:center; font-weight:900; font-size:.95rem; flex-shrink:0;">
                                {{ Str::upper(Str::substr($m->first_name_ar ?: 'ف', 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <div class="m-card-title">{{ $m->title_ar }} {{ $m->full_name_ar }}</div>
                            <div class="m-card-sub" dir="ltr">{{ $m->title_en }} {{ $m->full_name_en }}</div>
                        </div>
                    </div>
                    @if($m->profile_status === 'published' || $m->profile_status === 'approved')
                        <span style="background:#ecfdf5; color:#059669; font-weight:800; font-size:.75rem; padding:.25rem .6rem; border-radius:20px; border:1px solid #a7f3d0; flex-shrink:0;">
                            {{ app()->getLocale() === 'ar' ? 'منشور' : 'Published' }}
                        </span>
                    @else
                        <span style="background:#fffbeb; color:#d97706; font-weight:800; font-size:.75rem; padding:.25rem .6rem; border-radius:20px; border:1px solid #fde68a; flex-shrink:0;">
                            {{ app()->getLocale() === 'ar' ? 'قيد التحديث' : 'In Review' }}
                        </span>
                    @endif
                </div>
                <div class="m-card-body">
                    <div class="m-card-row">
                        <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'الرتبة:' : 'Rank:' }}</span>
                        <span class="m-card-val">{{ $m->academicRank?->name_ar }}</span>
                    </div>
                    <div class="m-card-row">
                        <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'التخصص:' : 'Spec:' }}</span>
                        <span class="m-card-val">{{ $m->specialization?->name_ar ?: ($m->sub_specialization_ar ?: '—') }}</span>
                    </div>
                    <div class="m-card-row">
                        <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'البريد:' : 'Email:' }}</span>
                        <span class="m-card-val" dir="ltr" style="color:#0284c7; font-size:.78rem;">{{ $m->institutional_email }}</span>
                    </div>
                </div>
                <div class="m-card-footer">
                    <a href="{{ route('public.faculty.show', ['locale' => app()->getLocale(), 'slug' => $m->slug]) }}" target="_blank" class="btn btn-outline btn-sm" style="border-radius:10px; font-weight:700; padding:.45rem .9rem; font-size:.82rem;">
                        <i class="fas fa-external-link-alt"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'معاينة الملف العام' : 'Preview' }}</span>
                    </a>
                </div>
            </div>
            @empty
            <div style="padding:2.5rem; text-align:center; color:#64748b;">
                {{ app()->getLocale() === 'ar' ? 'لا يوجد أعضاء هيئة تدريس مسجلين بهذا البحث' : 'No faculty members found.' }}
            </div>
            @endforelse
        </div>

        @if($members->hasPages())
        <div style="padding:1.25rem 1.75rem; border-top:1px solid #f1f5f9;">
            {{ $members->links() }}
        </div>
        @endif
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════════
     MODAL: Add New Faculty Member to this Academic Program
     ══════════════════════════════════════════════════════════════════════ --}}
<div id="addMemberModal" style="display:none; position:fixed; inset:0; z-index:99999; background:rgba(7, 21, 39, 0.75); backdrop-filter:blur(8px); align-items:center; justify-content:center; padding:1.25rem;">
    <div style="background:#ffffff; border-radius:24px; max-width:640px; width:100%; box-shadow:0 25px 60px rgba(0,0,0,0.35); border:1.5px solid #e2e8f0; overflow:hidden; position:relative; max-height:92vh; overflow-y:auto;">
        
        {{-- Close Button --}}
        <button type="button" onclick="closeAddMemberModal()" style="position:absolute; top:18px; {{ app()->getLocale() === 'ar' ? 'left:18px' : 'right:18px' }}; width:36px; height:36px; border-radius:50%; background:#f1f5f9; border:none; color:#64748b; font-size:1.25rem; cursor:pointer; display:flex; align-items:center; justify-content:center;">&times;</button>

        {{-- Top Accent Bar --}}
        <div style="height:6px; background:linear-gradient(90deg, #0284c7 0%, #0369a1 100%);"></div>

        <form method="POST" action="{{ route('faculty.coordinator.members.store', ['locale' => app()->getLocale()]) }}" style="padding:2rem;">
            @csrf

            <div style="margin-bottom:1.5rem;">
                <div style="display:inline-flex; align-items:center; gap:.4rem; background:#e0f2fe; color:#0369a1; padding:.25rem .75rem; border-radius:20px; font-size:.78rem; font-weight:800; margin-bottom:.5rem;">
                    <i class="fas fa-graduation-cap"></i>
                    <span>{{ $department->name_ar }}</span>
                </div>
                <h3 style="font-size:1.35rem; font-weight:900; color:var(--primary-navy); margin:0 0 .35rem 0;">
                    {{ app()->getLocale() === 'ar' ? 'إضافة عضو هيئة تدريس جديد للبرنامج' : 'Add New Program Faculty Member' }}
                </h3>
                <p style="color:#64748b; font-size:.88rem; margin:0;">
                    {{ app()->getLocale() === 'ar' ? 'سيتم إنشاء حساب للأستاذ في هذا البرنامج، ويمكنه الدخول فوراً بالبريد وكلمة المرور المسجلة.' : 'Account will be created in this program with instant login capability.' }}
                </p>
            </div>

            {{-- 1. Arabic Name --}}
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem;">
                <div>
                    <label style="display:block; font-size:.82rem; font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        {{ app()->getLocale() === 'ar' ? 'الاسم الأول (بالعربية) *' : 'First Name (Arabic) *' }}
                    </label>
                    <input type="text" name="first_name_ar" required placeholder="مثال: طارق" class="form-control" style="border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:.82rem; font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        {{ app()->getLocale() === 'ar' ? 'اسم العائلة (بالعربية) *' : 'Last Name (Arabic) *' }}
                    </label>
                    <input type="text" name="last_name_ar" required placeholder="مثال: عمر" class="form-control" style="border-radius:10px;">
                </div>
            </div>

            {{-- 2. English Name --}}
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem;">
                <div>
                    <label style="display:block; font-size:.82rem; font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        {{ app()->getLocale() === 'ar' ? 'First Name (English) *' : 'First Name (English) *' }}
                    </label>
                    <input type="text" name="first_name_en" required placeholder="e.g. Tariq" dir="ltr" class="form-control" style="border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:.82rem; font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        {{ app()->getLocale() === 'ar' ? 'Last Name (English) *' : 'Last Name (English) *' }}
                    </label>
                    <input type="text" name="last_name_en" required placeholder="e.g. Omer" dir="ltr" class="form-control" style="border-radius:10px;">
                </div>
            </div>

            {{-- 3. Institutional Email & Password --}}
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem;">
                <div>
                    <label style="display:block; font-size:.82rem; font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        {{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني المؤسسي *' : 'Institutional Email *' }}
                    </label>
                    <input type="email" name="email" required placeholder="faculty@fajr.edu.sd" dir="ltr" class="form-control" style="border-radius:10px;">
                </div>
                <div>
                    <label style="display:block; font-size:.82rem; font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        {{ app()->getLocale() === 'ar' ? 'كلمة المرور للدخول *' : 'Password *' }}
                    </label>
                    <div style="position:relative;">
                        <input type="text" id="facultyPassInput" name="password" required value="Fajr@{{ date('Y') }}" dir="ltr" class="form-control" style="border-radius:10px; padding-left:2.5rem;">
                        <button type="button" onclick="generateFacultyPass()" style="position:absolute; left:8px; top:10px; background:none; border:none; color:#0284c7; cursor:pointer;" title="{{ app()->getLocale() === 'ar' ? 'توليد كلمة سر جديدة' : 'Generate new' }}">
                            <i class="fas fa-arrows-rotate"></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- 4. Academic Rank & Specialization --}}
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem;">
                <div>
                    <label style="display:block; font-size:.82rem; font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        {{ app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية *' : 'Academic Rank *' }}
                    </label>
                    <select name="academic_rank_id" required class="form-control" style="border-radius:10px;">
                        @foreach($ranks as $r)
                            <option value="{{ $r->id }}">{{ $r->name_ar }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:.82rem; font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        {{ app()->getLocale() === 'ar' ? 'التخصص الدقيق بالبرنامج' : 'Specialization' }}
                    </label>
                    <select name="specialization_id" class="form-control" style="border-radius:10px;">
                        <option value="">{{ app()->getLocale() === 'ar' ? '— بدون تخصص —' : '— No Specialization —' }}</option>
                        @foreach($specializations as $sp)
                            <option value="{{ $sp->id }}">
                                {{ app()->getLocale() === 'ar' ? $sp->name_ar : $sp->name_en }}
                                @if($sp->department) ({{ app()->getLocale() === 'ar' ? $sp->department->name_ar : $sp->department->code }}) @endif
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- 5. Title, Gender & Phone --}}
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:1rem; margin-bottom:1.5rem;">
                <div>
                    <label style="display:block; font-size:.82rem; font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        {{ app()->getLocale() === 'ar' ? 'اللقب' : 'Title' }}
                    </label>
                    <select name="title_ar" class="form-control" style="border-radius:10px;">
                        <option value="د.">د.</option>
                        <option value="أ.د.">أ.د.</option>
                        <option value="أ.">أ.</option>
                        <option value="م.">م.</option>
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:.82rem; font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        {{ app()->getLocale() === 'ar' ? 'النوع *' : 'Gender *' }}
                    </label>
                    <select name="gender" required class="form-control" style="border-radius:10px;">
                        <option value="male">{{ app()->getLocale() === 'ar' ? 'ذكر' : 'Male' }}</option>
                        <option value="female">{{ app()->getLocale() === 'ar' ? 'أنثى' : 'Female' }}</option>
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:.82rem; font-weight:800; color:#1e293b; margin-bottom:.35rem;">
                        {{ app()->getLocale() === 'ar' ? 'الهاتف' : 'Phone' }}
                    </label>
                    <input type="text" name="phone" placeholder="+249..." dir="ltr" class="form-control" style="border-radius:10px;">
                </div>
            </div>

            {{-- Action Buttons --}}
            <div style="display:flex; align-items:center; justify-content:flex-end; gap:.75rem; padding-top:1rem; border-top:1px solid #f1f5f9;">
                <button type="button" onclick="closeAddMemberModal()" class="btn btn-outline" style="border-radius:12px; padding:.75rem 1.6rem; font-weight:800;">
                    {{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}
                </button>
                <button type="submit" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; font-weight:900; font-size:.95rem; padding:.8rem 2rem; border-radius:12px; border:none; box-shadow:0 6px 18px rgba(2,132,199,0.35); cursor:pointer; display:inline-flex; align-items:center; gap:.5rem;">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'إضافة العضو وتفعيل الحساب' : 'Create & Activate Account' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddMemberModal() {
        document.getElementById('addMemberModal').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeAddMemberModal() {
        document.getElementById('addMemberModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    function generateFacultyPass() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789!@#$%';
        let pass = 'Fajr@';
        for (let i = 0; i < 6; i++) {
            pass += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('facultyPassInput').value = pass;
    }
</script>
@endsection
