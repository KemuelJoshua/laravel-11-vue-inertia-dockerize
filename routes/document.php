<?php

use App\Http\Controllers\Document\DailyAccomplishmentController;
use App\Http\Controllers\Settings\PasswordController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\TwoFactorAuthenticationController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('auth')->group(function () {
    Route::get('/daily-accomplishment', [DailyAccomplishmentController::class, 'index'])
        ->name('daily-accomplishment-index');

    Route::post('/daily-accomplishment', [DailyAccomplishmentController::class, 'store'])
        ->name('daily-accomplishment-store');
});
