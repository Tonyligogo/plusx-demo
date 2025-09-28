<?php

use Illuminate\Support\Facades\Route;
use Modules\LigogoPlugin\Http\Controllers\LigogoPluginController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('ligogoplugins', LigogoPluginController::class)->names('ligogoplugin');
});
