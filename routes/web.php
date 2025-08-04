<?php

use App\Http\Controllers\AdminCaregiverController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/log', [AuthController::class, 'showLogin'])->name('login');
Route::post('/log', [AuthController::class, 'login']);

Route::get('/regist', [AuthController::class, 'showRegister'])->name('register');
Route::post('/regist', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/caregiver', [ShopController::class, 'caregivers'])->name('caregivers.index');
Route::get('/sell', [ShopController::class, 'shop'])->name('shop.index');

Route::get('/book', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/book', [BookingController::class, 'store'])->name('bookings.store');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/checkout', [CartController::class, 'checkout'])
    ->middleware('auth')
    ->name('cart.checkout');

Route::get('/dashboard', [BookingController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::post('/caregivers', [AdminCaregiverController::class, 'store'])->name('caregivers.store');
        Route::put('/caregivers/{caregiver}', [AdminCaregiverController::class, 'update'])->name('caregivers.update');
        Route::delete('/caregivers/{caregiver}', [AdminCaregiverController::class, 'destroy'])->name('caregivers.destroy');

        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

        Route::patch('/bookings/{booking}/status', [AdminController::class, 'updateBookingStatus'])->name('bookings.status');
        Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
    });

Route::get('/careblog', function () {
    return view('careblog');
});

Route::get('/service', function () {
    return view('service');
});

Route::get('/bed', function () {
    return view('cartbed');
});

Route::get('/chair', function () {
    return view('cartchair');
});

Route::get('/walk', function () {
    return view('cartwalker');
});

Route::get('/password', function () {
    return view('frogetpassword');
});
