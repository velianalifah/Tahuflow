<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentGatewayController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

// Redirect root based on auth & role
Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;
        return in_array($role, ['pelanggan', 'user'], true)
            ? redirect()->route('pelanggan.dashboard')
            : redirect()->route('dashboard');
    }
    return redirect('/login');
});

// Sandbox Payment Gateway Webhook (verified via HMAC signature)
Route::post('/payment-gateway/webhook', [PaymentGatewayController::class, 'webhook'])
    ->name('payment.webhook');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes (Admin & Pelanggan)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [AuthController::class, 'showProfile'])->name('profile.edit');
    Route::post('/profil', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::get('/ubah-sandi', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::post('/ubah-sandi', [AuthController::class, 'updatePassword'])->name('password.update');

    // ─── ADMIN ROUTES ───
    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // 1. Kelola Stok (Produk, Harga, Stok Jadi, Riwayat Mutasi Stok)
        Route::get('/stok-tahu', [ProductController::class, 'index'])->name('products.index');
        Route::post('/stok-tahu', [ProductController::class, 'store'])->name('products.store');
        Route::post('/stok-tahu/{product}/update-stok', [ProductController::class, 'updateStock'])->name('products.updateStock');
        Route::post('/stok-tahu/{product}/update', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/stok-tahu/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        // 2. Transaksi Terbaru (Pesanan Daring, Konfirmasi/Penolakan, Status Pengiriman, Invoice PDF)
        Route::get('/transaksi', [SaleController::class, 'index'])->name('sales.index');
        Route::post('/transaksi/{sale}/status', [SaleController::class, 'updateStatus'])->name('sales.updateStatus');
        Route::get('/transaksi/{sale}/invoice', [SaleController::class, 'invoice'])->name('sales.invoice');
        Route::get('/transaksi/{sale}/invoice-pdf', [SaleController::class, 'invoicePdf'])->name('sales.invoicePdf');
        Route::delete('/transaksi/{sale}', [SaleController::class, 'destroy'])->name('sales.destroy');

        // 3. Riwayat Akun Pelanggan (Buat Akun, Edit/Nonaktifkan/Reset Sandi, Riwayat Transaksi)
        Route::get('/pelanggan', [CustomerController::class, 'index'])->name('customers.index');
        Route::post('/pelanggan/store', [CustomerController::class, 'store'])->name('customers.store');
        Route::post('/pelanggan/{customer}/update', [CustomerController::class, 'update'])->name('customers.update');
        Route::get('/pelanggan/{customer}/riwayat-pdf', [CustomerController::class, 'historyPdf'])->name('customers.historyPdf');
        Route::delete('/pelanggan/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

        // 4. Laporan Penjualan
        Route::get('/laporan-penjualan', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('/laporan-penjualan/export', [ReportController::class, 'exportSales'])->name('reports.sales.export');
    });

    // ─── PELANGGAN (CUSTOMER) ROUTES ───
    Route::middleware('role:pelanggan')->prefix('pelanggan')->name('pelanggan.')->group(function () {
        Route::get('/dashboard', [CustomerPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/katalog', [CustomerPortalController::class, 'catalog'])->name('catalog');
        Route::get('/pesan', [CustomerPortalController::class, 'orderForm'])->name('orderForm');
        Route::post('/pesan', [CustomerPortalController::class, 'placeOrder'])->name('placeOrder');
        Route::get('/pesanan', [CustomerPortalController::class, 'myOrders'])->name('orders');
        Route::get('/pesanan/{sale}', [CustomerPortalController::class, 'orderDetail'])->name('orderDetail');
        Route::get('/pesanan/{sale}/lacak', [CustomerPortalController::class, 'trackShipping'])->name('track');
        Route::get('/pesanan/{sale}/lacak/status', [CustomerPortalController::class, 'trackStatusJson'])->name('trackStatus');
        Route::post('/pesanan/{sale}/bayar', [CustomerPortalController::class, 'initiatePayment'])->name('pay');
        Route::get('/pembayaran/{sale}', [CustomerPortalController::class, 'paymentPage'])->name('payment');
        Route::post('/pembayaran/{sale}/cek-status', [CustomerPortalController::class, 'checkPaymentStatus'])->name('checkPaymentStatus');
        Route::get('/pembayaran/{sale}/status-json', [CustomerPortalController::class, 'checkPaymentStatusJson'])->name('checkPaymentStatusJson');
        Route::post('/pembayaran/{sale}/simulasi', [CustomerPortalController::class, 'simulatePayment'])->name('simulatePayment');
        Route::post('/pesanan/{sale}/batal', [CustomerPortalController::class, 'cancelOrder'])->name('cancelOrder');
        Route::get('/pesanan/{sale}/invoice', [CustomerPortalController::class, 'invoice'])->name('invoice');
        Route::get('/pesanan/{sale}/invoice-pdf', [CustomerPortalController::class, 'invoicePdf'])->name('invoicePdf');
    });
});
