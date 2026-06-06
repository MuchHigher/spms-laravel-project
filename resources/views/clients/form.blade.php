@extends('layouts.app')

@section('title', $client->exists ? 'Edit Klien' : 'Tambah Klien')
@section('page_title', $client->exists ? 'Edit Klien' : 'Tambah Klien')
@section('page_subtitle', 'Kelola data klien yang terhubung dengan proyek.')

@section('content')
    <form class="card" method="POST" action="{{ $client->exists ? route('clients.update', $client) : route('clients.store') }}">
        @csrf
        @if($client->exists)
            @method('PUT')
        @endif

        <div class="form-grid">
            <div class="field">
                <label for="company_name">Nama Perusahaan</label>
                <input id="company_name" name="company_name" value="{{ old('company_name', $client->company_name) }}" required>
            </div>

            <div class="field">
                <label for="contact_name">Nama Kontak</label>
                <input id="contact_name" name="contact_name" value="{{ old('contact_name', $client->contact_name) }}" required>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $client->email) }}" required>
            </div>

            <div class="field">
                <label for="phone">No. HP</label>
                <input id="phone" name="phone" value="{{ old('phone', $client->phone) }}">
            </div>

            <div class="field">
                <label for="user_id">Akun Login Klien</label>
                <select id="user_id" name="user_id">
                    <option value="">Tanpa akun</option>
                    @foreach($clientUsers as $clientUser)
                        <option value="{{ $clientUser->id }}" @selected(old('user_id', $client->user_id) == $clientUser->id)>{{ $clientUser->name }} ({{ $clientUser->username }})</option>
                    @endforeach
                </select>
            </div>

            <div class="field full">
                <label for="address">Alamat</label>
                <textarea id="address" name="address">{{ old('address', $client->address) }}</textarea>
            </div>

            <div class="field full">
                <label for="notes">Catatan</label>
                <textarea id="notes" name="notes">{{ old('notes', $client->notes) }}</textarea>
            </div>
        </div>

        <div class="actions mt-16">
            <button class="btn btn-primary" type="submit">Simpan</button>
            <a class="btn btn-muted" href="{{ route('clients.index') }}">Batal</a>
        </div>
    </form>
@endsection
