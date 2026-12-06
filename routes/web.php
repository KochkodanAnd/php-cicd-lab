<?php

use App\Http\Controllers\StockItemController;
use App\Http\Controllers\WarehouseReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'timestamp' => now(),
    ]);
})->name('health');

Route::prefix('warehouse')->name('warehouse.')->group(function () {
    Route::get('/', [StockItemController::class, 'index'])->name('index');

    Route::get('/report', [WarehouseReportController::class, 'index'])
        ->name('report');

    Route::post('/', [StockItemController::class, 'store'])
        ->middleware('scanner.access')
        ->name('store');

    Route::get('/{id}', [StockItemController::class, 'show'])
        ->whereNumber('id')
        ->name('show');
});
