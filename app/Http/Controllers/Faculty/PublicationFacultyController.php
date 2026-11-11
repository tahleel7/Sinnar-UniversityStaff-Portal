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
            'title_ar'                   => ['nullable', 'string', 'max:500'],
            'title_en'                   => ['required', 'string', 'max:500'],
            'journal_or_conference_name' => ['nullable', 'string', 'max:300'],
            'publication_year'           => ['required', 'integer', 'min:1950', 'max:'.(date('Y')+2)],
            'doi'                        => ['nullable', 'string', 'max:200'],
            'url'                        => ['nullable', 'url', 'max:500'],
            'volume'                     => ['nullable', 'string', 'max:20'],
            'issue'                      => ['nullable', 'string', 'max:20'],
            'pages'                      => ['nullable', 'string', 'max:30'],
            'keywords_en'                => ['nullable', 'string', 'max:500'],
            'abstract_ar'                => ['nullable', 'string', 'max:3000'],
            'abstract_en'                => ['nullable', 'string', 'max:3000'],
        ]);

        $publication = Publication::create(array_merge($validated, ['is_verified' => false]));
        // Attach to faculty as author
        $publication->authors()->attach($faculty->id, ['is_corresponding' => true, 'author_order' => 1]);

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
            'title_ar'                   => ['nullable', 'string', 'max:500'],
            'title_en'                   => ['required', 'string', 'max:500'],
            'journal_or_conference_name' => ['nullable', 'string', 'max:300'],
            'publication_year'           => ['required', 'integer', 'min:1950', 'max:'.(date('Y')+2)],
            'doi'                        => ['nullable', 'string', 'max:200'],
            'url'                        => ['nullable', 'url', 'max:500'],
            'volume'                     => ['nullable', 'string', 'max:20'],
            'issue'                      => ['nullable', 'string', 'max:20'],
            'pages'                      => ['nullable', 'string', 'max:30'],
            'keywords_en'                => ['nullable', 'string', 'max:500'],
            'abstract_ar'                => ['nullable', 'string', 'max:3000'],
            'abstract_en'                => ['nullable', 'string', 'max:3000'],
        ]);

        $publication->update($validated);

        return redirect()
            ->route('faculty.publications.index', ['locale' => $locale])
            ->with('success', app()->getLocale() === 'ar' ? 'تم تحديث المنشور.' : 'Publication updated.');
    }

    public function destroy(string $locale, Publication $publication)
    {
        $faculty = $this->getFaculty();
        abort_unless($publication->authors()->where('faculty_member_id', $faculty->id)->exists(), 403);
        $publication->authors()->detach($faculty->id);
        // Only delete if no other authors
        if ($publication->authors()->count() === 0) {
            $publication->delete();
        }

        return redirect()
            ->route('faculty.publications.index', ['locale' => $locale])
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف المنشور.' : 'Publication removed.');
    }
}
