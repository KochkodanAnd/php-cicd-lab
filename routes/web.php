<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\StockItemController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\WarehouseReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'))->name('home');

Route::get('/health', fn () => response()->json([
    'status' => 'OK',
    'timestamp' => now(),
]))->name('health');

Route::prefix('warehouse')->name('warehouse.')->group(function () {
    Route::get('/', [StockItemController::class, 'index'])->name('index');
    Route::get('/report', [WarehouseReportController::class, 'index'])->name('report');
    Route::post('/', [StockItemController::class, 'store'])->middleware('scanner.access')->name('store');
    Route::get('/{id}', [StockItemController::class, 'show'])->whereNumber('id')->name('show');
});

Route::prefix('categories')->name('categories.')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::get('/{id}', [CategoryController::class, 'show'])->whereNumber('id')->name('show');
});

Route::prefix('suppliers')->name('suppliers.')->group(function () {
    Route::get('/', [SupplierController::class, 'index'])->name('index');
    Route::get('/{id}', [SupplierController::class, 'show'])->whereNumber('id')->name('show');
});

Route::resource('catalog', CatalogController::class);

Route::resource('category-ui', DirectoryController::class)
    ->parameters(['category-ui' => 'id'])
    ->except(['show']);

Route::resource('supplier-ui', DirectoryController::class)
    ->parameters(['supplier-ui' => 'id'])
    ->except(['show']);
