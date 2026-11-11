<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AcademicRank;
use App\Models\Department;
use App\Models\FacultyMember;

class FacultyDirectoryController extends Controller
{
    public function index()
    {
        $query = FacultyMember::where('profile_status', 'published')
            ->with(['academicRank', 'department', 'researchInterests', 'academicIdentifiers']);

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
        $member = FacultyMember::where('slug', $slug)
            ->where('profile_status', 'published')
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
}
