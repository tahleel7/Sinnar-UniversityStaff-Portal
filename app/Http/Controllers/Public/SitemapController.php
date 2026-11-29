<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\FacultyMember;
use App\Models\Publication;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        // Cache the sitemap for 1 hour to reduce DB load from crawlers
        $content = Cache::remember('sitemap_xml', 3600, function () {
            $facultyMembers = FacultyMember::select('slug', 'updated_at')->get();
            $departments    = Department::select('slug', 'updated_at')->get();
            $latestPub      = Publication::latest('updated_at')->first();
            $siteUpdated    = $latestPub?->updated_at?->toAtomString() ?? now()->toAtomString();

            return view('public.sitemap', compact('facultyMembers', 'departments', 'siteUpdated'))->render();
        });

        return response($content, 200)
            ->header('Content-Type', 'application/xml; charset=utf-8')
            ->header('Cache-Control', 'public, max-age=3600, s-maxage=86400')
            ->header('X-Robots-Tag', 'noindex'); // Sitemap itself shouldn't be indexed
    }
}
