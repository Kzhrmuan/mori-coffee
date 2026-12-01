<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Halaman yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    // CRUD Customer
    Route::resource('customers', CustomerController::class)->except(['show']);

    // Orders / Pesanan
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/create', [OrderController::class, 'create'])
        ->name('orders.create');

    Route::post('/orders', [OrderController::class, 'store'])
        ->name('orders.store');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('orders.updateStatus');

    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])
        ->name('orders.destroy');

    // Khusus Admin
    Route::middleware('role:admin')->group(function () {

        // CRUD Kategori
        Route::resource('categories', CategoryController::class);

        // CRUD Produk
        Route::resource('products', ProductController::class);
		
	// Profil pengguna
	Route::get('/profile', [ProfileController::class, 'index'])
		->name('profile.index');

	Route::put('/profile/name', [ProfileController::class, 'updateName'])
		->name('profile.updateName');

	Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
		->name('profile.updatePassword');

    });

});