<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index()
    {
        $this->ensureCanManage();

        return view('clients.index', [
            'clients' => Client::with('user')->latest()->paginate(10),
        ]);
    }

    public function create()
    {
        $this->ensureCanManage();

        return view('clients.form', [
            'client' => new Client(),
            'clientUsers' => User::where('role', 'client')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureCanManage();

        Client::create($this->validated($request));

        return redirect()->route('clients.index')->with('success', 'Data klien berhasil ditambahkan.');
    }

    public function edit(Client $client)
    {
        $this->ensureCanManage();

        return view('clients.form', [
            'client' => $client,
            'clientUsers' => User::where('role', 'client')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Client $client)
    {
        $this->ensureCanManage();

        $client->update($this->validated($request, $client));

        return redirect()->route('clients.index')->with('success', 'Data klien berhasil diperbarui.');
    }

    public function destroy(Client $client)
    {
        $this->ensureCanManage();
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Data klien berhasil dihapus.');
    }

    private function validated(Request $request, ?Client $client = null): array
    {
        return $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'company_name' => ['required', 'string', 'max:255'],
            'contact_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('clients')->ignore($client?->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    private function ensureCanManage(): void
    {
        abort_unless(Auth::user()->isAdmin() || Auth::user()->isProjectManager(), 403);
    }
}
