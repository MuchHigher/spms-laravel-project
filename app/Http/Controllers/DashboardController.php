<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $projects = $this->visibleProjects();
        $projectIds = $projects->pluck('id');

        $tasks = Task::query()->whereIn('project_id', $projectIds);

        if ($user->isDeveloper()) {
            $tasks->whereHas('assignees', fn ($query) => $query->where('users.id', $user->id));
        }

        $taskRows = (clone $tasks)->get();

        $stats = [
            'projects' => $projects->count(),
            'active_projects' => $projects->where('status', 'active')->count(),
            'tasks' => $taskRows->count(),
            'done_tasks' => $taskRows->where('status', 'done')->count(),
            'clients' => $user->isClient() ? 1 : Client::count(),
            'users' => $user->isAdmin() ? User::count() : null,
        ];

        $statusCounts = [
            'To Do' => $taskRows->where('status', 'todo')->count(),
            'In Progress' => $taskRows->where('status', 'in_progress')->count(),
            'Done' => $taskRows->where('status', 'done')->count(),
        ];

        return view('dashboard', [
            'stats' => $stats,
            'statusCounts' => $statusCounts,
            'recentProjects' => $projects->sortByDesc('updated_at')->take(5),
        ]);
    }

    private function visibleProjects()
    {
        $user = Auth::user();

        return Project::with(['client', 'projectManager', 'tasks'])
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
            })
            ->latest()
            ->get();
    }
}
