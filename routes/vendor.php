<?php

// use App\Http\Controllers\Vendor\VendorDashboardController;
use App\Http\Controllers\Vendor\VendorDashbordController;
use Illuminate\Support\Facades\Route;


Route::prefix('vendor')->group(function () {

    Route::middleware(['auth', 'role:vendor'])->group(function () {
        Route::get('/dashboard', [VendorDashbordController::class, 'index'])->name('vendor.dashboard');
    });
});
