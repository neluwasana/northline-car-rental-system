<?php

use App\Http\Controllers\Admin\VehicleController as AdminVehicleController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('/reservation-requests', [ReservationController::class, 'store'])
    ->name('reservation-requests.store');
Route::post('/contact-messages', [ContactMessageController::class, 'store'])
    ->name('contact-messages.store');

Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])
    ->middleware('throttle:admin-login')
    ->name('admin.login.store');
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
    Route::redirect('/', '/admin/vehicles');
    Route::get('/messages', [AdminContactMessageController::class, 'index'])->name('messages.index');
    Route::resource('vehicles', AdminVehicleController::class)->except(['show']);
});
