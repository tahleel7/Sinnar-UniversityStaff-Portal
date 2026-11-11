<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Publication;

class PublicationController extends Controller
{
    public function index()
    {
        $query = Publication::where('verification_status', 'verified')->with('authors');

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title_en', 'like', "%{$search}%")
                  ->orWhere('title_ar', 'like', "%{$search}%")
                  ->orWhere('journal_or_conference_name', 'like', "%{$search}%");
            });
        }

        if ($type = request('type')) {
            $query->where('publication_type', $type);
        }

        if ($year = request('year')) {
            $query->where('publication_year', $year);
        }

        $publications = $query->orderByDesc('publication_year')
            ->orderByDesc('created_at')
            ->paginate(15);

        $years = Publication::where('verification_status', 'verified')
            ->distinct()
            ->orderByDesc('publication_year')
            ->pluck('publication_year');

        return view('public.publications.index', compact('publications', 'years'));
    }
}
