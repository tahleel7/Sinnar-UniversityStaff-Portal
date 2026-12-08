<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\FacultyMember;
use App\Models\Publication;
use App\Models\ResearchProject;
use App\Models\SiteSetting;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'faculty'      => FacultyMember::where('profile_status', 'published')->count(),
            'departments'  => Department::where('is_active', true)->count(),
            'publications' => Publication::where('verification_status', 'verified')->count(),
            'projects'     => ResearchProject::where('status', '!=', 'cancelled')->count(),
        ];

        $featuredFaculty = FacultyMember::where('profile_status', 'published')
            ->with(['academicRank', 'department', 'specialization', 'researchInterests'])
            ->orderByRankHierarchy()
            ->take(6)
            ->get();

        $departments = Department::where('is_active', true)
            ->with('college')
            ->withCount([
                'facultyMembers' => fn($q) => $q->where('profile_status', 'published'),
                'specializations'
            ])
            ->orderBy('name_ar')
            ->get();

        $recentPublications = Publication::where('verification_status', 'verified')
            ->with('authors')
            ->orderByDesc('publication_year')
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        $heroSlides = SiteSetting::resolveHeroCircularSlides();
        $heroCircularImageUrl = $heroSlides[0] ?? null;

        return view('public.home', compact('stats', 'featuredFaculty', 'departments', 'recentPublications', 'heroSlides', 'heroCircularImageUrl'));
    }
}
