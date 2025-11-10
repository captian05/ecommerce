<?php

use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return redirect()->route('products.list');
});

Auth::routes();

// public product listing
Route::get('/products', [\App\Http\Controllers\HomeController::class,'products'])->name('products.list');

// product details optional
Route::get('/products/{product}', function(\App\Models\Product $product){
    return view('products.show', compact('product'));
})->name('products.show');

// Cart & orders
Route::get('/cart', [CartController::class,'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class,'add'])->name('cart.add');
Route::post('/cart/{cartItem}/update', [CartController::class,'update'])->name('cart.update');
Route::post('/cart/{cartItem}/remove', [CartController::class,'remove'])->name('cart.remove');

Route::post('/orders/place', [OrderController::class,'place'])->name('orders.place');
Route::get('/orders', [OrderController::class,'index'])->name('orders.index');

// Admin product management 
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function(){
    Route::resource('products', AdminProductController::class);
    Route::get('/', function(){
        // admin dashboard
        $totalOrders = \App\Models\Order::count();
        $totalRevenue = \App\Models\Order::sum('total_price');
        return view('admin.dashboard', compact('totalOrders','totalRevenue'));
    })->name('dashboard');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
