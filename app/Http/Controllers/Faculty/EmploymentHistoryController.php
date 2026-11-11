<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\EmploymentHistory;
use Illuminate\Http\Request;

class EmploymentHistoryController extends Controller
{
    public function index()
    {
        $faculty = auth()->user()->facultyMember;
        $history = $faculty ? $faculty->employmentHistory()->orderByDesc('start_date')->get() : collect();

        return view('faculty.employment.index', compact('faculty', 'history'));
    }

    public function create()
    {
        return view('faculty.employment.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution_ar' => ['required', 'string', 'max:255'],
            'institution_en' => ['nullable', 'string', 'max:255'],
            'position_ar' => ['required', 'string', 'max:255'],
            'position_en' => ['nullable', 'string', 'max:255'],
            'department_ar' => ['nullable', 'string', 'max:255'],
            'department_en' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['nullable', 'boolean'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
        ]);

        $faculty = auth()->user()->facultyMember;
        $validated['faculty_member_id'] = $faculty->id;
        $validated['is_current'] = $request->boolean('is_current');

        if ($validated['is_current']) {
            $validated['end_date'] = null;
        }

        EmploymentHistory::create($validated);

        return redirect()->route('faculty.employment.index', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar' ? 'تمت إضافة الخبرة المهنية بنجاح.' : 'Employment record added successfully.');
    }

    public function edit(string $id)
    {
        $faculty = auth()->user()->facultyMember;
        $employment = $faculty->employmentHistory()->findOrFail($id);

        return view('faculty.employment.form', compact('employment'));
    }

    public function update(Request $request, string $id)
    {
        $faculty = auth()->user()->facultyMember;
        $employment = $faculty->employmentHistory()->findOrFail($id);

        $validated = $request->validate([
            'institution_ar' => ['required', 'string', 'max:255'],
            'institution_en' => ['nullable', 'string', 'max:255'],
            'position_ar' => ['required', 'string', 'max:255'],
            'position_en' => ['nullable', 'string', 'max:255'],
            'department_ar' => ['nullable', 'string', 'max:255'],
            'department_en' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['nullable', 'boolean'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
        ]);

        $validated['is_current'] = $request->boolean('is_current');
        if ($validated['is_current']) {
            $validated['end_date'] = null;
        }

        $employment->update($validated);

        return redirect()->route('faculty.employment.index', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث الخبرة المهنية بنجاح.' : 'Employment record updated successfully.');
    }

    public function destroy(string $id)
    {
        $faculty = auth()->user()->facultyMember;
        $employment = $faculty->employmentHistory()->findOrFail($id);
        $employment->delete();

        return redirect()->route('faculty.employment.index', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف السجل بنجاح.' : 'Employment record deleted.');
    }
}
