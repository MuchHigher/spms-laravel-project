@extends('layouts.app')

@section('title', $task->exists ? 'Edit Tugas' : 'Tambah Tugas')
@section('page_title', $task->exists ? 'Edit Tugas' : 'Tambah Tugas')
@section('page_subtitle', 'Atur tugas proyek, prioritas, assignee developer, dan status.')

@section('content')
    <form class="card" method="POST" action="{{ $task->exists ? route('tasks.update', $task) : route('tasks.store') }}">
        @csrf
        @if($task->exists)
            @method('PUT')
        @endif

        <div class="form-grid">
            <div class="field">
                <label for="project_id">Proyek</label>
                <select id="project_id" name="project_id" required>
                    <option value="">Pilih proyek</option>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}" @selected(old('project_id', $task->project_id) == $project->id)>{{ $project->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="title">Judul Tugas</label>
                <input id="title" name="title" value="{{ old('title', $task->title) }}" required>
            </div>

            <div class="field">
                <label for="priority">Prioritas</label>
                <select id="priority" name="priority" required>
                    <option value="low" @selected(old('priority', $task->priority) === 'low')>Low</option>
                    <option value="medium" @selected(old('priority', $task->priority ?: 'medium') === 'medium')>Medium</option>
                    <option value="high" @selected(old('priority', $task->priority) === 'high')>High</option>
                    <option value="critical" @selected(old('priority', $task->priority) === 'critical')>Critical</option>
                </select>
            </div>

            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="todo" @selected(old('status', $task->status ?: 'todo') === 'todo')>To Do</option>
                    <option value="in_progress" @selected(old('status', $task->status) === 'in_progress')>In Progress</option>
                    <option value="done" @selected(old('status', $task->status) === 'done')>Done</option>
                </select>
            </div>

            <div class="field">
                <label for="due_date">Deadline</label>
                <input id="due_date" type="date" name="due_date" value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}">
            </div>

            <div class="field full">
                <label>Assignee Developer</label>
                <div class="check-list">
                    @foreach($developers as $developer)
                        <label class="check-item">
                            <input type="checkbox" name="assignee_ids[]" value="{{ $developer->id }}" @checked(in_array($developer->id, old('assignee_ids', $selectedAssignees)))>
                            {{ $developer->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="field full">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description">{{ old('description', $task->description) }}</textarea>
            </div>
        </div>

        <div class="actions mt-16">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-muted" href="{{ route('tasks.index') }}">Batal</a>
        </div>
    </form>
@endsection
