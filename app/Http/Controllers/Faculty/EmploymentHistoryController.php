<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\EmploymentHistory;
use Illuminate\Http\Request;

class EmploymentHistoryController extends Controller
{
    private function getFaculty()
    {
        return auth()->user()->facultyMember()->firstOrFail();
    }

    public function index()
    {
        $faculty = $this->getFaculty();
        $history = $faculty->employmentHistories()->orderByDesc('start_date')->get();

        return view('faculty.employment.index', compact('faculty', 'history'));
    }

    public function create()
    {
        $faculty = $this->getFaculty();
        return view('faculty.employment.form', compact('faculty'));
    }

    public function store(Request $request)
    {
        $faculty = $this->getFaculty();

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

        $validated['faculty_member_id'] = $faculty->id;
        $validated['is_current'] = $request->boolean('is_current');

        if ($validated['is_current']) {
            $validated['end_date'] = null;
        }

        EmploymentHistory::create($validated);
        $faculty->update(['completion_percentage' => $faculty->calculateCompletionPercentage()]);

        return redirect()->route('faculty.employment.index', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar' ? 'تمت إضافة الخبرة المهنية بنجاح.' : 'Employment record added successfully.');
    }

    public function edit(string $locale, string $id)
    {
        $faculty = $this->getFaculty();
        $employment = $faculty->employmentHistories()->findOrFail($id);

        return view('faculty.employment.form', compact('faculty', 'employment'));
    }

    public function update(Request $request, string $locale, string $id)
    {
        $faculty = $this->getFaculty();
        $employment = $faculty->employmentHistories()->findOrFail($id);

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

        return redirect()->route('faculty.employment.index', ['locale' => $locale])
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث الخبرة المهنية بنجاح.' : 'Employment record updated successfully.');
    }

    public function destroy(string $locale, string $id)
    {
        $faculty = $this->getFaculty();
        $employment = $faculty->employmentHistories()->findOrFail($id);
        $employment->delete();

        return redirect()->route('faculty.employment.index', ['locale' => $locale])
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف السجل بنجاح.' : 'Employment record deleted.');
    }
}
