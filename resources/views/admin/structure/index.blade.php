@extends('layouts.admin')
@section('title', app()->getLocale() === 'ar' ? 'إدارة الهيكل الأكاديمي' : 'Academic Structure Management')
@section('page-title', app()->getLocale() === 'ar' ? 'الهيكل الأكاديمي والبرامج' : 'Academic Structure & Programs')

@push('styles')
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        corePlugins: {
            preflight: false,
        }
    }
</script>
<link rel="stylesheet" href="{{ asset('css/admin-structure.css') }}">
@endpush

@section('content')

@php
    $currentTab = request('tab', 'programs');
@endphp

{{-- Alerts --}}
@if(session('success'))
<div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:1.15rem 1.5rem; border-radius:14px; margin-bottom:1.75rem; display:flex; align-items:center; gap:.85rem; box-shadow:0 3px 10px rgba(16,185,129,0.08);">
    <i class="fas fa-check-circle" style="font-size:1.35rem; color:#059669;"></i>
    <span style="font-weight:800; font-size:.98rem;">{{ session('success') }}</span>
</div>
@endif

@if(session('error'))
<div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:1.15rem 1.5rem; border-radius:14px; margin-bottom:1.75rem; display:flex; align-items:center; gap:.85rem; box-shadow:0 3px 10px rgba(239,68,68,0.08);">
    <i class="fas fa-exclamation-circle" style="font-size:1.35rem; color:#dc2626;"></i>
    <span style="font-weight:800; font-size:.98rem;">{{ session('error') }}</span>
</div>
@endif

@if($errors->any())
<div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:1.15rem 1.5rem; border-radius:14px; margin-bottom:1.75rem;">
    <div style="font-weight:800; font-size:1rem; margin-bottom:.5rem; display:flex; align-items:center; gap:.5rem;">
        <i class="fas fa-exclamation-triangle"></i>
        <span>{{ app()->getLocale() === 'ar' ? 'يرجى مراجعة وتصحيح الحقول التالية:' : 'Please correct the following errors:' }}</span>
    </div>
    <ul style="margin:0; padding-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }}:1.25rem; font-size:.92rem;">
        @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- ── Modern Tab Navigation Bar ── --}}
<div style="background:#ffffff; border:1px solid var(--gray-200); border-radius:18px; padding:.6rem; margin-bottom:2rem; display:flex; gap:.65rem; flex-wrap:wrap; box-shadow:0 3px 12px rgba(0,0,0,0.03);">
    <a href="{{ route('admin.structure.index', ['locale' => app()->getLocale(), 'tab' => 'programs']) }}"
       class="tab-btn {{ $currentTab === 'programs' ? 'active' : '' }}"
       style="flex:1; min-width:200px; display:flex; align-items:center; justify-content:center; gap:.75rem; padding:.85rem 1.5rem; border-radius:14px; font-weight:800; font-size:.98rem; text-decoration:none; color:var(--gray-600); background:{{ $currentTab === 'programs' ? 'var(--navy)' : 'transparent' }}; transition:all .2s ease;">
        <i class="fas fa-graduation-cap" style="color:{{ $currentTab === 'programs' ? '#ffffff' : '#0284c7' }}; font-size:1.2rem;"></i>
        <span>{{ app()->getLocale() === 'ar' ? 'البرامج الأكاديمية' : 'Academic Programs' }}</span>
        <span style="background:{{ $currentTab === 'programs' ? 'rgba(255,255,255,0.25)' : '#e0f2fe' }}; color:{{ $currentTab === 'programs' ? '#ffffff' : '#0369a1' }}; font-size:.82rem; padding:.2rem .65rem; border-radius:20px; font-weight:800;">
            {{ $departments->count() }}
        </span>
    </a>

    <a href="{{ route('admin.structure.index', ['locale' => app()->getLocale(), 'tab' => 'ranks']) }}"
       class="tab-btn {{ $currentTab === 'ranks' ? 'active' : '' }}"
       style="flex:1; min-width:200px; display:flex; align-items:center; justify-content:center; gap:.75rem; padding:.85rem 1.5rem; border-radius:14px; font-weight:800; font-size:.98rem; text-decoration:none; color:var(--gray-600); background:{{ $currentTab === 'ranks' ? 'var(--navy)' : 'transparent' }}; transition:all .2s ease;">
        <i class="fas fa-award" style="color:{{ $currentTab === 'ranks' ? '#ffffff' : '#0284c7' }}; font-size:1.2rem;"></i>
        <span>{{ app()->getLocale() === 'ar' ? 'الرتب الأكاديمية' : 'Academic Ranks' }}</span>
        <span style="background:{{ $currentTab === 'ranks' ? 'rgba(255,255,255,0.25)' : '#e0f2fe' }}; color:{{ $currentTab === 'ranks' ? '#ffffff' : '#0369a1' }}; font-size:.82rem; padding:.2rem .65rem; border-radius:20px; font-weight:800;">
            {{ $academicRanks->count() }}
        </span>
    </a>

    <a href="{{ route('admin.structure.index', ['locale' => app()->getLocale(), 'tab' => 'specializations']) }}"
       class="tab-btn {{ $currentTab === 'specializations' ? 'active' : '' }}"
       style="flex:1; min-width:200px; display:flex; align-items:center; justify-content:center; gap:.75rem; padding:.85rem 1.5rem; border-radius:14px; font-weight:800; font-size:.98rem; text-decoration:none; color:var(--gray-600); background:{{ $currentTab === 'specializations' ? 'var(--navy)' : 'transparent' }}; transition:all .2s ease;">
        <i class="fas fa-microscope" style="color:{{ $currentTab === 'specializations' ? '#ffffff' : '#0284c7' }}; font-size:1.2rem;"></i>
        <span>{{ app()->getLocale() === 'ar' ? 'التخصصات الدقيقة' : 'Specializations' }}</span>
        <span style="background:{{ $currentTab === 'specializations' ? 'rgba(255,255,255,0.25)' : '#e0f2fe' }}; color:{{ $currentTab === 'specializations' ? '#ffffff' : '#0369a1' }}; font-size:.82rem; padding:.2rem .65rem; border-radius:20px; font-weight:800;">
            {{ $specializations->count() }}
        </span>
    </a>
</div>

