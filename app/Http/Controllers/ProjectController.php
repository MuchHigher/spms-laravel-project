<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        return view('projects.index', [
            'projects' => $this->visibleProjectsQuery()->with(['client', 'projectManager', 'tasks'])->latest()->paginate(10),
        ]);
    }

    public function create()
    {
        $this->ensureCanManage();

        return view('projects.form', $this->formData(new Project()));
    }

    public function store(Request $request)
    {
        $this->ensureCanManage();

        $data = $this->validated($request);
        $memberIds = $data['member_ids'] ?? [];
        unset($data['member_ids']);

        $project = Project::create($data);
        $project->members()->sync($memberIds);

        return redirect()->route('projects.show', $project)->with('success', 'Proyek berhasil dibuat.');
    }

    public function show(Project $project)
    {
        $this->ensureCanView($project);

        return view('projects.show', [
            'project' => $project->load(['client.user', 'projectManager', 'members', 'tasks.assignees', 'feedback.user']),
        ]);
    }

    public function edit(Project $project)
    {
        $this->ensureCanManage($project);

        return view('projects.form', $this->formData($project));
    }

    public function update(Request $request, Project $project)
    {
        $this->ensureCanManage($project);

        $data = $this->validated($request);
        $memberIds = $data['member_ids'] ?? [];
        unset($data['member_ids']);

        $project->update($data);
        $project->members()->sync($memberIds);

        return redirect()->route('projects.show', $project)->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        $this->ensureCanManage($project);
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'project_manager_id' => ['required', 'exists:users,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'budget' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,completed,on_hold'],
            'member_ids' => ['array'],
            'member_ids.*' => ['exists:users,id'],
        ]);
    }

    private function formData(Project $project): array
    {
        return [
            'project' => $project,
            'clients' => Client::orderBy('company_name')->get(),
            'projectManagers' => User::whereIn('role', ['admin', 'project_manager'])->where('status', 'active')->orderBy('name')->get(),
            'developers' => User::where('role', 'developer')->where('status', 'active')->orderBy('name')->get(),
            'selectedMembers' => $project->exists ? $project->members->pluck('id')->all() : [],
        ];
    }

    private function visibleProjectsQuery()
    {
        $user = Auth::user();

        return Project::query()
            ->when($user->isProjectManager(), fn ($query) => $query->where('project_manager_id', $user->id))
            ->when($user->isClient(), function ($query) use ($user) {
                $query->whereHas('client', fn ($clientQuery) => $clientQuery->where('user_id', $user->id));
            })
            ->when($user->isDeveloper(), function ($query) use ($user) {
                $query->where(function ($projectQuery) use ($user) {
                    $projectQuery
                        ->whereHas('members', fn ($memberQuery) => $memberQuery->where('users.id', $user->id))
                        ->orWhereHas('tasks.assignees', fn ($taskQuery) => $taskQuery->where('users.id', $user->id));
                });
            });
    }

    private function ensureCanView(Project $project): void
    {
        abort_unless($this->visibleProjectsQuery()->whereKey($project->id)->exists(), 403);
    }

    private function ensureCanManage(?Project $project = null): void
    {
        $user = Auth::user();

        if ($project && $user->isProjectManager()) {
            abort_unless($project->project_manager_id === $user->id, 403);
        }

        abort_unless($user->isAdmin() || $user->isProjectManager(), 403);
    }
}
