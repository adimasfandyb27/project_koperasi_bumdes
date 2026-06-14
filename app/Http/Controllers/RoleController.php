<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use App\Models\Role;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:role.manage');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::withCount('users')
            ->latest()
            ->paginate(10);

        $totalRoles = Role::count();

        return view('roles.index', compact(
            'roles',
            'totalRoles'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::all();
        return view('roles.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:roles,name|max:255'
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web'
        ]);

        activity()
            ->causedBy(auth()->user())
            ->performedOn($role)
            ->withProperties([
                'note' => 'Role baru dibuat: ' . $role->name,
                'module' => 'Role',
            ])
            ->log('Role created');

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $role = Role::with([
            'permissions',
            'users'
        ])->findOrFail($id);

        return view('roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $role = Role::findOrFail($id);

        return view('roles.edit', [
            'role' => $role,
            'permissions' => Permission::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $role = Role::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id,
            'permissions' => 'array',
        ]);

        // update role name
        $role->update([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        activity()
            ->causedBy(auth()->user())
            ->performedOn($role)
            ->withProperties([
                'note' => 'Role diupdate menjadi ' . $validated['name'],
                'old_name' => $role->getOriginal('name'),
                'new_name' => $validated['name'],
                'module' => 'Role',
            ])
            ->log('Role updated');

        // 🔥 INI YANG KAMU LUPA
        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role = Role::findOrFail($id);

        if ($role->name == 'Super Admin') {

            return back()->with(
                'error',
                'Role Super Admin tidak boleh dihapus'
            );
        }

        activity()
            ->causedBy(auth()->user())
            ->withProperties([
                'note' => 'Role dihapus: ' . $role->name,
                'module' => 'Role',
            ])
            ->log('Role deleted');

        $role->delete();


        return redirect()
            ->route('roles.index')
            ->with('success', 'Role berhasil dihapus');
    }
}