{{-- ════════════════════════════════════════════════════════════════════════ --}}
{{-- ── TAB 1: ACADEMIC PROGRAMS (DEPARTMENTS) CRUD ── --}}
{{-- ════════════════════════════════════════════════════════════════════════ --}}
@if($currentTab === 'programs')
<div class="card" style="border-radius:18px; border:1px solid var(--gray-200); background:#fff; box-shadow:0 4px 20px rgba(15,23,42,0.05);">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1.25rem; padding:1.5rem 2rem; border-bottom:1px solid var(--gray-200);">
        <div>
            <h2 style="font-size:1.25rem; font-weight:900; color:var(--navy); margin:0 0 .3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-graduation-cap" style="color:var(--gold);"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'قائمة البرامج الأكاديمية' : 'Academic Programs' }}</span>
            </h2>
            <p style="font-size:.88rem; color:var(--gray-500); margin:0;">
                {{ app()->getLocale() === 'ar' ? 'إدارة وتعديل وحذف البرامج والتخصصات المعتمدة في الكلية' : 'Manage academic programs, departments, and course curricula' }}
            </p>
        </div>
        <button type="button" onclick="openAddProgramModal()" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#fff; font-weight:800; padding:.75rem 1.6rem; border-radius:12px; font-size:.95rem; display:inline-flex; align-items:center; gap:.6rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); transition:all .2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-plus-circle" style="color:#ffffff; font-size:1.1rem;"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'إضافة برنامج أكاديمي جديد' : 'Add New Program' }}</span>
        </button>
    </div>

    <div class="desktop-table-wrap" style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1.5px solid var(--gray-200);">
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;">{{ app()->getLocale() === 'ar' ? 'اسم البرنامج الأكاديمي' : 'Program Name' }}</th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;">{{ app()->getLocale() === 'ar' ? 'الكود التعريفي' : 'Code' }}</th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;">{{ app()->getLocale() === 'ar' ? 'التخصصات التابعة' : 'Specializations' }}</th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem; text-align:center;">{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس' : 'Faculty Count' }}</th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem; text-align:center;">{{ app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($departments as $dept)
                <tr style="border-bottom:1px solid var(--gray-100); transition:background .15s ease;">
                    <td style="padding:1.15rem 1.5rem;">
                        <div style="font-weight:900; color:var(--navy); font-size:1rem;">{{ $dept->name_ar }}</div>
                        <div style="font-size:.84rem; color:var(--gray-500); margin-top:.2rem;">{{ $dept->name_en }}</div>
                    </td>
                    <td style="padding:1.15rem 1.5rem;">
                        <span style="background:#eff6ff; color:#1d4ed8; font-weight:800; font-size:.86rem; padding:.35rem .85rem; border-radius:8px; border:1.5px solid #bfdbfe; display:inline-block;">
                            {{ $dept->code }}
                        </span>
                    </td>
                    <td style="padding:1.15rem 1.5rem; font-size:.92rem; color:var(--gray-700);">
                        <span style="font-weight:800; color:var(--navy);">{{ $dept->specializations_count ?? 0 }}</span> {{ app()->getLocale() === 'ar' ? 'تخصص' : 'specs' }}
                    </td>
                    <td style="padding:1.15rem 1.5rem; text-align:center;">
                        <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:.45rem .95rem; font-weight:800; font-size:.86rem;">
                            {{ $dept->faculty_members_count ?? 0 }} {{ app()->getLocale() === 'ar' ? 'عضو' : 'members' }}
                        </span>
                    </td>
                    <td style="padding:1.15rem 1.5rem; text-align:center;">
                        <div style="display:flex; justify-content:center; gap:.6rem;">
                            <button type="button"
                                onclick="openEditProgramModal({{ $dept->id }}, '{{ addslashes($dept->name_ar) }}', '{{ addslashes($dept->name_en) }}', '{{ addslashes($dept->code) }}', '{{ addslashes($dept->description_ar ?? '') }}', '{{ addslashes($dept->description_en ?? '') }}')"
                                class="btn" style="background:#eff6ff; color:#1d4ed8; border:1.5px solid #bfdbfe; padding:.45rem .95rem; border-radius:10px; font-weight:800; font-size:.85rem;">
                                <i class="fas fa-edit"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}</span>
                            </button>
                            <button type="button"
                                onclick="openDeleteModal('{{ route('admin.structure.department.destroy', ['locale' => app()->getLocale(), 'id' => $dept->id]) }}', '{{ addslashes($dept->name_ar) }}')"
                                class="btn" style="background:#fef2f2; color:#dc2626; border:1.5px solid #fecaca; padding:.45rem .95rem; border-radius:10px; font-weight:800; font-size:.85rem;">
                                <i class="fas fa-trash-alt"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding:3.5rem; color:var(--gray-400);">
                        {{ app()->getLocale() === 'ar' ? 'لا توجد برامج أكاديمية مسجلة' : 'No academic programs found' }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Cards: Programs --}}
    <div class="mobile-cards-list">
        @forelse($departments as $dept)
        <div class="m-card">
            <div class="m-card-header">
                <div>
                    <div class="m-card-title">{{ $dept->name_ar }}</div>
                    <div class="m-card-sub" dir="ltr">{{ $dept->name_en }}</div>
                </div>
                <span style="background:#eff6ff; color:#1d4ed8; font-weight:800; font-size:.78rem; padding:.25rem .65rem; border-radius:8px; border:1px solid #bfdbfe; flex-shrink:0;">
                    {{ $dept->code }}
                </span>
            </div>
            <div class="m-card-body">
                <div class="m-card-row">
                    <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'التخصصات:' : 'Specializations:' }}</span>
                    <span class="m-card-val">{{ $dept->specializations_count ?? 0 }} {{ app()->getLocale() === 'ar' ? 'تخصص' : 'specs' }}</span>
                </div>
                <div class="m-card-row">
                    <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'أعضاء التدريس:' : 'Faculty:' }}</span>
                    <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:.25rem .65rem; font-weight:800; font-size:.78rem;">
                        {{ $dept->faculty_members_count ?? 0 }} {{ app()->getLocale() === 'ar' ? 'عضو' : 'members' }}
                    </span>
                </div>
            </div>
            <div class="m-card-footer">
                <button type="button" onclick="openEditProgramModal({{ $dept->id }}, '{{ addslashes($dept->name_ar) }}', '{{ addslashes($dept->name_en) }}', '{{ addslashes($dept->code) }}', '{{ addslashes($dept->description_ar ?? '') }}', '{{ addslashes($dept->description_en ?? '') }}')" class="btn" style="background:#eff6ff; color:#1d4ed8; border:1.5px solid #bfdbfe; padding:.45rem .9rem; border-radius:10px; font-weight:800; font-size:.82rem;">
                    <i class="fas fa-edit"></i> <span>{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}</span>
                </button>
                <button type="button" onclick="openDeleteModal('{{ route('admin.structure.department.destroy', ['locale' => app()->getLocale(), 'id' => $dept->id]) }}', '{{ addslashes($dept->name_ar) }}')" class="btn" style="background:#fef2f2; color:#dc2626; border:1.5px solid #fecaca; padding:.45rem .9rem; border-radius:10px; font-weight:800; font-size:.82rem;">
                    <i class="fas fa-trash-alt"></i> <span>{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}</span>
                </button>
            </div>
        </div>
        @empty
        <div style="text-align:center; padding:2.5rem; color:var(--gray-400);">
            {{ app()->getLocale() === 'ar' ? 'لا توجد برامج أكاديمية مسجلة' : 'No academic programs found' }}
        </div>
        @endforelse
    </div>
</div>
@endif

