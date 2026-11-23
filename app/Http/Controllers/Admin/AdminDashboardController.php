<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicRank;
use App\Models\Department;
use App\Models\FacultyMember;
use App\Models\ProfileUpdateRequest;
use App\Models\Publication;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isCoordinator = $user->isProgramCoordinator() && !$user->isSuperAdmin();
        $managedDepts = $isCoordinator ? $user->getManagedDepartmentsList() : collect();
        $managedDeptIds = $managedDepts->pluck('id')->all();

        if ($isCoordinator && !empty($managedDeptIds)) {
            $totalFaculty = FacultyMember::whereIn('department_id', $managedDeptIds)->count();
            $publishedProfiles = FacultyMember::whereIn('department_id', $managedDeptIds)
                ->where('profile_status', 'published')
                ->count();
            $underReviewProfiles = FacultyMember::whereIn('department_id', $managedDeptIds)
                ->where('profile_status', 'under_review')
                ->count();
            $draftProfiles = FacultyMember::whereIn('department_id', $managedDeptIds)
                ->where('profile_status', 'draft')
                ->count();

            $pendingReviews = ProfileUpdateRequest::whereIn('status', ['submitted', 'under_review'])
                ->whereHas('facultyMember', fn($q) => $q->whereIn('department_id', $managedDeptIds))
                ->count();

            $totalPublications = Publication::whereHas('facultyMembers', fn($q) => $q->whereIn('department_id', $managedDeptIds))
                ->count();

            $stats = [
                'total_faculty'      => $totalFaculty,
                'pending_reviews'    => $pendingReviews,
                'published_profiles' => $publishedProfiles,
                'total_publications' => $totalPublications,
                'completion_rate'    => $totalFaculty > 0 ? round(($publishedProfiles / $totalFaculty) * 100) : 0,
            ];

            // Ranks distribution for coordinator's faculty
            $allRanks = AcademicRank::orderBy('id')->get();
            $facultyByRank = FacultyMember::whereIn('department_id', $managedDeptIds)
                ->selectRaw('academic_rank_id, count(*) as count')
                ->groupBy('academic_rank_id')
                ->pluck('count', 'academic_rank_id')
                ->all();

            $ranksLabels = [];
            $ranksCounts = [];
            foreach ($allRanks as $rank) {
                $cnt = $facultyByRank[$rank->id] ?? 0;
                $ranksLabels[] = app()->getLocale() === 'ar' ? $rank->name_ar : $rank->name_en;
                $ranksCounts[] = $cnt;
            }

            // Programs breakdown for coordinator
            $programsLabels = [];
            $programsFacultyCounts = [];
            $programsPubCounts = [];
            foreach ($managedDepts as $dept) {
                $programsLabels[] = app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en;
                $programsFacultyCounts[] = FacultyMember::where('department_id', $dept->id)->count();
                $programsPubCounts[] = Publication::whereHas('facultyMembers', fn($q) => $q->where('department_id', $dept->id))->count();
            }

            $statusBreakdown = [
                'published'    => $publishedProfiles,
                'under_review' => $underReviewProfiles,
                'draft'        => $draftProfiles,
            ];

            $recentRequests = ProfileUpdateRequest::whereIn('status', ['submitted', 'under_review'])
                ->whereHas('facultyMember', fn($q) => $q->whereIn('department_id', $managedDeptIds))
                ->with(['facultyMember.department', 'submittedBy'])
                ->latest('submitted_at')
                ->take(8)
                ->get();

            $programFaculty = FacultyMember::whereIn('department_id', $managedDeptIds)
                ->with(['academicRank', 'user', 'department'])
                ->latest('created_at')
                ->take(8)
                ->get();

            $department = $managedDepts->first();

            return view('admin.dashboard', compact(
                'stats',
                'recentRequests',
                'department',
                'managedDepts',
                'programFaculty',
                'isCoordinator',
                'ranksLabels',
                'ranksCounts',
                'programsLabels',
                'programsFacultyCounts',
                'programsPubCounts',
                'statusBreakdown'
            ));
        }

        // Super Admin
        $totalFaculty = FacultyMember::count();
        $publishedProfiles = FacultyMember::where('profile_status', 'published')->count();
        $underReviewProfiles = FacultyMember::where('profile_status', 'under_review')->count();
        $draftProfiles = FacultyMember::where('profile_status', 'draft')->count();

        $stats = [
            'pending_reviews'    => ProfileUpdateRequest::whereIn('status', ['submitted', 'under_review'])->count(),
            'published_profiles' => $publishedProfiles,
            'total_faculty'      => $totalFaculty,
            'total_publications' => Publication::count(),
            'completion_rate'    => $totalFaculty > 0 ? round(($publishedProfiles / $totalFaculty) * 100) : 0,
        ];

        $allRanks = AcademicRank::orderBy('id')->get();
        $facultyByRank = FacultyMember::selectRaw('academic_rank_id, count(*) as count')
            ->groupBy('academic_rank_id')
            ->pluck('count', 'academic_rank_id')
            ->all();

        $ranksLabels = [];
        $ranksCounts = [];
        foreach ($allRanks as $rank) {
            $ranksLabels[] = app()->getLocale() === 'ar' ? $rank->name_ar : $rank->name_en;
            $ranksCounts[] = $facultyByRank[$rank->id] ?? 0;
        }

        $topDepartments = Department::withCount('facultyMembers')
            ->where('is_active', true)
            ->orderByDesc('faculty_members_count')
            ->take(8)
            ->get();

        $programsLabels = [];
        $programsFacultyCounts = [];
        $programsPubCounts = [];
        foreach ($topDepartments as $dept) {
            $programsLabels[] = app()->getLocale() === 'ar' ? $dept->name_ar : $dept->name_en;
            $programsFacultyCounts[] = $dept->faculty_members_count;
            $programsPubCounts[] = Publication::whereHas('facultyMembers', fn($q) => $q->where('department_id', $dept->id))->count();
        }

        $statusBreakdown = [
            'published'    => $publishedProfiles,
            'under_review' => $underReviewProfiles,
            'draft'        => $draftProfiles,
        ];

        $recentRequests = ProfileUpdateRequest::whereIn('status', ['submitted', 'under_review'])
            ->with(['facultyMember.department', 'submittedBy'])
            ->latest('submitted_at')
            ->take(8)
            ->get();

        $departmentStats = $topDepartments;

        return view('admin.dashboard', compact(
            'stats',
            'recentRequests',
            'departmentStats',
            'isCoordinator',
            'ranksLabels',
            'ranksCounts',
            'programsLabels',
            'programsFacultyCounts',
            'programsPubCounts',
            'statusBreakdown'
        ));
    }
}
