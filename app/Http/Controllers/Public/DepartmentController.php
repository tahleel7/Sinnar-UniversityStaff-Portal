<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::where('is_active', true)
            ->with('college')
            ->withCount(['facultyMembers' => fn($q) => $q->where('profile_status', 'published')])
            ->orderBy('name_ar')
            ->get();

        return view('public.departments.index', compact('departments'));
    }

    public function show(string $locale, string $slug)
    {
        $department = Department::where('slug', $slug)
            ->where('is_active', true)
            ->with('college')
            ->firstOrFail();

        $faculty = $department->facultyMembers()
            ->where('profile_status', 'published')
            ->with(['academicRank', 'researchInterests'])
            ->orderBy('first_name_ar')
            ->orderBy('last_name_ar')
            ->get();

        return view('public.departments.show', compact('department', 'faculty'));
    }
}
