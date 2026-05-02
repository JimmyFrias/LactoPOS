<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\RestockController;
use App\Http\Controllers\CashRegisterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ActivityLogController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class);
    Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');

    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/adjust', [InventoryController::class, 'adjust'])->name('inventory.adjust');
    Route::get('/inventory/kardex/{product}', [InventoryController::class, 'kardex'])->name('inventory.kardex');

    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
    Route::get('/pos/{sale}/ticket', [PosController::class, 'show'])->name('pos.ticket');
    Route::get('/pos/{sale}/print', [PosController::class, 'print'])->name('pos.print');

    Route::resource('sales', SaleController::class)->except(['create', 'edit', 'update', 'destroy']);
    Route::post('/sales/{sale}/cancel', [SaleController::class, 'cancel'])->name('sales.cancel');

    Route::resource('restocks', RestockController::class)->except(['edit', 'update', 'destroy']);

    Route::get('/cash-registers', [CashRegisterController::class, 'index'])->name('cash-registers.index');
    Route::get('/cash-registers/create', [CashRegisterController::class, 'create'])->name('cash-registers.create');
    Route::post('/cash-registers', [CashRegisterController::class, 'store'])->name('cash-registers.store');
    Route::get('/cash-registers/{cashRegister}', [CashRegisterController::class, 'show'])->name('cash-registers.show');
    Route::get('/cash-registers/{cashRegister}/edit', [CashRegisterController::class, 'edit'])->name('cash-registers.edit');
    Route::put('/cash-registers/{cashRegister}', [CashRegisterController::class, 'update'])->name('cash-registers.update');
    Route::post('/cash-registers/{cashRegister}/close', [CashRegisterController::class, 'close'])->name('cash-registers.close');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('/reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');
    Route::get('/reports/cash-registers', [ReportController::class, 'cashRegisters'])->name('reports.cash-registers');
    Route::get('/reports/export/sales-excel', [ReportController::class, 'exportSalesExcel'])->name('reports.export.sales.excel');
    Route::get('/reports/export/inventory-excel', [ReportController::class, 'exportInventoryExcel'])->name('reports.export.inventory.excel');
    Route::get('/reports/export/cash-register-excel', [ReportController::class, 'exportCashRegisterExcel'])->name('reports.export.cash-register.excel');
    Route::get('/reports/export/sales-pdf', [ReportController::class, 'exportSalesPdf'])->name('reports.export.sales.pdf');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index')->middleware('role:admin');

    Route::get('/offline', function () {
        return view('offline');
    })->name('offline');

    Route::post('/sync', [PosController::class, 'sync'])->name('sync');
});
