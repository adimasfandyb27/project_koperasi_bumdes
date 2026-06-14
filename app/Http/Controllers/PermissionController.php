<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Permission::withCount('roles');

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $permissions = $query
            ->orderBy('id', 'desc')
            ->get();

        // TOTAL PERMISSION (BENAR)
        $totalPermissions = Permission::count();

        return view('permissions.index', compact('permissions', 'totalPermissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('permissions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name'
        ]);

        $permission = Permission::create([
            'name' => $request->name,
            'guard_name' => 'web',
        ]);

        activity()
            ->causedBy(auth()->user())
            ->performedOn($permission)
            ->withProperties([
                'note' => 'Permission baru dibuat: ' . $permission->name,
                'module' => 'Permission',
            ])
            ->log('Permission created');

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $permission = Permission::findOrFail($id);

        return view('permissions.edit', compact('permission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $permission = Permission::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|unique:permissions,name,' . $permission->id,
        ]);

        $permission->update([
            'name' => $request->name,
            'guard_name' => 'web',
        ]);

        activity()
            ->causedBy(auth()->user())
            ->performedOn($permission)
            ->withProperties([
                'note' => 'Permission diupdate menjadi ' . $validated['name'],
                'old_name' => $permission->getOriginal('name'),
                'new_name' => $validated['name'],
                'module' => 'Permission',
            ])
            ->log('Permission updated');

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permission berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {

        activity()
            ->causedBy(auth()->user())
            ->withProperties([
                'note' => 'Permission dihapus: ' . $permission->name,
                'module' => 'Permission',
            ])
            ->log('Permission deleted');

        $permission->delete();

        return back()->with('success', 'Permission berhasil dihapus');
    }
}