{{-- ════════════════════════════════════════════════════════════════════════ --}}
{{-- ── TAB 2: ACADEMIC RANKS CRUD ── --}}
{{-- ════════════════════════════════════════════════════════════════════════ --}}
@if($currentTab === 'ranks')
<div class="card" style="border-radius:18px; border:1px solid var(--gray-200); background:#fff; box-shadow:0 4px 20px rgba(15,23,42,0.05);">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1.25rem; padding:1.5rem 2rem; border-bottom:1px solid var(--gray-200);">
        <div>
            <h2 style="font-size:1.25rem; font-weight:900; color:var(--navy); margin:0 0 .3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-award" style="color:var(--gold);"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'قائمة الرتب الأكاديمية' : 'Academic Ranks' }}</span>
            </h2>
            <p style="font-size:.88rem; color:var(--gray-500); margin:0;">
                {{ app()->getLocale() === 'ar' ? 'إدارة الترتيب والمسميات الرسمية لأعضاء هيئة التدريس (بروفيسور، مشارك، مساعد...)' : 'Manage academic titles, ranks, and hierarchy order' }}
            </p>
        </div>
        <button type="button" onclick="openAddRankModal()" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#fff; font-weight:800; padding:.75rem 1.6rem; border-radius:12px; font-size:.95rem; display:inline-flex; align-items:center; gap:.6rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); transition:all .2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-plus-circle" style="color:#ffffff; font-size:1.1rem;"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'إضافة رتبة أكاديمية جديدة' : 'Add New Rank' }}</span>
        </button>
    </div>

    <div class="desktop-table-wrap" style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1.5px solid var(--gray-200);">
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;">{{ app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية (عربي)' : 'Rank (Arabic)' }}</th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;">{{ app()->getLocale() === 'ar' ? 'الرتبة الأكاديمية (إنجليزي)' : 'Rank (English)' }}</th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem; text-align:center;">{{ app()->getLocale() === 'ar' ? 'المستوى الترتيبي' : 'Order Level' }}</th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem; text-align:center;">{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس' : 'Faculty Count' }}</th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem; text-align:center;">{{ app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($academicRanks as $rank)
                <tr style="border-bottom:1px solid var(--gray-100); transition:background .15s ease;">
                    <td style="padding:1.15rem 1.5rem; font-weight:900; color:var(--navy); font-size:1rem;">
                        {{ $rank->name_ar }}
                    </td>
                    <td style="padding:1.15rem 1.5rem; font-size:.92rem; color:var(--gray-600); font-weight:700;">
                        {{ $rank->name_en }}
                    </td>
                    <td style="padding:1.15rem 1.5rem; text-align:center;">
                        <span style="background:#f1f5f9; color:var(--navy); font-weight:900; font-size:.88rem; padding:.35rem .85rem; border-radius:8px; border:1.5px solid #cbd5e1;">
                            {{ $rank->order_level }}
                        </span>
                    </td>
                    <td style="padding:1.15rem 1.5rem; text-align:center;">
                        <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:.45rem .95rem; font-weight:800; font-size:.86rem;">
                            {{ $rank->faculty_members_count ?? 0 }} {{ app()->getLocale() === 'ar' ? 'عضو' : 'members' }}
                        </span>
                    </td>
                    <td style="padding:1.15rem 1.5rem; text-align:center;">
                        <div style="display:flex; justify-content:center; gap:.6rem;">
                            <button type="button"
                                onclick="openEditRankModal({{ $rank->id }}, '{{ addslashes($rank->name_ar) }}', '{{ addslashes($rank->name_en) }}', {{ $rank->order_level }})"
                                class="btn" style="background:#eff6ff; color:#1d4ed8; border:1.5px solid #bfdbfe; padding:.45rem .95rem; border-radius:10px; font-weight:800; font-size:.85rem;">
                                <i class="fas fa-edit"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}</span>
                            </button>
                            <button type="button"
                                onclick="openDeleteModal('{{ route('admin.structure.rank.destroy', ['locale' => app()->getLocale(), 'id' => $rank->id]) }}', '{{ addslashes($rank->name_ar) }}')"
                                class="btn" style="background:#fef2f2; color:#dc2626; border:1.5px solid #fecaca; padding:.45rem .95rem; border-radius:10px; font-weight:800; font-size:.85rem;">
                                <i class="fas fa-trash-alt"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding:3.5rem; color:var(--gray-400);">
                        {{ app()->getLocale() === 'ar' ? 'لا توجد رتب أكاديمية مسجلة' : 'No academic ranks found' }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Cards: Academic Ranks --}}
    <div class="mobile-cards-list">
        @forelse($academicRanks as $rank)
        <div class="m-card">
            <div class="m-card-header">
                <div>
                    <div class="m-card-title">{{ $rank->name_ar }}</div>
                    <div class="m-card-sub" dir="ltr">{{ $rank->name_en }}</div>
                </div>
                <span style="background:#f1f5f9; color:var(--navy); font-weight:900; font-size:.78rem; padding:.25rem .65rem; border-radius:8px; border:1px solid #cbd5e1; flex-shrink:0;">
                    #{{ $rank->order_level }}
                </span>
            </div>
            <div class="m-card-body">
                <div class="m-card-row">
                    <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'أعضاء هيئة التدريس:' : 'Faculty:' }}</span>
                    <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:.25rem .65rem; font-weight:800; font-size:.78rem;">
                        {{ $rank->faculty_members_count ?? 0 }} {{ app()->getLocale() === 'ar' ? 'عضو' : 'members' }}
                    </span>
                </div>
            </div>
            <div class="m-card-footer">
                <button type="button" onclick="openEditRankModal({{ $rank->id }}, '{{ addslashes($rank->name_ar) }}', '{{ addslashes($rank->name_en) }}', {{ $rank->order_level }})" class="btn" style="background:#eff6ff; color:#1d4ed8; border:1.5px solid #bfdbfe; padding:.45rem .9rem; border-radius:10px; font-weight:800; font-size:.82rem;">
                    <i class="fas fa-edit"></i> <span>{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}</span>
                </button>
                <button type="button" onclick="openDeleteModal('{{ route('admin.structure.rank.destroy', ['locale' => app()->getLocale(), 'id' => $rank->id]) }}', '{{ addslashes($rank->name_ar) }}')" class="btn" style="background:#fef2f2; color:#dc2626; border:1.5px solid #fecaca; padding:.45rem .9rem; border-radius:10px; font-weight:800; font-size:.82rem;">
                    <i class="fas fa-trash-alt"></i> <span>{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}</span>
                </button>
            </div>
        </div>
        @empty
        <div style="text-align:center; padding:2.5rem; color:var(--gray-400);">
            {{ app()->getLocale() === 'ar' ? 'لا توجد رتب أكاديمية مسجلة' : 'No academic ranks found' }}
        </div>
        @endforelse
    </div>
</div>
@endif

