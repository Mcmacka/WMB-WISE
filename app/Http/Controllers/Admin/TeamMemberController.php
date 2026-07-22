<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeamMemberRequest;
use App\Models\TeamMember;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    public function __construct(protected ImageOptimizationService $images)
    {
    }

    public function index(): View
    {
        $members = TeamMember::orderBy('order')->paginate(15);

        return view('admin.team.index', compact('members'));
    }

    public function create(): View
    {
        return view('admin.team.create');
    }

    public function store(StoreTeamMemberRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('photo');

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->images->store($request->file('photo'), 'team', maxWidth: 800);
        }

        TeamMember::create($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member added.');
    }

    public function edit(TeamMember $teamMember): View
    {
        return view('admin.team.edit', ['member' => $teamMember]);
    }

    public function update(StoreTeamMemberRequest $request, TeamMember $teamMember): RedirectResponse
    {
        $data = $request->safe()->except('photo');

        if ($request->hasFile('photo')) {
            $this->images->delete($teamMember->photo);
            $data['photo'] = $this->images->store($request->file('photo'), 'team', maxWidth: 800);
        }

        $teamMember->update($data);

        return redirect()->route('admin.team.index')->with('success', 'Team member updated.');
    }

    public function destroy(TeamMember $teamMember): RedirectResponse
    {
        $this->images->delete($teamMember->photo);
        $teamMember->delete();

        return back()->with('success', 'Team member removed.');
    }
}
