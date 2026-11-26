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
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return auth()->check() ? redirect()->route('pos.terminal') : redirect()->route('login');
});

Route::get('/invoice/{uuid}', [PublicInvoiceController::class, 'show'])->name('invoice.public');
Route::get('/invoice/{uuid}/print', [PublicInvoiceController::class, 'printThermal'])->name('invoice.print');
Route::get('/invoice/{uuid}/escpos', [PublicInvoiceController::class, 'escposPayload'])->name('invoice.escpos');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard & Analytics
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // POS Terminal
    Route::prefix('pos')->name('pos.')->group(function () {
        Route::get('/', [PosController::class, 'index'])->name('terminal');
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

    // Catalog & Products
    Route::get('/products/{product}/barcode', [ProductController::class, 'barcode'])->name('products.barcode');
    Route::resource('products', ProductController::class);

    // Inventory & Stock Cards
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/', [InventoryController::class, 'index'])->name('index');
        Route::get('/movements', [InventoryController::class, 'movements'])->name('movements');
        Route::get('/adjustment', [InventoryController::class, 'createAdjustment'])->name('adjustment');
        Route::post('/adjustment', [InventoryController::class, 'storeAdjustment'])->name('adjustment.store');
    });

    // Purchases & Inbound Goods (PO)
    Route::post('/purchases/{purchase}/receive', [PurchaseOrderController::class, 'receiveGoods'])->name('purchases.receive');
    Route::resource('purchases', PurchaseOrderController::class);

    // Shifts & Z-Report
    Route::get('/shifts/{shift}/z-report', [ShiftController::class, 'printZReport'])->name('shifts.z-report');
    Route::resource('shifts', ShiftController::class)->only(['index', 'show']);

    // Attendance & Presensi
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::post('/clock-in', [AttendanceController::class, 'clockIn'])->name('clock-in');
        Route::post('/clock-out', [AttendanceController::class, 'clockOut'])->name('clock-out');
    });

    // Customers & Membership
    Route::post('/customers/{customer}/settle-credit', [CustomerController::class, 'settleCredit'])->name('customers.settle-credit');
    Route::resource('customers', CustomerController::class);

    // Promotions & Vouchers
    Route::resource('promotions', PromotionController::class);

    // Outlets
    Route::resource('outlets', OutletController::class);

    // Users & Roles
    Route::resource('users', UserController::class);

    // Audit Logs
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

    // Profile (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
