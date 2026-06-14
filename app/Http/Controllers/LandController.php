<?php

namespace App\Http\Controllers;

use App\Models\Land;
use App\Models\UnitUsaha;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class LandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $land = Land::all();
        return view('lahan.index', compact('land'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $unitUsaha = UnitUsaha::all();
        return view('lahan.create', compact('unitUsaha'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'unit_usaha_id' => 'required|exists:unit_usahas,id',
            'nama_lahan'    => 'required|string|max:255',
            'luas'          => 'required|numeric|min:0',
            'satuan_luas'   => 'required|string',
            'lokasi'        => 'required|string|max:255',
            'status'        => 'required|string',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $gambarPath = null;

        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('lahan', 'public');
        }

        Land::create([
            'unit_usaha_id' => $request->unit_usaha_id,
            'nama_lahan'    => $request->nama_lahan,
            'luas'          => $request->luas,
            'satuan_luas'   => $request->satuan_luas,
            'lokasi'        => $request->lokasi,
            'status'        => $request->status,
            'gambar'        => $gambarPath,
        ]);

        activity()
            ->causedBy(auth()->user())
            ->useLog('land')
            ->event('created')
            ->withProperties([
                'module' => 'Land',
                'action' => 'create',
                'unit_usaha_id' => $request->unit_usaha_id,
                'lahan' => [
                    'nama_lahan' => $request->nama_lahan,
                    'luas' => $request->luas,
                    'satuan_luas' => $request->satuan_luas,
                    'lokasi' => $request->lokasi,
                    'status' => $request->status,
                ],
            ])
            ->log("Lahan dibuat: {$request->nama_lahan} ({$request->lokasi})");

        return redirect()->route('lahan.index')
            ->with('success', 'Data lahan berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lahan = Land::with('unitUsaha')->findOrFail($id);
        return view('lahan.show', compact('lahan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $lahan = Land::with('unitUsaha')->findOrFail($id);

        $unitUsaha = UnitUsaha::all();

        return view('lahan.edit', compact('lahan', 'unitUsaha'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'unit_usaha_id' => 'required|exists:unit_usahas,id',
            'nama_lahan'    => 'required|string|max:255',
            'luas'          => 'required|numeric|min:0',
            'satuan_luas'   => 'required|string',
            'lokasi'        => 'required|string|max:255',
            'status'        => 'required|string',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $land = Land::findOrFail($id);
        $oldData = $land->toArray();

        // default pakai gambar lama
        $gambarPath = $land->gambar;

        // kalau upload gambar baru
        if ($request->hasFile('gambar')) {

            // hapus gambar lama (biar tidak numpuk)
            if ($land->gambar && Storage::disk('public')->exists($land->gambar)) {
                Storage::disk('public')->delete($land->gambar);
            }

            $gambarPath = $request->file('gambar')->store('lahan', 'public');
        }

        $land->update([
            'unit_usaha_id' => $request->unit_usaha_id,
            'nama_lahan'    => $request->nama_lahan,
            'luas'          => $request->luas,
            'satuan_luas'   => $request->satuan_luas,
            'lokasi'        => $request->lokasi,
            'status'        => $request->status,
            'gambar'        => $gambarPath,
        ]);

        activity()
            ->causedBy(auth()->user())
            ->useLog('land')
            ->event('updated')
            ->withProperties([
                'module' => 'Land',
                'action' => 'update',
                'old_data' => [
                    'unit_usaha_id' => $oldData['unit_usaha_id'],
                    'nama_lahan' => $oldData['nama_lahan'],
                    'luas' => $oldData['luas'],
                    'satuan_luas' => $oldData['satuan_luas'],
                    'lokasi' => $oldData['lokasi'],
                    'status' => $oldData['status'],
                    'gambar' => $oldData['gambar'],
                ],
                'new_data' => [
                    'unit_usaha_id' => $request->unit_usaha_id,
                    'nama_lahan' => $request->nama_lahan,
                    'luas' => $request->luas,
                    'satuan_luas' => $request->satuan_luas,
                    'lokasi' => $request->lokasi,
                    'status' => $request->status,
                ],
            ])
            ->log("Lahan diperbarui: {$request->nama_lahan}");

        return redirect()->route('lahan.index')
            ->with('success', 'Data lahan berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $land = Land::findOrFail($id);
        
        activity()
            ->causedBy(auth()->user())
            ->useLog('land')
            ->event('deleted')
            ->withProperties([
                'module' => 'Land',
                'action' => 'delete',
                'lahan' => [
                    'nama_lahan' => $land->nama_lahan,
                    'lokasi' => $land->lokasi,
                    'luas' => $land->luas,
                    'status' => $land->status,
                    'gambar' => $land->gambar,
                ],
            ])
            ->log("Lahan dihapus: {$land->nama_lahan} ({$land->lokasi})");

        $land->delete();
        return redirect()->route('lahan.index')
            ->with('success', 'Data lahan berhasil dihapus');
    }
}