{{-- ════════════════════════════════════════════════════════════════════════ --}}
{{-- ── TAB 3: SPECIALIZATIONS CRUD ── --}}
{{-- ════════════════════════════════════════════════════════════════════════ --}}
@if($currentTab === 'specializations')
<div class="card" style="border-radius:18px; border:1px solid var(--gray-200); background:#fff; box-shadow:0 4px 20px rgba(15,23,42,0.05);">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1.25rem; padding:1.5rem 2rem; border-bottom:1px solid var(--gray-200);">
        <div>
            <h2 style="font-size:1.25rem; font-weight:900; color:var(--navy); margin:0 0 .3rem; display:flex; align-items:center; gap:.6rem;">
                <i class="fas fa-microscope" style="color:var(--gold);"></i>
                <span>{{ app()->getLocale() === 'ar' ? 'قائمة التخصصات الدقيقة' : 'Specializations' }}</span>
            </h2>
            <p style="font-size:.88rem; color:var(--gray-500); margin:0;">
                {{ app()->getLocale() === 'ar' ? 'إدارة التخصصات الدقيقة وتوزيعها حسب البرامج الأكاديمية' : 'Manage academic fields and sub-specializations by program' }}
            </p>
        </div>
        <button type="button" onclick="openAddSpecModal()" class="btn" style="background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#fff; font-weight:800; padding:.75rem 1.6rem; border-radius:12px; font-size:.95rem; display:inline-flex; align-items:center; gap:.6rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); transition:all .2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
            <i class="fas fa-plus-circle" style="color:#ffffff; font-size:1.1rem;"></i>
            <span>{{ app()->getLocale() === 'ar' ? 'إضافة تخصص جديد' : 'Add New Specialization' }}</span>
        </button>
    </div>

    <div class="desktop-table-wrap" style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1.5px solid var(--gray-200);">
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;">{{ app()->getLocale() === 'ar' ? 'اسم التخصص (عربي)' : 'Specialization (Arabic)' }}</th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;">{{ app()->getLocale() === 'ar' ? 'اسم التخصص (إنجليزي)' : 'Specialization (English)' }}</th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem;">{{ app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي التابع له' : 'Parent Academic Program' }}</th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem; text-align:center;">{{ app()->getLocale() === 'ar' ? 'أعضاء التدريس' : 'Faculty Count' }}</th>
                    <th style="padding:1rem 1.5rem; font-weight:800; color:var(--navy); font-size:.88rem; text-align:center;">{{ app()->getLocale() === 'ar' ? 'الإجراءات' : 'Actions' }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($specializations as $spec)
                <tr style="border-bottom:1px solid var(--gray-100); transition:background .15s ease;">
                    <td style="padding:1.15rem 1.5rem; font-weight:900; color:var(--navy); font-size:1rem;">
                        {{ $spec->name_ar }}
                    </td>
                    <td style="padding:1.15rem 1.5rem; font-size:.92rem; color:var(--gray-600); font-weight:700;">
                        {{ $spec->name_en }}
                    </td>
                    <td style="padding:1.15rem 1.5rem; font-size:.92rem; color:var(--navy); font-weight:800;">
                        <span style="background:#f1f5f9; padding:.4rem .95rem; border-radius:10px; border:1.5px solid #cbd5e1; display:inline-flex; align-items:center; gap:.5rem;">
                            <i class="fas fa-graduation-cap" style="color:var(--navy-light); font-size:.9rem;"></i>
                            {{ app()->getLocale() === 'ar' ? ($spec->department?->name_ar ?? 'غير محدد') : ($spec->department?->name_en ?? 'Unassigned') }}
                        </span>
                    </td>
                    <td style="padding:1.15rem 1.5rem; text-align:center;">
                        <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:.45rem .95rem; font-weight:800; font-size:.86rem;">
                            {{ $spec->faculty_members_count ?? 0 }} {{ app()->getLocale() === 'ar' ? 'عضو' : 'members' }}
                        </span>
                    </td>
                    <td style="padding:1.15rem 1.5rem; text-align:center;">
                        <div style="display:flex; justify-content:center; gap:.6rem;">
                            <button type="button"
                                onclick="openEditSpecModal({{ $spec->id }}, '{{ addslashes($spec->name_ar) }}', '{{ addslashes($spec->name_en) }}', {{ $spec->department_id ?? 'null' }})"
                                class="btn" style="background:#eff6ff; color:#1d4ed8; border:1.5px solid #bfdbfe; padding:.45rem .95rem; border-radius:10px; font-weight:800; font-size:.85rem;">
                                <i class="fas fa-edit"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}</span>
                            </button>
                            <button type="button"
                                onclick="openDeleteModal('{{ route('admin.structure.specialization.destroy', ['locale' => app()->getLocale(), 'id' => $spec->id]) }}', '{{ addslashes($spec->name_ar) }}')"
                                class="btn" style="background:#fef2f2; color:#dc2626; border:1.5px solid #fecaca; padding:.45rem .95rem; border-radius:10px; font-weight:800; font-size:.85rem;">
                                <i class="fas fa-trash-alt"></i>
                                <span>{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center; padding:3.5rem; color:var(--gray-400);">
                        {{ app()->getLocale() === 'ar' ? 'لا توجد تخصصات مسجلة' : 'No specializations found' }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Mobile Cards: Specializations --}}
    <div class="mobile-cards-list">
        @forelse($specializations as $spec)
        <div class="m-card">
            <div class="m-card-header">
                <div>
                    <div class="m-card-title">{{ $spec->name_ar }}</div>
                    <div class="m-card-sub" dir="ltr">{{ $spec->name_en }}</div>
                </div>
                <span class="badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0; padding:.25rem .65rem; font-weight:800; font-size:.76rem; flex-shrink:0;">
                    {{ $spec->faculty_members_count ?? 0 }} {{ app()->getLocale() === 'ar' ? 'عضو' : 'members' }}
                </span>
            </div>
            <div class="m-card-body">
                <div class="m-card-row">
                    <span class="m-card-label">{{ app()->getLocale() === 'ar' ? 'البرنامج:' : 'Program:' }}</span>
                    <span class="m-card-val">{{ app()->getLocale() === 'ar' ? ($spec->department?->name_ar ?? 'غير محدد') : ($spec->department?->name_en ?? 'Unassigned') }}</span>
                </div>
            </div>
            <div class="m-card-footer">
                <button type="button" onclick="openEditSpecModal({{ $spec->id }}, '{{ addslashes($spec->name_ar) }}', '{{ addslashes($spec->name_en) }}', {{ $spec->department_id ?? 'null' }})" class="btn" style="background:#eff6ff; color:#1d4ed8; border:1.5px solid #bfdbfe; padding:.45rem .9rem; border-radius:10px; font-weight:800; font-size:.82rem;">
                    <i class="fas fa-edit"></i> <span>{{ app()->getLocale() === 'ar' ? 'تعديل' : 'Edit' }}</span>
                </button>
                <button type="button" onclick="openDeleteModal('{{ route('admin.structure.specialization.destroy', ['locale' => app()->getLocale(), 'id' => $spec->id]) }}', '{{ addslashes($spec->name_ar) }}')" class="btn" style="background:#fef2f2; color:#dc2626; border:1.5px solid #fecaca; padding:.45rem .9rem; border-radius:10px; font-weight:800; font-size:.82rem;">
                    <i class="fas fa-trash-alt"></i> <span>{{ app()->getLocale() === 'ar' ? 'حذف' : 'Delete' }}</span>
                </button>
            </div>
        </div>
        @empty
        <div style="text-align:center; padding:2.5rem; color:var(--gray-400);">
            {{ app()->getLocale() === 'ar' ? 'لا توجد تخصصات مسجلة' : 'No specializations found' }}
        </div>
        @endforelse
    </div>
</div>
@endif

{{-- ════════════════════════════════════════════════════════════════════════ --}}
{{-- ── PRO-ENGINEER ENLARGED TAILWIND-STYLED MODALS (720px - 760px) ── --}}
{{-- ════════════════════════════════════════════════════════════════════════ --}}

