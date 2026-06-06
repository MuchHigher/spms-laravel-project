<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $this->ensureAdmin();

        return view('users.index', [
            'users' => User::latest()->paginate(12),
        ]);
    }

    public function create()
    {
        $this->ensureAdmin();

        return view('users.form', ['userModel' => new User()]);
    }

    public function store(Request $request)
    {
        $this->ensureAdmin();

        User::create($this->validated($request));

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $this->ensureAdmin();

        return view('users.form', ['userModel' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $this->ensureAdmin();

        $data = $this->validated($request, $user);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->ensureAdmin();

        abort_if($user->is(Auth::user()), 422, 'Akun yang sedang login tidak dapat dihapus.');

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $passwordRule = $user ? ['nullable', 'string', 'min:6'] : ['required', 'string', 'min:6'];

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user?->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user?->id)],
            'password' => $passwordRule,
            'role' => ['required', 'in:admin,project_manager,developer,client'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }

    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()->isAdmin(), 403);
    }
}
