<?php

use Illuminate\Support\Facades\Route;
use Modules\Payments\Http\Controllers\CheckoutController;
use Modules\Payments\Http\Controllers\PaymentsController;

Route::middleware(['auth:sanctum',
    config('jetstream.auth_session'), 'verified'])->group(function () {
    Route::resource('payments', PaymentsController::class)->names('payments');
    
    // checkout
    Route::get('/payments/checkout/{plugin}', [CheckoutController::class, 'show'])->name('payments.checkout');
    Route::post('/payments/checkout/{plugin}', [CheckoutController::class, 'process'])->name('payments.process');
});
