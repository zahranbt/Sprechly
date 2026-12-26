<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::latest()->paginate(15);
        $totalAdmins = User::where('role', 'admin')->orWhere('is_admin', true)->count();

        return view('admin.users.index', compact('users', 'totalAdmins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:user,admin'],
            'proficiency_level' => ['nullable', 'in:Beginner,Intermediate,Advanced'],
            'is_active' => ['nullable'],
        ]);

        $validated['is_admin'] = ($validated['role'] === 'admin');
        $validated['is_active'] = $request->has('is_active');
        $validated['email_verified_at'] = now();
        $validated['proficiency_level'] = $validated['proficiency_level'] ?? 'Beginner';

        User::create($validated);

        return redirect()->route('admin.users.index')->with('status', 'User berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'in:user,admin'],
            'proficiency_level' => ['nullable', 'in:Beginner,Intermediate,Advanced'],
            'is_active' => ['nullable'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $validated['is_admin'] = ($validated['role'] === 'admin');
        $validated['is_active'] = $request->has('is_active');

        // Prevent demoting the only admin
        $totalAdmins = User::where('role', 'admin')->orWhere('is_admin', true)->count();
        if ($user->isAdmin() && !$validated['is_admin'] && $totalAdmins <= 1) {
            return back()->withInput()->withErrors(['role' => 'Tidak dapat mengubah role satu-satunya admin dalam sistem.']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('status', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $totalAdmins = User::where('role', 'admin')->orWhere('is_admin', true)->count();

        if ($user->isAdmin() && $totalAdmins <= 1) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus user ini karena merupakan satu-satunya Admin dalam sistem.']);
        }

        if (auth()->id() === $user->id) {
            return back()->withErrors(['user' => 'Akun admin yang sedang aktif tidak bisa dihapus.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'User berhasil dihapus.');
    }
}
