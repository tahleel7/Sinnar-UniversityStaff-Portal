<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicationApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Publication::verified()->with(['authors.facultyMember', 'facultyMembers']);

        if ($request->filled('type')) {
            $query->where('publication_type', $request->type);
        }

        if ($request->filled('year')) {
            $query->where('publication_year', $request->year);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $publications = $query->orderBy('publication_year', 'desc')
            ->paginate($request->input('per_page', 15));

        return response()->json(['success' => true, 'data' => $publications]);
    }
}
