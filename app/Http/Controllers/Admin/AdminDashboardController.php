<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\FacultyMember;
use App\Models\ProfileUpdateRequest;
use App\Models\Publication;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'pending_reviews'    => ProfileUpdateRequest::whereIn('status', ['submitted', 'under_review'])->count(),
            'published_profiles' => FacultyMember::where('profile_status', 'published')->count(),
            'total_faculty'      => FacultyMember::count(),
            'total_publications' => Publication::count(),
        ];

        $recentRequests = ProfileUpdateRequest::whereIn('status', ['submitted', 'under_review'])
            ->with(['facultyMember.department', 'submittedBy'])
            ->latest('submitted_at')
            ->take(8)
            ->get();

        $departmentStats = Department::withCount(['facultyMembers'])
            ->where('is_active', true)
            ->orderByDesc('faculty_members_count')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentRequests', 'departmentStats'));
    }
}
