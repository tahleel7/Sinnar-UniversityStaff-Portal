<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AcademicRank;
use App\Models\Department;
use App\Models\FacultyMember;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FacultyDirectoryController extends Controller
{
    public function index()
    {
        $query = FacultyMember::where('profile_status', 'published')
            ->with(['academicRank', 'department', 'researchInterests', 'academicIdentifiers', 'publications']);

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name_ar', 'like', "%{$search}%")
                  ->orWhere('last_name_ar', 'like', "%{$search}%")
                  ->orWhere('first_name_en', 'like', "%{$search}%")
                  ->orWhere('last_name_en', 'like', "%{$search}%")
                  ->orWhere('sub_specialization_ar', 'like', "%{$search}%")
                  ->orWhere('sub_specialization_en', 'like', "%{$search}%");
            });
        }

        if ($deptSlug = request('department')) {
            $query->whereHas('department', fn($q) => $q->where('slug', $deptSlug));
        }

        if ($rankSlug = request('rank')) {
            $query->whereHas('academicRank', fn($q) => $q->where('slug', $rankSlug));
        }

        $faculty = $query->join('academic_ranks', 'faculty_members.academic_rank_id', '=', 'academic_ranks.id')
            ->select('faculty_members.*')
            ->orderBy('academic_ranks.order_level', 'asc')
            ->orderBy('faculty_members.first_name_ar', 'asc')
            ->orderBy('faculty_members.last_name_ar', 'asc')
            ->paginate(15);

        $departments = Department::where('is_active', true)->orderBy('name_ar')->get();
        $ranks       = AcademicRank::where('is_active', true)->orderBy('order_level')->get();

        return view('public.faculty.index', compact('faculty', 'departments', 'ranks'));
    }

    public function show(string $locale, string $slug)
    {
        $slugDecoded = urldecode($slug);
        $slugSlugified = \Illuminate\Support\Str::slug($slugDecoded);

        $member = FacultyMember::where(function ($q) use ($slug, $slugDecoded, $slugSlugified) {
                $q->where('slug', $slug)
                  ->orWhere('slug', $slugDecoded)
                  ->orWhere('slug', $slugSlugified)
                  ->orWhere(function ($sub) use ($slugDecoded) {
                      $sub->whereRaw("CONCAT(first_name_en, ' ', last_name_en) = ?", [$slugDecoded])
                          ->orWhereRaw("CONCAT(first_name_ar, ' ', last_name_ar) = ?", [$slugDecoded]);
                  });
                if (is_numeric($slug)) {
                    $q->orWhere('id', (int)$slug);
                }
            })
            ->where(function ($q) {
                $q->whereIn('profile_status', ['published', 'under_review'])
                  ->orWhere('is_public', true);
            })
            ->with([
                'academicRank', 'department.college', 'specialization',
                'researchInterests', 'academicIdentifiers',
            ])
            ->firstOrFail();

        $qualifications = $member->qualifications()->orderByDesc('graduation_year')->get();
        $employment     = $member->employmentHistories()->orderByDesc('start_date')->get();
        $publications   = $member->publications()->with('authors')->orderByDesc('publication_year')->get();
        $projects       = $member->projects()->orderByDesc('start_date')->get();
        $identifiers    = $member->academicIdentifiers;

        return view('public.faculty.show', compact('member', 'qualifications', 'employment', 'publications', 'projects', 'identifiers'));
    }

    public function downloadCv(string $locale, string $slug)
    {
        $slugDecoded = urldecode($slug);
        $slugSlugified = Str::slug($slugDecoded);

        $member = FacultyMember::where(function ($q) use ($slug, $slugDecoded, $slugSlugified) {
            $q->where('slug', $slug)
              ->orWhere('slug', $slugDecoded)
              ->orWhere('slug', $slugSlugified);
        })->firstOrFail();

        if (!$member->cv_path || !Storage::disk('public')->exists($member->cv_path)) {
            abort(404, app()->getLocale() === 'ar' ? 'ملف السيرة الذاتية غير موجود.' : 'CV file not found.');
        }

        $ext = strtolower(pathinfo($member->cv_path, PATHINFO_EXTENSION) ?: 'pdf');
        $mime = Storage::disk('public')->mimeType($member->cv_path) ?: ($ext === 'pdf' ? 'application/pdf' : 'application/octet-stream');
        $slugName = Str::slug($member->full_name_en ?: $member->full_name_ar) ?: ('faculty-' . $member->id);
        $filename = 'CV_' . $slugName . '.' . $ext;

        return Storage::disk('public')->download($member->cv_path, $filename, [
            'Content-Type' => $mime,
        ]);
    }

    public function viewCv(string $locale, string $slug)
    {
        $slugDecoded = urldecode($slug);
        $slugSlugified = Str::slug($slugDecoded);

        $member = FacultyMember::where(function ($q) use ($slug, $slugDecoded, $slugSlugified) {
            $q->where('slug', $slug)
              ->orWhere('slug', $slugDecoded)
              ->orWhere('slug', $slugSlugified);
        })->firstOrFail();

        if (!$member->cv_path || !Storage::disk('public')->exists($member->cv_path)) {
            abort(404, app()->getLocale() === 'ar' ? 'ملف السيرة الذاتية غير موجود.' : 'CV file not found.');
        }

        $filePath = Storage::disk('public')->path($member->cv_path);
        $ext = strtolower(pathinfo($member->cv_path, PATHINFO_EXTENSION) ?: 'pdf');
        $mime = Storage::disk('public')->mimeType($member->cv_path) ?: ($ext === 'pdf' ? 'application/pdf' : 'application/octet-stream');
        $slugName = Str::slug($member->full_name_en ?: $member->full_name_ar) ?: ('faculty-' . $member->id);
        $filename = 'CV_' . $slugName . '.' . $ext;

        return response()->file($filePath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }
}
