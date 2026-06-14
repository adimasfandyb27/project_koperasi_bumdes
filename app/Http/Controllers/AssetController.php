<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\UnitUsaha;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $aset = Asset::with('unitUsaha')->latest()->get();
        return view('aset.index', compact('aset'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $unitUsaha = UnitUsaha::all();
        return view('aset.create', compact('unitUsaha'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'unit_usaha_id'      => 'nullable|exists:unit_usahas,id',
            'nama_aset'          => 'required|string|max:255',
            'kategori'           => 'required|string|max:100',
            'nilai_perolehan'    => 'required|numeric|min:0',
            'tanggal_perolehan'  => 'required|date',
            'kondisi'            => 'required|string|max:100',
            'lokasi'             => 'nullable|string|max:255',
            'gambar'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $lastAsset = Asset::orderBy('id', 'desc')->first();

        if ($lastAsset) {
            $lastNumber = (int) substr($lastAsset->kode_aset, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        $kodeAset = 'AST-' . $newNumber;

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')
                ->store('aset', 'public');
        }

        Asset::create([
            'unit_usaha_id'      => $request->unit_usaha_id,
            'kode_aset'          => $kodeAset,
            'nama_aset'          => $request->nama_aset,
            'kategori'           => $request->kategori,
            'nilai_perolehan'    => $request->nilai_perolehan,
            'tanggal_perolehan'  => $request->tanggal_perolehan,
            'kondisi'            => $request->kondisi,
            'lokasi'             => $request->lokasi,
            'gambar'             => $gambar,
        ]);

        activity()
            ->causedBy(auth()->user())
            ->useLog('asset')
            ->event('created')
            ->withProperties([
                'module' => 'Asset',
                'action' => 'create',
                'asset' => [
                    'kode_aset' => $kodeAset,
                    'nama_aset' => $request->nama_aset,
                    'kategori' => $request->kategori,
                    'nilai_perolehan' => $request->nilai_perolehan,
                    'tanggal_perolehan' => $request->tanggal_perolehan,
                    'kondisi' => $request->kondisi,
                    'lokasi' => $request->lokasi,
                ],
                'unit_usaha_id' => $request->unit_usaha_id,
            ])
            ->log("Aset dibuat: {$kodeAset} - {$request->nama_aset}");

        return redirect()
            ->route('aset.index')
            ->with('success', 'Data aset berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $aset = Asset::findOrFail($id);
        return view('aset.show', compact('aset'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $aset = Asset::findOrFail($id);
        $unitUsaha = UnitUsaha::all();
        return view('aset.edit', compact('aset', 'unitUsaha'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $aset = Asset::findOrFail($id);
        $oldData = $aset->toArray();

        $request->validate([
            'unit_usaha_id'      => 'nullable|exists:unit_usahas,id',
            'nama_aset'          => 'required|string|max:255',
            'kategori'           => 'required|string|max:100',
            'nilai_perolehan'    => 'required|numeric|min:0',
            'tanggal_perolehan'  => 'required|date',
            'kondisi'            => 'required|string|max:100',
            'lokasi'             => 'nullable|string|max:255',
            'gambar'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Ambil data yang akan diupdate
        $data = [
            'unit_usaha_id'      => $request->unit_usaha_id,
            'nama_aset'          => $request->nama_aset,
            'kategori'           => $request->kategori,
            'nilai_perolehan'    => $request->nilai_perolehan,
            'tanggal_perolehan'  => $request->tanggal_perolehan,
            'kondisi'            => $request->kondisi,
            'lokasi'             => $request->lokasi,
        ];

        // =========================
        // HANDLE GAMBAR (UPDATE)
        // =========================
        if ($request->hasFile('gambar')) {

            // hapus gambar lama kalau ada
            if ($aset->gambar && Storage::disk('public')->exists($aset->gambar)) {
                Storage::disk('public')->delete($aset->gambar);
            }

            // upload gambar baru
            $data['gambar'] = $request->file('gambar')
                ->store('aset', 'public');
        }

        // update data
        $aset->update($data);

        activity()
            ->causedBy(auth()->user())
            ->useLog('asset')
            ->event('updated')
            ->withProperties([
                'module' => 'Asset',
                'action' => 'update',
                'old_data' => [
                    'unit_usaha_id' => $oldData['unit_usaha_id'],
                    'nama_aset' => $oldData['nama_aset'],
                    'kategori' => $oldData['kategori'],
                    'nilai_perolehan' => $oldData['nilai_perolehan'],
                    'tanggal_perolehan' => $oldData['tanggal_perolehan'],
                    'kondisi' => $oldData['kondisi'],
                    'lokasi' => $oldData['lokasi'],
                    'gambar' => $oldData['gambar'],
                ],
                'new_data' => [
                    'unit_usaha_id' => $request->unit_usaha_id,
                    'nama_aset' => $request->nama_aset,
                    'kategori' => $request->kategori,
                    'nilai_perolehan' => $request->nilai_perolehan,
                    'tanggal_perolehan' => $request->tanggal_perolehan,
                    'kondisi' => $request->kondisi,
                    'lokasi' => $request->lokasi,
                ],
            ])
            ->log("Aset diperbarui: {$aset->kode_aset} - {$request->nama_aset}");

        return redirect()
            ->route('aset.index')
            ->with('success', 'Data aset berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $aset = Asset::findOrFail($id);

        activity()
            ->causedBy(auth()->user())
            ->useLog('asset')
            ->event('deleted')
            ->withProperties([
                'module' => 'Asset',
                'action' => 'delete',
                'asset' => [
                    'kode_aset' => $aset->kode_aset,
                    'nama_aset' => $aset->nama_aset,
                    'kategori' => $aset->kategori,
                    'nilai_perolehan' => $aset->nilai_perolehan,
                    'kondisi' => $aset->kondisi,
                ],
            ])
            ->log("Aset dihapus: {$aset->kode_aset} - {$aset->nama_aset}");

        $aset->delete();
        return redirect()
            ->route('aset.index')
            ->with('success', 'Data aset berhasil dihapus.');
    }
}
