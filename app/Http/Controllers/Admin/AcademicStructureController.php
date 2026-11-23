<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicRank;
use App\Models\College;
use App\Models\Department;
use App\Models\Specialization;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AcademicStructureController extends Controller
{
    public function index()
    {
        $colleges = College::where('is_active', true)->orderBy('name_ar')->get();
        if ($colleges->isEmpty()) {
            // Ensure at least one college exists
            $colleges = collect([
                College::firstOrCreate(
                    ['code' => 'FCST'],
                    [
                        'name_ar' => 'كلية الفجر للعلوم والتكنولوجيا',
                        'name_en' => 'Al Fajr College of Science and Technology',
                        'slug' => 'fajr-college',
                        'is_active' => true,
                    ]
                )
            ]);
        }

        $departments = Department::with('college')
            ->withCount(['facultyMembers', 'specializations'])
            ->where('is_active', true)
            ->orderBy('name_ar')
            ->get();

        $academicRanks = AcademicRank::withCount('facultyMembers')
            ->where('is_active', true)
            ->orderBy('order_level')
            ->get();

        $specializations = Specialization::with('department')
            ->withCount('facultyMembers')
            ->where('is_active', true)
            ->orderBy('name_ar')
            ->get();

        return view('admin.structure.index', compact(
            'colleges', 'departments', 'academicRanks', 'specializations'
        ));
    }

    // ── 1. Departments (Academic Programs) CRUD ──

    public function storeDepartment(Request $request, string $locale)
    {
        $defaultCollege = College::first();
        if (!$request->filled('college_id') && $defaultCollege) {
            $request->merge(['college_id' => $defaultCollege->id]);
        }

        $validated = $request->validate([
            'college_id'     => 'required|exists:colleges,id',
            'name_ar'        => 'required|string|max:255',
            'name_en'        => 'required|string|max:255',
            'code'           => 'required|string|max:50|unique:departments,code',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
        ]);

        $baseSlug = Str::slug($validated['name_en'] ?: $validated['name_ar']);
        $slug = $baseSlug ?: 'program-' . time();
        $counter = 1;
        while (Department::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $validated['slug'] = $slug;
        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = true;

        Department::create($validated);

        return redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'programs'])
            ->with('success', $locale === 'ar' ? 'تمت إضافة البرنامج الأكاديمي بنجاح.' : 'Academic program added successfully.');
    }

    public function updateDepartment(Request $request, string $locale, $id)
    {
        $department = Department::findOrFail($id);

        $validated = $request->validate([
            'name_ar'        => 'required|string|max:255',
            'name_en'        => 'required|string|max:255',
            'code'           => 'required|string|max:50|unique:departments,code,' . $department->id,
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $department->update($validated);

        return redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'programs'])
            ->with('success', $locale === 'ar' ? 'تم تعديل بيانات البرنامج الأكاديمي بنجاح.' : 'Academic program updated successfully.');
    }

    public function destroyDepartment(string $locale, $id)
    {
        $department = Department::findOrFail($id);

        if ($department->facultyMembers()->count() > 0) {
            return redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'programs'])
                ->with('error', $locale === 'ar'
                    ? 'لا يمكن حذف البرنامج الأكاديمي لوجود أعضاء هيئة تدريس مسجلين به. يرجى نقلهم أولاً.'
                    : 'Cannot delete program because it has assigned faculty members.');
        }

        $department->delete();

        return redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'programs'])
            ->with('success', $locale === 'ar' ? 'تم حذف البرنامج الأكاديمي بنجاح.' : 'Academic program deleted successfully.');
    }

    // ── 2. Academic Ranks CRUD ──

    public function storeRank(Request $request, string $locale)
    {
        $validated = $request->validate([
            'name_ar'     => 'required|string|max:100',
            'name_en'     => 'required|string|max:100',
            'order_level' => 'required|integer|min:1|max:20',
        ]);

        $baseSlug = Str::slug($validated['name_en']);
        $slug = $baseSlug ?: 'rank-' . time();
        $counter = 1;
        while (AcademicRank::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $validated['slug'] = $slug;
        $validated['is_active'] = true;

        AcademicRank::create($validated);

        return redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'ranks'])
            ->with('success', $locale === 'ar' ? 'تمت إضافة الرتبة الأكاديمية بنجاح.' : 'Academic rank added successfully.');
    }

    public function updateRank(Request $request, string $locale, $id)
    {
        $rank = AcademicRank::findOrFail($id);

        $validated = $request->validate([
            'name_ar'     => 'required|string|max:100',
            'name_en'     => 'required|string|max:100',
            'order_level' => 'required|integer|min:1|max:20',
        ]);

        $rank->update($validated);

        return redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'ranks'])
            ->with('success', $locale === 'ar' ? 'تم تعديل الرتبة الأكاديمية بنجاح.' : 'Academic rank updated successfully.');
    }

    public function destroyRank(string $locale, $id)
    {
        $rank = AcademicRank::findOrFail($id);

        if ($rank->facultyMembers()->count() > 0) {
            return redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'ranks'])
                ->with('error', $locale === 'ar'
                    ? 'لا يمكن حذف الرتبة الأكاديمية لوجود أعضاء هيئة تدريس يحملون هذه الرتبة.'
                    : 'Cannot delete rank because active faculty members have this rank.');
        }

        $rank->delete();

        return redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'ranks'])
            ->with('success', $locale === 'ar' ? 'تم حذف الرتبة الأكاديمية بنجاح.' : 'Academic rank deleted successfully.');
    }

    // ── 3. Specializations CRUD ──

    public function storeSpecialization(Request $request, string $locale)
    {
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name_ar'       => 'required|string|max:255',
            'name_en'       => 'required|string|max:255',
        ]);

        $validated['is_active'] = true;

        Specialization::create($validated);

        return redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'specializations'])
            ->with('success', $locale === 'ar' ? 'تمت إضافة التخصص الأكاديمي بنجاح.' : 'Specialization added successfully.');
    }

    public function updateSpecialization(Request $request, string $locale, $id)
    {
        $spec = Specialization::findOrFail($id);

        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name_ar'       => 'required|string|max:255',
            'name_en'       => 'required|string|max:255',
        ]);

        $spec->update($validated);

        return redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'specializations'])
            ->with('success', $locale === 'ar' ? 'تم تعديل التخصص بنجاح.' : 'Specialization updated successfully.');
    }

    public function destroySpecialization(string $locale, $id)
    {
        $spec = Specialization::findOrFail($id);

        if ($spec->facultyMembers()->count() > 0) {
            return redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'specializations'])
                ->with('error', $locale === 'ar'
                    ? 'لا يمكن حذف التخصص لوجود أعضاء هيئة تدريس مسجلين به.'
                    : 'Cannot delete specialization because faculty members are assigned to it.');
        }

        $spec->delete();

        return redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'specializations'])
            ->with('success', $locale === 'ar' ? 'تم حذف التخصص الأكاديمي بنجاح.' : 'Specialization deleted successfully.');
    }
}
