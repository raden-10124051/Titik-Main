<?php

use App\Http\Controllers\ReservationController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Daftar lapangan dapat diakses semua pengguna login
    Route::get('/fields', [FieldController::class, 'index'])->name('fields.index');

    Route::get('/reservations/schedule', [ReservationController::class, 'schedule'])
        ->name('reservations.schedule');
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');

    Route::get('/reservations/{reservation}/payment', [ReservationController::class, 'payment'])
        ->name('reservations.payment');
    Route::post('/reservations/{reservation}/payment/success', [ReservationController::class, 'paySuccess'])
        ->name('reservations.payment.success');
    Route::post('/reservations/{reservation}/payment/failed', [ReservationController::class, 'payFailed'])
        ->name('reservations.payment.failed');

    Route::patch('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel'])
        ->name('reservations.cancel');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('fields', FieldController::class)->except(['index', 'show']);
    Route::resource('reservations', ReservationController::class)->only(['edit', 'update', 'destroy']);
});

require __DIR__.'/auth.php';