{{-- 1. Modal: Add Academic Program --}}
<div id="addProgramModal" class="modal-backdrop">
    <div class="modal-card" style="max-width:960px; width:95%;">
        {{-- Modal Header --}}
        <div style="background:linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); padding:1.35rem 1.85rem; border-bottom:1.5px solid #bae6fd; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:1rem;">
                <div style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.4rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); flex-shrink:0;">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div>
                    <h3 style="font-size:1.25rem; font-weight:900; color:#0b1f3a; margin:0 0 .15rem;">{{ app()->getLocale() === 'ar' ? 'إضافة برنامج أكاديمي جديد' : 'Add Academic Program' }}</h3>
                    <p style="font-size:.82rem; color:#475569; margin:0;">{{ app()->getLocale() === 'ar' ? 'تسجيل برنامج أكاديمي جديد وتخصيص رمزه ورسالته للجمهور' : 'Register a new academic program with its official code and public overview' }}</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('addProgramModal')" style="width:38px; height:38px; border-radius:50%; background:#ffffff; border:1px solid #cbd5e1; cursor:pointer; font-size:1.3rem; color:#64748b; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#fee2e2'; this.style.color='#dc2626'" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'">&times;</button>
        </div>

        <form action="{{ route('admin.structure.department.store', ['locale' => app()->getLocale()]) }}" method="POST" style="padding:1.65rem 1.85rem; background:#ffffff;">
            @csrf
            <div class="modal-grid-2col">
                {{-- Column 1: Identity & Codes --}}
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-id-card text-sky-600"></i>
                            <span>{{ app()->getLocale() === 'ar' ? '1. الهوية والرموز المعتمدة' : '1. Identity & Codes' }}</span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'إلزامي' : 'Required' }}</span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-tag text-sky-600"></i> {{ app()->getLocale() === 'ar' ? 'اسم البرنامج (بالعربية) *' : 'Program Name (Arabic) *' }}</label>
                        <input type="text" name="name_ar" required class="expert-input" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: قسم علوم الحاسوب وتقنية المعلومات' : 'e.g. CS Department' }}">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-globe text-sky-600"></i> Program Name (English) *</label>
                        <input type="text" name="name_en" required class="expert-input" placeholder="e.g. Computer Science & IT">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-barcode text-sky-600"></i> {{ app()->getLocale() === 'ar' ? 'الكود التعريفي (رمز مختصر رسمي) *' : 'Code *' }}</label>
                        <input type="text" name="code" required class="expert-input" placeholder="مثال: CSIT, SWE, EEE" style="text-transform:uppercase;">
                        <small style="color:#64748b; font-size:.75rem; margin-top:.3rem; display:block;">{{ app()->getLocale() === 'ar' ? 'رمز إنجليزي مختصر يظهر في الجداول والأقسام' : 'Short identifier used across systems' }}</small>
                    </div>
                </div>

                {{-- Column 2: Public Overview & Mission --}}
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-align-right text-sky-600"></i>
                            <span>{{ app()->getLocale() === 'ar' ? '2. الرسالة والتعريف العام بالموقع' : '2. Public Overview & Mission' }}</span>
                        </span>
                        <span style="font-size:.7rem; background:#dbeafe; color:#0284c7; padding:.15rem .5rem; border-radius:6px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'اختياري' : 'Optional' }}</span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-pen text-sky-600"></i> {{ app()->getLocale() === 'ar' ? 'نبذة مختصرة عن أهداف البرنامج' : 'Program Summary' }}</label>
                        <textarea name="description_ar" rows="4" class="expert-input" style="height:auto; padding:.75rem 1rem; line-height:1.5;" placeholder="{{ app()->getLocale() === 'ar' ? 'اكتب نبذة عن أهداف ورسالة البرنامج الأكاديمي...' : 'Brief summary of the program...' }}"></textarea>
                    </div>

                    <div style="background:#ffffff; border:1px solid #bae6fd; border-radius:12px; padding:.75rem .95rem; font-size:.76rem; color:#0369a1; line-height:1.6; display:flex; align-items:flex-start; gap:.55rem;">
                        <i class="fas fa-info-circle text-sky-600" style="font-size:.95rem; margin-top:.15rem;"></i>
                        <div>
                            <strong>{{ app()->getLocale() === 'ar' ? 'أين يظهر هذا الحقل؟' : 'Where does this appear?' }}</strong><br>
                            {{ app()->getLocale() === 'ar' ? 'يظهر هذا الوصف في واجهة الموقع العام للزوار والطلاب عند استعراض بطاقة وتفاصيل البرنامج، ويمكن تركه فارغاً وتعديله لاحقاً.' : 'Displayed in the public website header for this program. You can leave it empty.' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer Action Bar --}}
            <div style="display:flex; justify-content:flex-end; gap:.85rem; border-top:1.5px solid #e2e8f0; padding-top:1.25rem; margin-top:1.25rem;">
                <button type="button" onclick="closeModal('addProgramModal')" class="btn-expert-cancel">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</button>
                <button type="submit" class="btn-expert-primary">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'حفظ وإضافة البرنامج' : 'Save Program' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- 2. Modal: Edit Academic Program --}}
<div id="editProgramModal" class="modal-backdrop">
    <div class="modal-card" style="max-width:960px; width:95%;">
        {{-- Modal Header --}}
        <div style="background:linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); padding:1.35rem 1.85rem; border-bottom:1.5px solid #bae6fd; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:1rem;">
                <div style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.4rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); flex-shrink:0;">
                    <i class="fas fa-edit"></i>
                </div>
                <div>
                    <h3 style="font-size:1.25rem; font-weight:900; color:#0b1f3a; margin:0 0 .15rem;">{{ app()->getLocale() === 'ar' ? 'تعديل البرنامج الأكاديمي' : 'Edit Academic Program' }}</h3>
                    <p style="font-size:.82rem; color:#475569; margin:0;">{{ app()->getLocale() === 'ar' ? 'تحديث مسمى وبيانات البرنامج الأكاديمي والنبذة التعريفية' : 'Update department credentials' }}</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('editProgramModal')" style="width:38px; height:38px; border-radius:50%; background:#ffffff; border:1px solid #cbd5e1; cursor:pointer; font-size:1.3rem; color:#64748b; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#fee2e2'; this.style.color='#dc2626'" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'">&times;</button>
        </div>

        <form id="editProgramForm" method="POST" style="padding:1.65rem 1.85rem; background:#ffffff;">
            @csrf
            @method('PUT')
            <div class="modal-grid-2col">
                {{-- Column 1: Identity & Codes --}}
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-id-card text-sky-600"></i>
                            <span>{{ app()->getLocale() === 'ar' ? '1. الهوية والرموز المعتمدة' : '1. Identity & Codes' }}</span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'إلزامي' : 'Required' }}</span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-tag text-sky-600"></i> {{ app()->getLocale() === 'ar' ? 'اسم البرنامج (بالعربية) *' : 'Program Name (Arabic) *' }}</label>
                        <input type="text" id="edit_prog_name_ar" name="name_ar" required class="expert-input">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-globe text-sky-600"></i> Program Name (English) *</label>
                        <input type="text" id="edit_prog_name_en" name="name_en" required class="expert-input">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-barcode text-sky-600"></i> {{ app()->getLocale() === 'ar' ? 'الكود التعريفي *' : 'Code *' }}</label>
                        <input type="text" id="edit_prog_code" name="code" required class="expert-input" style="text-transform:uppercase;">
                    </div>
                </div>

                {{-- Column 2: Public Overview & Mission --}}
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-align-right text-sky-600"></i>
                            <span>{{ app()->getLocale() === 'ar' ? '2. الرسالة والتعريف العام بالموقع' : '2. Public Overview & Mission' }}</span>
                        </span>
                        <span style="font-size:.7rem; background:#dbeafe; color:#0284c7; padding:.15rem .5rem; border-radius:6px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'اختياري' : 'Optional' }}</span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-pen text-sky-600"></i> {{ app()->getLocale() === 'ar' ? 'نبذة مختصرة عن البرنامج الأكاديمي' : 'Description (Optional)' }}</label>
                        <textarea id="edit_prog_desc_ar" name="description_ar" rows="4" class="expert-input" style="height:auto; padding:.75rem 1rem; line-height:1.5;"></textarea>
                    </div>

                    <div style="background:#ffffff; border:1px solid #bae6fd; border-radius:12px; padding:.75rem .95rem; font-size:.76rem; color:#0369a1; line-height:1.6; display:flex; align-items:flex-start; gap:.55rem;">
                        <i class="fas fa-info-circle text-sky-600" style="font-size:.95rem; margin-top:.15rem;"></i>
                        <div>
                            {{ app()->getLocale() === 'ar' ? 'تظهر هذه النبذة في ترويسة البرنامج بالموقع العام للمشاهدين والطلاب.' : 'Displayed on the public page banner.' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer Action Bar --}}
            <div style="display:flex; justify-content:flex-end; gap:.85rem; border-top:1.5px solid #e2e8f0; padding-top:1.25rem; margin-top:1.25rem;">
                <button type="button" onclick="closeModal('editProgramModal')" class="btn-expert-cancel">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</button>
                <button type="submit" class="btn-expert-primary">
                    <i class="fas fa-save"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'تحديث وتثبيت التعديلات' : 'Update Program' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- 3. Modal: Add Academic Rank --}}
