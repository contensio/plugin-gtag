<?php

use Contensio\Plugins\Gtag\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'contensio.admin'])->prefix('account/settings')->group(function () {
    Route::get('gtag',  [SettingsController::class, 'edit'])  ->name('gtag.settings');
    Route::post('gtag', [SettingsController::class, 'update'])->name('gtag.settings.update');
});
