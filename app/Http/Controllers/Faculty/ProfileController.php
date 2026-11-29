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

    public function editAcademic()
    {
        return redirect()->route('faculty.profile.personal', ['locale' => app()->getLocale()]);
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
            'middle_name_ar'     => ['nullable', 'string', 'max:60'],
            'middle_name_en'     => ['nullable', 'string', 'max:60'],
            'phone_office'       => ['nullable', 'string', 'max:30'],
            'office_location'    => ['nullable', 'string', 'max:120'],
            'photo'              => ['nullable', 'image', 'max:2048', 'mimes:jpeg,png,webp'],
            'first_name_ar'      => ['sometimes', 'nullable', 'string', 'max:60'],
            'last_name_ar'       => ['sometimes', 'nullable', 'string', 'max:60'],
            'first_name_en'      => ['sometimes', 'nullable', 'string', 'max:60'],
            'last_name_en'       => ['sometimes', 'nullable', 'string', 'max:60'],
            'title_ar'           => ['sometimes', 'nullable', 'string', 'max:30'],
            'title_en'           => ['sometimes', 'nullable', 'string', 'max:30'],
            'gender'             => ['sometimes', 'nullable', 'in:male,female'],
        ]);

        $updateData = [];

        if ($request->has('middle_name_ar')) {
            $updateData['middle_name_ar'] = $request->input('middle_name_ar');
        }
        if ($request->has('middle_name_en')) {
            $updateData['middle_name_en'] = $request->input('middle_name_en');
        }
        if ($request->has('phone_office')) {
            $updateData['phone_office'] = $request->input('phone_office');
        }
        if ($request->has('office_location')) {
            $updateData['office_location'] = $request->input('office_location');
        }

        // Only update official names if explicitly provided
        if ($request->filled('first_name_ar')) {
            $updateData['first_name_ar'] = $request->input('first_name_ar');
        }
        if ($request->filled('last_name_ar')) {
            $updateData['last_name_ar'] = $request->input('last_name_ar');
        }
        if ($request->filled('first_name_en')) {
            $updateData['first_name_en'] = $request->input('first_name_en');
        }
        if ($request->filled('last_name_en')) {
            $updateData['last_name_en'] = $request->input('last_name_en');
        }
        if ($request->filled('title_ar')) {
            $updateData['title_ar'] = $request->input('title_ar');
        }
        if ($request->filled('title_en')) {
            $updateData['title_en'] = $request->input('title_en');
        }
        if ($request->filled('gender')) {
            $updateData['gender'] = $request->input('gender');
        }

        // Handle photo upload
        if ($request->hasFile('photo')) {
            if ($faculty->photo_path) {
                Storage::disk('public')->delete($faculty->photo_path);
            }
            $updateData['photo_path'] = $request->file('photo')->store('faculty/photos', 'public');
        }

        // Regenerate slug if English name changed
        if (isset($updateData['first_name_en']) || isset($updateData['last_name_en'])) {
            $first = $updateData['first_name_en'] ?? $faculty->first_name_en;
            $last  = $updateData['last_name_en'] ?? $faculty->last_name_en;
            $updateData['slug'] = Str::slug($first . ' ' . $last);
        }

        // Direct publishing: changes are immediately active and visible in portal
        $updateData['profile_status'] = 'published';
        $updateData['is_public'] = true;
        if (!$faculty->published_at) {
            $updateData['published_at'] = now();
        }

        $faculty->update($updateData);
        $faculty->update(['completion_percentage' => $faculty->calculateCompletionPercentage()]);

        return redirect()
            ->route('faculty.profile.personal', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar' ? 'تم حفظ وتحديث البيانات بنجاح.' : 'Profile information updated successfully.');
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
            'biography_ar' => ['nullable', 'string', 'max:5000'],
            'biography_en' => ['nullable', 'string', 'max:5000'],
            'cv_file'      => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'remove_cv'    => ['nullable', 'boolean'],
        ]);

        $updateData = [
            'biography_ar' => $validated['biography_ar'] ?? null,
            'biography_en' => $validated['biography_en'] ?? null,
        ];

        // Handle CV file upload
        if ($request->hasFile('cv_file')) {
            if ($faculty->cv_path && Storage::disk('public')->exists($faculty->cv_path)) {
                Storage::disk('public')->delete($faculty->cv_path);
            }
            $updateData['cv_path'] = $request->file('cv_file')->store('faculty/cvs', 'public');
        } elseif ($request->boolean('remove_cv')) {
            if ($faculty->cv_path && Storage::disk('public')->exists($faculty->cv_path)) {
                Storage::disk('public')->delete($faculty->cv_path);
            }
            $updateData['cv_path'] = null;
        }

        $updateData['profile_status'] = 'published';
        $updateData['is_public'] = true;
        if (!$faculty->published_at) {
            $updateData['published_at'] = now();
        }

        $faculty->update($updateData);
        $faculty->update(['completion_percentage' => $faculty->calculateCompletionPercentage()]);

        return redirect()
            ->route('faculty.profile.bio', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar' ? 'تم حفظ وتحديث السيرة الذاتية بنجاح.' : 'Biography & CV saved successfully.');
    }

    public function downloadCv()
    {
        $faculty = $this->getFaculty();

        if (!$faculty->cv_path || !Storage::disk('public')->exists($faculty->cv_path)) {
            return back()->with('error', app()->getLocale() === 'ar' ? 'لم يتم العثور على ملف السيرة الذاتية.' : 'CV file not found.');
        }

        $filename = 'CV_' . \Illuminate\Support\Str::slug($faculty->full_name_en ?: $faculty->full_name_ar) . '.pdf';

        return Storage::disk('public')->download($faculty->cv_path, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function viewCv()
    {
        $faculty = $this->getFaculty();

        if (!$faculty->cv_path || !Storage::disk('public')->exists($faculty->cv_path)) {
            return back()->with('error', app()->getLocale() === 'ar' ? 'لم يتم العثور على ملف السيرة الذاتية.' : 'CV file not found.');
        }

        $filePath = Storage::disk('public')->path($faculty->cv_path);
        $filename = 'CV_' . \Illuminate\Support\Str::slug($faculty->full_name_en ?: $faculty->full_name_ar) . '.pdf';

        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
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

        $interestIds = [];
        if (! empty($validated['interests'])) {
            $rawNames = array_filter(array_map('trim', preg_split('/[,،]/u', $validated['interests'])));
            foreach ($rawNames as $name) {
                if (empty($name)) {
                    continue;
                }
                $slug = Str::slug($name);
                if (empty($slug)) {
                    $slug = 'interest-' . substr(md5($name), 0, 8);
                }
                $interest = ResearchInterest::firstOrCreate(
                    ['slug' => $slug],
                    ['name_ar' => $name, 'name_en' => $name]
                );
                $interestIds[] = $interest->id;
            }
        }

        // All saved interests are immediately active and published
        $syncData = [];
        foreach ($interestIds as $id) {
            $syncData[$id] = [
                'is_verified' => true,
                'verified_at' => now(),
            ];
        }

        $faculty->researchInterests()->sync($syncData);
        $faculty->update([
            'completion_percentage' => $faculty->calculateCompletionPercentage(),
            'profile_status' => 'published',
            'is_public' => true,
        ]);

        return redirect()
            ->route('faculty.interests', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar' ? 'تم حفظ الاهتمامات البحثية بنجاح.' : 'Research interests saved.');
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
            ['identifier_value' => $validated['identifier_value'], 'is_verified' => true]
        );

        $faculty->update(['profile_status' => 'published', 'is_public' => true]);

        return redirect()
            ->route('faculty.identifiers', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar' ? 'تمت إضافة المعرّف بنجاح.' : 'Identifier added successfully.');
    }

    public function destroyIdentifier(string $locale, AcademicIdentifier $identifier)
    {
        $faculty = $this->getFaculty();
        if ($identifier->faculty_member_id !== $faculty->id && !auth()->user()->isSuperAdmin()) {
            abort(403);
        }
        $identifier->delete();

        return redirect()
            ->route('faculty.identifiers', ['locale' => $locale])
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف المعرّف.' : 'Identifier removed.');
    }

    public function preview()
    {
        $member = $this->getFaculty();
        $member->load(['academicRank', 'department.college', 'specialization', 'researchInterests']);
        $qualifications = $member->qualifications()->orderByDesc('graduation_year')->get();
        $employment     = $member->employmentHistories()->orderByDesc('start_date')->get();
        $publications   = $member->publications()->with('authors')->orderByDesc('publication_year')->get();
        $projects       = $member->projects()->orderByDesc('start_date')->get();
        $identifiers    = $member->academicIdentifiers;

        return view('public.faculty.show', compact('member', 'qualifications', 'employment', 'publications', 'projects', 'identifiers'));
    }
}
