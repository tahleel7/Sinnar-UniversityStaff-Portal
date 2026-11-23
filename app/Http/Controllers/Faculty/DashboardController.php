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

        if ($user->isSuperAdmin() && !$user->facultyMember) {
            return redirect()->route('admin.dashboard', ['locale' => app()->getLocale()]);
        }

        $faculty = $user->facultyMember()->with([
            'academicRank', 'department', 'researchInterests', 'qualifications', 'employmentHistories', 'publications'
        ])->firstOrFail();

        // Dynamically compute live completion percentage from real database attributes
        $completionPercentage = $faculty->calculateCompletionPercentage();
        if ($faculty->completion_percentage !== $completionPercentage) {
            $faculty->update(['completion_percentage' => $completionPercentage]);
        }

        $pendingRequests    = $faculty->profileUpdateRequests()->whereIn('status', ['submitted', 'pending', 'under_review'])->count();
        $publicationCount   = $faculty->publications()->count();
        $qualificationCount = $faculty->qualifications()->count();
        $employmentCount    = $faculty->employmentHistories()->count();
        $interestCount      = $faculty->researchInterests()->count();
        $identifierCount    = $faculty->academicIdentifiers()->count();

        return view('faculty.dashboard', compact(
            'faculty', 'pendingRequests', 'publicationCount',
            'qualificationCount', 'employmentCount', 'interestCount', 'identifierCount',
            'completionPercentage'
        ));
    }
}
