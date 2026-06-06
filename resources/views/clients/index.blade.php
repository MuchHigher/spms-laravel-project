@extends('layouts.app')

@section('title', 'Klien')
@section('page_title', 'Manajemen Klien')
@section('page_subtitle', 'CRUD data klien dan relasi klien dengan proyek.')

@section('content')
    <section class="card">
        <div class="toolbar">
            <h3>Daftar Klien</h3>
            <a class="btn btn-primary" href="{{ route('clients.create') }}">Tambah Klien</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Perusahaan</th>
                        <th>Kontak</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Akun Login</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td><strong>{{ $client->company_name }}</strong><br><span class="muted">{{ $client->address }}</span></td>
                            <td>{{ $client->contact_name }}</td>
                            <td>{{ $client->email }}</td>
                            <td>{{ $client->phone ?? '-' }}</td>
                            <td>{{ $client->user?->username ?? '-' }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-muted" href="{{ route('clients.edit', $client) }}">Edit</a>
                                    <form method="POST" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('Hapus klien ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada data klien.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-16">{{ $clients->links() }}</div>
    </section>
@endsection
