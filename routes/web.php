<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\SentryTestController;
use App\Http\Controllers\StockItemController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\WarehouseReportController;
use App\Http\Controllers\Web\CatalogController;
use App\Http\Controllers\WebAuthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/health', HealthCheckController::class)->name('health');

Route::prefix('warehouse')->name('warehouse.')->group(function () {
    Route::get('/', [StockItemController::class, 'index'])->name('index');
    Route::get('/report', [WarehouseReportController::class, 'index'])->name('report');
    Route::post('/', [StockItemController::class, 'store'])->middleware(['auth', 'scanner.access'])->name('store');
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

Route::resource('catalog', CatalogController::class)->only(['index']);
Route::resource('catalog', CatalogController::class)->except(['index', 'show'])->middleware('auth');

Route::resource('category-ui', DirectoryController::class)
    ->parameters(['category-ui' => 'id'])
    ->except(['show'])->middleware('auth');

Route::resource('supplier-ui', DirectoryController::class)
    ->parameters(['supplier-ui' => 'id'])
    ->except(['show'])->middleware('auth');

Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [WebAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::get('/catalog/{catalog}', [CatalogController::class, 'show'])
    ->whereNumber('catalog')->name('catalog.show');

Route::get('/sentry-test', SentryTestController::class)
    ->middleware('auth')->name('sentry.test');
