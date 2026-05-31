<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/shop', [PageController::class, 'products'])->name('shop');
Route::get('/product/{id}', [PageController::class, 'detail'])->name('product.detail');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/promo', [PageController::class, 'promo'])->name('promo');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/order/details', function () { return view('customer.order_details'); })->name('order.details');
Route::get('/order/history', function () { return view('customer.order_history'); })->name('order.history');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('/product-categories', 'admin.product_categories.index')->name('product_categories.index');
    Route::view('/product-categories/create', 'admin.product_categories.create')->name('product_categories.create');
    Route::view('/product-categories/{id}/edit', 'admin.product_categories.edit')->name('product_categories.edit');
    Route::view('/products', 'admin.products.index')->name('products.index');
    Route::view('/products/create', 'admin.products.create')->name('products.create');
    Route::view('/products/{id}/edit', 'admin.products.edit')->name('products.edit');
});

Route::resource('products', ProductController::class);