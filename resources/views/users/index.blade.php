@extends('layouts.app')

@section('title', 'Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Admin dapat mengatur user, role, dan status akun.')

@section('content')
    <section class="card">
        <div class="toolbar">
            <h3>Daftar Pengguna</h3>
            <a class="btn btn-primary" href="{{ route('users.create') }}">Tambah Pengguna</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->roleLabel() }}</td>
                            <td><span class="badge badge-{{ $user->status === 'active' ? 'active' : 'hold' }}">{{ $user->status === 'active' ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-muted" href="{{ route('users.edit', $user) }}">Edit</a>
                                    @if(! $user->is(auth()->user()))
                                        <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus pengguna ini?')">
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
                            <td colspan="6">Belum ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-16">{{ $users->links() }}</div>
    </section>
@endsection