<div id="addRankModal" class="modal-backdrop">
    <div class="modal-card" style="max-width:880px; width:95%;">
        {{-- Modal Header --}}
        <div style="background:linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); padding:1.35rem 1.85rem; border-bottom:1.5px solid #bae6fd; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:1rem;">
                <div style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.4rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); flex-shrink:0;">
                    <i class="fas fa-award"></i>
                </div>
                <div>
                    <h3 style="font-size:1.25rem; font-weight:900; color:#0b1f3a; margin:0 0 .15rem;">{{ app()->getLocale() === 'ar' ? 'إضافة رتبة أكاديمية جديدة' : 'Add Academic Rank' }}</h3>
                    <p style="font-size:.82rem; color:#475569; margin:0;">{{ app()->getLocale() === 'ar' ? 'تعريف مسمى رتبة جديدة وتحديد أولويتها الهرمية في النظام' : 'Define new faculty academic rank and priority' }}</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('addRankModal')" style="width:38px; height:38px; border-radius:50%; background:#ffffff; border:1px solid #cbd5e1; cursor:pointer; font-size:1.3rem; color:#64748b; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#fee2e2'; this.style.color='#dc2626'" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'">&times;</button>
        </div>

        <form action="{{ route('admin.structure.rank.store', ['locale' => app()->getLocale()]) }}" method="POST" style="padding:1.65rem 1.85rem; background:#ffffff;">
            @csrf
            <div class="modal-grid-2col">
                {{-- Column 1: Rank Titles --}}
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-certificate text-sky-600"></i>
                            <span>{{ app()->getLocale() === 'ar' ? '1. المسميات المعتمدة للرتبة' : '1. Rank Titles' }}</span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'إلزامي' : 'Required' }}</span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-tag text-sky-600"></i> {{ app()->getLocale() === 'ar' ? 'اسم الرتبة (بالعربية) *' : 'Rank Name (Arabic) *' }}</label>
                        <input type="text" name="name_ar" required class="expert-input" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: أستاذ كرسي / أستاذ متميز' : 'e.g. Distinguished Professor' }}">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-globe text-sky-600"></i> Rank Name (English) *</label>
                        <input type="text" name="name_en" required class="expert-input" placeholder="e.g. Distinguished Professor">
                    </div>
                </div>

                {{-- Column 2: Hierarchy & Priority --}}
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-sort-numeric-down text-sky-600"></i>
                            <span>{{ app()->getLocale() === 'ar' ? '2. الترتيب الهرمي والأولوية' : '2. Hierarchy & Order' }}</span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'الأقدمية' : 'Priority' }}</span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-layer-group text-sky-600"></i> {{ app()->getLocale() === 'ar' ? 'المستوى الترتيبي (الأولوية 1 - 20) *' : 'Order Level (1 to 20) *' }}</label>
                        <input type="number" name="order_level" min="1" max="20" required class="expert-input" value="6">
                    </div>

                    <div style="background:#ffffff; border:1px solid #bae6fd; border-radius:12px; padding:.75rem .95rem; font-size:.76rem; color:#0369a1; line-height:1.6; display:flex; align-items:flex-start; gap:.55rem;">
                        <i class="fas fa-info-circle text-sky-600" style="font-size:.95rem; margin-top:.15rem;"></i>
                        <div>
                            <strong>{{ app()->getLocale() === 'ar' ? 'كيف يعمل الترتيب الهرمي؟' : 'How does priority work?' }}</strong><br>
                            {{ app()->getLocale() === 'ar' ? 'الرقم 1 يمثل أعلى أولوية وأقدم رتبة (أستاذ بروفيسور)، تليه الرتب تصاعدياً لترتيب ظهور الأساتذة في الدليل الأكاديمي والموقع العام.' : 'Level 1 is highest rank (Professor), followed ascendingly.' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer Action Bar --}}
            <div style="display:flex; justify-content:flex-end; gap:.85rem; border-top:1.5px solid #e2e8f0; padding-top:1.25rem; margin-top:1.25rem;">
                <button type="button" onclick="closeModal('addRankModal')" class="btn-expert-cancel">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</button>
                <button type="submit" class="btn-expert-primary">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'حفظ الرتبة' : 'Save Rank' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- 4. Modal: Edit Academic Rank --}}
<div id="editRankModal" class="modal-backdrop">
    <div class="modal-card" style="max-width:880px; width:95%;">
        {{-- Modal Header --}}
        <div style="background:linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); padding:1.35rem 1.85rem; border-bottom:1.5px solid #bae6fd; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:1rem;">
                <div style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.4rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); flex-shrink:0;">
                    <i class="fas fa-edit"></i>
                </div>
                <div>
                    <h3 style="font-size:1.25rem; font-weight:900; color:#0b1f3a; margin:0 0 .15rem;">{{ app()->getLocale() === 'ar' ? 'تعديل الرتبة الأكاديمية' : 'Edit Academic Rank' }}</h3>
                    <p style="font-size:.82rem; color:#475569; margin:0;">{{ app()->getLocale() === 'ar' ? 'تعديل مسمى ومستوى الرتبة الأكاديمية' : 'Update rank details' }}</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('editRankModal')" style="width:38px; height:38px; border-radius:50%; background:#ffffff; border:1px solid #cbd5e1; cursor:pointer; font-size:1.3rem; color:#64748b; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#fee2e2'; this.style.color='#dc2626'" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'">&times;</button>
        </div>

        <form id="editRankForm" method="POST" style="padding:1.65rem 1.85rem; background:#ffffff;">
            @csrf
            @method('PUT')
            <div class="modal-grid-2col">
                {{-- Column 1: Rank Titles --}}
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-certificate text-sky-600"></i>
                            <span>{{ app()->getLocale() === 'ar' ? '1. المسميات المعتمدة للرتبة' : '1. Rank Titles' }}</span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'إلزامي' : 'Required' }}</span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-tag text-sky-600"></i> {{ app()->getLocale() === 'ar' ? 'اسم الرتبة (بالعربية) *' : 'Rank Name (Arabic) *' }}</label>
                        <input type="text" id="edit_rank_name_ar" name="name_ar" required class="expert-input">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-globe text-sky-600"></i> Rank Name (English) *</label>
                        <input type="text" id="edit_rank_name_en" name="name_en" required class="expert-input">
                    </div>
                </div>

                {{-- Column 2: Hierarchy & Priority --}}
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-sort-numeric-down text-sky-600"></i>
                            <span>{{ app()->getLocale() === 'ar' ? '2. الترتيب الهرمي والأولوية' : '2. Hierarchy & Order' }}</span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'الأقدمية' : 'Priority' }}</span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-layer-group text-sky-600"></i> {{ app()->getLocale() === 'ar' ? 'المستوى الترتيبي *' : 'Order Level *' }}</label>
                        <input type="number" id="edit_rank_order" name="order_level" min="1" max="20" required class="expert-input">
                    </div>

                    <div style="background:#ffffff; border:1px solid #bae6fd; border-radius:12px; padding:.75rem .95rem; font-size:.76rem; color:#0369a1; line-height:1.6; display:flex; align-items:flex-start; gap:.55rem;">
                        <i class="fas fa-info-circle text-sky-600" style="font-size:.95rem; margin-top:.15rem;"></i>
                        <div>
                            {{ app()->getLocale() === 'ar' ? 'الرقم 1 يمثل أعلى رتبة، تليها الرتب تصاعدياً.' : 'Level 1 is highest priority.' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer Action Bar --}}
            <div style="display:flex; justify-content:flex-end; gap:.85rem; border-top:1.5px solid #e2e8f0; padding-top:1.25rem; margin-top:1.25rem;">
                <button type="button" onclick="closeModal('editRankModal')" class="btn-expert-cancel">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</button>
                <button type="submit" class="btn-expert-primary">
                    <i class="fas fa-save"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'تحديث الرتبة' : 'Update Rank' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- 5. Modal: Add Specialization --}}
