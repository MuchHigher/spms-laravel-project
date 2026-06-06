@extends('layouts.app')

@section('title', $project->exists ? 'Edit Proyek' : 'Tambah Proyek')
@section('page_title', $project->exists ? 'Edit Proyek' : 'Tambah Proyek')
@section('page_subtitle', 'Lengkapi data proyek perangkat lunak dan alokasi tim.')

@section('content')
    <form class="card" method="POST" action="{{ $project->exists ? route('projects.update', $project) : route('projects.store') }}">
        @csrf
        @if($project->exists)
            @method('PUT')
        @endif

        <div class="form-grid">
            <div class="field">
                <label for="name">Nama Proyek</label>
                <input id="name" name="name" value="{{ old('name', $project->name) }}" required>
            </div>

            <div class="field">
                <label for="client_id">Klien</label>
                <select id="client_id" name="client_id" required>
                    <option value="">Pilih klien</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" @selected(old('client_id', $project->client_id) == $client->id)>{{ $client->company_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="project_manager_id">Project Manager</label>
                <select id="project_manager_id" name="project_manager_id" required>
                    <option value="">Pilih project manager</option>
                    @foreach($projectManagers as $manager)
                        <option value="{{ $manager->id }}" @selected(old('project_manager_id', $project->project_manager_id ?: auth()->id()) == $manager->id)>{{ $manager->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="active" @selected(old('status', $project->status) === 'active')>Aktif</option>
                    <option value="completed" @selected(old('status', $project->status) === 'completed')>Selesai</option>
                    <option value="on_hold" @selected(old('status', $project->status) === 'on_hold')>Ditangguhkan</option>
                </select>
            </div>

            <div class="field">
                <label for="start_date">Tanggal Mulai</label>
                <input id="start_date" type="date" name="start_date" value="{{ old('start_date', optional($project->start_date)->format('Y-m-d')) }}" required>
            </div>

            <div class="field">
                <label for="end_date">Tanggal Selesai</label>
                <input id="end_date" type="date" name="end_date" value="{{ old('end_date', optional($project->end_date)->format('Y-m-d')) }}">
            </div>

            <div class="field">
                <label for="budget">Anggaran</label>
                <input id="budget" type="number" min="0" step="1000" name="budget" value="{{ old('budget', $project->budget ?? 0) }}" required>
            </div>

            <div class="field full">
                <label>Anggota Tim Developer</label>
                <div class="check-list">
                    @foreach($developers as $developer)
                        <label class="check-item">
                            <input type="checkbox" name="member_ids[]" value="{{ $developer->id }}" @checked(in_array($developer->id, old('member_ids', $selectedMembers)))>
                            {{ $developer->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="field full">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description">{{ old('description', $project->description) }}</textarea>
            </div>
        </div>

        <div class="actions mt-16">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-muted" href="{{ route('projects.index') }}">Batal</a>
        </div>
    </form>
@endsection
