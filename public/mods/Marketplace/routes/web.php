<?php

use Illuminate\Support\Facades\Route;
use Modules\Marketplace\Http\Controllers\Admin\PluginReviewController;
use Modules\Marketplace\Http\Controllers\InstalledPluginsController;
use Modules\Marketplace\Http\Controllers\MarketplaceController;
use Modules\Marketplace\Http\Controllers\PluginInstallController;
use Modules\Marketplace\Http\Controllers\PluginSubmissionController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('marketplaces', MarketplaceController::class)->names('marketplace');
    // Show submission form (developers)
    Route::get('/marketplace/submit', [PluginSubmissionController::class, 'create'])
        ->name('marketplace.submit');

    // Handle submission
    Route::post('/marketplace/submit', [PluginSubmissionController::class, 'store'])
        ->name('marketplace.submit.store');

    // handle plugin install
    Route::post('/marketplace/plugins/{plugin}/install', [PluginInstallController::class, 'install'])
         ->name('marketplace.plugins.install');

    // handle plugin uninstall
    Route::delete('/marketplace/uninstall/{id}', [MarketplaceController::class, 'uninstall'])
    ->name('marketplace.uninstall');  

    Route::get('/my-apps', [InstalledPluginsController::class, 'index'])->name('my-apps.index');
    Route::get('/my-apps/{plugin}', [InstalledPluginsController::class, 'show'])->name('my-apps.show');

    Route::get('/plugins', [PluginReviewController::class, 'index'])->name('plugins.index');
    Route::get('/plugins/{plugin}', [PluginReviewController::class, 'show'])->name('plugins.show');
    Route::post('/plugins/{plugin}/approve', [PluginReviewController::class, 'approve'])->name('plugins.approve');
    Route::post('/plugins/{plugin}/reject', [PluginReviewController::class, 'reject'])->name('plugins.reject');

});
