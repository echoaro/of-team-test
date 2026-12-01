<?php

use App\Domains\Auth\Controllers\LoginShowController;
use App\Domains\Auth\Controllers\LoginStoreController;
use App\Domains\Auth\Controllers\LogoutController;
use App\Domains\ShiftReport\Controllers\ShiftReportShowController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('login', LoginShowController::class)->name('login');
    Route::post('login', LoginStoreController::class)->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', LogoutController::class)->name('logout');
    Route::get('dashboard', ShiftReportShowController::class)->name('dashboard');
});
