@extends('layouts.app')

@section('title', $userModel->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('page_title', $userModel->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('page_subtitle', 'Atur data login, role, dan status pengguna sistem.')

@section('content')
    <form class="card" method="POST" action="{{ $userModel->exists ? route('users.update', $userModel) : route('users.store') }}">
        @csrf
        @if($userModel->exists)
            @method('PUT')
        @endif

        <div class="form-grid">
            <div class="field">
                <label for="name">Nama</label>
                <input id="name" name="name" value="{{ old('name', $userModel->name) }}" required>
            </div>

            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" value="{{ old('username', $userModel->username) }}" required>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $userModel->email) }}" required>
            </div>

            <div class="field">
                <label for="password">Password {{ $userModel->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
                <input id="password" type="password" name="password" {{ $userModel->exists ? '' : 'required' }}>
            </div>

            <div class="field">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="admin" @selected(old('role', $userModel->role) === 'admin')>Admin</option>
                    <option value="project_manager" @selected(old('role', $userModel->role) === 'project_manager')>Project Manager</option>
                    <option value="developer" @selected(old('role', $userModel->role ?: 'developer') === 'developer')>Developer</option>
                    <option value="client" @selected(old('role', $userModel->role) === 'client')>Klien</option>
                </select>
            </div>

            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    <option value="active" @selected(old('status', $userModel->status ?: 'active') === 'active')>Aktif</option>
                    <option value="inactive" @selected(old('status', $userModel->status) === 'inactive')>Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="actions mt-16">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-muted" href="{{ route('users.index') }}">Batal</a>
        </div>
    </form>
@endsection
