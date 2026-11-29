<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\Request;

class PublicationFacultyController extends Controller
{
    private function getFaculty()
    {
        return auth()->user()->facultyMember()->firstOrFail();
    }

    public function index()
    {
        $faculty = $this->getFaculty();
        $publications = $faculty->publications()->orderByDesc('publication_year')->paginate(15);
        return view('faculty.publications.index', compact('faculty', 'publications'));
    }

    public function create()
    {
        $faculty = $this->getFaculty();
        return view('faculty.publications.form', compact('faculty'));
    }

    public function store(Request $request)
    {
        $faculty = $this->getFaculty();

        $validated = $request->validate([
            'publication_type'           => ['required', 'string'],
            'title'                      => ['nullable', 'string', 'max:500'],
            'title_ar'                   => ['nullable', 'string', 'max:500'],
            'title_en'                   => ['nullable', 'string', 'max:500'],
            'journal_or_conference_name' => ['nullable', 'string', 'max:300'],
            'publication_year'           => ['required', 'integer', 'min:1950', 'max:'.(date('Y')+2)],
            'doi'                        => ['nullable', 'string', 'max:200'],
            'url'                        => ['nullable', 'url', 'max:500'],
            'volume'                     => ['nullable', 'string', 'max:20'],
            'issue'                      => ['nullable', 'string', 'max:20'],
            'pages'                      => ['nullable', 'string', 'max:30'],
            'abstract_ar'                => ['nullable', 'string', 'max:3000'],
            'abstract_en'                => ['nullable', 'string', 'max:3000'],
        ]);

        $mainTitle = $request->input('title') ?: ($request->input('title_en') ?: $request->input('title_ar'));
        if (empty($mainTitle)) {
            return back()->withErrors(['title' => app()->getLocale() === 'ar' ? 'يرجى إدخال عنوان البحث العلمي.' : 'Paper title is required.'])->withInput();
        }

        $isArabic = preg_match('/[\x{0600}-\x{06FF}]/u', $mainTitle);
        $titleAr = $request->input('title_ar') ?: ($isArabic ? $mainTitle : null);
        $titleEn = $request->input('title_en') ?: (!$isArabic ? $mainTitle : $mainTitle);

        $data = [
            'publication_type'           => $validated['publication_type'],
            'title_ar'                   => $titleAr,
            'title_en'                   => $titleEn,
            'journal_or_conference_name' => $validated['journal_or_conference_name'] ?? null,
            'publication_year'           => $validated['publication_year'],
            'doi'                        => $validated['doi'] ?? null,
            'publisher_url'              => $validated['url'] ?? null,
            'verification_status'        => 'verified',
            'verified_at'                => now(),
            'created_by_user_id'         => auth()->id(),
        ];

        $publication = Publication::create($data);

        // Attach to faculty as author
        \App\Models\PublicationAuthor::create([
            'publication_id'    => $publication->id,
            'faculty_member_id' => $faculty->id,
            'author_name_ar'    => $faculty->full_name_ar,
            'author_name_en'    => $faculty->full_name_en,
            'affiliation_ar'    => 'كلية الفجر للعلوم والتكنولوجيا',
            'affiliation_en'    => 'Al Fajr College of Science and Technology',
            'is_corresponding'  => true,
            'author_order'      => 1,
        ]);

        $faculty->update([
            'completion_percentage' => $faculty->calculateCompletionPercentage(),
            'profile_status'        => 'published',
            'is_public'             => true,
        ]);

        return redirect()
            ->route('faculty.publications.index', ['locale' => app()->getLocale()])
            ->with('success', app()->getLocale() === 'ar' ? 'تمت إضافة المنشور بنجاح.' : 'Publication added successfully.');
    }

    public function edit(string $locale, Publication $publication)
    {
        $faculty = $this->getFaculty();
        // Ensure this faculty is an author
        abort_unless($publication->authors()->where('faculty_member_id', $faculty->id)->exists(), 403);
        return view('faculty.publications.form', compact('faculty', 'publication'));
    }

    public function update(Request $request, string $locale, Publication $publication)
    {
        $faculty = $this->getFaculty();
        abort_unless($publication->authors()->where('faculty_member_id', $faculty->id)->exists(), 403);

        $validated = $request->validate([
            'publication_type'           => ['required', 'string'],
            'title'                      => ['nullable', 'string', 'max:500'],
            'title_ar'                   => ['nullable', 'string', 'max:500'],
            'title_en'                   => ['nullable', 'string', 'max:500'],
            'journal_or_conference_name' => ['nullable', 'string', 'max:300'],
            'publication_year'           => ['required', 'integer', 'min:1950', 'max:'.(date('Y')+2)],
            'doi'                        => ['nullable', 'string', 'max:200'],
            'url'                        => ['nullable', 'url', 'max:500'],
            'volume'                     => ['nullable', 'string', 'max:20'],
            'issue'                      => ['nullable', 'string', 'max:20'],
            'pages'                      => ['nullable', 'string', 'max:30'],
            'abstract_ar'                => ['nullable', 'string', 'max:3000'],
            'abstract_en'                => ['nullable', 'string', 'max:3000'],
        ]);

        $mainTitle = $request->input('title') ?: ($request->input('title_en') ?: $request->input('title_ar'));
        if (empty($mainTitle)) {
            return back()->withErrors(['title' => app()->getLocale() === 'ar' ? 'يرجى إدخال عنوان البحث العلمي.' : 'Paper title is required.'])->withInput();
        }

        $isArabic = preg_match('/[\x{0600}-\x{06FF}]/u', $mainTitle);
        $titleAr = $request->input('title_ar') ?: ($isArabic ? $mainTitle : null);
        $titleEn = $request->input('title_en') ?: (!$isArabic ? $mainTitle : $mainTitle);

        $data = [
            'publication_type'           => $validated['publication_type'],
            'title_ar'                   => $titleAr,
            'title_en'                   => $titleEn,
            'journal_or_conference_name' => $validated['journal_or_conference_name'] ?? null,
            'publication_year'           => $validated['publication_year'],
            'doi'                        => $validated['doi'] ?? null,
            'publisher_url'              => $validated['url'] ?? null,
            'verification_status'        => 'verified',
            'verified_at'                => now(),
        ];

        $publication->update($data);

        return redirect()
            ->route('faculty.publications.index', ['locale' => $locale])
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث المنشور بنجاح.' : 'Publication updated successfully.');
    }

    public function destroy(string $locale, Publication $publication)
    {
        $faculty = $this->getFaculty();
        abort_unless($publication->authors()->where('faculty_member_id', $faculty->id)->exists(), 403);
        $publication->authors()->where('faculty_member_id', $faculty->id)->delete();
        // Only delete if no other authors
        if ($publication->authors()->count() === 0) {
            $publication->delete();
        }

        return redirect()
            ->route('faculty.publications.index', ['locale' => $locale])
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف المنشور.' : 'Publication removed.');
    }
}
