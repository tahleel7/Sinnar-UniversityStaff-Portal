<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicRank;
use App\Models\College;
use App\Models\Department;
use App\Models\Specialization;

class AcademicStructureController extends Controller
{
    public function index()
    {
        $colleges = College::withCount('departments')->orderBy('name_ar')->get();

        $departments = Department::with('college')
            ->withCount('facultyMembers')
            ->where('is_active', true)
            ->orderBy('name_ar')
            ->get();

        $academicRanks = AcademicRank::withCount('facultyMembers')
            ->where('is_active', true)
            ->orderBy('order_level')
            ->get();

        $specializations = Specialization::withCount('facultyMembers')
            ->where('is_active', true)
            ->orderBy('name_ar')
            ->get();

        return view('admin.structure.index', compact(
            'colleges', 'departments', 'academicRanks', 'specializations'
        ));
    }
}
