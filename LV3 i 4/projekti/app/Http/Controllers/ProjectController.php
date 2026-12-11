<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProjectController extends Controller
{
    public function index(Request $request) {
        $projects = Auth::user()->memberProjects()->latest()->paginate(10);
        return view('projects.index', ['projects' => $projects]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'completed_tasks' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $project = Auth::user()->ownedProjects()->create($validated);

        // Automatski dodaj voditelja među članove
        $project->members()->attach(Auth::id());

        return redirect(route('projects.index'));
    }

    public function show(Project $project)
    {
        $this->authorizeProject($project);

        return view('projects.show', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        // Provjeri je li korisnik voditelj projekta
        $isOwner = $project->user_id === Auth::id();

        if ($isOwner) {
            // Voditelj može mijenjati sve podatke
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'completed_tasks' => 'nullable|string',
                'start_date' => 'nullable|date',
                'end_date' => 'nullable|date|after_or_equal:start_date',
            ]);

            $project->update($validated);

            return back()->with(
                'success',
                'Projekt je uspješno ažuriran.'
            );
        }

        // Ako nije voditelj, mora biti član projekta
        $this->authorizeProject($project);

        // Član može mijenjati samo obavljene poslove
        $validated = $request->validate([
            'completed_tasks' => 'nullable|string',
        ]);

        $project->update($validated);

        return back()->with(
            'success',
            'Obavljeni poslovi su uspješno ažurirani.'
        );
    }

    public function destroy(Project $project)
    {
        $this->authorizeProject($project);

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Projekt je uspješno obrisan.');
    }

    private function authorizeProject(Project $project): void
    {
        abort_unless(
            $project->user_id === Auth::id() ||
            $project->members()->where('users.id', Auth::id())->exists(),
            403,
            'Nemate pravo pristupa ovom projektu.'
        );
    }

    public function addMember(Request $request, Project $project)
    {
        // Samo voditelj može dodavati članove
        abort_unless(
            $project->user_id === Auth::id(),
            403
        );

        $validated = $request->validate([
            'user_id' => [
                'required',
                'exists:users,id',
                \Illuminate\Validation\Rule::unique('project_user')->where('project_id', $project->id),
            ],
        ]);

        $project->members()->attach($validated['user_id']);

        return back()->with(
            'success',
            'Korisnik je uspješno dodan u projekt.'
        );
    }

    public function removeMember(Project $project, User $user)
    {
        // Samo voditelj može uklanjati članove
        abort_unless(
            $project->user_id === Auth::id(),
            403
        );

        // Voditelj se ne može ukloniti iz vlastitog projekta
        abort_if(
            $project->user_id === $user->id,
            403,
            'Voditelj projekta ne može biti uklonjen.'
        );

        $project->members()->detach($user->id);

        return back()->with(
            'success',
            'Korisnik je uspješno uklonjen iz projekta.'
        );
    }
}
