<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\PublicInvoiceController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->hasRole('cashier')
        ? redirect()->route('pos.terminal')
        : redirect()->route('dashboard');
});

Route::get('/invoice/{uuid}', [PublicInvoiceController::class, 'show'])->name('invoice.public');
Route::get('/invoice/{uuid}/print', [PublicInvoiceController::class, 'printThermal'])->name('invoice.print');
Route::get('/invoice/{uuid}/escpos', [PublicInvoiceController::class, 'escposPayload'])->name('invoice.escpos');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard & Analytics
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // POS Terminal (Cashier Only)
    Route::middleware('role:cashier')->prefix('pos')->name('pos.')->group(function () {
        Route::get('/', [PosController::class, 'index'])->name('terminal');
        Route::get('/products', [PosController::class, 'getProducts'])->name('products');
        Route::post('/checkout', [PosController::class, 'checkout'])->name('checkout');
        Route::post('/start-shift', [PosController::class, 'startShift'])->name('start-shift');
        Route::post('/close-shift', [PosController::class, 'closeShift'])->name('close-shift');
        Route::post('/cash-transaction', [PosController::class, 'cashTransaction'])->name('cash-transaction');
        Route::post('/park', [PosController::class, 'parkOrder'])->name('park');
        Route::get('/parked', [PosController::class, 'getParkedOrders'])->name('parked');
        Route::delete('/parked/{id}', [PosController::class, 'deleteParkedOrder'])->name('parked.delete');
        Route::post('/void', [PosController::class, 'voidOrder'])->name('void');
        Route::get('/recent-orders', [PosController::class, 'getRecentOrders'])->name('recent-orders');
    });

    // Catalog & Products (Cashier read-only; Admin & Supervisor full access)
    Route::get('/products', [ProductController::class, 'index'])
        ->middleware('role:admin|supervisor|cashier')
        ->name('products.index');
    Route::middleware('permission:manage products')->group(function () {
        Route::get('/products/{product}/barcode', [ProductController::class, 'barcode'])->name('products.barcode');
        Route::resource('products', ProductController::class)->except(['index', 'show']);
    });

    // Inventory & Stock Cards
    Route::middleware('permission:manage inventory')->prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/', [InventoryController::class, 'index'])->name('index');
        Route::get('/movements', [InventoryController::class, 'movements'])->name('movements');
        Route::get('/adjustment', [InventoryController::class, 'createAdjustment'])->name('adjustment');
        Route::post('/adjustment', [InventoryController::class, 'storeAdjustment'])->name('adjustment.store');
    });

    // Purchases & Inbound Goods (PO)
    Route::middleware('permission:manage purchase orders')->group(function () {
        Route::post('/purchases/{purchase}/receive', [PurchaseOrderController::class, 'receiveGoods'])->name('purchases.receive');
        Route::resource('purchases', PurchaseOrderController::class)->only(['index', 'create', 'store', 'show']);
    });

    // Shifts & Z-Report
    Route::middleware('permission:manage shifts')->group(function () {
        Route::get('/shifts/{shift}/z-report', [ShiftController::class, 'printZReport'])->name('shifts.z-report');
        Route::resource('shifts', ShiftController::class)->only(['index', 'show']);
    });

    // Attendance & Presensi
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::post('/clock-in', [AttendanceController::class, 'clockIn'])->name('clock-in');
        Route::post('/clock-out', [AttendanceController::class, 'clockOut'])->name('clock-out');
    });

    // Customers & Membership
    Route::post('/customers/{customer}/settle-credit', [CustomerController::class, 'settleCredit'])->name('customers.settle-credit');
    Route::resource('customers', CustomerController::class)->except(['show', 'destroy']);

    // Promotions & Vouchers (Cashier read-only; Admin & Supervisor full access)
    Route::get('promotions', [PromotionController::class, 'index'])
        ->middleware('role:admin|supervisor|cashier')
        ->name('promotions.index');
    Route::middleware('permission:manage promotions')->group(function () {
        Route::resource('promotions', PromotionController::class)->except(['index', 'show']);
    });

    // Outlets
    Route::middleware('permission:manage outlets')->group(function () {
        Route::resource('outlets', OutletController::class)->except(['show', 'destroy']);
    });

    // Users & Roles
    Route::middleware('permission:manage users')->group(function () {
        Route::resource('users', UserController::class)->except(['show', 'destroy']);
    });

    // Audit Logs
    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->middleware('permission:view reports')
        ->name('audit-logs.index');

    // Monthly Reports & Bookkeeping (Admin & Supervisor Only)
    Route::middleware('role:admin|supervisor')->prefix('reports')->name('reports.')->group(function () {
        Route::get('/monthly', [ReportController::class, 'monthly'])->name('monthly');
        Route::get('/monthly/export', [ReportController::class, 'exportCsv'])->name('monthly.export');
    });

    // Profile (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
