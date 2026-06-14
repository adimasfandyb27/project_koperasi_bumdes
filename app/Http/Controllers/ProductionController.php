<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Production;
use App\Models\UnitUsaha;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = Production::with(['unitUsaha','product'])->get();
        return view('production.index', compact( 'produk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $unitUsaha = UnitUsaha::all();
        $products = Product::all();

        return view('production.create', compact(
            'unitUsaha',
            'products'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'unit_usaha_id' => 'required|exists:unit_usahas,id',
            'product_id'    => 'required|exists:products,id',
            'tanggal'       => 'required|date',
            'jumlah'        => 'required|numeric|min:0',
            'satuan'        => 'required|string',
            'keterangan'    => 'nullable|string',
        ]);

        Production::create([
            'unit_usaha_id' => $request->unit_usaha_id,
            'product_id'    => $request->product_id,
            'tanggal'       => $request->tanggal,
            'jumlah'        => $request->jumlah,
            'satuan'        => $request->satuan,
            'keterangan'    => $request->keterangan,
        ]);

        return redirect()
            ->route('production.index')
            ->with('success', 'Data produksi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('production.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $production = Production::findOrFail($id);

        $unitUsaha = UnitUsaha::all();
        $products = Product::all();

        return view('production.edit', compact(
            'production',
            'unitUsaha',
            'products'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'unit_usaha_id' => 'required|exists:unit_usahas,id',
            'product_id'    => 'required|exists:products,id',
            'tanggal'       => 'required|date',
            'jumlah'        => 'required|numeric|min:0',
            'satuan'        => 'required|string',
            'keterangan'    => 'nullable|string',
        ]);

        $production = Production::findOrFail($id);

        $production->update([
            'unit_usaha_id' => $request->unit_usaha_id,
            'product_id'    => $request->product_id,
            'tanggal'       => $request->tanggal,
            'jumlah'        => $request->jumlah,
            'satuan'        => $request->satuan,
            'keterangan'    => $request->keterangan,
        ]);

        return redirect()
            ->route('production.index')
            ->with('success', 'Data produksi berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $production = Production::findOrFail($id);
        $production->delete();

        return redirect()
            ->route('production.index')
            ->with('success', 'Data produksi berhasil dihapus');
    }
}
