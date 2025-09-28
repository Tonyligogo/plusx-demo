<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Http\Controllers\CategoryController;
use Modules\Product\Http\Controllers\ProductController;
use Modules\Product\Http\Controllers\ProductsController;

Route::middleware(['auth:sanctum',
    config('jetstream.auth_session'), 'verified'])->group(function () {
    // Products  
    Route::resource('products', ProductController::class)->names('products');
    Route::patch('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::get('products/{product}/purchase', [ProductController::class, 'showPurchaseForm'])->name('products.purchase.form');
    Route::post('products/{product}/purchase', [ProductController::class, 'purchase'])->name('products.purchase');
    // Items 
    Route::resource('newitems', ProductsController::class)->names('newitems');
    Route::patch('newitems/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::get('newitems/{product}/purchase', [ProductController::class, 'showPurchaseForm'])->name('products.purchase.form');
    Route::post('newitems/{product}/purchase', [ProductController::class, 'purchase'])->name('products.purchase');

    // Categories
    Route::resource('categories', CategoryController::class);

});
