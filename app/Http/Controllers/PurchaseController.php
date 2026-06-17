<?php

namespace App\Http\Controllers;

use App\Exports\PurchaseExport;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\UnitUsaha;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class PurchaseController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:purchase.view')
            ->only(['index', 'show']);

        $this->middleware('permission:purchase.create')
            ->only(['create', 'store']);

        $this->middleware('permission:purchase.edit')
            ->only(['edit', 'update']);

        $this->middleware('permission:purchase.delete')
            ->only(['destroy']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Purchase::with(['supplier', 'unitUsaha']);

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where('kode_pembelian', 'like', "%{$search}%")
                ->orWhereHas('supplier', function ($q) use ($search) {
                    $q->where('nama_supplier', 'like', "%{$search}%");
                });
        }

        $purchase = $query
            ->latest()
            ->get();

        return view('purchase.index', compact('purchase'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::all();

        $unitUsahas = UnitUsaha::all();

        $products = Product::select(
            'id',
            'nama_produk',
            'harga_beli',
            'unit_usaha_id',
            'stok'
        )->get();
        $kodePembelian = Purchase::generateKode(now());

        return view('purchase.create', compact(
            'kodePembelian',
            'suppliers',
            'unitUsahas',
            'products'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'supplier_id' => 'required|exists:suppliers,id',
            'unit_usaha_id' => 'nullable|exists:unit_usahas,id',
            'status' => 'required',
            'diskon' => 'nullable|numeric|min:0',
            'details' => 'required|array|min:1',

            'details.*.product_id' => 'required|exists:products,id',
            'details.*.qty' => 'required|numeric|min:1',
            'details.*.harga' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {

            $subtotal = 0;

            foreach ($request->details as $item) {
                $subtotal += $item['qty'] * $item['harga'];
            }

            $diskon = $request->diskon ?? 0;

            $kodePembelian = Purchase::generateKode(
                $request->tanggal
            );

            $purchase = Purchase::create([
                'kode_pembelian' => $kodePembelian,
                'tanggal' => $request->tanggal,
                'supplier_id' => $request->supplier_id,
                'user_id' => auth()->id(),
                'unit_usaha_id' => $request->unit_usaha_id,
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'grand_total' => $subtotal - $diskon,
                'status' => $request->status,
                'keterangan' => $request->keterangan,
            ]);

            foreach ($request->details as $item) {

                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'subtotal' => $item['qty'] * $item['harga'],
                ]);

                $product = Product::findOrFail(
                    $item['product_id']
                );

                $product->increment(
                    'stok',
                    $item['qty']
                );

                $product->refresh();

                StockMovement::create([
                    'product_id' => $product->id,
                    'tanggal' => $request->tanggal,
                    'tipe' => 'purchase',
                    'qty_masuk' => $item['qty'],
                    'qty_keluar' => 0,
                    'saldo' => $product->stok,
                    'referensi' => $purchase->kode_pembelian,
                    'keterangan' => 'Pembelian Produk',
                ]);
            }

            activity()
                ->causedBy(auth()->user())
                ->useLog('purchase')
                ->event('created')
                ->withProperties([
                    'module' => 'Purchase',
                    'action' => 'create',
                    'purchase' => [
                        'kode_pembelian' => $purchase->kode_pembelian,
                        'tanggal' => $purchase->tanggal,
                        'supplier_id' => $purchase->supplier_id,
                        'unit_usaha_id' => $purchase->unit_usaha_id,
                        'subtotal' => $purchase->subtotal,
                        'diskon' => $purchase->diskon,
                        'grand_total' => $purchase->grand_total,
                        'status' => $purchase->status,
                    ],
                    'items' => collect($request->details)->map(function ($item) {
                        return [
                            'product_id' => $item['product_id'],
                            'qty' => $item['qty'],
                            'harga' => $item['harga'],
                        ];
                    }),
                ])
                ->log("Pembelian dibuat: {$purchase->kode_pembelian} total Rp {$purchase->grand_total}");
        });

        return redirect()
            ->route('purchase.index')
            ->with('success', 'Data pembelian berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        $purchase = Purchase::with([
            'supplier',
            'unitUsaha',
            'user',
            'details.product'
        ])->findOrFail($id);
        // dd($purchase);
        return view('purchase.show', compact('purchase'));
    }
    public function exportDetailPdf($id)
    {
        $purchase = Purchase::with([
            'supplier',
            'unitUsaha',
            'user',
            'details.product'
        ])->findOrFail($id);

        $pdf = Pdf::loadView(
            'purchase.detail-pdf',
            compact('purchase')
        );

        return $pdf->stream(
            'pembelian-' . $purchase->kode_pembelian . '.pdf'
        );

        // atau download:
        // return $pdf->download('pembelian-'.$purchase->kode_pembelian.'.pdf');
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Purchase $purchase)
    {
        $purchase->load('details');

        $suppliers = Supplier::all();

        $unitUsahas = UnitUsaha::all();

        $products = Product::select(
            'id',
            'nama_produk',
            'harga_beli',
            'unit_usaha_id'
        )->get();

        $purchaseDetails = $purchase->details->map(function ($item) {
            return [
                'product_id' => $item->product_id,
                'qty'        => $item->qty,
                'harga'      => $item->harga,
                'subtotal'   => $item->subtotal,
            ];
        })->values();

        return view(
            'purchase.edit',
            compact(
                'purchase',
                'suppliers',
                'unitUsahas',
                'products',
                'purchaseDetails'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $purchase = Purchase::with('details')
            ->findOrFail($id);

        $oldData = $purchase->only([
            'kode_pembelian',
            'tanggal',
            'supplier_id',
            'unit_usaha_id',
            'subtotal',
            'diskon',
            'grand_total',
            'status'
        ]);

        $request->validate([
            'tanggal' => 'required|date',
            'supplier_id' => 'required|exists:suppliers,id',
            'unit_usaha_id' => 'nullable|exists:unit_usahas,id',
            'status' => 'required',
            'diskon' => 'nullable|numeric|min:0',

            'details' => 'required|array|min:1',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.qty' => 'required|numeric|min:1',
            'details.*.harga' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $purchase) {

            foreach ($purchase->details as $detail) {

                $product = Product::find(
                    $detail->product_id
                );

                if ($product) {

                    $product->decrement(
                        'stok',
                        $detail->qty
                    );
                }
            }

            $subtotal = 0;

            foreach ($request->details as $item) {
                $subtotal += $item['qty'] * $item['harga'];
            }

            $diskon = $request->diskon ?? 0;

            $purchase->update([
                'tanggal' => $request->tanggal,
                'supplier_id' => $request->supplier_id,
                'unit_usaha_id' => $request->unit_usaha_id,
                'subtotal' => $subtotal,
                'diskon' => $diskon,
                'grand_total' => $subtotal - $diskon,
                'status' => $request->status,
                'keterangan' => $request->keterangan,
            ]);

            $purchase->details()->delete();

            foreach ($request->details as $item) {

                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'subtotal' => $item['qty'] * $item['harga'],
                ]);

                $product = Product::findOrFail(
                    $item['product_id']
                );

                $product->increment(
                    'stok',
                    $item['qty']
                );

                $product->refresh();

                StockMovement::create([
                    'product_id' => $product->id,
                    'tanggal' => $request->tanggal,
                    'tipe' => 'purchase',
                    'qty_masuk' => $item['qty'],
                    'qty_keluar' => 0,
                    'saldo' => $product->stok,
                    'referensi' => $purchase->kode_pembelian,
                    'keterangan' => 'Update Pembelian',
                ]);
            }
        });

        activity()
            ->causedBy(auth()->user())
            ->useLog('purchase')
            ->event('updated')
            ->withProperties([
                'module' => 'Purchase',
                'action' => 'update',
                'old_data' => [
                    'kode_pembelian' => $oldData['kode_pembelian'],
                    'tanggal' => $oldData['tanggal'],
                    'supplier_id' => $oldData['supplier_id'],
                    'unit_usaha_id' => $oldData['unit_usaha_id'],
                    'subtotal' => $oldData['subtotal'],
                    'diskon' => $oldData['diskon'],
                    'grand_total' => $oldData['grand_total'],
                    'status' => $oldData['status'],
                ],
                'new_data' => [
                    'tanggal' => $request->tanggal,
                    'supplier_id' => $request->supplier_id,
                    'unit_usaha_id' => $request->unit_usaha_id,
                    // 'subtotal' => $subtotal,
                    // 'diskon' => $diskon,
                    // 'grand_total' => $subtotal - $diskon,
                    'status' => $request->status,
                ],
                'items' => collect($request->details)->map(function ($item) {
                    return [
                        'product_id' => $item['product_id'],
                        'qty' => $item['qty'],
                        'harga' => $item['harga'],
                    ];
                }),
            ])
            ->log("Pembelian diupdate: {$purchase->kode_pembelian}");

        return redirect()
            ->route('purchase.index')
            ->with('success', 'Data pembelian berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $purchase = Purchase::with('details')
            ->findOrFail($id);

        DB::transaction(function () use ($purchase) {

            foreach ($purchase->details as $detail) {

                $product = Product::find(
                    $detail->product_id
                );

                if ($product) {

                    $product->decrement(
                        'stok',
                        $detail->qty
                    );

                    $product->refresh();

                    StockMovement::create([
                        'product_id' => $product->id,
                        'tanggal' => now(),
                        'tipe' => 'purchase',
                        'qty_masuk' => 0,
                        'qty_keluar' => $detail->qty,
                        'saldo' => $product->stok,
                        'referensi' => $purchase->kode_pembelian,
                        'keterangan' => 'Hapus Pembelian',
                    ]);
                }
            }
            activity()
                ->causedBy(auth()->user())
                ->useLog('purchase')
                ->event('deleted')
                ->withProperties([
                    'module' => 'Purchase',
                    'action' => 'delete',
                    'purchase' => [
                        'kode_pembelian' => $purchase->kode_pembelian,
                        'tanggal' => $purchase->tanggal,
                        'supplier_id' => $purchase->supplier_id,
                        'unit_usaha_id' => $purchase->unit_usaha_id,
                        'subtotal' => $purchase->subtotal,
                        'diskon' => $purchase->diskon,
                        'grand_total' => $purchase->grand_total,
                        'status' => $purchase->status,
                    ],
                    'items' => $purchase->details->map(function ($d) {
                        return [
                            'product_id' => $d->product_id,
                            'qty' => $d->qty,
                            'harga' => $d->harga,
                            'subtotal' => $d->subtotal,
                        ];
                    }),
                ])
                ->log("Pembelian dihapus: {$purchase->kode_pembelian}");
            $purchase->details()->delete();

            $purchase->delete();
        });

        return redirect()
            ->route('purchase.index')
            ->with('success', 'Data pembelian berhasil dihapus');
    }

    public function exportPdf(Request $request)
    {
        $query = Purchase::query();

        if ($request->start) {
            $query->whereDate('tanggal', '>=', $request->start);
        }

        if ($request->end) {
            $query->whereDate('tanggal', '<=', $request->end);
        }

        $purchase = $query
            ->with(['details.product'])
            ->orderBy('tanggal', 'asc') // 🔥 ini kuncinya
            ->get();

        return Pdf::loadView('purchase.pdf', compact('purchase'))
            ->stream('laporan-pembelian.pdf');
    }
    // public function export(Request $request)
    // {
    //     $start = $request->tanggal_awal;
    //     $end   = $request->tanggal_akhir;

    //     // Default 1 bulan berjalan
    //     $startDate = $start ? Carbon::parse($start) : Carbon::now()->startOfMonth();
    //     $endDate   = $end ? Carbon::parse($end) : Carbon::now()->endOfMonth();

    //     $startFormat = $startDate->format('d-m-Y');
    //     $endFormat   = $endDate->format('d-m-Y');

    //     $fileName = "laporan-pembelian_{$startFormat}_{$endFormat}.xlsx";

    //     return Excel::download(
    //         new PurchaseExport($start, $end),
    //         $fileName
    //     );
    // }

}
