<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', function () {
    return redirect('/login');
});

// Guest routes (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ─── ADMIN ROUTES ───
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 1. Kelola Stok Tahu Siap Jual
    Route::get('/stok-tahu', [ProductController::class, 'index'])->name('products.index');
    Route::post('/stok-tahu', [ProductController::class, 'store'])->name('products.store');
    Route::post('/stok-tahu/{product}/update-stok', [ProductController::class, 'updateStock'])->name('products.updateStock');
    Route::post('/stok-tahu/{product}/update', [ProductController::class, 'update'])->name('products.update');

    // 2. Transaksi Penjualan (Online & Offline)
    Route::get('/transaksi', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/transaksi/baru', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/transaksi/baru', [SaleController::class, 'store'])->name('sales.store');
    Route::post('/transaksi/{sale}/status', [SaleController::class, 'updateStatus'])->name('sales.updateStatus');
    Route::get('/transaksi/{sale}/invoice', [SaleController::class, 'invoice'])->name('sales.invoice');

    // 3. Kelola Akun Pelanggan (Fitur Admin membuat akun pelanggan)
    Route::get('/pelanggan', [CustomerController::class, 'index'])->name('customers.index');
    Route::post('/pelanggan/store', [CustomerController::class, 'store'])->name('customers.store');

    // 4. Laporan Penjualan
    Route::get('/laporan-penjualan', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/laporan-penjualan/export', [ReportController::class, 'exportSales'])->name('reports.sales.export');

    // ─── PELANGGAN (CUSTOMER) ROUTES ───
    Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
        Route::get('/dashboard', [CustomerPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/pesan', [CustomerPortalController::class, 'orderForm'])->name('orderForm');
        Route::post('/pesan', [CustomerPortalController::class, 'placeOrder'])->name('placeOrder');
        Route::get('/pesanan', [CustomerPortalController::class, 'myOrders'])->name('orders');
        Route::get('/pesanan/{sale}/invoice', [CustomerPortalController::class, 'invoice'])->name('invoice');
    });
});
