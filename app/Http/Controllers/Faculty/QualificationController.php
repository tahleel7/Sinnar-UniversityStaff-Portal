<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\Degree;
use App\Models\FacultyQualification;
use Illuminate\Http\Request;

class QualificationController extends Controller
{
    private function getFaculty()
    {
        return auth()->user()->facultyMember()->firstOrFail();
    }

    public function index()
    {
        $faculty = $this->getFaculty();
        $qualifications = $faculty->qualifications()->with('degree')->orderByDesc('graduation_year')->get();
        return view('faculty.qualifications.index', compact('faculty', 'qualifications'));
    }

    public function create()
    {
        $faculty = $this->getFaculty();
        $degrees = Degree::where('is_active', true)->orderBy('level')->get();
        return view('faculty.qualifications.form', compact('faculty', 'degrees'));
    }

    public function store(Request $request)
    {
        $faculty = $this->getFaculty();

        $validated = $request->validate([
            'degree_id'          => ['nullable', 'exists:degrees,id'],
            'degree_name_custom' => ['nullable', 'string', 'max:150'],
            'specialization_ar'  => ['required', 'string', 'max:150'],
            'specialization_en'  => ['nullable', 'string', 'max:150'],
            'university_ar'      => ['required', 'string', 'max:200'],
            'university_en'      => ['nullable', 'string', 'max:200'],
            'country_ar'         => ['nullable', 'string', 'max:80'],
            'country_en'         => ['nullable', 'string', 'max:80'],
            'graduation_year'    => ['required', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
        ]);

        $validated['country_ar'] = $validated['country_ar'] ?: ($validated['country_en'] ?: 'السودان');
        $validated['is_verified'] = true;

        $faculty->qualifications()->create($validated);
        $faculty->update([
            'completion_percentage' => $faculty->calculateCompletionPercentage(),
            'profile_status' => 'published',
            'is_public' => true,
        ]);

        return redirect()
            ->route('faculty.qualifications.index', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar' ? 'تمت إضافة المؤهل بنجاح.' : 'Qualification added successfully.');
    }

    public function edit(string $locale, string $id)
    {
        $faculty       = $this->getFaculty();
        $qualification = $faculty->qualifications()->findOrFail($id);
        $degrees       = Degree::where('is_active', true)->orderBy('level')->get();
        return view('faculty.qualifications.form', compact('faculty', 'qualification', 'degrees'));
    }

    public function update(Request $request, string $locale, string $id)
    {
        $faculty       = $this->getFaculty();
        $qualification = $faculty->qualifications()->findOrFail($id);

        $validated = $request->validate([
            'degree_id'          => ['nullable', 'exists:degrees,id'],
            'degree_name_custom' => ['nullable', 'string', 'max:150'],
            'specialization_ar'  => ['required', 'string', 'max:150'],
            'specialization_en'  => ['nullable', 'string', 'max:150'],
            'university_ar'      => ['required', 'string', 'max:200'],
            'university_en'      => ['nullable', 'string', 'max:200'],
            'country_ar'         => ['nullable', 'string', 'max:80'],
            'country_en'         => ['nullable', 'string', 'max:80'],
            'graduation_year'    => ['required', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
        ]);

        $validated['country_ar'] = $validated['country_ar'] ?: ($validated['country_en'] ?: 'السودان');
        $validated['is_verified'] = true;

        $qualification->update($validated);
        $faculty->update(['profile_status' => 'published', 'is_public' => true]);

        return redirect()
            ->route('faculty.qualifications.index', ['locale' => $locale])
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث المؤهل.' : 'Qualification updated.');
    }

    public function destroy(string $locale, string $id)
    {
        $faculty = $this->getFaculty();
        $faculty->qualifications()->findOrFail($id)->delete();

        return redirect()
            ->route('faculty.qualifications.index', ['locale' => $locale])
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف المؤهل.' : 'Qualification deleted.');
    }
}
