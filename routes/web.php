<?php

use App\Http\Controllers\GuestConfirmationController;
use Illuminate\Support\Facades\Route;

// Guest Confirmation Routes
Route::get('/', [GuestConfirmationController::class, 'index'])
    ->name('guest-confirmation.index');
    
Route::post('/', [GuestConfirmationController::class, 'store'])
    ->name('guest-confirmation.store');
