<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\UnitUsaha;

use Illuminate\Support\Facades\DB;


class UnitUsahaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usaha = UnitUsaha::all();
        return view('unit_usaha.index', compact('usaha'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('unit_usaha.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'usahas' => 'required|array|min:1',

            'usahas.*.kode'            => 'required|string|max:50',
            'usahas.*.nama_usaha'      => 'required|string|max:255',
            'usahas.*.jenis_usaha'     => 'required|string|max:255',
            'usahas.*.deskripsi'       => 'nullable|string',
            'usahas.*.status'          => 'required|in:0,1',
        ],
        [
        'usahas.required' => 'Minimal harus ada 1 unit usaha.',

        'usahas.*.kode.required' => 'Kode usaha wajib diisi.',
        'usahas.*.nama_usaha.required' => 'Nama usaha wajib diisi.',
        'usahas.*.jenis_usaha.required' => 'Jenis usaha wajib dipilih.',
        'usahas.*.status.required' => 'Status usaha wajib dipilih.',

        'usahas.*.status.in' => 'Status usaha tidak valid.',
    ]);

        DB::beginTransaction();

        try {

            foreach ($request->usahas as $item) {

                $usaha = UnitUsaha::create([
                    'kode'            => $item['kode'],
                    'nama_usaha'      => $item['nama_usaha'],
                    'jenis_usaha'     => $item['jenis_usaha'],
                    'deskripsi'       => $item['deskripsi'] ?? null,
                    'status'          => $item['status'],
                ]);
            }

            DB::commit();

            activity()
                ->causedBy(auth()->user())
                ->performedOn($usaha)
                ->useLog('unit_usaha')
                ->withProperties([
                    'module' => 'Unit Usaha',
                    'kode' => $usaha->kode,
                    'nama_usaha' => $usaha->nama_usaha,
                ])
                ->log("Unit Usaha dibuat: {$usaha->kode} - {$usaha->nama_usaha}");

            return redirect()
                ->route('unit_usaha.index')
                ->with('success', 'Data unit usaha berhasil disimpan.');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data unit usaha: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('unit_usaha.detail');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $usaha = UnitUsaha::findOrFail($id);
        return view('unit_usaha.edit', compact('usaha'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kode'            => 'required|string|max:50',
            'nama_usaha'      => 'required|string|max:255',
            'jenis_usaha'     => 'required|string|max:255',
            'deskripsi'       => 'nullable|string',
            'status'          => 'required|in:0,1',
        ]);

        $usaha = UnitUsaha::findOrFail($id);
        $oldData = $usaha->getOriginal();

        $usaha->update([
            'kode'            => $request->kode,
            'nama_usaha'      => $request->nama_usaha,
            'jenis_usaha'     => $request->jenis_usaha,
            'deskripsi'       => $request->deskripsi,
            'status'          => $request->status,
        ]);


        activity()
            ->causedBy(auth()->user())
            ->performedOn($usaha)
            ->useLog('unit_usaha')
            ->withProperties([
                'module' => 'Unit Usaha',
                'kode' => $usaha->kode,
                'nama_usaha' => $usaha->nama_usaha,
                'changes' => [
                    'before' => $oldData,
                    'after' => $usaha->fresh(),
                ]
            ])
            ->log("Unit Usaha diupdate: {$usaha->kode} - {$usaha->nama_usaha}");

        return redirect()
            ->route('unit_usaha.index')
            ->with('success', 'Data usaha berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $usaha = UnitUsaha::withCount([
            'products',
            'services',
            'assets',
            'lands'
        ])->find($id);

        if (!$usaha) {
            return back()->with('error', 'Data tidak ditemukan.');
        }

        if (
            $usaha->products_count > 0 ||
            $usaha->services_count > 0 ||
            $usaha->assets_count > 0 ||
            $usaha->lands_count > 0
        ) {
            return back()->with('error', 'Tidak bisa dihapus karena kode masih di gunakan.');
        }

        $data = $usaha->toArray();

        activity()
            ->causedBy(auth()->user())
            ->useLog('unit_usaha')
            ->withProperties([
                'module' => 'Unit Usaha',
                'kode' => $usaha->kode,
                'nama_usaha' => $usaha->nama_usaha,
                'data_deleted' => $data,
            ])
            ->log("Unit Usaha dihapus: {$usaha->kode} - {$usaha->nama_usaha}");

        $usaha->delete();

        return back()->with('success', 'Unit usaha berhasil dihapus.');
    }
}
