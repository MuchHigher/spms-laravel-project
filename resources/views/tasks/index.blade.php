@extends('layouts.app')

@section('title', 'Tugas')
@section('page_title', 'Manajemen Tugas')
@section('page_subtitle', 'Daftar tugas proyek berdasarkan status, prioritas, dan assignee.')

@section('content')
    <section class="card">
        <div class="toolbar">
            <h3>Daftar Tugas</h3>
            @if(auth()->user()->isAdmin() || auth()->user()->isProjectManager())
                <a class="btn btn-primary" href="{{ route('tasks.create') }}">Tambah Tugas</a>
            @endif
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tugas</th>
                        <th>Proyek</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Deadline</th>
                        <th>Assignee</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td><strong>{{ $task->title }}</strong><br><span class="muted">{{ $task->description }}</span></td>
                            <td>{{ $task->project?->name }}</td>
                            <td><span class="badge badge-{{ $task->priority }}">{{ $task->priorityLabel() }}</span></td>
                            <td><span class="badge badge-{{ $task->status === 'done' ? 'done' : ($task->status === 'in_progress' ? 'progress' : 'todo') }}">{{ $task->statusLabel() }}</span></td>
                            <td>{{ $task->due_date?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $task->assignees->pluck('name')->join(', ') ?: '-' }}</td>
                            <td>
                                <div class="actions">
                                    <form method="POST" action="{{ route('tasks.status', $task) }}" class="actions">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status">
                                            <option value="todo" @selected($task->status === 'todo')>To Do</option>
                                            <option value="in_progress" @selected($task->status === 'in_progress')>In Progress</option>
                                            <option value="done" @selected($task->status === 'done')>Done</option>
                                        </select>
                                        <button class="btn btn-muted" type="submit">Update</button>
                                    </form>

                                    @if(auth()->user()->isAdmin() || auth()->id() === $task->project?->project_manager_id)
                                        <a class="btn btn-muted" href="{{ route('tasks.edit', $task) }}">Edit</a>
                                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Hapus tugas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger" type="submit">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Belum ada data tugas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-16">{{ $tasks->links() }}</div>
    </section>
@endsection
