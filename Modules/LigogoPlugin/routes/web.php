<?php

use Illuminate\Support\Facades\Route;
use Modules\LigogoPlugin\Http\Controllers\LigogoPluginController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('ligogoplugins', LigogoPluginController::class)->names('ligogoplugin');
});
