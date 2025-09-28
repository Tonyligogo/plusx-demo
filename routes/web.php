<?php

use Illuminate\Support\Facades\Route;
use Modules\Marketplace\Http\Controllers\InstalledPluginsController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    // Route::get('/apps', function () {
    //     return view('apps');
    // })->name('apps');

    // INSTALLED APPS (User's View) ---
    Route::prefix('apps')->name('apps.')->controller(InstalledPluginsController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{plugin}', 'show')->name('show');
    });
});
