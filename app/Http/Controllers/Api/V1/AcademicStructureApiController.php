<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AcademicRank;
use App\Models\College;
use App\Models\Department;
use App\Models\FacultyMember;
use App\Models\Publication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AcademicStructureApiController extends Controller
{
    public function colleges(): JsonResponse
    {
        $colleges = College::where('is_active', true)->with('departments')->get();
        return response()->json(['success' => true, 'data' => $colleges]);
    }

    public function departments(Request $request): JsonResponse
    {
        $query = Department::where('is_active', true)->with(['college', 'specializations']);

        if ($request->filled('college_code')) {
            $query->whereHas('college', fn($q) => $q->where('code', $request->college_code));
        }

        return response()->json(['success' => true, 'data' => $query->get()]);
    }

    public function ranks(): JsonResponse
    {
        $ranks = AcademicRank::where('is_active', true)->orderBy('order_level')->get();
        return response()->json(['success' => true, 'data' => $ranks]);
    }

    public function stats(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'total_faculty' => FacultyMember::publiclyVisible()->count(),
                'total_departments' => Department::where('is_active', true)->count(),
                'total_publications' => Publication::verified()->count(),
                'verified_identifiers' => \App\Models\AcademicIdentifier::where('is_verified', true)->count(),
            ],
        ]);
    }
}
