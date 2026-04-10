<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user && $user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Application resource routes
    Route::resource('customers', CustomerController::class);
    Route::resource('bookings', BookingController::class);
    Route::resource('reservations', ReservationController::class);

    // Admin routes
    Route::middleware(['admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/fields', [AdminController::class, 'checkField'])->name('admin.fields');
        Route::post('/booking/{booking}/confirm', [AdminController::class, 'confirmBooking'])->name('admin.booking.confirm');
        Route::post('/booking/{booking}/reject', [AdminController::class, 'rejectBooking'])->name('admin.booking.reject');
        Route::get('/pending', [AdminController::class, 'pendingBookings'])->name('admin.pending');
    });
});

require __DIR__.'/auth.php';
