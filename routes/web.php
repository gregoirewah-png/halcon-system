<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;

// Public Route: Information Symmetry for Customers
Route::get('/', function () { return view('home'); });
Route::post('/track', [OrderController::class, 'track'])->name('order.track');

// Protected Routes: Requires Authentication
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () { return view('dashboard'); })->name('dashboard');
    
    // Resource routes for Users and Orders
    Route::resource('users', UserController::class);
    Route::resource('orders', OrderController::class);
    
    // Logical Delete & Recovery Routes
    Route::get('/archived-orders', [OrderController::class, 'archived'])->name('orders.archived');
    Route::patch('/orders/{id}/restore', [OrderController::class, 'restore'])->name('orders.restore');
});