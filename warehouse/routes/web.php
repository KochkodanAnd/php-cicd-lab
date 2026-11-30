<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::redirect('/','/products');

Route::get('/products',[ProductController::class,'index'])
    ->name('products.index');

Route::middleware('auth')->group(function () {
    Route::resource('products',ProductController::class)
        ->only(['store','update']);
});
