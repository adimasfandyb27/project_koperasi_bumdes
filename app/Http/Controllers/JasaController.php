<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\unitUsaha;
use Illuminate\Http\Request;


class JasaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $jasa = Service::with('unitUsaha')
            ->when($request->search, function ($query) use ($request) {
                $query->where('nama_jasa', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->get();

        return view('jasa.index', compact('jasa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $unitUsaha = unitUsaha::all();
        return view('jasa.create', compact('unitUsaha'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'unit_usaha_id' => 'required|exists:unit_usahas,id',
            'nama_jasa'     => 'required|string|max:255',
            'harga'         => 'required|numeric|min:0',
            'deskripsi'     => 'nullable|string',
        ]);

        Service::create([
            'unit_usaha_id' => $request->unit_usaha_id,
            'nama_jasa'     => $request->nama_jasa,
            'harga'         => $request->harga,
            'deskripsi'     => $request->deskripsi,
        ]);

        activity()
            ->causedBy(auth()->user())
            ->useLog('service')
            ->event('created')
            ->withProperties([
                'module' => 'Service',
                'action' => 'create',
                'unit_usaha' => [
                    'id' => $request->unit_usaha_id,
                ],
                'service' => [
                    'nama_jasa' => $request->nama_jasa,
                    'harga' => $request->harga,
                    'deskripsi' => $request->deskripsi,
                ],
            ])
            ->log("Jasa dibuat: {$request->nama_jasa} (Rp {$request->harga})");

        return redirect()
            ->route('jasa.index')
            ->with('success', 'Data jasa berhasil ditambahkan.');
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
        $jasa = Service::findOrFail($id);
        $unitUsaha = unitUsaha::orderBY('nama_usaha')->get();
        return view('jasa.edit', compact('jasa', 'unitUsaha'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'unit_usaha_id' => 'required|exists:unit_usahas,id',
            'nama_jasa'     => 'required|string|max:255',
            'harga'         => 'required|numeric|min:0',
            'deskripsi'     => 'nullable|string',
        ]);

        $jasa = Service::findOrFail($id);
        $oldData = $jasa->toArray();

        $jasa->update([
            'unit_usaha_id' => $request->unit_usaha_id,
            'nama_jasa'     => $request->nama_jasa,
            'harga'         => $request->harga,
            'deskripsi'     => $request->deskripsi,
        ]);

        activity()
            ->causedBy(auth()->user())
            ->useLog('service')
            ->event('updated')
            ->withProperties([
                'module' => 'Service',
                'action' => 'update',
                'old_data' => [
                    'unit_usaha_id' => $oldData['unit_usaha_id'],
                    'nama_jasa' => $oldData['nama_jasa'],
                    'harga' => $oldData['harga'],
                    'deskripsi' => $oldData['deskripsi'],
                ],
                'new_data' => [
                    'unit_usaha_id' => $request->unit_usaha_id,
                    'nama_jasa' => $request->nama_jasa,
                    'harga' => $request->harga,
                    'deskripsi' => $request->deskripsi,
                ],
            ])
            ->log("Jasa diperbarui: {$request->nama_jasa}");

        return redirect()
            ->route('jasa.index')
            ->with('success', 'Data jasa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jasa = Service::findOrFail($id);

        activity()
            ->causedBy(auth()->user())
            ->useLog('service')
            ->event('deleted')
            ->withProperties([
                'module' => 'Service',
                'action' => 'delete',
                'service' => [
                    'id' => $jasa->id,
                    'nama_jasa' => $jasa->nama_jasa,
                    'harga' => $jasa->harga,
                ],
            ])
            ->log("Jasa dihapus: {$jasa->nama_jasa}");

        $jasa->delete();

        return redirect()
            ->route('jasa.index')
            ->with('success', 'Data jasa berhasil dihapus.');
    }
}
