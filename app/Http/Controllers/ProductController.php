<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\UnitUsaha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Storage;


class ProductController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:product.view')
            ->only(['index', 'show']);

        $this->middleware('permission:product.create')
            ->only(['create', 'store']);

        $this->middleware('permission:product.edit')
            ->only(['edit', 'update']);

        $this->middleware('permission:product.delete')
            ->only(['destroy']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Product::all();
        return view('product.index', compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $unitUsaha = UnitUsaha::all();
        return view('product.create', compact('unitUsaha'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'unit_usaha_id' => 'required|exists:unit_usahas,id',
            'nama_produk'   => 'required|string|max:255',
            'kategori'      => 'nullable|string|max:255',
            'satuan'        => 'required|string|max:50',
            'harga_beli'    => 'required|numeric|min:0',
            'harga_jual'    => 'required|numeric|min:0',
            'stok'          => 'required|integer|min:0',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Ambil Unit Usaha
        $unitUsaha = UnitUsaha::findOrFail($request->unit_usaha_id);

        // Cari produk terakhir pada unit usaha tersebut
        $lastProduct = Product::where('unit_usaha_id', $unitUsaha->id)
            ->orderByDesc('id')
            ->first();

        // Nomor urut
        $nomor = 1;

        if ($lastProduct) {

            $lastNumber = (int) substr($lastProduct->kode_produk, -3);

            $nomor = $lastNumber + 1;
        }

        // Generate kode produk
        $kodeProduk = $unitUsaha->kode . '-' . str_pad($nomor, 3, '0', STR_PAD_LEFT);

        // Upload gambar
        $gambar = null;

        if ($request->hasFile('gambar')) {

            $gambar = $request->file('gambar')
                ->store('products', 'public');
        }

        // Simpan produk
        Product::create([
            'unit_usaha_id' => $unitUsaha->id,
            'kode_produk'   => $kodeProduk,
            'nama_produk'   => $request->nama_produk,
            'kategori'      => $request->kategori,
            'satuan'        => $request->satuan,
            'harga_beli'    => $request->harga_beli,
            'harga_jual'    => $request->harga_jual,
            'stok'          => $request->stok,
            'gambar'        => $gambar,
        ]);

        activity()
            ->causedBy(auth()->user())
            ->useLog('product')
            ->event('created')
            ->withProperties([
                'module' => 'Product',
                'action' => 'create',
                'unit_usaha' => [
                    'id' => $unitUsaha->id,
                    'kode' => $unitUsaha->kode,
                    'nama' => $unitUsaha->nama_usaha,
                ],
                'product' => [
                    'kode_produk' => $kodeProduk,
                    'nama_produk' => $request->nama_produk,
                    'kategori' => $request->kategori,
                    'satuan' => $request->satuan,
                    'harga_beli' => $request->harga_beli,
                    'harga_jual' => $request->harga_jual,
                    'stok' => $request->stok,
                ],
            ])
            ->log("Produk dibuat: {$kodeProduk} - {$request->nama_produk}");

        return redirect()
            ->route('product.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('product.detail');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $unitUsahas = UnitUsaha::orderBy('nama_usaha')->get();

        return view('product.edit', compact(
            'product',
            'unitUsahas'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'unit_usaha_id' => 'required|exists:unit_usahas,id',
            'nama_produk'   => 'required|string|max:255',
            'kategori'      => 'nullable|string|max:255',
            'satuan'        => 'required|string|max:50',
            'harga_beli'    => 'required|numeric|min:0',
            'harga_jual'    => 'required|numeric|min:0',
            'stok'          => 'required|integer|min:0',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $product = Product::findOrFail($id);

        $data = [
            'unit_usaha_id' => $request->unit_usaha_id,
            'nama_produk'   => $request->nama_produk,
            'kategori'      => $request->kategori,
            'satuan'        => $request->satuan,
            'harga_beli'    => $request->harga_beli,
            'harga_jual'    => $request->harga_jual,
            'stok'          => $request->stok,
        ];

        // Jika upload gambar baru
        if ($request->hasFile('gambar')) {

            // Hapus gambar lama
            if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
                \Storage::disk('public')->delete($product->gambar);
            }

            $data['gambar'] = $request->file('gambar')
                ->store('products', 'public');
        }
        $oldData = $product->toArray();
        $product->update($data);

        activity()
            ->causedBy(auth()->user())
            ->useLog('product')
            ->event('updated')
            ->withProperties([
                'module' => 'Product',
                'action' => 'update',
                'old_data' => [
                    'unit_usaha_id' => $oldData['unit_usaha_id'],
                    'nama_produk' => $oldData['nama_produk'],
                    'kategori' => $oldData['kategori'],
                    'satuan' => $oldData['satuan'],
                    'harga_jual' => $oldData['harga_jual'],
                    'stok' => $oldData['stok'],
                ],
                'new_data' => [
                    'unit_usaha_id' => $request->unit_usaha_id,
                    'nama_produk' => $request->nama_produk,
                    'kategori' => $request->kategori,
                    'satuan' => $request->satuan,
                    'harga_jual' => $request->harga_jual,
                    'stok' => $request->stok,
                ],
            ])
            ->log("Produk diperbarui: {$product->kode_produk} - {$request->nama_produk}");

        return redirect()
            ->route('product.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->gambar && \Storage::disk('public')->exists($product->gambar)) {
            \Storage::disk('public')->delete($product->gambar);
        }

        activity()
            ->causedBy(auth()->user())
            ->useLog('product')
            ->event('deleted')
            ->withProperties([
                'module' => 'Product',
                'action' => 'delete',
                'product' => [
                    'kode_produk' => $product->kode_produk,
                    'nama_produk' => $product->nama_produk,
                    'kategori' => $product->kategori,
                    'stok' => $product->stok,
                ],
            ])
            ->log("Produk dihapus: {$product->kode_produk} - {$product->nama_produk}");
        $product->delete();

        return redirect()
            ->route('product.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
