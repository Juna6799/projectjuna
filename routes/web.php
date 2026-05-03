<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::resource('/products', ProductController::class)->middleware('auth');

Route::get('/', function () {
    return redirect('/login');
});

Route::resource('products', ProductController::class)->middleware('auth');

//login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard')->middleware('auth');
Route::get('/admin/sales-report', [App\Http\Controllers\AdminController::class, 'salesReport'])->name('admin.sales.report')->middleware('auth');


Route::get('admin/orders', [App\Http\Controllers\AdminOrderController::class, 'index'])->name('admin.orders.index')->middleware('auth');
Route::get('admin/orders/{id}', [App\Http\Controllers\AdminOrderController::class, 'show'])->name('admin.orders.show')->middleware('auth');
Route::put('admin/orders/{id}', [App\Http\Controllers\AdminOrderController::class, 'update'])->name('admin.orders.update')->middleware('auth');

//customer
Route::get('/customer/dashboard', [App\Http\Controllers\CustomerController::class, 'dashboard'])->name('customer.dashboard')->middleware('auth');
Route::get('/customer/products', [App\Http\Controllers\CustomerController::class, 'products'])->name('customer.products')->middleware('auth');

//cart
Route::get('/cart',[CartController::class,'index'])->name('customer.cart');
Route::post('/cart/add{productId}', [CartController::class,'add'])->name('card.add');
Route::put('/cart/update/{cartId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{cartId}', [CartController::class,'remove'])->name('cart.remove');

// checkout route
Route::get('/checkout', [App\Http\Controllers\OrderController::class, 'checkout'])->name('customer.checkout');
Route::post('/checkout/process', [OrderController::class, 'processCheckout'])->name('processCheckout');
Route::get('/orders/confirmation/{orderId}', [OrderController::class, 'confirmation'])->name('customer.order.confirmation');
Route::get('/orders', [OrderController::class, 'orders'])->name('customer.orders');
Route::get('/orders/{orderId}', [OrderController::class, 'orderDetail'])->name('customer.order.show');
