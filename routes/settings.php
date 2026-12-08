<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', '/customer/pengaturan');
    Route::redirect('settings/security', '/customer/pengaturan')->name('security.edit');
    Route::redirect('settings/appearance', '/customer/pengaturan')->name('appearance.edit');
});
