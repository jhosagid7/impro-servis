<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LicenseController;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('/license/expired', [LicenseController::class, 'expired'])->name('license.expired');
Route::post('/license/activate', [LicenseController::class, 'activate'])->name('license.activate');

require __DIR__.'/auth.php';
