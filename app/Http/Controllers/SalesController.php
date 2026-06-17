<?php

namespace App\Http\Controllers;

use App\Exports\SalesExport;
use App\Models\Product;
use App\Models\Sales;
use App\Models\StockMovement;
use App\Models\UnitUsaha;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class SalesController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:sales.view')
            ->only(['index', 'show']);

        $this->middleware('permission:sales.create')
            ->only(['create', 'store']);

        $this->middleware('permission:sales.edit')
            ->only(['edit', 'update']);

        $this->middleware('permission:sales.delete')
            ->only(['destroy']);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Sales::with(['unitUsaha', 'user']);

        // search
        if ($request->search) {
            $query->where('kode_penjualan', 'like', '%' . $request->search . '%');
        }

        $sales = $query->latest()->get();

        return view('sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // dd(Product::all());
        // $kodePenjualan = Sales::generateKode(now());

        return view('sales.create', [
            'kodePenjualan' => Sales::generateKode(now()),
            'unitUsaha' => UnitUsaha::all(),
            'products' => Product::all(),
            'users' => User::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'tanggal'        => 'required|date',
            'unit_usaha_id'  => 'required|exists:unit_usahas,id',
            'user_id'        => 'required|exists:users,id',
            'status'         => 'required|in:draft,paid,cancel',
            'keterangan'     => 'nullable|string',

            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();

        $kodePenjualan = Sales::generateKode($request->tanggal);
        try {

            $sale = Sales::create([
                'kode_penjualan' => $kodePenjualan,
                'tanggal'        => $request->tanggal,
                'unit_usaha_id'  => $request->unit_usaha_id,
                'user_id'        => $request->user_id,
                'total'          => 0,
                'status'         => $request->status,
                'keterangan'     => $request->keterangan,
            ]);

            $total = 0;
            if (!$request->unit_usaha_id) {
                throw new \Exception("Unit usaha wajib dipilih");
            }

            foreach ($request->items as $item) {

                $product = Product::where('id', $item['product_id'])
                    ->where('unit_usaha_id', $request->unit_usaha_id)
                    ->firstOrFail();


                // VALIDASI STOK
                if ($product->stok < $item['qty']) {
                    throw new \Exception("Stok {$product->nama_produk} tidak mencukupi");
                }

                // 🔥 HARGA DIAMBIL DARI DATABASE (BUKAN REQUEST)
                $harga = $product->harga_jual;

                $subtotal = $item['qty'] * $harga;

                $sale->details()->create([
                    'product_id' => $product->id,
                    'qty'        => $item['qty'],
                    'harga'      => $harga,
                    'subtotal'   => $subtotal,
                ]);

                // Kurangi stok
                $product->decrement('stok', $item['qty']);
                $product->refresh();

                StockMovement::create([
                    'product_id'  => $product->id,
                    'tanggal'     => $request->tanggal,
                    'tipe'        => 'sale',
                    'qty_masuk'   => 0,
                    'qty_keluar'  => $item['qty'],
                    'saldo'       => $product->stok,
                    'referensi'   => $sale->kode_penjualan,
                    'keterangan'  => 'Penjualan',
                ]);

                $total += $subtotal;
            }

            $sale->update([
                'total' => $total
            ]);

            activity()
                ->causedBy(auth()->user())
                ->useLog('sales')
                ->event('created')
                ->withProperties([
                    'module' => 'Sales',
                    'action' => 'create',
                    'sale' => [
                        'kode_penjualan' => $sale->kode_penjualan,
                        'tanggal' => $sale->tanggal,
                        'unit_usaha_id' => $sale->unit_usaha_id,
                        'user_id' => $sale->user_id,
                        'status' => $sale->status,
                        'total' => $total,
                    ],
                    'items' => collect($request->items)->map(function ($item) {
                        return [
                            'product_id' => $item['product_id'],
                            'qty' => $item['qty'],
                        ];
                    }),
                ])
                ->log("Penjualan dibuat: {$sale->kode_penjualan} total Rp {$total}");

            DB::commit();

            return redirect()
                ->route('sales.index')
                ->with('success', 'Penjualan berhasil ditambahkan');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $sale = Sales::with(['unitUsaha', 'user', 'details.product'])
            ->findOrFail($id);

        return view('sales.show', compact('sale'));
    }

    public function exportDetailPdf($id)
    {
        $sale = Sales::with([
            'unitUsaha',
            'user',
            'details.product'
        ])->findOrFail($id);

        $pdf = Pdf::loadView(
            'sales.detail-pdf',
            compact('sale')
        );

        return $pdf->stream(
            'penjualan-' . $sale->kode_penjualan . '.pdf'
        );

        // kalau ingin download langsung:
        // return $pdf->download('penjualan-'.$sale->kode_penjualan.'.pdf');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $sale = Sales::with('details')->findOrFail($id);

        $items = $sale->details->map(function ($d) {
            return [
                'product_id' => $d->product_id,
                'qty' => $d->qty,
                'harga' => $d->harga,
                'subtotal' => $d->subtotal,

                // 🔥 TAMBAH INI
                'product_name' => $d->product->nama_produk ?? null,
            ];
        });
        // dd($items);

        return view('sales.edit', [
            'sale' => $sale,
            'items' => $items,
            'unitUsaha' => UnitUsaha::all(),
            'products' => Product::all(),
            'users' => User::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $sale = Sales::with('details')->findOrFail($id);
        $oldData = $sale->toArray();

        $request->validate([
            'kode_penjualan' => 'required|unique:sales,kode_penjualan,' . $id,
            'tanggal'        => 'required|date',
            'unit_usaha_id'  => 'required|exists:unit_usahas,id',
            'user_id'        => 'required|exists:users,id',
            'status'         => 'required|in:draft,paid,cancel',
            'keterangan'     => 'nullable|string',

            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();

        try {

            /*
        |------------------------------------------
        | KEMBALIKAN STOK LAMA
        |------------------------------------------
        */
            foreach ($sale->details as $detail) {
                $product = Product::find($detail->product_id);

                if ($product) {
                    $product->increment('stok', $detail->qty);
                }
            }

            /*
        |------------------------------------------
        | HAPUS DETAIL LAMA
        |------------------------------------------
        */
            $sale->details()->delete();

            /*
        |------------------------------------------
        | UPDATE HEADER
        |------------------------------------------
        */
            $sale->update([
                'kode_penjualan' => $request->kode_penjualan,
                'tanggal'        => $request->tanggal,
                'unit_usaha_id'  => $request->unit_usaha_id,
                'user_id'        => $request->user_id,
                'status'         => $request->status,
                'keterangan'     => $request->keterangan,
            ]);

            $total = 0;

            /*
        |------------------------------------------
        | INSERT DETAIL BARU (AMAN - PRICE FROM DB)
        |------------------------------------------
        */
            foreach ($request->items as $item) {

                $product = Product::where('id', $item['product_id'])
                    ->where('unit_usaha_id', $request->unit_usaha_id)
                    ->firstOrFail();

                if ($product->stok < $item['qty']) {
                    throw new \Exception("Stok {$product->nama_produk} tidak mencukupi");
                }

                // 🔥 AMBIL HARGA DARI DATABASE (BUKAN REQUEST)
                $harga = $product->harga_jual;

                $subtotal = $item['qty'] * $harga;

                $sale->details()->create([
                    'product_id' => $product->id,
                    'qty'        => $item['qty'],
                    'harga'      => $harga,
                    'subtotal'   => $subtotal,
                ]);

                // kurangi stok
                $product->decrement('stok', $item['qty']);
                $product->refresh();

                StockMovement::create([
                    'product_id'  => $product->id,
                    'tanggal'     => $request->tanggal,
                    'tipe'        => 'sale',
                    'qty_masuk'   => 0,
                    'qty_keluar'  => $item['qty'],
                    'saldo'       => $product->stok,
                    'referensi'   => $sale->kode_penjualan,
                    'keterangan'  => 'Edit Penjualan',
                ]);

                $total += $subtotal;
            }

            /*
        |------------------------------------------
        | UPDATE TOTAL
        |------------------------------------------
        */
            $sale->update([
                'total' => $total
            ]);

            activity()
                ->causedBy(auth()->user())
                ->useLog('sales')
                ->event('updated')
                ->withProperties([
                    'module' => 'Sales',
                    'action' => 'update',
                    'old_data' => [
                        'kode_penjualan' => $oldData['kode_penjualan'],
                        'tanggal' => $oldData['tanggal'],
                        'unit_usaha_id' => $oldData['unit_usaha_id'],
                        'user_id' => $oldData['user_id'],
                        'status' => $oldData['status'],
                        'total' => $oldData['total'],
                    ],
                    'new_data' => [
                        'kode_penjualan' => $request->kode_penjualan,
                        'tanggal' => $request->tanggal,
                        'unit_usaha_id' => $request->unit_usaha_id,
                        'user_id' => $request->user_id,
                        'status' => $request->status,
                        'total' => $total,
                    ],
                    'items' => collect($request->items)->map(function ($item) {
                        return [
                            'product_id' => $item['product_id'],
                            'qty' => $item['qty'],
                        ];
                    }),
                ])
                ->log("Penjualan diupdate: {$sale->kode_penjualan}");

            DB::commit();

            return redirect()
                ->route('sales.index')
                ->with('success', 'Penjualan berhasil diupdate');
        } catch (\Exception $e) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $sale = Sales::with('details')
            ->findOrFail($id);

        DB::transaction(function () use ($sale) {

            foreach ($sale->details as $detail) {

                $product = Product::find(
                    $detail->product_id
                );

                if ($product) {

                    // kembalikan stok
                    $product->increment(
                        'stok',
                        $detail->qty
                    );

                    $product->refresh();

                    StockMovement::create([
                        'product_id' => $product->id,
                        'tanggal' => now(),
                        'tipe' => 'sale',
                        'qty_masuk' => $detail->qty,
                        'qty_keluar' => 0,
                        'saldo' => $product->stok,
                        'referensi' => $sale->kode_penjualan,
                        'keterangan' => 'Hapus Penjualan',
                    ]);
                }
            }

            activity()
                ->causedBy(auth()->user())
                ->useLog('sales')
                ->event('deleted')
                ->withProperties([
                    'module' => 'Sales',
                    'action' => 'delete',
                    'sale' => [
                        'kode_penjualan' => $sale->kode_penjualan,
                        'tanggal' => $sale->tanggal,
                        'unit_usaha_id' => $sale->unit_usaha_id,
                        'user_id' => $sale->user_id,
                        'total' => $sale->total,
                        'status' => $sale->status,
                    ],
                    'items' => $sale->details->map(function ($d) {
                        return [
                            'product_id' => $d->product_id,
                            'qty' => $d->qty,
                            'harga' => $d->harga,
                            'subtotal' => $d->subtotal,
                        ];
                    }),
                ])
                ->log("Penjualan dihapus: {$sale->kode_penjualan}");

            $sale->details()->delete();

            $sale->delete();
        });

        return redirect()
            ->route('sales.index')
            ->with('success', 'Penjualan berhasil dihapus');
    }

    // public function previewExport(Request $request)
    // {
    //     $query = Sales::with(['unitUsaha', 'user', 'details.product']);

    //     if ($request->tanggal_awal) {
    //         $query->whereDate('tanggal', '>=', $request->tanggal_awal);
    //     }

    //     if ($request->tanggal_akhir) {
    //         $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
    //     }

    //     return view('sales.preview-export', [
    //         'sales' => $query->get(),
    //         'tanggal_awal' => $request->tanggal_awal,
    //         'tanggal_akhir' => $request->tanggal_akhir
    //     ]);
    // }

    // public function export(Request $request)
    // {
    //     $start = $request->tanggal_awal;
    //     $end = $request->tanggal_akhir;

    //     // Default kalau kosong
    //     $startDate = $start ? Carbon::parse($start) : Carbon::now()->startOfMonth();
    //     $endDate   = $end ? Carbon::parse($end) : Carbon::now()->endOfMonth();

    //     $startFormat = $startDate->format('d-m-Y');
    //     $endFormat   = $endDate->format('d-m-Y');

    //     $fileName = "laporan-penjualan({$startFormat}-{$endFormat}).xlsx";

    //     return Excel::download(
    //         new SalesExport(
    //             $request->tanggal_awal,
    //             $request->tanggal_akhir
    //         ),
    //         $fileName
    //     );
    // }

    public function exportPdf(Request $request)
    {
        $query = Sales::query();

        if ($request->start) {
            $query->whereDate('tanggal', '>=', $request->start);
        }

        if ($request->end) {
            $query->whereDate('tanggal', '<=', $request->end);
        }

        $sales = $query
            ->with(['details.product'])
            ->orderBy('tanggal', 'asc') // 🔥 ini kuncinya
            ->get();

        return Pdf::loadView('sales.pdf', compact('sales'))
            ->stream('laporan-penjualan.pdf');
    }
}
