@extends('layouts.app')

@section('title', 'Detail Proyek')
@section('page_title', $project->name)
@section('page_subtitle', 'Detail proyek, tim, progres tugas, dan feedback klien.')

@section('content')
    <section class="grid grid-2">
        <div class="card">
            <h3>Informasi Proyek</h3>
            <p>{{ $project->description ?: 'Tidak ada deskripsi.' }}</p>
            <p><strong>Klien:</strong> {{ $project->client?->company_name }}</p>
            <p><strong>Project Manager:</strong> {{ $project->projectManager?->name }}</p>
            <p><strong>Periode:</strong> {{ $project->start_date?->format('d M Y') }} - {{ $project->end_date?->format('d M Y') ?? 'Berjalan' }}</p>
            <p><strong>Anggaran:</strong> Rp {{ number_format($project->budget, 0, ',', '.') }}</p>
            <p><strong>Status:</strong> {{ $project->statusLabel() }}</p>
        </div>

        <div class="card">
            <h3>Progres Proyek</h3>
            @php($progress = $project->progress())
            <div class="progress"><span style="width: {{ $progress }}%"></span></div>
            <p><strong>{{ $progress }}%</strong> tugas selesai</p>
            <p class="muted">{{ $project->tasks->where('status', 'done')->count() }} dari {{ $project->tasks->count() }} tugas selesai.</p>
        </div>
    </section>

    <section class="card mt-16">
        <h3>Anggota Tim</h3>
        <div class="actions">
            @forelse($project->members as $member)
                <span class="badge badge-progress">{{ $member->name }}</span>
            @empty
                <span class="muted">Belum ada anggota tim.</span>
            @endforelse
        </div>
    </section>

    <section class="card mt-16">
        <div class="toolbar">
            <h3>Tugas Proyek</h3>
            @if(auth()->user()->isAdmin() || auth()->id() === $project->project_manager_id)
                <a class="btn btn-primary" href="{{ route('tasks.create') }}">Tambah Tugas</a>
            @endif
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tugas</th>
                        <th>Prioritas</th>
                        <th>Status</th>
                        <th>Assignee</th>
                        <th>Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($project->tasks as $task)
                        <tr>
                            <td><strong>{{ $task->title }}</strong><br><span class="muted">{{ $task->description }}</span></td>
                            <td><span class="badge badge-{{ $task->priority }}">{{ $task->priorityLabel() }}</span></td>
                            <td><span class="badge badge-{{ $task->status === 'done' ? 'done' : ($task->status === 'in_progress' ? 'progress' : 'todo') }}">{{ $task->statusLabel() }}</span></td>
                            <td>{{ $task->assignees->pluck('name')->join(', ') ?: '-' }}</td>
                            <td>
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
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada tugas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card mt-16">
        <h3>Feedback Klien</h3>
        <form method="POST" action="{{ route('projects.feedback.store', $project) }}">
            @csrf
            <div class="field">
                <label for="message">Komentar / Feedback</label>
                <textarea id="message" name="message" required>{{ old('message') }}</textarea>
            </div>
            <button class="btn btn-primary mt-16" type="submit">Kirim Feedback</button>
        </form>

        <div class="mt-16">
            @forelse($project->feedback as $feedback)
                <p><strong>{{ $feedback->user?->name }}</strong> <span class="muted">{{ $feedback->created_at->format('d M Y H:i') }}</span><br>{{ $feedback->message }}</p>
            @empty
                <p class="muted">Belum ada feedback.</p>
            @endforelse
        </div>
    </section>
@endsection
