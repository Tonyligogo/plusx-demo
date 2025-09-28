<?php

use Illuminate\Support\Facades\Route;
use Modules\Journals\Http\Controllers\JournalsController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('journals', JournalsController::class)->names('journals.journals');
});
