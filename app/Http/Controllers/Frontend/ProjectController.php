<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Location;
use App\Models\Phase;
use App\Models\Project;
use App\Models\ProjectGallery;
use App\Models\Type;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Project listing with shareable GET filters (Phase 4 rebuild).
     * Query params: keyword, category, phase, type, location, sort.
     */
    public function index(Request $request)
    {
        $projects = Project::with('category', 'location', 'type', 'phase')->latest();

        if ($request->filled('category')) {
            $projects->where('category_id', $request->integer('category'));
        }
        if ($request->filled('phase')) {
            $projects->where('phase_id', $request->integer('phase'));
        }
        if ($request->filled('type')) {
            $projects->where('type_id', $request->integer('type'));
        }
        if ($request->filled('location')) {
            $projects->where('location_id', $request->integer('location'));
        }
        if ($request->filled('keyword')) {
            $kw = '%' . $request->input('keyword') . '%';
            $projects->where(function ($q) use ($kw) {
                $q->where('title', 'like', $kw)
                    ->orWhere('address', 'like', $kw)
                    ->orWhere('details', 'like', $kw);
            });
        }
        if ($request->input('sort') === 'size-desc') {
            $projects->orderByRaw('CAST(building_size AS UNSIGNED) DESC');
        } elseif ($request->input('sort') === 'size-asc') {
            $projects->orderByRaw('CAST(building_size AS UNSIGNED) ASC');
        }

        $projects = $projects->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $phases = Phase::orderBy('name')->get();
        $types = Type::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('frontend.projects', compact('projects', 'categories', 'phases', 'types', 'locations'));
    }

    /**
     * Legacy POST search → redirect to shareable GET listing.
     */
    public function search(Request $request)
    {
        return redirect()->route('frontend.projects', array_filter([
            'keyword' => $request->input('keyword'),
            'category' => $request->input('category'),
            'phase' => $request->input('phase'),
            'type' => $request->input('type'),
            'location' => $request->input('location'),
        ], function ($v) {
            return $v !== null && $v !== '';
        }));
    }

    /**
     * Project detail by slug (route-model binding via getRouteKeyName).
     */
    public function showBySlug(Project $project)
    {
        $project->load('category', 'location', 'type', 'phase');
        $similarProjects = Project::with('category', 'location', 'type', 'phase')
            ->where('type_id', $project->type_id)
            ->where('id', '!=', $project->id)
            ->latest()->take(3)->get();
        $sliders = ProjectGallery::where('project_id', $project->id)->where('type', 'slider')->get();
        $galleries = ProjectGallery::where('project_id', $project->id)->where('type', 'gallery')->get();
        $videos = ProjectGallery::where('project_id', $project->id)->where('type', 'video')->get();

        // Fallbacks so the detail gallery is never blank on migrated data.
        if ($sliders->isEmpty()) {
            $sliders = $galleries->isNotEmpty() ? $galleries : collect([(object) ['url' => $project->banner]]);
        }

        return view('frontend.project-detail', compact('project', 'sliders', 'galleries', 'videos', 'similarProjects'));
    }

    /**
     * Legacy /project-detail/{id} → 301 to slug URL.
     */
    public function show($projectId)
    {
        $project = Project::findOrFail($projectId);

        return redirect()->route('frontend.project.showBySlug', $project, 301);
    }

    // --- Legacy filter routes → 301 to the unified filtered listing ---

    public function showByCategory($categoryId)
    {
        return redirect()->route('frontend.projects', ['category' => $categoryId], 301);
    }

    public function showByLocation($locationId)
    {
        return redirect()->route('frontend.projects', ['location' => $locationId], 301);
    }

    public function showByPhase($phaseId)
    {
        return redirect()->route('frontend.projects', ['phase' => $phaseId], 301);
    }

    public function showByType($typeId)
    {
        return redirect()->route('frontend.projects', ['type' => $typeId], 301);
    }
}
