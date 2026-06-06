<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        return view('tasks.index', [
            'tasks' => $this->visibleTasksQuery()->with(['project.client', 'assignees'])->latest()->paginate(12),
        ]);
    }

    public function create()
    {
        $this->ensureCanManage();

        return view('tasks.form', $this->formData(new Task()));
    }

    public function store(Request $request)
    {
        $this->ensureCanManage();

        $data = $this->validated($request);
        $assigneeIds = $data['assignee_ids'] ?? [];
        unset($data['assignee_ids']);
        $data['status_updated_at'] = now();

        $task = Task::create($data);
        $task->assignees()->sync($assigneeIds);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dibuat.');
    }

    public function edit(Task $task)
    {
        $this->ensureCanManage($task);

        return view('tasks.form', $this->formData($task));
    }

    public function update(Request $request, Task $task)
    {
        $this->ensureCanManage($task);

        $data = $this->validated($request);
        $assigneeIds = $data['assignee_ids'] ?? [];
        unset($data['assignee_ids']);

        if ($task->status !== $data['status']) {
            $data['status_updated_at'] = now();
        }

        $task->update($data);
        $task->assignees()->sync($assigneeIds);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $this->ensureCanUpdateStatus($task);

        $data = $request->validate([
            'status' => ['required', 'in:todo,in_progress,done'],
        ]);

        $task->update([
            'status' => $data['status'],
            'status_updated_at' => now(),
        ]);

        return back()->with('success', 'Status tugas berhasil diperbarui.');
    }

    public function destroy(Task $task)
    {
        $this->ensureCanManage($task);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:low,medium,high,critical'],
            'status' => ['required', 'in:todo,in_progress,done'],
            'due_date' => ['nullable', 'date'],
            'assignee_ids' => ['array'],
            'assignee_ids.*' => ['exists:users,id'],
        ]);
    }

    private function formData(Task $task): array
    {
        return [
            'task' => $task,
            'projects' => Project::orderBy('name')->get(),
            'developers' => User::where('role', 'developer')->where('status', 'active')->orderBy('name')->get(),
            'selectedAssignees' => $task->exists ? $task->assignees->pluck('id')->all() : [],
        ];
    }

    private function visibleTasksQuery()
    {
        $user = Auth::user();

        return Task::query()
            ->whereHas('project', function ($query) use ($user) {
                $query
                    ->when($user->isProjectManager(), fn ($projectQuery) => $projectQuery->where('project_manager_id', $user->id))
                    ->when($user->isClient(), function ($projectQuery) use ($user) {
                        $projectQuery->whereHas('client', fn ($clientQuery) => $clientQuery->where('user_id', $user->id));
                    });
            })
            ->when($user->isDeveloper(), fn ($query) => $query->whereHas('assignees', fn ($assigneeQuery) => $assigneeQuery->where('users.id', $user->id)));
    }

    private function ensureCanManage(?Task $task = null): void
    {
        $user = Auth::user();

        if ($task && $user->isProjectManager()) {
            abort_unless($task->project->project_manager_id === $user->id, 403);
        }

        abort_unless($user->isAdmin() || $user->isProjectManager(), 403);
    }

    private function ensureCanUpdateStatus(Task $task): void
    {
        $user = Auth::user();

        if ($user->isAdmin() || ($user->isProjectManager() && $task->project->project_manager_id === $user->id)) {
            return;
        }

        abort_unless($user->isDeveloper() && $task->assignees()->where('users.id', $user->id)->exists(), 403);
    }
}
