<?php

use Illuminate\Support\Facades\Route;
use Modules\Marketplace\Http\Controllers\Admin\PluginReviewController;
use Modules\Marketplace\Http\Controllers\InstalledPluginsController;
use Modules\Marketplace\Http\Controllers\MarketplaceController;
use Modules\Marketplace\Http\Controllers\PluginInstallController;
use Modules\Marketplace\Http\Controllers\PluginSubmissionController;

Route::middleware(['auth:sanctum',
    config('jetstream.auth_session'), 'verified'])->group(function () {
    // submission routes for (developers)
    Route::controller(PluginSubmissionController::class)->group(function () {
        Route::get('/marketplace/submit', 'create')->name('marketplace.submit');
        Route::post('/marketplace/submit', 'store')->name('marketplace.submit.store');
    });

    // CORE MARKETPLACE ROUTES (Replaces Resource) ---
    Route::prefix('marketplace')->name('marketplace.')->controller(MarketplaceController::class)->group(function () {
        Route::get('/', 'index')->name('index'); 
        Route::get('/{plugin}', 'show')->name('show');
    });

    // handle plugin install
    Route::post('/marketplace/plugins/{plugin}/install', [PluginInstallController::class, 'install'])
         ->name('marketplace.plugins.install');

    // handle plugin uninstall
    Route::delete('/marketplace/installations/{installation}', [MarketplaceController::class, 'uninstall'])
    ->name('marketplace.uninstall');  

    // INSTALLED APPS (User's View) ---
    Route::prefix('my-apps')->name('my-apps.')->controller(InstalledPluginsController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{plugin}', 'show')->name('show');
    });

   // PLUGIN REVIEW (Admin/Moderator View) ---
   Route::prefix('plugins')->name('plugins.')->controller(PluginReviewController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{plugin}', 'show')->name('show');
    Route::post('/{plugin}/approve', 'approve')->name('approve');
    Route::post('/{plugin}/reject', 'reject')->name('reject');
});

});
