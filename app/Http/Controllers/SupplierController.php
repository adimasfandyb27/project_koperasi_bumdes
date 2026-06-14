<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Supplier;

class SupplierController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:supplier.view')
            ->only(['index', 'show']);

        $this->middleware('permission:supplier.create')
            ->only(['create', 'store']);

        $this->middleware('permission:supplier.edit')
            ->only(['edit', 'update']);

        $this->middleware('permission:supplier.delete')
            ->only(['destroy']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $supplier = Supplier::latest()->get();

        return view('supplier.index', compact('supplier'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('supplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_supplier' => 'required|unique:suppliers,kode_supplier',
            'nama_supplier' => 'required|string|max:255',
            'telepon'       => 'nullable|string|max:20',
            'email'         => 'nullable|email',
            'alamat'        => 'nullable|string',
            'status'        => 'required|in:active,inactive',
        ]);

        Supplier::create([
            'kode_supplier' => $request->kode_supplier,
            'nama_supplier' => $request->nama_supplier,
            'telepon'       => $request->telepon,
            'email'         => $request->email,
            'alamat'        => $request->alamat,
            'status'        => $request->status,
        ]);

        activity()
            ->causedBy(auth()->user())
            ->useLog('supplier')
            ->event('created')
            ->withProperties([
                'module' => 'Supplier',
                'action' => 'create',
                'supplier' => [
                    'kode_supplier' => $request->kode_supplier,
                    'nama_supplier' => $request->nama_supplier,
                    'telepon' => $request->telepon,
                    'email' => $request->email,
                    'alamat' => $request->alamat,
                    'status' => $request->status,
                ],
            ])
            ->log("Supplier dibuat: {$request->kode_supplier} - {$request->nama_supplier}");

        return redirect()->route('supplier.index')
            ->with('success', 'Supplier berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('supplier.show', compact('supplier'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('supplier.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);
        $oldData = $supplier->toArray();

        $request->validate([
            'kode_supplier' => 'required|unique:suppliers,kode_supplier,' . $id,
            'nama_supplier' => 'required|string|max:255',
            'telepon'       => 'nullable|string|max:20',
            'email'         => 'nullable|email',
            'alamat'        => 'nullable|string',
            'status'        => 'required|in:active,inactive',
        ]);

        $supplier->update([
            'kode_supplier' => $request->kode_supplier,
            'nama_supplier' => $request->nama_supplier,
            'telepon'       => $request->telepon,
            'email'         => $request->email,
            'alamat'        => $request->alamat,
            'status'        => $request->status,
        ]);

        activity()
            ->causedBy(auth()->user())
            ->useLog('supplier')
            ->event('updated')
            ->withProperties([
                'module' => 'Supplier',
                'action' => 'update',
                'old_data' => [
                    'kode_supplier' => $oldData['kode_supplier'],
                    'nama_supplier' => $oldData['nama_supplier'],
                    'telepon' => $oldData['telepon'],
                    'email' => $oldData['email'],
                    'alamat' => $oldData['alamat'],
                    'status' => $oldData['status'],
                ],
                'new_data' => [
                    'kode_supplier' => $request->kode_supplier,
                    'nama_supplier' => $request->nama_supplier,
                    'telepon' => $request->telepon,
                    'email' => $request->email,
                    'alamat' => $request->alamat,
                    'status' => $request->status,
                ],
            ])
            ->log("Supplier diperbarui: {$request->kode_supplier} - {$request->nama_supplier}");

        return redirect()->route('supplier.index')
            ->with('success', 'Supplier berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);

        activity()
            ->causedBy(auth()->user())
            ->useLog('supplier')
            ->event('deleted')
            ->withProperties([
                'module' => 'Supplier',
                'action' => 'delete',
                'supplier' => [
                    'kode_supplier' => $supplier->kode_supplier,
                    'nama_supplier' => $supplier->nama_supplier,
                    'telepon' => $supplier->telepon,
                    'email' => $supplier->email,
                    'status' => $supplier->status,
                ],
            ])
            ->log("Supplier dihapus: {$supplier->kode_supplier} - {$supplier->nama_supplier}");

        $supplier->delete();

        return redirect()->route('supplier.index')
            ->with('success', 'Supplier berhasil dihapus');
    }
}