<div id="addSpecModal" class="modal-backdrop">
    <div class="modal-card" style="max-width:960px; width:95%;">
        {{-- Modal Header --}}
        <div style="background:linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); padding:1.35rem 1.85rem; border-bottom:1.5px solid #bae6fd; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:1rem;">
                <div style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.4rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); flex-shrink:0;">
                    <i class="fas fa-microscope"></i>
                </div>
                <div>
                    <h3 style="font-size:1.25rem; font-weight:900; color:#0b1f3a; margin:0 0 .15rem;">{{ app()->getLocale() === 'ar' ? 'إضافة تخصص دقيق جديد' : 'Add Specialization' }}</h3>
                    <p style="font-size:.82rem; color:#475569; margin:0;">{{ app()->getLocale() === 'ar' ? 'ربط التخصص الدقيق بالبرنامج الأكاديمي المعتمد وتوثيقه باللغتين' : 'Assign sub-specialization to department' }}</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('addSpecModal')" style="width:38px; height:38px; border-radius:50%; background:#ffffff; border:1px solid #cbd5e1; cursor:pointer; font-size:1.3rem; color:#64748b; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#fee2e2'; this.style.color='#dc2626'" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'">&times;</button>
        </div>

        <form action="{{ route('admin.structure.specialization.store', ['locale' => app()->getLocale()]) }}" method="POST" style="padding:1.65rem 1.85rem; background:#ffffff;">
            @csrf
            <div class="modal-grid-2col">
                {{-- Column 1: Academic Program Affiliation --}}
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-graduation-cap text-sky-600"></i>
                            <span>{{ app()->getLocale() === 'ar' ? '1. التبعية للبرنامج الأكاديمي' : '1. Academic Affiliation' }}</span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'إلزامي' : 'Required' }}</span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-sitemap text-sky-600"></i> {{ app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي التابع له *' : 'Parent Academic Program *' }}</label>
                        <select name="department_id" required class="expert-input" style="cursor:pointer;">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }} ({{ $dept->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="background:#ffffff; border:1px solid #bae6fd; border-radius:12px; padding:.75rem .95rem; font-size:.76rem; color:#0369a1; line-height:1.6; display:flex; align-items:flex-start; gap:.55rem;">
                        <i class="fas fa-link text-sky-600" style="font-size:.95rem; margin-top:.15rem;"></i>
                        <div>
                            <strong>{{ app()->getLocale() === 'ar' ? 'الربط المؤسسي' : 'Structure Link' }}</strong><br>
                            {{ app()->getLocale() === 'ar' ? 'سيتم ربط هذا التخصص تلقائياً بالبرنامج المختار، وسيظهر لأعضاء هيئة التدريس التابعين له عند تحديد اهتماماتهم وتخصصاتهم الدقيقة.' : 'Sub-specialization will be grouped under this program.' }}
                        </div>
                    </div>
                </div>

                {{-- Column 2: Specialization Titles --}}
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-tag text-sky-600"></i>
                            <span>{{ app()->getLocale() === 'ar' ? '2. مسمى التخصص باللغتين' : '2. Specialization Names' }}</span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'إلزامي' : 'Required' }}</span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-tag text-sky-600"></i> {{ app()->getLocale() === 'ar' ? 'اسم التخصص (بالعربية) *' : 'Specialization Name (Arabic) *' }}</label>
                        <input type="text" name="name_ar" required class="expert-input" placeholder="{{ app()->getLocale() === 'ar' ? 'مثال: الذكاء الاصطناعي وتعلم الآلة' : 'e.g. Artificial Intelligence' }}">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-globe text-sky-600"></i> Specialization Name (English) *</label>
                        <input type="text" name="name_en" required class="expert-input" placeholder="e.g. Artificial Intelligence & Machine Learning">
                    </div>
                </div>
            </div>

            {{-- Footer Action Bar --}}
            <div style="display:flex; justify-content:flex-end; gap:.85rem; border-top:1.5px solid #e2e8f0; padding-top:1.25rem; margin-top:1.25rem;">
                <button type="button" onclick="closeModal('addSpecModal')" class="btn-expert-cancel">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</button>
                <button type="submit" class="btn-expert-primary">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'حفظ وإضافة التخصص' : 'Save Specialization' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- 6. Modal: Edit Specialization --}}
