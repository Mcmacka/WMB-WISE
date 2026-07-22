<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Reference CRUD controller. Replicate this exact 7-method pattern for
 * Admin\ServiceController, Admin\GalleryController, Admin\TeamMemberController,
 * and Admin\TestimonialController — swap the model/service/request accordingly.
 */
class ProjectController extends Controller
{
    public function __construct(protected ProjectService $projects)
    {
    }

    public function index(): View
    {
        $projects = Project::latest()->paginate(15);

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['cover', 'gallery']);

        $this->projects->create($data, $request->file('cover'), $request->file('gallery', []));

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(StoreProjectRequest $request, Project $project): RedirectResponse
    {
        $data = $request->safe()->except(['cover', 'gallery']);

        $this->projects->update($project, $data, $request->file('cover'), $request->file('gallery', []));

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->projects->delete($project);

        return back()->with('success', 'Project deleted successfully.');
    }
}
