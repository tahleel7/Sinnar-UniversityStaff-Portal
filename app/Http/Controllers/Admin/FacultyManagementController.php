<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\FacultyMember;
use Illuminate\Http\Request;

class FacultyManagementController extends Controller
{
    public function index()
    {
        $query = FacultyMember::with(['academicRank', 'department']);

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name_ar', 'like', "%{$search}%")
                  ->orWhere('last_name_ar', 'like', "%{$search}%")
                  ->orWhere('first_name_en', 'like', "%{$search}%")
                  ->orWhere('last_name_en', 'like', "%{$search}%")
                  ->orWhere('institutional_email', 'like', "%{$search}%");
            });
        }

        if ($deptId = request('department')) {
            $query->where('department_id', $deptId);
        }

        $members = $query->orderBy('last_name_ar')->paginate(20);
        $departments = Department::where('is_active', true)->orderBy('name_ar')->get();

        return view('admin.faculty.index', compact('members', 'departments'));
    }

    public function show(string $locale, int $member)
    {
        $member = FacultyMember::with([
            'user', 'academicRank', 'department.college', 'specialization',
            'qualifications', 'employmentHistories', 'researchInterests',
            'publications', 'academicIdentifiers',
            'profileUpdateRequests' => fn ($q) => $q->latest()->take(5),
        ])->findOrFail($member);

        return view('admin.faculty.show', compact('member'));
    }
}