<div id="editSpecModal" class="modal-backdrop">
    <div class="modal-card" style="max-width:960px; width:95%;">
        {{-- Modal Header --}}
        <div style="background:linear-gradient(135deg, #f0f7ff 0%, #e0f2fe 100%); padding:1.35rem 1.85rem; border-bottom:1.5px solid #bae6fd; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; align-items:center; gap:1rem;">
                <div style="width:48px; height:48px; border-radius:14px; background:linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color:#ffffff; display:flex; align-items:center; justify-content:center; font-size:1.4rem; box-shadow:0 6px 16px rgba(2,132,199,0.35); flex-shrink:0;">
                    <i class="fas fa-edit"></i>
                </div>
                <div>
                    <h3 style="font-size:1.25rem; font-weight:900; color:#0b1f3a; margin:0 0 .15rem;">{{ app()->getLocale() === 'ar' ? 'تعديل التخصص الدقيق' : 'Edit Specialization' }}</h3>
                    <p style="font-size:.82rem; color:#475569; margin:0;">{{ app()->getLocale() === 'ar' ? 'تحديث مسمى وبيانات التخصص والبرنامج التابع له' : 'Update specialization details' }}</p>
                </div>
            </div>
            <button type="button" onclick="closeModal('editSpecModal')" style="width:38px; height:38px; border-radius:50%; background:#ffffff; border:1px solid #cbd5e1; cursor:pointer; font-size:1.3rem; color:#64748b; display:flex; align-items:center; justify-content:center; transition:all .2s;" onmouseover="this.style.background='#fee2e2'; this.style.color='#dc2626'" onmouseout="this.style.background='#ffffff'; this.style.color='#64748b'">&times;</button>
        </div>

        <form id="editSpecForm" method="POST" style="padding:1.65rem 1.85rem; background:#ffffff;">
            @csrf
            @method('PUT')
            <div class="modal-grid-2col">
                {{-- Column 1: Academic Program Affiliation --}}
                <div style="background:#f0f7ff; border:1.5px solid #bfdbfe; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #bfdbfe;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-graduation-cap text-sky-600"></i>
                            <span>{{ app()->getLocale() === 'ar' ? '1. التبعية للبرنامج الأكاديمي' : '1. Academic Affiliation' }}</span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'إلزامي' : 'Required' }}</span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-sitemap text-sky-600"></i> {{ app()->getLocale() === 'ar' ? 'البرنامج الأكاديمي التابع له *' : 'Parent Academic Program *' }}</label>
                        <select id="edit_spec_dept_id" name="department_id" required class="expert-input" style="cursor:pointer;">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en }} ({{ $dept->code }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Column 2: Specialization Titles --}}
                <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:16px; padding:1.25rem; display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; padding-bottom:.55rem; border-bottom:1.5px solid #e2e8f0;">
                        <span style="font-weight:900; color:#0369a1; font-size:.88rem; display:flex; align-items:center; gap:.45rem;">
                            <i class="fas fa-tag text-sky-600"></i>
                            <span>{{ app()->getLocale() === 'ar' ? '2. مسمى التخصص باللغتين' : '2. Specialization Names' }}</span>
                        </span>
                        <span style="font-size:.7rem; background:#0284c7; color:#ffffff; padding:.15rem .5rem; border-radius:6px; font-weight:800;">{{ app()->getLocale() === 'ar' ? 'إلزامي' : 'Required' }}</span>
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-tag text-sky-600"></i> {{ app()->getLocale() === 'ar' ? 'اسم التخصص (بالعربية) *' : 'Specialization Name (Arabic) *' }}</label>
                        <input type="text" id="edit_spec_name_ar" name="name_ar" required class="expert-input">
                    </div>

                    <div>
                        <label class="expert-label"><i class="fas fa-globe text-sky-600"></i> Specialization Name (English) *</label>
                        <input type="text" id="edit_spec_name_en" name="name_en" required class="expert-input">
                    </div>
                </div>
            </div>

            {{-- Footer Action Bar --}}
            <div style="display:flex; justify-content:flex-end; gap:.85rem; border-top:1.5px solid #e2e8f0; padding-top:1.25rem; margin-top:1.25rem;">
                <button type="button" onclick="closeModal('editSpecModal')" class="btn-expert-cancel">{{ app()->getLocale() === 'ar' ? 'إلغاء' : 'Cancel' }}</button>
                <button type="submit" class="btn-expert-primary">
                    <i class="fas fa-save"></i>
                    <span>{{ app()->getLocale() === 'ar' ? 'تحديث التخصص' : 'Update Specialization' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- 7. Unified Delete Confirmation Modal --}}
<div id="deleteConfirmModal" class="modal-backdrop">
    <div class="modal-card" style="max-width:520px; width:100%; border:2px solid #fecaca; text-align:center;">
        <div style="padding:2.5rem 2rem 1.75rem;">
            <div style="width:72px; height:72px; border-radius:50%; background:#fee2e2; color:#dc2626; display:flex; align-items:center; justify-content:center; font-size:2rem; margin:0 auto 1.5rem; border:3px solid #fca5a5; box-shadow:0 8px 24px rgba(220,38,38,0.2);">
                <i class="fas fa-trash-alt"></i>
            </div>
            <h3 style="font-size:1.45rem; font-weight:900; color:var(--navy); margin:0 0 .6rem;">
                {{ app()->getLocale() === 'ar' ? 'تأكيد عملية الحذف' : 'Confirm Deletion' }}
            </h3>
            <p style="font-size:.95rem; color:var(--gray-600); margin:0 0 1.25rem; line-height:1.6;">
                {{ app()->getLocale() === 'ar' ? 'هل أنت متأكد من رغبتك في حذف هذا العنصر نهائياً من النظام؟ لا يمكن التراجع عن هذا الإجراء.' : 'Are you sure you want to permanently delete this item?' }}
            </p>
            <div id="deleteItemName" style="background:#f8fafc; padding:1rem 1.25rem; border-radius:12px; border:1.5px solid #e2e8f0; font-weight:900; color:#dc2626; font-size:1.05rem; margin-bottom:1.75rem;"></div>
            
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div style="display:flex; justify-content:center; gap:1rem;">
                    <button type="button" onclick="closeModal('deleteConfirmModal')" class="btn-expert-cancel" style="min-width:120px;">
                        {{ app()->getLocale() === 'ar' ? 'تراجع' : 'Cancel' }}
                    </button>
                    <button type="submit" style="height:52px; padding:0 2.25rem; background:#dc2626; color:#ffffff; font-size:1.05rem; font-weight:800; border-radius:12px; border:none; cursor:pointer; box-shadow:0 6px 18px rgba(220,38,38,0.35); transition:all .2s;" onmouseover="this.style.background='#b91c1c'" onmouseout="this.style.background='#dc2626'">
                        <i class="fas fa-trash-alt"></i>
                        <span>{{ app()->getLocale() === 'ar' ? 'نعم، احذف نهائياً' : 'Yes, Delete' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Program Modals
    function openAddProgramModal() {
        openModal('addProgramModal');
    }

    function openEditProgramModal(id, nameAr, nameEn, code, descAr, descEn) {
        document.getElementById('edit_prog_name_ar').value = nameAr;
        document.getElementById('edit_prog_name_en').value = nameEn;
        document.getElementById('edit_prog_code').value = code;
        document.getElementById('edit_prog_desc_ar').value = descAr;
        
        const actionUrl = "{{ url(app()->getLocale() . '/admin/structure/department') }}/" + id;
        document.getElementById('editProgramForm').action = actionUrl;

        openModal('editProgramModal');
    }

    // Rank Modals
    function openAddRankModal() {
        openModal('addRankModal');
    }

    function openEditRankModal(id, nameAr, nameEn, order) {
        document.getElementById('edit_rank_name_ar').value = nameAr;
        document.getElementById('edit_rank_name_en').value = nameEn;
        document.getElementById('edit_rank_order').value = order;

        const actionUrl = "{{ url(app()->getLocale() . '/admin/structure/rank') }}/" + id;
        document.getElementById('editRankForm').action = actionUrl;

        openModal('editRankModal');
    }

    // Specialization Modals
    function openAddSpecModal() {
        openModal('addSpecModal');
    }

    function openEditSpecModal(id, nameAr, nameEn, deptId) {
        document.getElementById('edit_spec_name_ar').value = nameAr;
        document.getElementById('edit_spec_name_en').value = nameEn;
        if (deptId) {
            document.getElementById('edit_spec_dept_id').value = deptId;
        }

        const actionUrl = "{{ url(app()->getLocale() . '/admin/structure/specialization') }}/" + id;
        document.getElementById('editSpecForm').action = actionUrl;

        openModal('editSpecModal');
    }

    // Delete Modal
    function openDeleteModal(actionUrl, itemName) {
        document.getElementById('deleteItemName').innerText = itemName;
        document.getElementById('deleteForm').action = actionUrl;
        openModal('deleteConfirmModal');
    }

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-backdrop').forEach(el => el.style.display = 'none');
            document.body.style.overflow = 'auto';
        }
    });
</script>

@endsection
