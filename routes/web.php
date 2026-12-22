<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// صفحات المتجر
Route::get('/', [StoreController::class, 'index'])->name('home');
Route::get('/products/{product}', [StoreController::class, 'show'])->name('products.show');

// السلة وإتمام الطلب
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CartController::class, 'showCheckout'])->name('checkout.show');
Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout.store');

// تسجيل الدخول والتسجيل
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/my-orders', [StoreController::class, 'myOrders'])->middleware('auth')->name('orders.my');

// لوحة تحكم الأدمن

//Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
  //  Route::resource('categories', CategoryController::class)->except(['show', 'create']);
  //  Route::resource('products', ProductController::class)->except(['show']);
   // Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
   // Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
  //  Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
//});