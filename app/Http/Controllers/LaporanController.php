<?php

namespace App\Http\Controllers;

use App\Exports\StockExport;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\SaleDetail;
use App\Models\Sales;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\UnitUsaha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:laporan.penjualan')
            ->only('penjualan');

        $this->middleware('permission:laporan.pembelian')
            ->only('pembelian');

        $this->middleware('permission:laporan.stok')
            ->only('stok');

        $this->middleware('permission:laporan.produk-terlaris')
            ->only('produkTerlaris');

        $this->middleware('permission:laporan.laba-rugi')
            ->only('labaRugi');
    }
    public function penjualan(Request $request)
    {
        $query = Sales::with(['unitUsaha', 'user']);

        if ($request->tanggal_awal) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }

        if ($request->tanggal_akhir) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        if ($request->unit_usaha_id) {
            $query->where('unit_usaha_id', $request->unit_usaha_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        // ✅ 1. AMBIL DATA DULU
        $sales = $query->latest()->get();

        // ✅ 2. GRAND TOTAL
        $grandTotal = $sales->sum('total');

        // ✅ 3. CHART DATA
        $chartLabels = $sales->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d');
        })->keys();

        $chartData = $sales->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d');
        })->map(function ($row) {
            return $row->sum('total');
        })->values();

        // ✅ 4. UNIT USAHA
        $unitUsaha = UnitUsaha::all();

        return view('laporan.penjualan', compact(
            'sales',
            'grandTotal',
            'chartLabels',
            'chartData',
            'unitUsaha'
        ));
    }

    public function pembelian(Request $request)
    {
        $query = Purchase::with([
            'supplier',
            'unitUsaha',
            'user'
        ]);

        // Filter tanggal awal
        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }

        // Filter tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        // Filter supplier
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filter unit usaha
        if ($request->filled('unit_usaha_id')) {
            $query->where('unit_usaha_id', $request->unit_usaha_id);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // =====================
        // DATA UTAMA
        // =====================
        $purchases = $query->latest()->get();

        $grandTotal = $purchases->sum('grand_total');

        // =====================
        // CHART DATA (HARIAN)
        // =====================
        $chartLabels = $purchases->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d');
        })->keys();

        $chartData = $purchases->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d');
        })->map(function ($row) {
            return $row->sum('grand_total');
        })->values();

        // =====================
        // RETURN VIEW
        // =====================
        return view('laporan.pembelian', [
            'purchases' => $purchases,
            'grandTotal' => $grandTotal,
            'suppliers' => Supplier::all(),
            'unitUsaha' => UnitUsaha::all(),
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
        ]);
    }

    public function stok(Request $request)
    {
        $query = Product::with('unitUsaha');

        if ($request->filled('unit_usaha_id')) {
            $query->where(
                'unit_usaha_id',
                $request->unit_usaha_id
            );
        }

        if ($request->filled('kategori')) {
            $query->where(
                'kategori',
                $request->kategori
            );
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('kode_produk', 'like', '%' . $request->search . '%')
                    ->orWhere('nama_produk', 'like', '%' . $request->search . '%');
            });
        }

        $products = $query
            ->orderBy('nama_produk')
            ->get();

        // Statistik Stok
        $totalProduk = $products->count();

        $totalStok = $products->sum('stok');

        $totalNilaiStok = $products->sum(function ($item) {
            return $item->stok * $item->harga_beli;
        });

        $kategori = Product::select('kategori')
            ->distinct()
            ->whereNotNull('kategori')
            ->pluck('kategori');

        return view('laporan.stok', [
            'products' => $products,
            'unitUsaha' => UnitUsaha::all(),
            'kategori' => $kategori,
            'totalProduk' => $totalProduk,
            'totalStok' => $totalStok,
            'totalNilaiStok' => $totalNilaiStok,
        ]);
    }

    public function kartuStok(Request $request, $id)
    {
        $product = Product::with('unitUsaha')
            ->findOrFail($id);

        $movements = StockMovement::where('product_id', $id)
            ->when($request->tanggal_awal, function ($q) use ($request) {
                $q->whereDate('tanggal', '>=', $request->tanggal_awal);
            })
            ->when($request->tanggal_akhir, function ($q) use ($request) {
                $q->whereDate('tanggal', '<=', $request->tanggal_akhir);
            })
            ->orderBy('tanggal')
            ->get();

        return view('laporan.kartu-stok', compact(
            'product',
            'movements'
        ));
    }

    public function exportStock()
    {
        $fileName = "laporan-stok_" . now()->format('d-m-Y') . ".xlsx";

        return Excel::download(
            new StockExport(),
            $fileName
        );
    }

    public function produkTerlaris(Request $request)
    {
        $query = SaleDetail::query()
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->select(
                'products.id',
                'products.kode_produk',
                'products.nama_produk',
                DB::raw('SUM(sale_details.qty) as total_qty'),
                DB::raw('SUM(sale_details.subtotal) as total_penjualan')
            );

        if ($request->tanggal_awal) {
            $query->whereDate(
                'sales.tanggal',
                '>=',
                $request->tanggal_awal
            );
        }

        if ($request->tanggal_akhir) {
            $query->whereDate(
                'sales.tanggal',
                '<=',
                $request->tanggal_akhir
            );
        }

        $produkTerlaris = $query
            ->groupBy(
                'products.id',
                'products.kode_produk',
                'products.nama_produk'
            )
            ->orderByDesc('total_qty')
            ->get();

        $unitUsaha = UnitUsaha::all();

        $totalProduk = $produkTerlaris->count();

        $totalQty = $produkTerlaris->sum('total_qty');

        $totalOmzet = $produkTerlaris->sum('total_penjualan');

        return view('laporan.produk-terlaris', compact(
            'produkTerlaris',
            'totalProduk',
            'totalQty',
            'totalOmzet',
            'unitUsaha'
        ));
    }

    public function labaRugi(Request $request)
    {
        $start = $request->tanggal_awal;
        $end   = $request->tanggal_akhir;

        // ======================
        // PENJUALAN
        // ======================
        $penjualanQuery = Sales::query();

        if ($start) {
            $penjualanQuery->whereDate('tanggal', '>=', $start);
        }

        if ($end) {
            $penjualanQuery->whereDate('tanggal', '<=', $end);
        }

        $totalPenjualan = $penjualanQuery->sum('total');

        // ======================
        // PEMBELIAN (HPP)
        // ======================
        $pembelianQuery = Purchase::query();

        if ($start) {
            $pembelianQuery->whereDate('tanggal', '>=', $start);
        }

        if ($end) {
            $pembelianQuery->whereDate('tanggal', '<=', $end);
        }

        $totalPembelian = $pembelianQuery->sum('grand_total');

        // ======================
        // LABA KOTOR
        // ======================
        $labaKotor = $totalPenjualan - $totalPembelian;

        // ======================
        // BIAYA OPERASIONAL (sementara 0 dulu)
        // ======================
        $biayaOperasional = 0;

        $labaBersih = $labaKotor - $biayaOperasional;

        return view('laporan.laba-rugi', compact(
            'totalPenjualan',
            'totalPembelian',
            'labaKotor',
            'biayaOperasional',
            'labaBersih'
        ));
    }
}
