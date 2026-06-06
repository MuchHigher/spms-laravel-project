@extends('layouts.app')

@section('title', 'Proyek')
@section('page_title', 'Manajemen Proyek')
@section('page_subtitle', 'CRUD proyek, alokasi tim, status, anggaran, dan progres.')

@section('content')
    <section class="card">
        <div class="toolbar">
            <h3>Daftar Proyek</h3>
            @if(auth()->user()->isAdmin() || auth()->user()->isProjectManager())
                <a class="btn btn-primary" href="{{ route('projects.create') }}">Tambah Proyek</a>
            @endif
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Proyek</th>
                        <th>Klien</th>
                        <th>Project Manager</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th>Progres</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td>
                                <strong>{{ $project->name }}</strong><br>
                                <span class="muted">Rp {{ number_format($project->budget, 0, ',', '.') }}</span>
                            </td>
                            <td>{{ $project->client?->company_name }}</td>
                            <td>{{ $project->projectManager?->name }}</td>
                            <td>{{ $project->start_date?->format('d M Y') }} - {{ $project->end_date?->format('d M Y') ?? 'Berjalan' }}</td>
                            <td><span class="badge badge-{{ $project->status === 'on_hold' ? 'hold' : 'active' }}">{{ $project->statusLabel() }}</span></td>
                            <td>
                                @php($progress = $project->progress())
                                <div class="progress"><span style="width: {{ $progress }}%"></span></div>
                                <small>{{ $progress }}%</small>
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-muted" href="{{ route('projects.show', $project) }}">Detail</a>
                                    @if(auth()->user()->isAdmin() || auth()->id() === $project->project_manager_id)
                                        <a class="btn btn-muted" href="{{ route('projects.edit', $project) }}">Edit</a>
                                        <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Hapus proyek ini?')">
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
                            <td colspan="7">Belum ada data proyek.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-16">{{ $projects->links() }}</div>
    </section>
@endsection
