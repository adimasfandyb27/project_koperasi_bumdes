<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JasaController;
use App\Http\Controllers\LandController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UnitUsahaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //route data anggota
    Route::resource('data_anggota', AnggotaController::class);


    //route unit usaha
    Route::resource('unit_usaha', UnitUsahaController::class);
    //route Product
    Route::resource('product', ProductController::class);
    //route Supplier
    Route::resource('supplier', SupplierController::class);
    //route Jasa
    Route::resource('jasa', JasaController::class);
    //route aset
    Route::resource('aset', AssetController::class);
    //route lahan
    Route::resource('lahan', LandController::class);
    //route production
    Route::resource('production', ProductionController::class);
    //route purchase
    Route::get('/purchase/export-pdf', [PurchaseController::class, 'exportPdf'])
        ->name('purchase.export.pdf');
    Route::get('/purchase/{purchase}/pdf', [PurchaseController::class, 'exportDetailPdf'])
        ->name('purchase.pdf');
    Route::resource('purchase', PurchaseController::class);
    //route penjualan
    Route::get('/sales/export-pdf', [SalesController::class, 'exportPdf'])
        ->name('sales.export.pdf');
    Route::get('/sales/{sale}/pdf', [SalesController::class, 'exportDetailPdf'])
        ->name('sales.pdf');
    Route::resource('sales', SalesController::class);

    Route::resource('permissions', PermissionController::class)
        ->middleware(['auth', 'permission:permission.manage']);

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])
        ->middleware(['auth', 'permission:activity.view'])
        ->name('activity.index');

    //route laporan
    Route::get('laporan/penjualan', [LaporanController::class, 'penjualan'])
        ->name('laporan.penjualan');
    Route::get('laporan/pembelian', [LaporanController::class, 'pembelian'])
        ->name('laporan.pembelian');
    Route::get('/laporan/stok', [LaporanController::class, 'stok'])
        ->name('laporan.stok');
    Route::get('/laporan/kartu-stok{id}', [LaporanController::class, 'kartuStok'])
        ->name('laporan.kartu-stok');
    Route::get('/laporan/produk-terlaris', [LaporanController::class, 'produkTerlaris'])
        ->name('laporan.produk-terlaris');
    Route::get('/laporan/laba-rugi', [LaporanController::class, 'labaRugi'])
        ->name('laporan.laba-rugi');

    //user management
    Route::resource('users', UserController::class);
    //roles management
    Route::resource('roles', RoleController::class);
    //route export sales
    // Route::get('/laporan/penjualan/export', [SalesController::class, 'export'])
    //     ->name('laporan.penjualan.export');
    //route export pembelian
    // Route::get('/laporan/pembelian/export', [PurchaseController::class, 'export'])
    //     ->name('laporan.pembelian.export');
    // //route export stok
    Route::get('/laporan/stok/export', [LaporanController::class, 'exportStock'])
        ->name('laporan.stok.export');
});



require __DIR__ . '/auth.php';
