<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sales;
use App\Models\UnitUsaha;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Activity;


class DashboardController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('permission:dashboard.view')
    //         ->only(['index']);
    // }
    public function index()
    {

        $kpis = [
            [
                'label' => 'Total Anggota',
                'value' => Anggota::count(),
            ],

            [
                'label' => 'Penjualan Hari Ini',
                'value' => Purchase::whereDate('created_at', Carbon::today())->count(),
            ],

            [
                'label' => 'Total Produk',
                'value' => Product::count(),
            ],

            [
                'label' => 'Unit Usaha Aktif',
                'value' => UnitUsaha::count(),
            ],
        ];
        $months = [];
        $salesData = [];
        $purchaseData = [];
        // $profitData = [];


        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);

            $months[] = $date->format('M'); // Jan, Feb, dst

            $salesData[] = Sales::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total'); // sesuaikan kolom kamu

            $purchaseData[] = Purchase::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('grand_total'); // sesuaikan kolom kamu
        }


        /*
|--------------------------------------------------------------------------
| FILTER PERIODE
|--------------------------------------------------------------------------
*/

        $period = request('period', 'month');

        switch ($period) {

            case 'today':
                $startDate = now()->startOfDay();
                $endDate = now()->endOfDay();
                break;

            case 'week':
                $startDate = now()->startOfWeek();
                $endDate = now()->endOfWeek();
                break;

            case 'year':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfYear();
                break;

            default:
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfMonth();
                break;
        }

        /*
|--------------------------------------------------------------------------
| BASE QUERY
|--------------------------------------------------------------------------
*/

        $salesQuery = Sales::query()
            ->whereBetween('created_at', [$startDate, $endDate]);

        $purchaseQuery = Purchase::query()
            ->whereBetween('created_at', [$startDate, $endDate]);

        $activityQuery = Activity::query()
            ->whereBetween('created_at', [$startDate, $endDate]);

        /*
|--------------------------------------------------------------------------
| KPI
|--------------------------------------------------------------------------
*/

        $kpis = [
            [
                'label' => 'Total Anggota',
                'value' => Anggota::count(),
            ],

            [
                'label' => 'Total Penjualan',
                'value' => (clone $salesQuery)->count(),
            ],

            [
                'label' => 'Total Produk',
                'value' => Product::count(),
            ],

            [
                'label' => 'Unit Usaha Aktif',
                'value' => UnitUsaha::count(),
            ],
        ];

        /*
|--------------------------------------------------------------------------
| TRANSAKSI TERBARU
|--------------------------------------------------------------------------
*/

        $recentTransactions = (clone $salesQuery)
            ->with('unitUsaha')
            ->latest()
            ->take(5)
            ->get();

        /*
|--------------------------------------------------------------------------
| TOP PRODUK
|--------------------------------------------------------------------------
*/

        $topProducts = DB::table('sales')
            ->join('sale_details', 'sales.id', '=', 'sale_details.sale_id')
            ->join('products', 'sale_details.product_id', '=', 'products.id')
            ->whereBetween('sales.created_at', [$startDate, $endDate])
            ->select(
                'products.nama_produk',
                DB::raw('SUM(sale_details.qty) as total_sold')
            )
            ->groupBy('products.nama_produk')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        /*
|--------------------------------------------------------------------------
| STOCK CHART
|--------------------------------------------------------------------------
*/

        $stockProducts = Product::select('nama_produk', 'stok')
            ->orderBy('stok', 'asc')
            ->limit(10)
            ->get();

        /*
|--------------------------------------------------------------------------
| UNIT SALES
|--------------------------------------------------------------------------
*/

        $unitSales = DB::table('sales')
            ->join('unit_usahas', 'sales.unit_usaha_id', '=', 'unit_usahas.id')
            ->whereBetween('sales.created_at', [$startDate, $endDate])
            ->select(
                'unit_usahas.nama_usaha',
                DB::raw('SUM(sales.total) as total_sales')
            )
            ->groupBy('unit_usahas.nama_usaha')
            ->orderByDesc('total_sales')
            ->get();

        /*
|--------------------------------------------------------------------------
| SUMMARY
|--------------------------------------------------------------------------
*/

        $totalSales = (clone $salesQuery)
            ->sum('total');

        $totalPurchase = (clone $purchaseQuery)
            ->sum('grand_total');

        $totalProfit = $totalSales - $totalPurchase;

        $totalTransactions =
            (clone $salesQuery)->count()
            +
            (clone $purchaseQuery)->count();

        /*
|--------------------------------------------------------------------------
| SALES TARGET
|--------------------------------------------------------------------------
*/

        $targetSales = 50000000;

        $currentSales = (clone $salesQuery)
            ->sum('total');

        $targetPercent = $targetSales > 0
            ? min(round(($currentSales / $targetSales) * 100), 100)
            : 0;

        /*
|--------------------------------------------------------------------------
| LOW STOCK ALERT
|--------------------------------------------------------------------------
*/

        $lowStocks = Product::where('stok', '<=', 10)
            ->orderBy('stok')
            ->take(10)
            ->get();

        /*
|--------------------------------------------------------------------------
| NOTIFICATION
|--------------------------------------------------------------------------
*/

        $notifications = collect();

        if ($lowStocks->count() > 0) {
            $notifications->push([
                'type' => 'danger',
                'message' => $lowStocks->count() . ' produk memiliki stok rendah'
            ]);
        }

        if ($targetPercent < 70) {
            $notifications->push([
                'type' => 'warning',
                'message' => 'Target penjualan belum tercapai'
            ]);
        }

        if ($totalSales > 0) {
            $notifications->push([
                'type' => 'success',
                'message' => 'Terdapat transaksi pada periode ini'
            ]);
        }

        /*
|--------------------------------------------------------------------------
| SYSTEM INFORMATION
|--------------------------------------------------------------------------
*/

        $totalUsers = User::count();

        $systemInfo = [
            'version' => '1.0.0',
            'database' => 'Connected',
            'users' => $totalUsers,
            'server_time' => now()->format('d M Y H:i'),
        ];

        /*
|--------------------------------------------------------------------------
| SALES GROWTH
|--------------------------------------------------------------------------
*/

        $currentMonthSales = Sales::whereMonth('created_at', now()->month)
            ->sum('total');

        $lastMonthSales = Sales::whereMonth(
            'created_at',
            now()->copy()->subMonth()->month
        )->sum('total');

        $salesGrowth = $lastMonthSales > 0
            ? round(
                (($currentMonthSales - $lastMonthSales)
                    / $lastMonthSales) * 100,
                1
            )
            : 0;

        /*
|--------------------------------------------------------------------------
| ACTIVITY LOG
|--------------------------------------------------------------------------
*/

        $activities = (clone $activityQuery)
            ->with('causer')
            ->latest()
            ->take(5)
            ->get();


        // dd($months, $salesData, $purchaseData, $topProducts, $unitSales);
        return view('dashboard', compact(
            'kpis',
            'months',
            'salesData',
            'purchaseData',
            'topProducts',
            'stockProducts',
            'unitSales',
            'totalUsers',
            'activities',

            // today summary
            'totalSales',
            'totalPurchase',
            'totalProfit',
            'totalTransactions',


            // target
            'targetSales',
            'currentSales',
            'targetPercent',
            'recentTransactions',

            // stock alert
            'lowStocks',

            // notification
            'notifications',

            // system info
            'systemInfo',

            // kpi growth
            'salesGrowth'
        ));
    }
}
