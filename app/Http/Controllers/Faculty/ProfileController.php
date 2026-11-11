<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\AcademicIdentifier;
use App\Models\AcademicRank;
use App\Models\Department;
use App\Models\ResearchInterest;
use App\Models\Specialization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    private function getFaculty()
    {
        return auth()->user()->facultyMember()->with([
            'academicRank', 'department', 'researchInterests',
            'qualifications', 'academicIdentifiers', 'publications',
        ])->firstOrFail();
    }

    public function show()
    {
        $faculty = $this->getFaculty();
        return view('faculty.profile.show', compact('faculty'));
    }

    // ── Personal Info ────────────────────────────────────────────────────────

    public function editPersonal()
    {
        $faculty = $this->getFaculty();
        return view('faculty.profile.personal', compact('faculty'));
    }

    public function updatePersonal(Request $request)
    {
        $faculty = $this->getFaculty();

        $validated = $request->validate([
            'first_name_ar'      => ['required', 'string', 'max:60'],
            'last_name_ar'       => ['required', 'string', 'max:60'],
            'first_name_en'      => ['required', 'string', 'max:60'],
            'last_name_en'       => ['required', 'string', 'max:60'],
            'middle_name_ar'     => ['nullable', 'string', 'max:60'],
            'middle_name_en'     => ['nullable', 'string', 'max:60'],
            'title_ar'           => ['nullable', 'string', 'max:30'],
            'title_en'           => ['nullable', 'string', 'max:30'],
            'institutional_email'=> ['nullable', 'email', 'max:120'],
            'phone_office'       => ['nullable', 'string', 'max:30'],
            'office_location'    => ['nullable', 'string', 'max:120'],
            'gender'             => ['nullable', 'in:male,female'],
            'photo'              => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,webp'],
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            if ($faculty->photo_path) {
                Storage::disk('public')->delete($faculty->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('faculty/photos', 'public');
        }
        unset($validated['photo']);

        // Regenerate slug if name changed
        if ($validated['first_name_en'] !== $faculty->first_name_en || $validated['last_name_en'] !== $faculty->last_name_en) {
            $baseSlug = Str::slug($validated['first_name_en'].' '.$validated['last_name_en']);
            $validated['slug'] = $baseSlug;
        }

        $faculty->update($validated);
        $faculty->update(['completion_percentage' => $faculty->calculateCompletionPercentage()]);

        return redirect()
            ->route('faculty.profile.personal', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar' ? 'تم حفظ البيانات الشخصية بنجاح.' : 'Personal information saved successfully.');
    }

    // ── Biography ────────────────────────────────────────────────────────────

    public function editBio()
    {
        $faculty = $this->getFaculty();
        return view('faculty.profile.bio', compact('faculty'));
    }

    public function updateBio(Request $request)
    {
        $faculty = $this->getFaculty();

        $validated = $request->validate([
            'biography_ar'          => ['nullable', 'string', 'max:5000'],
            'biography_en'          => ['nullable', 'string', 'max:5000'],
            'sub_specialization_ar' => ['nullable', 'string', 'max:200'],
            'sub_specialization_en' => ['nullable', 'string', 'max:200'],
        ]);

        $faculty->update($validated);
        $faculty->update(['completion_percentage' => $faculty->calculateCompletionPercentage()]);

        return redirect()
            ->route('faculty.profile.bio', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar' ? 'تم حفظ السيرة الذاتية بنجاح.' : 'Biography saved successfully.');
    }

    // ── Research Interests ───────────────────────────────────────────────────

    public function editInterests()
    {
        $faculty    = $this->getFaculty();
        $interests  = $faculty->researchInterests;
        return view('faculty.profile.interests', compact('faculty', 'interests'));
    }

    public function updateInterests(Request $request)
    {
        $faculty = $this->getFaculty();

        $validated = $request->validate([
            'interests' => ['nullable', 'string', 'max:2000'],
        ]);

        // Parse comma-separated interests and sync
        $faculty->researchInterests()->delete();

        if (! empty($validated['interests'])) {
            foreach (array_filter(array_map('trim', explode(',', $validated['interests']))) as $name) {
                $faculty->researchInterests()->create([
                    'name_ar' => $name,
                    'name_en' => $name,
                ]);
            }
        }

        $faculty->update(['completion_percentage' => $faculty->calculateCompletionPercentage()]);

        return redirect()
            ->route('faculty.interests', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar' ? 'تم حفظ الاهتمامات البحثية.' : 'Research interests saved.');
    }

    // ── Academic Identifiers ─────────────────────────────────────────────────

    public function editIdentifiers()
    {
        $faculty     = $this->getFaculty();
        $identifiers = $faculty->academicIdentifiers;
        return view('faculty.identifiers.index', compact('faculty', 'identifiers'));
    }

    public function storeIdentifier(Request $request)
    {
        $faculty = $this->getFaculty();

        $validated = $request->validate([
            'identifier_type'  => ['required', 'string', 'max:60'],
            'identifier_value' => ['required', 'string', 'max:500'],
        ]);

        $faculty->academicIdentifiers()->updateOrCreate(
            ['identifier_type' => $validated['identifier_type']],
            ['identifier_value' => $validated['identifier_value'], 'is_verified' => false]
        );

        return redirect()
            ->route('faculty.identifiers', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar' ? 'تمت إضافة المعرّف بنجاح.' : 'Identifier added successfully.');
    }

    public function destroyIdentifier(string $locale, AcademicIdentifier $identifier)
    {
        $this->authorize('delete', $identifier);
        $identifier->delete();

        return redirect()
            ->route('faculty.identifiers', ['locale' => $locale])
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف المعرّف.' : 'Identifier removed.');
    }

    public function preview()
    {
        $faculty = $this->getFaculty();
        // Reuse the public profile show view
        return view('public.faculty.show', compact('faculty'));
    }
}
