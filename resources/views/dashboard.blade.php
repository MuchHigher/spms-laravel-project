@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Utama')
@section('page_subtitle', 'Ringkasan progres proyek, tugas, klien, dan tim.')

@section('content')
    <section class="card hero-panel">
        <div>
            <h3>Project control room</h3>
            <p>Kelola proyek perangkat lunak dari perencanaan, pembagian tugas, monitoring progres, sampai feedback klien.</p>
        </div>
        <div class="hero-metrics">
            <div class="hero-metric">
                <span>Progres selesai</span>
                <strong>{{ $stats['tasks'] > 0 ? round(($stats['done_tasks'] / $stats['tasks']) * 100) : 0 }}%</strong>
            </div>
            <div class="hero-metric">
                <span>Role aktif</span>
                <strong>{{ auth()->user()->roleLabel() }}</strong>
            </div>
        </div>
    </section>

    <section class="grid grid-4 mt-16">
        <div class="card stat-card">
            <span>Total Proyek</span>
            <strong>{{ $stats['projects'] }}</strong>
        </div>
        <div class="card stat-card">
            <span>Proyek Aktif</span>
            <strong>{{ $stats['active_projects'] }}</strong>
        </div>
        <div class="card stat-card">
            <span>Total Tugas</span>
            <strong>{{ $stats['tasks'] }}</strong>
        </div>
        <div class="card stat-card">
            <span>Tugas Selesai</span>
            <strong>{{ $stats['done_tasks'] }}</strong>
        </div>
    </section>

    <section class="grid grid-2 mt-16">
        <div class="card">
            <h3>Status Tugas</h3>
            @foreach($statusCounts as $label => $count)
                @php($percent = $stats['tasks'] > 0 ? round(($count / $stats['tasks']) * 100) : 0)
                <p><strong>{{ $label }}</strong> <span class="muted">({{ $count }} tugas)</span></p>
                <div class="progress"><span style="width: {{ $percent }}%"></span></div>
            @endforeach
        </div>

        <div class="card">
            <h3>Laporan Ringkas</h3>
            <p>Sistem ini mengelola proyek perangkat lunak dari tahap perencanaan, pelaksanaan, sampai penyelesaian. Dashboard menampilkan progres pekerjaan, status tugas, klien, dan tim sesuai role pengguna.</p>
            <p class="muted">Role aktif: {{ auth()->user()->roleLabel() }}</p>
        </div>
    </section>

    <section class="card mt-16">
        <div class="toolbar">
            <h3>Proyek Terbaru</h3>
            @if(auth()->user()->isAdmin() || auth()->user()->isProjectManager())
                <a class="btn btn-primary" href="{{ route('projects.create') }}">Tambah Proyek</a>
            @endif
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Proyek</th>
                        <th>Klien</th>
                        <th>Status</th>
                        <th>Progres</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentProjects as $project)
                        <tr>
                            <td><strong>{{ $project->name }}</strong></td>
                            <td>{{ $project->client?->company_name }}</td>
                            <td><span class="badge badge-{{ $project->status === 'on_hold' ? 'hold' : 'active' }}">{{ $project->statusLabel() }}</span></td>
                            <td>
                                @php($progress = $project->progress())
                                <div class="progress"><span style="width: {{ $progress }}%"></span></div>
                                <small>{{ $progress }}%</small>
                            </td>
                            <td><a class="btn btn-muted" href="{{ route('projects.show', $project) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada proyek.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
