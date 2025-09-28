<?php

use Illuminate\Support\Facades\Route;
use Modules\Sales\Http\Livewire\Customers\CustomerIndex;
use Modules\Sales\Http\Livewire\Customers\CustomerForm;
use Modules\Sales\Http\Livewire\Customers\CustomerShow;
use Modules\Sales\Http\Livewire\Sales\SalesForm;
use Modules\Sales\Http\Livewire\Sales\SalesIndex;
use Modules\Sales\Http\Livewire\Sales\SalesShow;

Route::middleware(['auth', 'verified'])->group(function () {
    /**
     * SALES ROUTES
     */
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::get('/', SalesIndex::class)->name('index');
        Route::get('/create', SalesForm::class)->name('create');
        Route::get('/{sale_id}/edit', SalesForm::class)->name('edit');
        Route::get('/{sale_id}', SalesShow::class)->name('show');
    });
    /**
     * CUSTOMERS ROUTES
     */
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', CustomerIndex::class)->name('index');
        Route::get('/create', CustomerForm::class)->name('create');
        Route::get('/{customer_id}/edit', CustomerForm::class)->name('edit');
        Route::get('/{customer_id}', CustomerShow::class)->name('show');
    });
});
