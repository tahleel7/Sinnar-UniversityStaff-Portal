<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $faculty = $user->facultyMember()->with([
            'academicRank', 'department', 'researchInterests',
        ])->firstOrFail();

        $pendingRequests   = $faculty->profileUpdateRequests()->where('status', 'submitted')->count();
        $publicationCount  = $faculty->publications()->count();
        $projectCount      = $faculty->researchProjects()->count();
        $interestCount     = $faculty->researchInterests()->count();

        $recentRequests = $faculty->profileUpdateRequests()
            ->with('reviewedBy')
            ->latest()
            ->take(5)
            ->get();

        return view('faculty.dashboard', compact(
            'faculty', 'pendingRequests', 'publicationCount',
            'projectCount', 'interestCount', 'recentRequests'
        ));
    }
}
