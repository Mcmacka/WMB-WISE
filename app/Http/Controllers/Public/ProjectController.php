<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::query()
            ->category($request->query('category'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Project::select('category')->distinct()->pluck('category');

        return view('public.projects.index', compact('projects', 'categories'));
    }

    public function show(Project $project)
{
    // Tafuta miradi mingine inayohusiana (kwa mfano ya kategoria moja)
    $related = Project::where('id', '!=', $project->id)
                      ->where('category', $project->category)
                      ->take(3)
                      ->get();

    return view('public.projects.show', compact('project', 'related'));
}
}
