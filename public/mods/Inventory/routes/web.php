<?php

use Illuminate\Support\Facades\Route;
use Modules\Inventory\Http\Livewire\StockManager;

Route::middleware(['auth', 'verified'])->group(function () {
    // Route::resource('inventories', InventoryController::class)->names('inventory');
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/', StockManager::class)->name('index');
    });

    
});
