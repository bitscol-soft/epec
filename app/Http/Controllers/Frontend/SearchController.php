<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Project;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $projects = collect();
        $pages = collect();

        if ($q !== '') {
            $projects = Project::with(['phase', 'location'])
                ->where(function ($w) use ($q) {
                    $w->where('title', 'like', "%{$q}%")
                        ->orWhere('address', 'like', "%{$q}%");
                })
                ->latest()
                ->take(10)
                ->get();

            $pages = Page::where('is_active', 1)
                ->where(function ($w) use ($q) {
                    $w->where('title', 'like', "%{$q}%")
                        ->orWhere('sub_title', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                })
                ->latest('updated_at')
                ->take(10)
                ->get();
        }

        return view('frontend.search-results', compact('q', 'projects', 'pages'));
    }
}
