<?php

use Illuminate\Support\Facades\Route;
use Modules\Items\Http\Controllers\ItemsController;
use Modules\Items\Http\Livewire\ItemsManager;

Route::middleware(['auth', 'verified'])->group(function () {
    // Route::resource('items', ItemsController::class)->names('items');
    Route::get('/items', ItemsManager::class)->name('items.index');
});
