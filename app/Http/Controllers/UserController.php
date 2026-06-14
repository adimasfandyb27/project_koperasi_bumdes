<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:user.manage');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('roles')
            ->latest()
            ->paginate(10);

        $totalUsers = User::count();

        $activeUsers = User::where('status', 1)
            ->count();

        $superAdminCount = User::role('Super Admin')
            ->count();

        return view('users.index', compact('users', 'totalUsers', 'activeUsers', 'superAdminCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::orderBy('name')
            ->get();

        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'status'   => 'required|in:0,1',
            'role'     => 'required|exists:roles,name',
            'password' => 'required|min:8|confirmed',
            'photo'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photo = null;

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('users', 'public');
        }

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'],
            'status'   => $validated['status'],
            'photo'    => $photo,
            'password' => Hash::make($validated['password']),
        ]);

        activity()
            ->causedBy(auth()->user())
            ->useLog('user')
            ->event('created')
            ->withProperties([
                'module' => 'User',
                'action' => 'create',
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'status' => $user->status,
                    'role' => $validated['role'],
                ],

            ])
            ->log("User dibuat: {$user->name} ({$user->email})");

        $user->assignRole($validated['role']);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::with('roles')
            ->findOrFail($id);

        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);

        $roles = Role::orderBy('name')
            ->get();

        return view('users.edit', compact(
            'user',
            'roles'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $oldData = $user->toArray();

        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:users,email,' . $user->id,
            'phone'  => 'nullable|string|max:20',
            'status' => 'required|in:0,1',
            'role'   => 'required|exists:roles,name',
            'photo'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'name'   => $validated['name'],
            'email'  => $validated['email'],
            'phone'  => $validated['phone'],
            'status' => $validated['status'],
        ];

        if ($request->hasFile('photo')) {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $data['photo'] = $request->file('photo')->store('users', 'public');
        }

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:8|confirmed'
            ]);

            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        activity()
            ->causedBy(auth()->user())
            ->useLog('user')
            ->event('updated')
            ->withProperties([
                'module' => 'User',
                'action' => 'update',
                'old_data' => [
                    'name' => $oldData['name'],
                    'email' => $oldData['email'],
                    'phone' => $oldData['phone'],
                    'status' => $oldData['status'],
                ],
                'new_data' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'status' => $user->status,
                    'role' => $validated['role'],
                ],

            ])
            ->log("User diperbarui: {$user->name}");

        $user->syncRoles([$validated['role']]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        if ($user->id == auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        if ($user->photo && Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
        }
        activity()
            ->causedBy(auth()->user())
            ->useLog('user')
            ->event('deleted')
            ->withProperties([
                'module' => 'User',
                'action' => 'delete',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->roles->pluck('name'),
                ],

            ])
            ->log("User dihapus: {$user->name} ({$user->email})");

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
