<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\FacultyMember;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FacultyApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = FacultyMember::publiclyVisible()->with([
            'department.college',
            'academicRank',
            'specialization',
            'academicIdentifiers',
            'researchInterests',
        ]);

        if ($request->filled('department')) {
            $query->whereHas('department', fn($q) => $q->where('slug', $request->department)->orWhere('code', $request->department));
        }

        if ($request->filled('rank')) {
            $query->whereHas('academicRank', fn($q) => $q->where('slug', $request->rank));
        }

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('first_name_ar', 'like', "%{$term}%")
                  ->orWhere('last_name_ar', 'like', "%{$term}%")
                  ->orWhere('first_name_en', 'like', "%{$term}%")
                  ->orWhere('last_name_en', 'like', "%{$term}%");
            });
        }

        $faculty = $query->paginate($request->input('per_page', 15));

        return response()->json(['success' => true, 'data' => $faculty]);
    }

    public function show(string $slug): JsonResponse
    {
        $faculty = FacultyMember::publiclyVisible()
            ->where('slug', $slug)
            ->with([
                'department.college',
                'academicRank',
                'specialization',
                'qualifications.degree',
                'employmentHistories',
                'researchInterests',
                'academicIdentifiers',
                'publications' => fn($q) => $q->where('verification_status', 'verified')->orderBy('publication_year', 'desc'),
                'projects' => fn($q) => $q->where('verification_status', 'verified'),
            ])
            ->first();

        if (!$faculty) {
            return response()->json(['success' => false, 'message' => 'Faculty member profile not found.'], 404);
        }

        return response()->json(['success' => true, 'data' => $faculty]);
    }
}
