<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;

class AnggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $anggota = Anggota::all();
        return view('data_anggota.index', compact('anggota'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('data_anggota.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|max:20|unique:anggotas,nik',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:1,0',
        ]);

        // upload foto
        $fotoName = null;

        if ($request->hasFile('foto')) {
            $fotoName = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads/anggota'), $fotoName);
        }

        Anggota::create([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'no_hp' => $request->no_hp,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'status' => $request->status,
            'foto' => $fotoName,
        ]);

        activity()
            ->causedBy(auth()->user())
            ->useLog('anggota')
            ->event('created')
            ->withProperties([
                'module' => 'Anggota',
                'action' => 'create',
                'data' => [
                    'nama' => $request->nama,
                    'nik' => $request->nik,
                    'tempat_lahir' => $request->tempat_lahir,
                    'tanggal_lahir' => $request->tanggal_lahir,
                    'no_hp' => $request->no_hp,
                    'jenis_kelamin' => $request->jenis_kelamin,
                    'alamat' => $request->alamat,
                    'status' => $request->status,
                ],
            ])
            ->log("Anggota dibuat: {$request->nama} ({$request->nik})");

        return redirect()->route('data_anggota.index')
            ->with('success', 'Data berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('data_anggota.show', compact('anggota'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('data_anggota.edit', compact('anggota'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $anggota = Anggota::findOrFail($id);
        $oldData = $anggota->toArray();

        $request->validate([
            'nama' => 'required|string|max:255',
            'nik' => 'required|string|max:20|unique:anggotas,nik,' . $id,
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'no_hp' => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'alamat' => 'nullable|string',
            'status' => 'required|in:1,0',
        ]);

        $anggota->update([
            'nama' => $request->nama,
            'nik' => $request->nik,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'no_hp' => $request->no_hp,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'status' => $request->status,
        ]);

        activity()
            ->causedBy(auth()->user())
            ->useLog('anggota')
            ->event('updated')
            ->withProperties([
                'module' => 'Anggota',
                'action' => 'update',
                'old_data' => [
                    'nama' => $oldData['nama'],
                    'nik' => $oldData['nik'],
                    'no_hp' => $oldData['no_hp'],
                    'status' => $oldData['status'],
                ],
                'new_data' => [
                    'nama' => $request->nama,
                    'nik' => $request->nik,
                    'no_hp' => $request->no_hp,
                    'status' => $request->status,
                ],
            ])
            ->log("Anggota diperbarui: {$request->nama} ({$request->nik})");

        return redirect()
            ->route('data_anggota.index')
            ->with('success', 'Data anggota berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $anggota = Anggota::findOrFail($id);

        activity()
            ->causedBy(auth()->user())
            ->useLog('anggota')
            ->event('deleted')
            ->withProperties([
                'module' => 'Anggota',
                'action' => 'delete',
                'data' => [
                    'nama' => $anggota->nama,
                    'nik' => $anggota->nik,
                    'status' => $anggota->status,
                ],
            ])
            ->log("Anggota dihapus: {$anggota->nama} ({$anggota->nik})");
        $anggota->delete();
        
        return redirect()
            ->route('data_anggota.index')
            ->with('success', 'Data anggota berhasil dihapus.');
    }
}
